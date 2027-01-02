<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Tells Bing (and through it ChatGPT search, Copilot, DuckDuckGo, Yandex...) about new or
 * changed URLs via IndexNow. Runs from the scheduler; the first run submits the whole sitemap,
 * later runs only what changed.
 */
class IndexNowPing extends Command
{
    protected $signature = 'seo:indexnow {--all : Submit every URL in the sitemap}';
    protected $description = 'Submit new/changed URLs to IndexNow (Bing, Yandex, Seznam, Naver)';

    public function handle(): int
    {
        $key = config('services.indexnow.key');
        if (! $key) {
            $this->warn('No IndexNow key configured.');
            return self::SUCCESS;
        }

        $xml = @simplexml_load_string(app()->handle(\Illuminate\Http\Request::create('/sitemap.xml'))->getContent());
        if (! $xml) {
            $this->error('Could not read sitemap.');
            return self::FAILURE;
        }

        $state = Cache::get('indexnow.lastmods', []);
        $all = $this->option('all') || empty($state);
        $urls = [];
        $next = [];
        foreach ($xml->url as $u) {
            $loc = (string) $u->loc;
            $lastmod = (string) $u->lastmod;
            $next[$loc] = $lastmod;
            if ($all || ($state[$loc] ?? null) !== $lastmod) {
                $urls[] = $loc;
            }
        }

        if (! $urls) {
            $this->info('Nothing changed.');
            return self::SUCCESS;
        }

        $host = parse_url(config('app.url'), PHP_URL_HOST) ?: 'limoschedule.com';
        foreach (array_chunk($urls, 1000) as $chunk) {
            try {
                $res = Http::timeout(20)->acceptJson()->post('https://api.indexnow.org/indexnow', [
                    'host'        => $host,
                    'key'         => $key,
                    'keyLocation' => url('/' . $key . '.txt'),
                    'urlList'     => $chunk,
                ]);
                $this->info('IndexNow ' . $res->status() . ' for ' . count($chunk) . ' URLs');
                if (! $res->successful() && $res->status() !== 202) {
                    return self::FAILURE;
                }
            } catch (\Throwable $e) {
                $this->error($e->getMessage());
                return self::FAILURE;
            }
        }

        Cache::forever('indexnow.lastmods', $next);
        return self::SUCCESS;
    }
}
