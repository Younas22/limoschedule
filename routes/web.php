<?php

use App\Http\Controllers\DemoRequestController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\JobOpeningController as AdminJobOpeningController;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::post('/demo-request', [DemoRequestController::class, 'store'])->name('demo.store')->middleware('throttle:6,10');
Route::get('/demo-thankyou', fn() => view('demo-thankyou'))->name('demo.thankyou');

// Public section pages
Route::get('/platform', [PublicController::class, 'platform'])->name('platform');
Route::get('/solutions', [PublicController::class, 'solutions'])->name('solutions');

// Dedicated Solutions pages (nav "Solutions" dropdown — must stay before the blog catch-all)
Route::get('/limo-services', [PublicController::class, 'limoServices'])->name('limo-services');
Route::get('/black-car-services', [PublicController::class, 'blackCarServices'])->name('black-car-services');
Route::get('/taxi-companies', [PublicController::class, 'taxiCompanies'])->name('taxi-companies');
Route::get('/chauffeur-services', [PublicController::class, 'chauffeurServices'])->name('chauffeur-services');
Route::get('/airport-transfers', [PublicController::class, 'airportTransfers'])->name('airport-transfers');
Route::get('/corporate-travel', [PublicController::class, 'corporateTravel'])->name('corporate-travel');
Route::get('/wedding-transportation', [PublicController::class, 'weddingTransportation'])->name('wedding-transportation');
Route::get('/event-transportation', [PublicController::class, 'eventTransportation'])->name('event-transportation');
Route::get('/hotel-resort-transfers', [PublicController::class, 'hotelResortTransfers'])->name('hotel-resort-transfers');
Route::get('/tour-travel-transportation', [PublicController::class, 'tourTravelTransportation'])->name('tour-travel-transportation');
Route::get('/party-bus-services', [PublicController::class, 'partyBusServices'])->name('party-bus-services');
Route::get('/executive-transportation', [PublicController::class, 'executiveTransportation'])->name('executive-transportation');
// Growth services (marketing)
Route::get('/google-ads-management', [PublicController::class, 'googleAds'])->name('google-ads-management');
Route::get('/local-seo-services', [PublicController::class, 'localSeo'])->name('local-seo-services');
Route::get('/features', [PublicController::class, 'features'])->name('features');
Route::get('/website-features', [PublicController::class, 'websiteFeatures'])->name('website-features');
Route::get('/customer-panel-features', [PublicController::class, 'customerPanelFeatures'])->name('customer-panel-features');
Route::get('/driver-panel-features', [PublicController::class, 'driverPanelFeatures'])->name('driver-panel-features');
Route::get('/admin-panel-features', [PublicController::class, 'adminPanelFeatures'])->name('admin-panel-features');
Route::get('/technical-details', [PublicController::class, 'technicalDetails'])->name('technical-details');
Route::get('/installation', [PublicController::class, 'installation'])->name('installation');
Route::get('/pricing', [PublicController::class, 'pricing'])->name('pricing');
Route::get('/demo', [PublicController::class, 'demo'])->name('demo');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/team', [PublicController::class, 'team'])->name('team');
Route::get('/careers', [PublicController::class, 'careers'])->name('careers');
Route::redirect('/jobs', '/careers', 301);
Route::post('/careers/apply', [JobApplicationController::class, 'store'])->name('careers.apply')->middleware('throttle:5,1');
Route::get('/careers/{slug}', [PublicController::class, 'careerJob'])->name('careers.job');
Route::get('/privacy-policy', [PublicController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/voice-search', [PublicController::class, 'voiceSearch'])->name('voice-search');
Route::get('/ai-agent', [PublicController::class, 'aiAgent'])->name('ai-agent');
Route::get('/admin-panel', [PublicController::class, 'adminPanel'])->name('admin-panel');
Route::get('/how-it-works', [PublicController::class, 'howItWorks'])->name('how-it-works');
Route::get('/faq', [PublicController::class, 'faq'])->name('faq');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
// Buyer guides + regional pages (content: app/Support/landings.php)
foreach (['best-limo-software', 'limo-anywhere-alternative', 'limo-software-usa', 'limo-software-uk', 'limo-software-canada', 'limo-software-australia'] as $landingSlug) {
    Route::get('/' . $landingSlug, fn () => app(PublicController::class)->landing($landingSlug))->name('landing.' . $landingSlug);
}

// Public blog routes
Route::get('/blogs', [PublicController::class, 'blogs'])->name('blogs.index');

// Admin Auth
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');

// Admin Protected
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/requests/{id}', [DashboardController::class, 'show'])->name('requests.show');
    Route::delete('/requests/{id}', [DashboardController::class, 'destroy'])->name('requests.destroy');

    // Job Applications
    Route::get('/job-applications', [JobApplicationController::class, 'index'])->name('job-applications.index');
    Route::get('/job-applications/{id}', [JobApplicationController::class, 'show'])->name('job-applications.show');
    Route::get('/job-applications/{id}/resume', [JobApplicationController::class, 'downloadResume'])->name('job-applications.resume');
    Route::delete('/job-applications/{id}', [JobApplicationController::class, 'destroy'])->name('job-applications.destroy');

    // Blog CRUD
    Route::post('/blogs/upload-image', [AdminBlogController::class, 'uploadImage'])->name('blogs.upload-image');
    Route::resource('blogs', AdminBlogController::class);

    // Job Openings CRUD
    Route::resource('jobs', AdminJobOpeningController::class)->except(['show']);
    Route::post('/jobs/{job}/duplicate', [AdminJobOpeningController::class, 'duplicate'])->name('jobs.duplicate');
});

