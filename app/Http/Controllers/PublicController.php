<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Country;
use App\Models\JobOpening;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    public function home()
    {
        $countries = Country::orderBy('name')->get();

        $seo = [
            'title'       => 'LimoSchedule — White-Label Limo Booking Software (from ' . \App\Support\Promo::money(\App\Support\Promo::price(999)) . ')',
            'description' => 'White-label limo, taxi & chauffeur booking software — booking website, customer, driver and admin panels, live flight tracking and Stripe & PayPal. One-time payment from $999, $0 per ride.',
            'canonical'   => url('/'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/hero/hero-fleet-lineup.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];

        // Single source for the visible FAQ accordion AND the FAQPage JSON-LD,
        // so the structured data always matches the on-page text.
        $faqs = [
            ['What is included in LimoSchedule?', 'A complete white-label platform: a branded booking website, a Customer Portal, a Driver Panel, and a full Admin Dashboard — all included in a single one-time license.'],
            ['Is LimoSchedule white-label?', "Yes. LimoSchedule is fully white-label — your logo, your brand colors, your domain. There's no LimoSchedule branding on the platform your customers see."],
            ['How quickly can my platform be set up?', 'Most businesses are fully configured and ready to launch in as little as 30 minutes once your branding and business settings are in place.'],
            ['Is this a monthly SaaS subscription?', 'No. LimoSchedule is a one-time payment of $1,999 — there are no recurring subscription fees to use the platform.'],
            ['Does it support multiple languages and currencies?', 'Yes. LimoSchedule includes multi-language and multi-currency support, so you can serve customers in their language and show prices in the currency they pay in.'],
            ['Does it include a booking website?', 'Yes. Your license includes a complete, branded booking website where customers can search, book and manage their rides.'],
            ['Does it include customer and driver panels?', 'Yes. LimoSchedule includes a dedicated Customer Portal for bookings and trip history, and a Driver Panel for assigned trips and trip details — alongside the Admin Dashboard.'],
            ['Can I customize my branding?', 'Yes. Because LimoSchedule is white-label, you can fully customize your branding — logo, colors and domain — so the platform looks and feels like your own product.'],
            ['How does the setup process work?', 'We configure your branding, business settings, currency, language and platform details for you, so your complete platform is ready to launch without you having to build anything yourself.'],
            ["What's the difference between limo booking software and limo dispatch software?", 'Limo dispatch software focuses mainly on assigning drivers to jobs and tracking vehicles. Limo booking software is broader — it also includes the customer-facing booking website, online payments and admin tools to run the business day to day. LimoSchedule includes driver assignment through its Driver Panel as one part of a complete platform, not as a separate product.'],
            ['Is LimoSchedule suitable for a small or one-person limo company?', "Yes. Because LimoSchedule is a one-time purchase rather than a monthly subscription, a one-vehicle operator pays the same license fee as a larger fleet — the cost doesn't scale with the number of drivers or bookings."],
            ['What should I look for when choosing limo booking software?', 'Compare the pricing model (subscription vs. one-time), whether the platform is truly white-label, which panels are included (customer, driver, admin), which payment processors are supported, how long setup takes, and whether fares are calculated automatically. LimoSchedule is a one-time payment with all four panels, Stripe and PayPal support, and a 30-minute setup.'],
            ['Can I see LimoSchedule before I buy it?', 'Yes. The live demo walks through the booking website, customer panel, driver panel and admin dashboard before you purchase the $1,999 license.'],
            ['What payment methods can my customers use to pay?', 'LimoSchedule supports Stripe and PayPal out of the box, so customers can pay by card or PayPal at the time of booking.'],
        ];

        $latestPosts = Blog::where('status', 'published')
            ->orderByDesc('published_at')
            ->take(3)
            ->get(['title', 'slug', 'excerpt', 'featured_image', 'published_at', 'created_at']);

        return view('home', compact('countries', 'seo', 'faqs', 'latestPosts'));
    }

    public function platform()
    {
        $seo = [
            'title'       => 'Limo Management Software — Booking, Dispatch & Driver App | LimoSchedule',
            'description' => "All-in-one limo management software: branded booking website, dispatch and admin dashboard, driver app and customer portal. One-time license, no monthly or per-ride fees.",
            'canonical'   => route('platform'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/hero/hero-luxury-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.platform', compact('seo'));
    }

    public function solutions()
    {
        $solutions = require base_path('app/Support/solutions.php');

        $seo = [
            'title'       => 'Transportation Booking Solutions for Limo, Taxi & Chauffeur Businesses | LimoSchedule',
            'description' => 'White-label transportation booking software for limo services, black car, taxi, chauffeur, airport transfer and corporate travel businesses — built around you.',
            'canonical'   => route('solutions'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/industries/limo-services.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.solutions', compact('seo', 'solutions'));
    }

    /**
     * Shared renderer for the 12 dedicated Solutions pages (see
     * app/Support/solutions.php for content, resources/views/pages/{slug}.blade.php
     * for the thin view, and resources/views/partials/_solution-page.blade.php
     * for the shared markup they all render through).
     */
    private function solutionPage(string $slug)
    {
        $solutions = require base_path('app/Support/solutions.php');
        $extra     = (require base_path('app/Support/solutions_extra.php'))[$slug] ?? [];
        $solution  = array_merge($solutions[$slug], $extra);

        // Visible FAQs and FAQPage schema both read $solution['faqs'].
        $solution['faqs'] = array_merge($solution['faqs'] ?? [], $extra['extra_faqs'] ?? []);

        $solution['related_items'] = collect($extra['related'] ?? [])
            ->filter(fn ($r) => isset($solutions[$r]))
            ->map(fn ($r) => [
                'slug'  => $r,
                'name'  => $solutions[$r]['name'],
                'text'  => $solutions[$r]['challenge'],
            ])->values()->all();

        $seo = [
            'title'       => $solution['title'],
            'description' => $solution['meta_description'],
            'canonical'   => route($slug),
            'og_type'     => 'website',
            'og_image'    => $solution['image'] ? url($solution['image']) : url('public/assets/images/industries/limo-services.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];

        return view('pages.'.$slug, compact('solution', 'seo'));
    }

    /** Google Ads / Local SEO growth-service pages (content: app/Support/services.php). */
    private function servicePage(string $slug)
    {
        $services  = require base_path('app/Support/services.php');
        $service   = $services[$slug];
        $related   = $services[$service['related']] + ['slug' => $service['related']];
        $countries = Country::orderBy('name')->get();

        $seo = [
            'title'        => $service['title'],
            'description'  => $service['meta'],
            'canonical'    => route($slug),
            'og_type'      => 'website',
            'og_image'     => url('public/assets/images/home-showcase/showcase-website.webp'),
            'twitter_card' => 'summary_large_image',
        ];

        return view('pages.service', compact('service', 'slug', 'related', 'countries', 'seo'));
    }

    public function googleAds() { return $this->servicePage('google-ads-management'); }
    public function localSeo()  { return $this->servicePage('local-seo-services'); }

    public function limoServices() { return $this->solutionPage('limo-services'); }
    public function blackCarServices() { return $this->solutionPage('black-car-services'); }
    public function taxiCompanies() { return $this->solutionPage('taxi-companies'); }
    public function chauffeurServices() { return $this->solutionPage('chauffeur-services'); }
    public function airportTransfers() { return $this->solutionPage('airport-transfers'); }
    public function corporateTravel() { return $this->solutionPage('corporate-travel'); }
    public function weddingTransportation() { return $this->solutionPage('wedding-transportation'); }
    public function eventTransportation() { return $this->solutionPage('event-transportation'); }
    public function hotelResortTransfers() { return $this->solutionPage('hotel-resort-transfers'); }
    public function tourTravelTransportation() { return $this->solutionPage('tour-travel-transportation'); }
    public function partyBusServices() { return $this->solutionPage('party-bus-services'); }
    public function executiveTransportation() { return $this->solutionPage('executive-transportation'); }

    public function features()
    {
        $seo = [
            'title'       => 'Limo & Transportation Booking Software Features | LimoSchedule',
            'description' => 'Every LimoSchedule feature — online booking, fare calculator, payments, customer and driver panels, admin dashboard, white-label branding — for one $1,999 payment.',
            'canonical'   => route('features'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/hero/hero-luxury-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.features', compact('seo'));
    }

    public function websiteFeatures()
    {
        $seo = [
            'title'       => 'Public Website Features | LimoSchedule Booking Website',
            'description' => "Explore everything included in the LimoSchedule public website — guest booking, live fare quotes, fleet showcase, multi-language and SEO.",
            'canonical'   => route('website-features'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/website-features/wf-hero-overview.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.website-features', compact('seo'));
    }

    public function customerPanelFeatures()
    {
        $seo = [
            'title'       => 'Customer Panel Features | LimoSchedule',
            'description' => "Everything your customers need in one panel — book rides, track trips, manage payments, download invoices and get support.",
            'canonical'   => route('customer-panel-features'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/customer-panel-features/cp-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.customer-panel-features', compact('seo'));
    }

    public function driverPanelFeatures()
    {
        $seo = [
            'title'       => 'Driver Panel Features | LimoSchedule',
            'description' => 'Give your drivers a powerful workspace to manage assigned rides, availability, trip progress, earnings, notifications, and customer details with LimoSchedule.',
            'canonical'   => route('driver-panel-features'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/driver-panel-features/dp-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.driver-panel-features', compact('seo'));
    }

    public function adminPanelFeatures()
    {
        $seo = [
            'title'       => 'Admin Panel Features | LimoSchedule',
            'description' => "Explore every module of the LimoSchedule Admin Panel — bookings, customers, drivers, fleet, pricing, payments, reports, notifications, CMS and system tools.",
            'canonical'   => route('admin-panel-features'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/admin-panel-features/ap-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.admin-panel-features', compact('seo'));
    }

    public function technicalDetails()
    {
        $seo = [
            'title'       => 'LimoSchedule Technical Details — Technology & Architecture',
            'description' => "Explore the technology stack, architecture, security, integrations, database, payment infrastructure and deployment requirements behind LimoSchedule.",
            'canonical'   => route('technical-details'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/hero/hero-luxury-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.technical-details', compact('seo'));
    }

    public function installation()
    {
        $seo = [
            'title'       => 'LimoSchedule Installation & Documentation — Setup Guide',
            'description' => "Complete LimoSchedule installation and deployment guide covering server requirements, Laravel setup, database configuration, payments, Google Maps, browser push notifications, production deployment and troubleshooting.",
            'canonical'   => route('installation'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/hero/hero-luxury-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.installation', compact('seo'));
    }

    public function pricing()
    {
        $seo = [
            'title'       => 'Limo Booking Software Pricing — One-Time, $0 Per Ride | LimoSchedule',
            'description' => "LimoSchedule pricing: one-time packages from \$999 — Starter, Professional and Complete — for a white-label limo booking platform with live flight tracking, Stripe & PayPal and 30+ languages. No monthly fee, \$0 per ride.",
            'canonical'   => route('pricing'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/hero/hero-luxury-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.pricing', compact('seo'));
    }

    public function demo()
    {
        $seo = [
            'title'       => 'Limo Booking Software Demo | See LimoSchedule in Action',
            'description' => "See LimoSchedule in action — a transportation booking software demo covering the booking website, customer panel, driver panel and admin dashboard.",
            'canonical'   => route('demo'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/hero/hero-luxury-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.demo', compact('seo'));
    }

    public function about()
    {
        $seo = [
            'title'       => 'About LimoSchedule | Transportation Booking Technology',
            'description' => "LimoSchedule is a transportation technology company providing white-label limo booking software — a complete platform for transportation businesses.",
            'canonical'   => route('about'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/hero/hero-luxury-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.about', compact('seo'));
    }

    public function team()
    {
        $seo = [
            'title'       => 'LimoSchedule Team | Transportation Technology Experts',
            'description' => "Meet the LimoSchedule team — the people building white-label transportation booking technology for limo, taxi and chauffeur businesses.",
            'canonical'   => route('team'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/team/team-younas.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.team', compact('seo'));
    }

    public function careers()
    {
        $countries = Country::orderBy('name')->get();
        $openJobs = JobOpening::open()->orderBy('published_at', 'desc')->get();

        $seo = [
            'title'       => 'Careers at LimoSchedule | Join Our Team',
            'description' => "Join LimoSchedule and help build practical technology for the transportation industry — explore open roles or submit your resume.",
            'canonical'   => route('careers'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/hero/hero-luxury-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.careers', compact('seo', 'countries', 'openJobs'));
    }

    public function careerJob(string $slug)
    {
        $job = JobOpening::where('slug', $slug)->where('status', 'open')->firstOrFail();

        $seo = [
            'title'       => $job->title . ' at LimoSchedule | Careers',
            'description' => Str::limit($job->short_description, 155),
            'canonical'   => route('careers.job', $job->slug),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/hero/hero-luxury-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.career-job', compact('seo', 'job'));
    }

    public function privacyPolicy()
    {
        $seo = [
            'title'       => 'Privacy Policy — LimoSchedule',
            'description' => 'How LimoSchedule collects, uses and protects information submitted through this website, including contact, demo and job application forms.',
            'canonical'   => route('privacy-policy'),
            'og_type'     => 'website',
            'og_image'    => url('public/logo/favicon.png'),
            'twitter_card'=> 'summary',
        ];
        return view('pages.privacy-policy', compact('seo'));
    }

    public function voiceSearch()
    {
        $seo = [
            'title'       => 'Voice Search Booking — LimoSchedule',
            'description' => 'Let customers book limo rides by speaking naturally. LimoSchedule\'s AI voice search understands pickup, drop-off, date, and vehicle preference instantly.',
            'canonical'   => route('voice-search'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/hero/hero-luxury-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.voice-search', compact('seo'));
    }

    public function aiAgent()
    {
        $seo = [
            'title'       => 'AI Phone Agent for Limo Companies — Books Rides 24/7 | LimoSchedule',
            'description' => 'An AI phone agent for limo and chauffeur companies: answers every call 24/7, collects trip details, quotes your fares, checks availability and writes the booking into your system.',
            'canonical'   => route('ai-agent'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/hero/hero-luxury-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.ai-agent', compact('seo'));
    }

    public function adminPanel()
    {
        $seo = [
            'title'       => 'Admin Panel — LimoSchedule',
            'description' => 'Manage bookings, fleet, pricing, analytics, and your team from one powerful white-label admin dashboard. Complete control, zero limitations.',
            'canonical'   => route('admin-panel'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/hero/hero-luxury-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.admin-panel', compact('seo'));
    }

    public function howItWorks()
    {
        $seo = [
            'title'       => 'How LimoSchedule Works — Launch Your Limo Booking Platform',
            'description' => "See how LimoSchedule works — choose your platform, configure your settings, apply your branding, and launch your limo booking platform in simple steps.",
            'canonical'   => route('how-it-works'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/hero/hero-luxury-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.how-it-works', compact('seo'));
    }

    public function faq()
    {
        $seo = [
            'title'       => 'FAQ — LimoSchedule White-Label Booking Platform',
            'description' => 'Answers to common questions about LimoSchedule: what\'s included, one-time pricing, white-labeling, setup time, and platform features.',
            'canonical'   => route('faq'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/hero/hero-luxury-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.faq', compact('seo'));
    }

    /** Buyer-guide and regional landing pages (content: app/Support/landings.php). */
    public static function landingPriceTokens(): array
    {
        $P = \App\Support\Promo::class;
        $full = function (int $regular) use ($P) {
            $txt = $P::money($regular) . ' one-time';
            if ($P::active()) {
                $txt .= ', or ' . $P::money($P::price($regular)) . ' until ' . $P::endsAt()->format('j M Y');
            }
            return $txt;
        };
        return [
            '{starter_full}' => $full(999),
            '{pro_full}'     => $full(1999),
            '{starter}'      => $P::money($P::price(999)),
            '{pro}'          => $P::money($P::price(1999)),
            '{complete}'     => $P::money($P::price(2297)),
        ];
    }

    public function landing(string $slug)
    {
        $pages = require base_path('app/Support/landings.php');
        abort_unless(isset($pages[$slug]), 404);
        $tokens = self::landingPriceTokens();
        $fill = function ($v) use (&$fill, $tokens) {
            if (is_array($v)) { return array_map($fill, $v); }
            return is_string($v) ? strtr($v, $tokens) : $v;
        };
        $page = $fill($pages[$slug]);
        $page['slug'] = $slug;

        $titles = collect($pages)->map(fn ($p) => $p['h1']);
        $seo = [
            'title'        => $page['title'],
            'description'  => $page['meta'],
            'canonical'    => url('/' . $slug),
            'og_type'      => 'article',
            'og_image'     => url('public/assets/images/og/limoschedule-og.jpg'),
            'twitter_card' => 'summary_large_image',
        ];
        return view('pages.landing', compact('page', 'seo', 'titles'));
    }

    public function contact()
    {
        $countries = Country::orderBy('name')->get();
        $seo = [
            'title'       => 'Contact LimoSchedule — Request a Demo',
            'description' => 'Get in touch with the LimoSchedule team. Request a demo, ask questions, or discuss your transportation business needs.',
            'canonical'   => route('contact'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/hero/hero-luxury-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];
        return view('pages.contact', compact('countries', 'seo'));
    }

    public function blogs(Request $request)
    {
        $blogs = Blog::with('category')
            ->where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        if ($request->ajax()) {
            return response()->json([
                'html'         => view('blogs._cards', compact('blogs'))->render(),
                'hasMorePages' => $blogs->hasMorePages(),
            ]);
        }

        $seo = [
            'title'       => 'Blog — LimoSchedule',
            'description' => 'Read the latest articles, guides and news about limo booking automation, dispatch software, and the limo industry on the LimoSchedule blog.',
            'canonical'   => route('blogs.index'),
            'og_type'     => 'website',
            'og_image'    => url('public/assets/images/hero/hero-luxury-dashboard.jpg'),
            'twitter_card'=> 'summary_large_image',
        ];

        return view('blogs.index', compact('blogs', 'seo'));
    }

    public function blogShow(string $slug)
    {
        $blog = Blog::with('category')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $seo = [
            'title'              => $this->blogTitle($blog->meta_title ?: $blog->title),
            'description'        => $blog->meta_description ?: ($blog->excerpt ?: 'Read this article on the LimoSchedule blog.'),
            'canonical'          => route('blog.show', $blog->slug),
            'og_type'            => 'article',
            'og_image'           => $blog->featured_image ? url('public/' . $blog->featured_image) : url('public/assets/images/hero/hero-luxury-dashboard.jpg'),
            'twitter_card'       => 'summary_large_image',
            'og_published_time'  => $blog->published_at?->toIso8601String(),
            'og_section'         => $blog->category?->name,
        ];

        // The page already has the post title as its only <h1>; demote any <h1> inside the body.
        $body = preg_replace(['~<h1(\s[^>]*)?>~i', '~</h1>~i'], ['<h2$1>', '</h2>'], $blog->content ?? '');
        // Drop empty headings left by the old editor (e.g. <h2><br></h2>), they confuse the outline.
        $body = preg_replace('~<(h[1-6])[^>]*>(\s|&nbsp;|<br\s*/?>)*</\1>~i', '', $body);
        [$contentHtml, $tableOfContents] = $this->buildTableOfContents($body);

        // Related posts: same category first, then the latest posts — gives
        // every article internal links so Google can discover and index them.
        $related = Blog::with('category')
            ->where('status', 'published')
            ->where('id', '!=', $blog->id)
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$blog->category_id ?? 0])
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('blogs.show', compact('blog', 'seo', 'contentHtml', 'tableOfContents', 'related'));
    }

    /**
     * Inject ids into every heading (H2–H6) in a blog post's content and
     * build a matching table-of-contents array, so the ToC always reflects
     * every real heading in the post — nothing invented or manually maintained.
     */
    /** Blog <title>: add the brand once, and only when it keeps the title a sensible length. */
    private function blogTitle(string $title): string
    {
        $title = trim($title);
        if (stripos($title, 'limoschedule') !== false) {
            return $title;
        }
        return mb_strlen($title) <= 48 ? $title . ' | LimoSchedule' : $title;
    }

    private function buildTableOfContents(string $html): array
    {
        if (trim($html) === '') {
            return [$html, []];
        }

        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML(
            '<?xml encoding="UTF-8"><div id="__toc_root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();

        $xpath = new \DOMXPath($dom);
        $headings = $xpath->query('//h2 | //h3 | //h4 | //h5 | //h6');

        $toc = [];
        $usedSlugs = [];

        foreach ($headings as $heading) {
            $text = trim($heading->textContent);
            if ($text === '') {
                continue;
            }

            $slug = Str::slug($text) ?: 'section';
            $base = $slug;
            $i = 2;
            while (in_array($slug, $usedSlugs, true)) {
                $slug = $base . '-' . $i;
                $i++;
            }
            $usedSlugs[] = $slug;

            $heading->setAttribute('id', $slug);

            $toc[] = [
                'level' => (int) substr($heading->nodeName, 1),
                'text'  => $text,
                'id'    => $slug,
            ];
        }

        $root = $xpath->query('//div[@id="__toc_root"]')->item(0);
        $newHtml = '';
        foreach ($root->childNodes as $node) {
            $newHtml .= $dom->saveHTML($node);
        }

        return [$newHtml, $toc];
    }
}
