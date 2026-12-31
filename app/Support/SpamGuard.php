<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Lightweight anti-spam checks for public forms.
 *
 * Layers (all silent to the visitor):
 *  1. Honeypot field that real people never see or fill.
 *  2. Signed render-time token: rejects posts made too fast (bots) or with a missing/forged/stale token.
 *  3. Content rules: scam links, link-shorteners, non-Latin spam scripts, known spam phrases, junk text.
 *  4. Cloudflare Turnstile (free CAPTCHA) when TURNSTILE_SITE_KEY / TURNSTILE_SECRET_KEY are set in .env.
 */
class SpamGuard
{
    public const HONEYPOT = 'website_url';
    public const TOKEN = '_fts';
    public const MIN_SECONDS = 4;
    public const MAX_SECONDS = 60 * 60 * 24; // 24h

    public static function token(): string
    {
        return encrypt(['t' => time()]);
    }

    public static function turnstileSiteKey(): ?string
    {
        return config('services.turnstile.site_key') ?: null;
    }

    /** Returns null when the submission looks human, otherwise a short reason (for logs only). */
    public static function check(Request $request, array $textFields = []): ?string
    {
        // 1. Honeypot
        if (filled($request->input(self::HONEYPOT))) {
            return 'honeypot';
        }

        // 2. Signed timing token
        try {
            $data = decrypt((string) $request->input(self::TOKEN));
            $age = time() - (int) ($data['t'] ?? 0);
        } catch (\Throwable $e) {
            return 'token-invalid';
        }
        if ($age < self::MIN_SECONDS) {
            return 'too-fast';
        }
        if ($age > self::MAX_SECONDS) {
            return 'token-expired';
        }

        // 3. Content rules
        $text = collect($textFields)->map(fn ($f) => (string) $request->input($f))->implode("\n");
        if ($reason = self::contentReason($text, (string) $request->input('email'), (string) $request->input('company'))) {
            return $reason;
        }

        // 4. Turnstile (only when configured)
        if ($secret = config('services.turnstile.secret_key')) {
            $resp = $request->input('cf-turnstile-response');
            if (blank($resp)) {
                return 'captcha-missing';
            }
            try {
                $ok = Http::asForm()->timeout(8)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $secret,
                    'response' => $resp,
                    'remoteip' => $request->ip(),
                ])->json('success');
            } catch (\Throwable $e) {
                $ok = true; // don't lose real leads if Cloudflare is unreachable
            }
            if (! $ok) {
                return 'captcha-failed';
            }
        }

        return null;
    }

    public static function contentReason(string $text, string $email = '', string $company = ''): ?string
    {
        $lower = mb_strtolower($text);

        // Our own domain used as a sender ("domains@search-limoschedule.com" etc.)
        if (str_contains((string) mb_strtolower(substr(strrchr($email, '@') ?: '', 1)), 'limoschedule')) {
            return 'spoofed-email';
        }

        // Bots fill "google" as the company name
        if (in_array(mb_strtolower(trim($company)), ['google', 'google inc', 'facebook', 'test'], true)) {
            return 'fake-company';
        }

        // More than one link, or any link to a known scam/shortener host
        $links = preg_match_all('~(https?://|www\.)~i', $text);
        if ($links > 1) {
            return 'too-many-links';
        }
        if (preg_match('~(telegra\.ph|t\.me/|bit\.ly|tinyurl|cutt\.ly|is\.gd|rebrand\.ly|goo\.gl|shorturl|\.ru/|\.top/|\.xyz/)~i', $text)) {
            return 'bad-link';
        }

        // Cyrillic / CJK spam scripts (site audience is English-speaking fleet owners)
        if (preg_match('/[\x{0400}-\x{04FF}\x{4E00}-\x{9FFF}]/u', $text)) {
            return 'foreign-script';
        }

        // Known spam phrases
        $phrases = [
            'jackpot', 'promo code', 'lamborghini', 'playstation', 'crypto', 'bitcoin', 'casino', 'bonusbacklinks',
            'trusted seo services', "google's search index", 'search index', 'register limoschedule',
            'commercial communications', 'unsubscribe', 'earn $', 'make money online', 'guest post', 'viagra',
            'loan offer', 'investment firm', 'listed on itprofiles', 'while browsing online, i came across',
        ];
        foreach ($phrases as $p) {
            if (str_contains($lower, $p)) {
                return 'phrase:' . $p;
            }
        }

        // Absurd money amounts like $50,000,000
        if (preg_match('/\$\s?\d{1,3}(,\d{3}){2,}/', $text)) {
            return 'money-spam';
        }

        // Shouting (mostly upper-case long messages)
        $letters = preg_replace('/[^A-Za-z]/', '', $text);
        if (strlen($letters) > 30 && strlen(preg_replace('/[^A-Z]/', '', $letters)) / strlen($letters) > 0.7) {
            return 'all-caps';
        }

        // Keyboard-mash words (long runs of consonants)
        if (preg_match('/[bcdfghjklmnpqrstvwxz]{6,}/i', $text)) {
            return 'gibberish';
        }

        // Several very long "words" in a row = keyboard mash
        if (preg_match_all('/\b[a-z]{13,}\b/i', $text) >= 3) {
            return 'gibberish';
        }

        return null;
    }

    public static function log(Request $request, string $reason, string $form): void
    {
        Log::channel(config('logging.default'))->info('Spam blocked', [
            'form' => $form,
            'reason' => $reason,
            'ip' => $request->ip(),
            'email' => $request->input('email'),
        ]);
    }
}