// Webhook – publish scheduled posts (called every hour via cron/external scheduler)
Route::get('/webhook/publish-scheduled', function (Request $request) {
    $secret = env('WEBHOOK_TOKEN', 'limoschedule-webhook-2026');
    if ($request->query('token') !== $secret) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }
    $count = Blog::where('status', 'scheduled')
        ->where('published_at', '<=', now())
        ->update(['status' => 'published']);
    return response()->json([
        'message'   => "Published {$count} scheduled post(s).",
        'count'     => $count,
        'timestamp' => now()->toDateTimeString(),
    ]);
})->name('webhook.publish');

// robots.txt – dynamic so APP_URL is always correct in production
Route::get('/robots.txt', function () {
    $content = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /webhook/\nDisallow: /demo-thankyou\n\n"
        . "# AI search and assistant crawlers are welcome\n";
    foreach (['GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Perplexity-User', 'Google-Extended', 'Applebot-Extended', 'Bingbot', 'meta-externalagent', 'Amazonbot', 'DuckAssistBot', 'MistralAI-User'] as $bot) {
        $content .= "User-agent: {$bot}\nAllow: /\nDisallow: /admin/\n\n";
    }
    $content .= "Sitemap: " . route('sitemap') . "\n# LLM summary: " . url('/llms.txt') . "\n";
    return response($content, 200)->header('Content-Type', 'text/plain');
});

// IndexNow key file (also a static file in the web root)
Route::get('/' . config('services.indexnow.key') . '.txt', fn () => response(config('services.indexnow.key'), 200)->header('Content-Type', 'text/plain'));

// llms.txt (short) and llms-full.txt (detailed): plain-text facts for AI assistants
Route::get('/llms.txt', fn () => response()->view('llms', ['full' => false], 200)->header('Content-Type', 'text/plain; charset=UTF-8'))->name('llms');
Route::get('/llms-full.txt', fn () => response()->view('llms', ['full' => true], 200)->header('Content-Type', 'text/plain; charset=UTF-8'))->name('llms.full');

