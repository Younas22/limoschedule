<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Publish scheduled blog posts every hour
Schedule::command('blog:publish-scheduled')->everyMinute();

// // Test cron job - runs every minute
// Schedule::command('cron:test')->everyMinute();

// Import pre-written blog posts from database/blog-queue as scheduled posts
// (runs via the existing hPanel cron: php artisan schedule:run every minute)
Schedule::command('blog:import-queue')->everyFiveMinutes()->withoutOverlapping();

// Tell Bing / IndexNow (used by ChatGPT search, Copilot, DuckDuckGo) about new or changed pages
Schedule::command('seo:indexnow')->hourly()->withoutOverlapping();
