<?php

namespace App\Support;

use Carbon\Carbon;

class Promo
{
    public static function endsAt(): Carbon
    {
        return Carbon::parse(config('promo.ends_at'), config('promo.timezone'));
    }

    public static function active(): bool
    {
        return (bool) config('promo.enabled') && now()->lt(self::endsAt());
    }

    public static function percent(): int
    {
        return (int) config('promo.percent');
    }

    /** Offer price for a regular price (or the regular price when no offer runs). */
    public static function price(int $regular): int
    {
        if (! self::active()) {
            return $regular;
        }
        $map = config('promo.prices', []);
        return (int) ($map[$regular] ?? round($regular * (100 - self::percent()) / 100));
    }

    public static function money(int $amount): string
    {
        return '$' . number_format($amount);
    }

    /** wa.me link with a prefilled message. */
    public static function wa(string $message): string
    {
        return 'https://wa.me/' . config('promo.whatsapp') . '?text=' . rawurlencode($message);
    }
}