// Sitemap
Route::get('/sitemap.xml', function () {
    $blogs = \App\Models\Blog::where('status', 'published')
        ->orderBy('updated_at', 'desc')
        ->get(['slug', 'updated_at']);

    $openJobs = \App\Models\JobOpening::where('status', 'open')
        ->orderBy('updated_at', 'desc')
        ->get(['slug', 'updated_at']);

    $urls = collect();

    // Real last-modified dates (from the view/content files) instead of
    // "today" for every URL — Google ignores lastmod that is always "now".
    $lm = function (string ...$files) {
        $times = array_map(fn ($f) => @filemtime(base_path($f)) ?: 0, $files);
        $t = max($times);
        return $t ? date('Y-m-d', $t) : now()->toDateString();
    };
    $view = fn (string $name) => 'resources/views/' . str_replace('.', '/', $name) . '.blade.php';

    $urls->push(['loc' => url('/') . '/',                    'lastmod' => $lm($view('home'), 'app/Http/Controllers/PublicController.php'), 'priority' => '1.0', 'changefreq' => 'weekly']);
    $urls->push(['loc' => route('platform'),           'lastmod' => $lm($view('pages.platform')), 'priority' => '0.9', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('solutions'),          'lastmod' => $lm($view('pages.solutions')), 'priority' => '0.9', 'changefreq' => 'monthly']);
    foreach (['limo-services','black-car-services','taxi-companies','chauffeur-services','airport-transfers','corporate-travel','wedding-transportation','event-transportation','hotel-resort-transfers','tour-travel-transportation','party-bus-services','executive-transportation'] as $solutionRoute) {
        $urls->push(['loc' => route($solutionRoute), 'lastmod' => $lm($view('pages.'.$solutionRoute), $view('partials._solution-page'), 'app/Support/solutions.php', 'app/Support/solutions_extra.php'), 'priority' => '0.7', 'changefreq' => 'monthly']);
    }
    $urls->push(['loc' => route('google-ads-management'), 'lastmod' => $lm($view('pages.service'), 'app/Support/services.php'), 'priority' => '0.8', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('local-seo-services'),    'lastmod' => $lm($view('pages.service'), 'app/Support/services.php'), 'priority' => '0.8', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('features'),           'lastmod' => $lm($view('pages.features')), 'priority' => '0.9', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('website-features'),   'lastmod' => $lm($view('pages.website-features')), 'priority' => '0.8', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('customer-panel-features'), 'lastmod' => $lm($view('pages.customer-panel-features')), 'priority' => '0.8', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('driver-panel-features'), 'lastmod' => $lm($view('pages.driver-panel-features')), 'priority' => '0.8', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('admin-panel-features'), 'lastmod' => $lm($view('pages.admin-panel-features')), 'priority' => '0.8', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('technical-details'), 'lastmod' => $lm($view('pages.technical-details')), 'priority' => '0.7', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('installation'), 'lastmod' => $lm($view('pages.installation')), 'priority' => '0.7', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('pricing'),            'lastmod' => $lm($view('pages.pricing')), 'priority' => '0.9', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('demo'),                'lastmod' => $lm($view('pages.demo')), 'priority' => '0.9', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('about'),               'lastmod' => $lm($view('pages.about')), 'priority' => '0.7', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('team'),                'lastmod' => $lm($view('pages.team')), 'priority' => '0.6', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('careers'),             'lastmod' => $lm($view('pages.careers')), 'priority' => '0.6', 'changefreq' => 'weekly']);
    $urls->push(['loc' => route('privacy-policy'),      'lastmod' => $lm($view('pages.privacy-policy')), 'priority' => '0.3', 'changefreq' => 'yearly']);
    $urls->push(['loc' => route('ai-agent'),           'lastmod' => $lm($view('pages.ai-agent')), 'priority' => '0.9', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('admin-panel'),        'lastmod' => $lm($view('pages.admin-panel')), 'priority' => '0.8', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('voice-search'),       'lastmod' => $lm($view('pages.voice-search')), 'priority' => '0.8', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('how-it-works'),       'lastmod' => $lm($view('pages.how-it-works')), 'priority' => '0.8', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('faq'),                'lastmod' => $lm($view('pages.faq')), 'priority' => '0.7', 'changefreq' => 'monthly']);
    $urls->push(['loc' => route('contact'),            'lastmod' => $lm($view('pages.contact')), 'priority' => '0.7', 'changefreq' => 'monthly']);
    foreach (['best-limo-software' => '0.9', 'limo-anywhere-alternative' => '0.9', 'limo-software-usa' => '0.8', 'limo-software-uk' => '0.8', 'limo-software-canada' => '0.7', 'limo-software-australia' => '0.7'] as $landingSlug => $prio) {
        $urls->push(['loc' => url('/' . $landingSlug), 'lastmod' => $lm('app/Support/landings.php', $view('pages.landing')), 'priority' => $prio, 'changefreq' => 'monthly']);
    }
    $urls->push(['loc' => route('blogs.index'),        'lastmod' => $blogs->first()?->updated_at->toDateString() ?? now()->toDateString(), 'priority' => '0.8', 'changefreq' => 'daily']);

    foreach ($blogs as $blog) {
        $urls->push(['loc' => route('blog.show', $blog->slug), 'lastmod' => $blog->updated_at->toDateString(), 'priority' => '0.7', 'changefreq' => 'monthly']);
    }

    foreach ($openJobs as $job) {
        $urls->push(['loc' => route('careers.job', $job->slug), 'lastmod' => $job->updated_at->toDateString(), 'priority' => '0.6', 'changefreq' => 'weekly']);
    }

    $xml = view('sitemap', compact('urls'));
    return response($xml, 200)->header('Content-Type', 'application/xml');
})->name('sitemap');

// 301s for removed blog posts that Google still reports as 404
Route::redirect('/top-limo-anywhere-alternatives-for-modern-fleet-owners-moving-past-legacy-saas-traps', '/limo-anywhere-alternative', 301);
Route::redirect('/how-to-scale-a-chauffeur-service-in-london-using-advanced-tech', '/limo-software-uk', 301);
Route::redirect('/how-much-does-a-custom-limo-website-cost-in-2026-the-ultimate-roi-guide', '/pricing', 301);
Route::redirect('/why-your-luxury-transport-business-needs-an-online-booking-widget-converting-high-ticket-clients', '/website-features', 301);
Route::redirect('/choosing-the-best-luxury-car-rental-booking-engine-for-wordpress-sites', '/website-features', 301);
Route::redirect('/custom-limo-website-design-with-real-time-fare-calculator-the-key-to-corporate-conversions', '/website-features', 301);

// Blog detail – must be LAST (catch-all slug)
Route::get('/{slug}', [PublicController::class, 'blogShow'])->name('blog.show')
    ->where('slug', '[a-z0-9][a-z0-9\-]*');
