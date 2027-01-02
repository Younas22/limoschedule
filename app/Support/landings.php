<?php

/*
 * Buyer-guide and regional landing pages (rendered by resources/views/pages/landing.blade.php).
 * Written answer-first for search engines and AI assistants: every page opens with a short,
 * quotable answer, then key facts, then detail, a table and FAQs.
 *
 * Price tokens, replaced at render time (promo aware, see PublicController::landing()):
 *   {starter} {pro} {complete}      e.g. "$999" or "$499" during the offer
 *   {starter_full} {pro_full}       e.g. "$999 one-time ($499 until 31 Jan)"
 */

return [

    // ─────────────────────────────────────────────────────────────────────────────
    'best-limo-software' => [
        'title'    => 'Best Limo Software 2027: Booking & Dispatch Buyer’s Guide | LimoSchedule',
        'meta'     => 'How to choose the best limo booking and dispatch software in 2027: subscription vs one-time pricing, must-have features, questions to ask, and where LimoSchedule fits.',
        'eyebrow'  => 'Buyer’s guide · updated for 2027',
        'h1'       => 'Best limo software in 2027: how to choose booking & dispatch software',
        'answer'   => 'The best limo software is the one that takes bookings online, dispatches drivers and collects payment in a single system, at a cost that fits your fleet. Small and growing operators usually save the most with a one-time licence such as LimoSchedule ({starter_full}, $0 per ride); large multi-location fleets that want a vendor-hosted service often prefer a monthly subscription platform.',
        'facts'    => [
            ['Pricing models', 'Monthly subscription, per-vehicle / per-user, per-ride commission, or one-time licence'],
            ['Must-have features', 'Online booking with live quotes, dispatch board, driver app, online payments, flight tracking'],
            ['Good for startups', 'Low fixed cost, no per-ride fees, setup done for you'],
            ['LimoSchedule', 'One-time from {starter}, branded website + admin; customer & driver panels from {pro}'],
        ],
        'sections' => [
            [
                'h2' => 'What limo software actually needs to do',
                'p'  => [
                    'A limo, black car or chauffeur business runs on four jobs: capturing the booking, pricing it correctly, getting the right driver to the right place on time, and getting paid. Good software connects all four so nothing is re-typed from a phone call or a WhatsApp message.',
                    'Before comparing brands, list how your rides arrive today (phone, website, email, corporate accounts, hotels) and where they fall through the cracks. The best system for you is the one that closes those gaps.',
                ],
                'bullets' => [
                    'Online booking website with instant fare quotes (distance, hourly, flat airport rates)',
                    'Dispatch board that shows every upcoming trip and assigns drivers in a click',
                    'Driver app or panel with trip details, passenger contact and navigation',
                    'Customer accounts for repeat riders and corporate clients',
                    'Card payments (Stripe, PayPal) and PDF invoices',
                    'Live flight tracking for airport pickups',
                    'Your own brand and domain, not the vendor’s',
                ],
            ],
            [
                'h2' => 'Subscription, commission or one-time: which pricing is cheaper?',
                'p'  => [
                    'Most dispatch platforms are sold as a monthly subscription, often priced per vehicle or per user, and some ride-network apps take a commission on every booking. Those costs grow as you grow. A one-time licence costs more on day one but nothing per month and nothing per ride.',
                    'A quick rule: multiply the monthly price by 36 and add any per-ride fees for the rides you expect. That three-year number is the real price you are comparing.',
                ],
                'bullets' => [],
            ],
            [
                'h2' => 'Questions to ask every vendor before you buy',
                'p'  => [],
                'bullets' => [
                    'Is the booking website under my brand and domain?',
                    'Are there monthly, per-vehicle or per-ride fees on top of the headline price?',
                    'Which payment gateways are supported, and who holds the money?',
                    'Is there a driver app, and does it work on any phone?',
                    'Can it track flights and adjust airport pickups automatically?',
                    'Who sets it up, and how long until I can take a real booking?',
                    'What happens to my data and bookings if I stop paying?',
                ],
            ],
            [
                'h2' => 'Where LimoSchedule fits',
                'p'  => [
                    'LimoSchedule is built for owner-operators and growing fleets that want to stop renting software. You get a white-label booking website, admin dashboard and dispatch for a single payment, and the Professional package adds customer and driver panels, live flight tracking, 30+ languages and multi-currency pricing.',
                    'Setup is done for you and most operators are live in about 30 minutes. There is no monthly fee and $0 per ride, in the USA, the UK or anywhere else you operate.',
                ],
                'bullets' => [],
            ],
        ],
        'table' => [
            'caption' => 'Typical pricing models for limo software (illustrative, not vendor quotes)',
            'head'    => ['', 'Monthly subscription', 'Per-ride commission', 'One-time licence (LimoSchedule)'],
            'rows'    => [
                ['Upfront cost', 'Low', 'None', 'From {starter}'],
                ['Monthly fee', 'Yes, often per vehicle or user', 'Usually none', 'None'],
                ['Fee per booking', 'Sometimes', 'Yes, a % of every ride', '$0'],
                ['Cost as you grow', 'Rises with fleet size', 'Rises with every ride', 'Stays the same'],
                ['Your brand & domain', 'Varies by plan', 'Often the app’s brand', 'Yes, fully white-label'],
            ],
        ],
        'faqs' => [
            ['What is the best limo software for startups?', 'For a new or small operator the best choice keeps fixed costs low and avoids per-ride fees. LimoSchedule Starter ({starter_full}) gives you a branded booking website and admin dashboard with no monthly fee, and you can upgrade to Professional for customer and driver panels when you add drivers.'],
            ['How much does limo software cost?', 'Subscription platforms typically charge a monthly fee that often rises per vehicle or user. One-time licences such as LimoSchedule start at {starter} once, with optional support of $149 a year after the first year.'],
            ['Is there free limo software?', 'Some tools offer free tiers with limits, or are free but take a commission on each booking. Free tiers rarely include your own branded website and driver app, so compare the three-year cost rather than the first month.'],
            ['Which limo software is best for airport transfers?', 'Look for live flight tracking, flat airport fares and meet-and-greet notes on the driver’s trip card. LimoSchedule Professional includes live flight tracking for customers and drivers.'],
            ['Can limo software work for both the USA and the UK?', 'Yes. LimoSchedule supports multi-currency pricing (USD, GBP and more), 30+ languages, and Google Maps address search worldwide.'],
        ],
        'related' => ['limo-anywhere-alternative', 'pricing', 'limo-software-usa', 'limo-software-uk'],
    ],

    // ─────────────────────────────────────────────────────────────────────────────
    'limo-anywhere-alternative' => [
        'title'    => 'Limo Anywhere Alternative — One-Time Price, No Monthly Fee | LimoSchedule',
        'meta'     => 'Looking for a Limo Anywhere alternative? LimoSchedule gives limo and black car operators a branded booking website, dispatch and driver app for one payment — no monthly subscription, $0 per ride.',
        'eyebrow'  => 'Limo Anywhere alternative',
        'h1'       => 'A Limo Anywhere alternative you pay for once',
        'answer'   => 'LimoSchedule is a Limo Anywhere alternative for operators who would rather own their booking platform than rent it. Instead of a monthly subscription you pay once ({starter_full}) for a white-label booking website, admin dashboard and dispatch, with customer and driver panels and live flight tracking in the Professional package, and $0 per ride.',
        'facts'    => [
            ['Pricing', 'One-time from {starter}; Professional {pro}; no monthly fee'],
            ['Per-ride fees', '$0'],
            ['Branding', 'Your logo, colours and domain'],
            ['Setup', 'Done for you, live in about 30 minutes'],
        ],
        'sections' => [
            [
                'h2' => 'Why operators look for a Limo Anywhere alternative',
                'p'  => [
                    'Limo Anywhere is a long-established reservation and dispatch system for limo and livery companies, sold as a monthly subscription. It suits many large operators. Smaller and growing fleets often look elsewhere for three reasons: the ongoing monthly cost, the learning curve of a large system, and wanting a modern booking website under their own brand.',
                    'Check Limo Anywhere’s own website for its current plans and features; this page explains how LimoSchedule is different so you can compare fairly.',
                ],
                'bullets' => [],
            ],
            [
                'h2' => 'What you get with LimoSchedule',
                'p'  => [],
                'bullets' => [
                    'Branded booking website with live fare quotes and online payment (Stripe, PayPal)',
                    'Admin dashboard with dispatch, pricing rules, vehicles and drivers',
                    'Customer panel: upcoming trips, driver and ETA, invoices (Professional)',
                    'Driver panel: assigned rides, route, call passenger, earnings (Professional)',
                    'Live flight tracking for airport pickups (Professional)',
                    '30+ languages, right-to-left support and multi-currency pricing (Professional)',
                    'Optional AI phone agent that answers calls and books rides 24/7',
                ],
            ],
            [
                'h2' => 'Switching without losing bookings',
                'p'  => [
                    'Most operators run both systems side by side for a week: new online bookings go into LimoSchedule while existing trips finish in the old system. We set up your vehicles, prices and service areas with you, so your team only has to learn the dispatch board.',
                ],
                'bullets' => [],
            ],
        ],
        'table' => [
            'caption' => 'Subscription dispatch software vs LimoSchedule',
            'head'    => ['', 'Typical subscription platform', 'LimoSchedule'],
            'rows'    => [
                ['How you pay', 'Every month', 'Once'],
                ['Cost in year 3', 'Same monthly fee, often more vehicles', 'Optional $149 support'],
                ['Fee per ride', 'Depends on plan', '$0'],
                ['Booking website', 'Widget or add-on on many plans', 'Full branded website included'],
                ['Setup', 'Self-serve or paid onboarding', 'Done for you'],
            ],
        ],
        'faqs' => [
            ['Is LimoSchedule cheaper than Limo Anywhere?', 'LimoSchedule is a one-time purchase ({starter_full}, Professional {pro}), so over two to three years it usually costs less than a monthly subscription. Compare your own three-year total using the plans on each vendor’s website.'],
            ['Can LimoSchedule import my customers from another system?', 'Yes. Send us a spreadsheet export of your customers and vehicles and we help you load them during setup.'],
            ['Does LimoSchedule work for black car and chauffeur companies, not just limos?', 'Yes. It is used for limo, black car, chauffeur, airport transfer, party bus and taxi businesses.'],
            ['Do I need technical skills?', 'No. We install and configure the platform on your domain; you manage bookings from the admin dashboard.'],
        ],
        'related' => ['best-limo-software', 'pricing', 'platform', 'ai-agent'],
    ],

    // ─────────────────────────────────────────────────────────────────────────────
    'limo-software-usa' => [
        'title'    => 'Limo Booking & Dispatch Software for US Limo Companies | LimoSchedule',
        'meta'     => 'Limo and black car booking software for US operators: branded website, dispatch, driver app, flight tracking and Stripe payments in USD. One-time price, no monthly fee, $0 per ride.',
        'eyebrow'  => 'United States',
        'h1'       => 'Limo booking & dispatch software for US limo and black car companies',
        'answer'   => 'LimoSchedule gives US limo, black car and chauffeur companies a branded booking website, dispatch board and driver app for a one-time price ({starter_full}) with no monthly fee and $0 per ride. Riders book and pay online in USD, airport pickups follow live flight data, and every trip is stored for your records.',
        'facts'    => [
            ['Currency & payments', 'USD, Stripe and PayPal'],
            ['Airports', 'Live flight tracking for JFK, LAX, ORD, MIA and every other airport (Professional)'],
            ['Pricing', 'One-time from {starter}, no subscription'],
            ['Growth services', 'Google Ads and Local SEO for US limo companies'],
        ],
        'sections' => [
            [
                'h2' => 'Built for how US limo companies win rides',
                'p'  => [
                    'In the US most premium rides come from airport runs, corporate accounts, weddings, proms and nights out. Riders compare a few companies on Google and book the one that quotes instantly. A branded booking website that shows the fare and takes a card payment on the spot wins that ride while competitors are still returning calls.',
                    'LimoSchedule prices trips by distance, by the hour or with flat airport fares, adds gratuity and extras, and sends the booking straight to your dispatch board.',
                ],
                'bullets' => [],
            ],
            [
                'h2' => 'Features US operators use most',
                'p'  => [],
                'bullets' => [
                    'Flat-rate airport pricing and live flight tracking for delayed arrivals',
                    'Hourly bookings for weddings, proms and events with minimum hours',
                    'Corporate customer accounts and PDF invoices',
                    'Driver panel with trip details, passenger call button and earnings',
                    'Complete trip history you can export for accounting and insurance',
                    'AI phone agent that answers calls and books rides after hours',
                ],
            ],
            [
                'h2' => 'Get found by US riders, not just booked',
                'p'  => [
                    'Software takes the booking; marketing brings the rider. We also run Google Ads and Local SEO for limo companies in US cities, so your Google Business Profile, Maps ranking and ads all point to your own booking website.',
                ],
                'bullets' => [],
            ],
        ],
        'table' => null,
        'faqs' => [
            ['Does LimoSchedule work in every US state?', 'Yes. Pricing, service areas and addresses work anywhere in the US using Google Maps, and you can set different rates for different zones or airports.'],
            ['Can riders pay by card in USD?', 'Yes. Stripe and PayPal are built in and payments go directly to your own account.'],
            ['Is there a monthly fee for US companies?', 'No. LimoSchedule is a one-time purchase ({starter_full}). Optional support after the first year is $149 a year.'],
            ['Can you help us rank on Google in our city?', 'Yes. Our Local SEO and Google Ads services are built for limo and black car companies and connect directly to your booking website.'],
        ],
        'related' => ['limo-software-canada', 'google-ads-management', 'local-seo-services', 'airport-transfers'],
    ],

    // ─────────────────────────────────────────────────────────────────────────────
    'limo-software-uk' => [
        'title'    => 'Chauffeur & Private Hire Booking Software UK — No Monthly Fee | LimoSchedule',
        'meta'     => 'Chauffeur, executive car and private hire booking software for UK operators: branded website, dispatch, driver app, flight tracking and GBP payments. One-time price, no monthly fee.',
        'eyebrow'  => 'United Kingdom',
        'h1'       => 'Chauffeur & private hire booking software for UK operators',
        'answer'   => 'LimoSchedule gives UK chauffeur, executive car and private hire operators a branded booking website, dispatch board and driver app for a one-time price ({starter_full}) with no monthly fee and $0 per ride. Customers book and pay online in GBP, airport pickups follow live flight data, and every booking is recorded with its date, time, pickup and destination.',
        'facts'    => [
            ['Currency & payments', 'GBP, Stripe and PayPal'],
            ['Airports', 'Live flight tracking for Heathrow, Gatwick, Manchester and more (Professional)'],
            ['Booking records', 'Every booking stored with date, time, route, customer and driver'],
            ['Pricing', 'One-time from {starter}, no subscription'],
        ],
        'sections' => [
            [
                'h2' => 'Made for UK chauffeur and executive travel',
                'p'  => [
                    'UK chauffeur firms live on airport transfers, corporate accounts, weddings and events. Clients expect a fixed price before they book, a named driver and a confirmation they can forward to their PA. LimoSchedule quotes fixed fares instantly, takes payment in GBP and sends confirmations automatically.',
                    'Private hire operators in the UK are licensed by their local council, or by TfL in London, and are expected to keep records of the bookings they accept. LimoSchedule keeps a searchable record of every booking, with customer, pickup, destination, time and assigned driver, which you can export whenever you need it. Check the exact record-keeping conditions of your own licensing authority.',
                ],
                'bullets' => [],
            ],
            [
                'h2' => 'Features UK operators use most',
                'p'  => [],
                'bullets' => [
                    'Fixed airport fares and meet-and-greet notes for Heathrow, Gatwick, Stansted and regional airports',
                    'Live flight tracking so drivers adjust for delays automatically',
                    'Corporate accounts, PDF invoices and booking history per client',
                    'Driver panel with job details, passenger call button and earnings',
                    'Multi-currency and 30+ languages for international visitors',
                    'Your own brand and .co.uk or .com domain',
                ],
            ],
            [
                'h2' => 'Keep the client, not the app',
                'p'  => [
                    'Ride-hailing apps own the customer relationship and take a cut of every job. With your own booking website and customer panel, repeat clients book you directly, and you keep 100% of the fare.',
                ],
                'bullets' => [],
            ],
        ],
        'table' => null,
        'faqs' => [
            ['Does LimoSchedule support GBP pricing?', 'Yes. You can price in GBP, and Professional adds multi-currency pricing for international clients.'],
            ['Can I keep booking records for my private hire licence?', 'Every booking is stored with the customer, pickup, destination, date, time and assigned driver, and can be exported. Your licensing authority sets the exact requirements, so check its conditions.'],
            ['Is there a monthly subscription?', 'No. LimoSchedule is a one-time purchase ({starter_full}) with optional support of $149 a year after year one.'],
            ['Does it work for executive and wedding car hire, not only airport runs?', 'Yes. You can offer point-to-point, hourly and as-directed bookings, with vehicle classes from saloons to executive MPVs and classic wedding cars.'],
        ],
        'related' => ['chauffeur-services', 'airport-transfers', 'limo-software-australia', 'best-limo-software'],
    ],

    // ─────────────────────────────────────────────────────────────────────────────
    'limo-software-canada' => [
        'title'    => 'Limo & Airport Transfer Booking Software for Canada | LimoSchedule',
        'meta'     => 'Limo, black car and airport transfer booking software for Canadian operators: branded website, dispatch, driver app, flight tracking and CAD pricing. One-time price, no monthly fee.',
        'eyebrow'  => 'Canada',
        'h1'       => 'Limo & airport transfer booking software for Canadian operators',
        'answer'   => 'LimoSchedule gives Canadian limo, black car and airport transfer companies a branded booking website, dispatch board and driver app for a one-time price ({starter_full}), with no monthly fee and $0 per ride. Customers book and pay online in CAD, and airport pickups follow live flight data.',
        'facts'    => [
            ['Currency & payments', 'CAD (multi-currency in Professional), Stripe and PayPal'],
            ['Airports', 'Live flight tracking for Toronto Pearson, Vancouver, Montréal and more (Professional)'],
            ['Languages', 'English and French, plus 30+ more (Professional)'],
            ['Pricing', 'One-time from {starter}, no subscription'],
        ],
        'sections' => [
            [
                'h2' => 'Built for Canadian airport and winter operations',
                'p'  => [
                    'Airport transfers drive much of Canada’s limo market, and winter weather makes flight delays routine. LimoSchedule tracks the flight, updates the pickup and keeps the driver informed, so you are not paying for idle waiting time or missing delayed arrivals.',
                    'A bilingual booking website matters in Québec and for international visitors. With Professional you can offer English, French and 30+ other languages on the same site.',
                ],
                'bullets' => [
                    'Flat airport fares and zone pricing',
                    'Hourly bookings for weddings, proms and ski trips',
                    'Corporate accounts and PDF invoices',
                    'Driver panel with trip details and passenger call button',
                ],
            ],
        ],
        'table' => null,
        'faqs' => [
            ['Can I charge customers in Canadian dollars?', 'Yes. Set your prices in CAD; Professional adds multi-currency pricing for US and international visitors.'],
            ['Is a French-language booking site possible?', 'Yes. Professional supports 30+ languages, including French, on the same booking website.'],
            ['Is there a monthly fee?', 'No. LimoSchedule is a one-time purchase ({starter_full}).'],
        ],
        'related' => ['limo-software-usa', 'airport-transfers', 'pricing', 'best-limo-software'],
    ],

    // ─────────────────────────────────────────────────────────────────────────────
    'limo-software-australia' => [
        'title'    => 'Chauffeur & Hire Car Booking Software for Australia | LimoSchedule',
        'meta'     => 'Chauffeur, hire car and airport transfer booking software for Australian operators: branded website, dispatch, driver app, flight tracking and AUD pricing. One-time price, no monthly fee.',
        'eyebrow'  => 'Australia',
        'h1'       => 'Chauffeur & hire car booking software for Australian operators',
        'answer'   => 'LimoSchedule gives Australian chauffeur, hire car and airport transfer businesses a branded booking website, dispatch board and driver app for a one-time price ({starter_full}), with no monthly fee and $0 per ride. Customers book and pay online in AUD, and airport pickups follow live flight data.',
        'facts'    => [
            ['Currency & payments', 'AUD, Stripe and PayPal'],
            ['Airports', 'Live flight tracking for Sydney, Melbourne, Brisbane, Perth and more (Professional)'],
            ['Booking records', 'Every trip stored with customer, route, time and driver'],
            ['Pricing', 'One-time from {starter}, no subscription'],
        ],
        'sections' => [
            [
                'h2' => 'Built for Australian chauffeur and transfer work',
                'p'  => [
                    'Australian chauffeur businesses rely on airport transfers, corporate travel, winery and tour days, and weddings. LimoSchedule handles point-to-point, hourly and multi-stop bookings, prices them instantly in AUD and sends them straight to your dispatch board.',
                    'Hire car and point-to-point operators are regulated state by state. LimoSchedule keeps a complete, exportable record of every booking and driver assignment to help you meet your state regulator’s record-keeping conditions; check the rules that apply in your state.',
                ],
                'bullets' => [
                    'Flat airport fares and meet-and-greet notes',
                    'Hourly and multi-stop bookings for tours and weddings',
                    'Corporate accounts and PDF invoices',
                    'Driver panel with trip details, passenger call button and earnings',
                ],
            ],
        ],
        'table' => null,
        'faqs' => [
            ['Can I price trips in Australian dollars?', 'Yes. Set your fares in AUD; Professional adds multi-currency pricing for international visitors.'],
            ['Does it handle multi-stop winery or tour bookings?', 'Yes. Customers can add stops, and you can sell hourly or as-directed bookings with minimum hours.'],
            ['Is there a monthly fee?', 'No. LimoSchedule is a one-time purchase ({starter_full}).'],
        ],
        'related' => ['limo-software-uk', 'tour-travel-transportation', 'chauffeur-services', 'best-limo-software'],
    ],
];
