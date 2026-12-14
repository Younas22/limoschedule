<?php

/**
 * Extra, industry-specific content for the 12 Solutions pages.
 * Merged into app/Support/solutions.php rows by PublicController::solutionPage().
 *
 * Kept separate so the original short fields stay untouched. Every item here
 * describes features LimoSchedule actually ships (booking website, customer /
 * driver / admin panels, fare calculator, Stripe & PayPal, Google Maps,
 * push notifications, multi-language & multi-currency, AI voice agent).
 *
 * Keys:
 *  intro      — 2–3 sentence opener specific to the industry
 *  pains      — 3 problems this kind of business typically has
 *  workflow   — 3 steps of how a booking flows for this business
 *  features   — 4 [title, description] pairs tailored to the industry
 *  scenario   — one short example of a day in the business
 *  extra_faqs — additional Q&As (rendered and added to FAQPage schema)
 *  related    — 3 related solution slugs
 */

return [

    'limo-services' => [
        'intro' => 'Most limo companies still take reservations by phone, text and email, then copy them into a calendar or spreadsheet. LimoSchedule gives your limo service its own branded booking website and an admin dashboard, so clients book and pay online and every reservation lands in one place.',
        'pains' => [
            'Missed calls after hours turn into lost bookings.',
            'Quotes are worked out by hand, so prices are inconsistent.',
            'Reservations live in notebooks, chats and spreadsheets.',
        ],
        'workflow' => [
            ['Client books online', 'They choose pickup, drop-off, date and vehicle and see the fare before confirming.'],
            ['You assign a chauffeur', 'The booking appears in the admin dashboard, where you assign a driver and vehicle.'],
            ['Driver completes the ride', 'The driver sees the trip in the Driver Panel and updates its status as it happens.'],
        ],
        'features' => [
            ['Live fare quotes', 'The fare calculator prices each trip from your own base fare, distance and surcharge rules.'],
            ['Vehicle choice', 'Show your sedans, SUVs and stretch limousines so clients pick the right vehicle.'],
            ['Online payments', 'Collect payment by card through Stripe or through PayPal when the client books.'],
            ['Your brand, your domain', 'Your logo and colors on your own domain — no LimoSchedule branding for clients to see.'],
        ],
        'scenario' => 'A wedding planner books a stretch limousine at 11 PM on a Sunday. She sees the price, pays online and gets her confirmation straight away. On Monday morning the booking is already in your dashboard, ready for you to assign a chauffeur.',
        'extra_faqs' => [
            ['q' => 'Can clients see the price of a limo ride before they book?', 'a' => 'Yes. The booking website shows a live fare quote calculated from your own pricing rules before the client confirms.'],
            ['q' => 'Can I offer hourly limo bookings as well as point-to-point rides?', 'a' => 'Yes. The booking website supports one-way, round-trip and hourly bookings.'],
        ],
        'related' => ['black-car-services', 'wedding-transportation', 'party-bus-services'],
    ],

    'black-car-services' => [
        'intro' => 'Black car clients expect the booking to feel as polished as the ride. LimoSchedule gives your black car service a branded booking website and a customer panel where clients book, pay, track their driver and download invoices on their own.',
        'pains' => [
            'Premium clients don’t want to call or text to book a ride.',
            'Repeat clients ask your office for receipts and trip history.',
            'A generic booking tool makes your service look like everyone else’s.',
        ],
        'workflow' => [
            ['Client books in seconds', 'Returning clients sign in to the customer panel and book their next ride.'],
            ['Dispatch from the dashboard', 'Your team assigns the right driver and vehicle from the admin dashboard.'],
            ['Client follows the trip', 'Clients can track their driver and later find the invoice in their account.'],
        ],
        'features' => [
            ['Customer accounts', 'Clients see upcoming rides, past trips, payments and invoices in one place.'],
            ['Driver tracking', 'Clients can follow their driver, so fewer “where is my car?” calls reach your office.'],
            ['PDF invoices', 'Invoices are available to clients from their account, ready for expense reports.'],
            ['Premium look', 'A fully white-label website that matches the standard of your fleet.'],
        ],
        'scenario' => 'A regular client books an executive sedan to the airport from his phone, pays with his saved card and downloads the invoice for his expense report after the ride — without ever calling your office.',
        'extra_faqs' => [
            ['q' => 'Can black car clients download invoices themselves?', 'a' => 'Yes. Invoices are available in the Customer Panel, so clients can download them for expense reports without contacting your office.'],
            ['q' => 'Does LimoSchedule show my brand or its own?', 'a' => 'Your brand. The platform is fully white-label: your logo, colors and domain, with no LimoSchedule branding shown to clients.'],
        ],
        'related' => ['executive-transportation', 'corporate-travel', 'chauffeur-services'],
    ],

    'taxi-companies' => [
        'intro' => 'Taxi companies handle many short trips a day, so every manual step costs time. LimoSchedule lets riders book online with an instant fare, puts every booking in one admin dashboard and sends assigned trips straight to the driver panel.',
        'pains' => [
            'Dispatchers spend the day on the phone taking bookings.',
            'Drivers get trip details by call or message, and mistakes happen.',
            'It’s hard to see which drivers are free and which are on a trip.',
        ],
        'workflow' => [
            ['Rider books and gets a fare', 'The booking website calculates the fare from distance and your rates.'],
            ['Dispatcher assigns a driver', 'Bookings appear in the admin dashboard with driver status beside them.'],
            ['Driver updates the trip', 'Drivers see pickup and drop-off in the Driver Panel and update the status.'],
        ],
        'features' => [
            ['Instant fares', 'Distance-based pricing with your base fare and surcharges, calculated automatically.'],
            ['Driver panel', 'Each driver sees only their assigned trips, pickup details and earnings.'],
            ['Booking statuses', 'Track every ride from confirmed to assigned, on the way and completed.'],
            ['Google Maps', 'Addresses and routes are powered by Google Maps for accurate pickups.'],
        ],
        'scenario' => 'On a busy Friday night, twenty riders book through your website in an hour. Each booking shows up in the dashboard with its fare already calculated, and your dispatcher assigns drivers in a few clicks instead of answering twenty calls.',
        'extra_faqs' => [
            ['q' => 'Does LimoSchedule work for a taxi company with many short trips?', 'a' => 'Yes. Fares are calculated automatically, bookings arrive in one dashboard and drivers receive assigned trips in the Driver Panel, which cuts down phone dispatching.'],
            ['q' => 'Is there a per-ride or per-driver fee?', 'a' => 'No. LimoSchedule is a one-time $1,999 license with no per-ride, per-driver or monthly fees.'],
        ],
        'related' => ['airport-transfers', 'event-transportation', 'limo-services'],
    ],

    'chauffeur-services' => [
        'intro' => 'A chauffeur service runs on coordination between clients, chauffeurs and the office. LimoSchedule connects all three: clients book in their own panel, chauffeurs get trips in theirs, and you see everything in one admin dashboard.',
        'pains' => [
            'Trip details get lost between WhatsApp, email and phone calls.',
            'Chauffeurs aren’t always sure which job is next.',
            'Clients call to check on bookings you’ve already confirmed.',
        ],
        'workflow' => [
            ['Client requests a chauffeur', 'Online, with pickup time, passengers and vehicle type.'],
            ['Office confirms and assigns', 'Assign a chauffeur and vehicle from the admin dashboard.'],
            ['Everyone stays updated', 'Push notifications and status updates keep client and office informed.'],
        ],
        'features' => [
            ['Three connected panels', 'Customer, driver and admin panels all share the same live bookings.'],
            ['Status updates', 'Chauffeurs mark each trip as it progresses, so the office always knows where things stand.'],
            ['Push notifications', 'Browser push notifications alert your team when new bookings arrive.'],
            ['Multi-language', 'Serve international clients in the language they prefer.'],
        ],
        'scenario' => 'A visiting executive books a chauffeur for a full day of meetings. The office assigns a chauffeur, who sees the schedule in the Driver Panel, and the client checks pickup times in her own account instead of calling.',
        'extra_faqs' => [
            ['q' => 'Can chauffeurs see their schedule on their phone?', 'a' => 'Yes. The Driver Panel is mobile responsive, so chauffeurs can see assigned trips and update their status from their phone.'],
            ['q' => 'Can I serve international clients in their own language?', 'a' => 'Yes. LimoSchedule supports multiple languages and currencies.'],
        ],
        'related' => ['executive-transportation', 'black-car-services', 'hotel-resort-transfers'],
    ],

    'airport-transfers' => [
        'intro' => 'Airport transfers are all about timing. LimoSchedule lets travelers book airport pickups and drop-offs online with a fixed fare, and gives your drivers every detail they need in the Driver Panel before they leave.',
        'pains' => [
            'Travelers want a confirmed price before they land.',
            'Late bookings come in while your office is closed.',
            'Pickup details sent by message are easy to miss.',
        ],
        'workflow' => [
            ['Traveler books the transfer', 'Airport, address, date, time, passengers and vehicle — with the fare shown up front.'],
            ['You assign a driver', 'The transfer lands in the admin dashboard, ready to assign.'],
            ['Driver meets the traveler', 'Pickup details are in the Driver Panel, and the trip status is updated live.'],
        ],
        'features' => [
            ['Airport transfer bookings', 'A booking flow built for airport pickups and drop-offs.'],
            ['Fixed, upfront fares', 'Prices are calculated before booking, so travelers know the cost in advance.'],
            ['24/7 online booking', 'Accept transfers at any hour, even when your office is closed.'],
            ['Multi-currency', 'Show prices in the currency international travelers use.'],
        ],
        'scenario' => 'A family books a van from the airport to their hotel while waiting to board their flight. They see the fare in euros, pay online, and the transfer is assigned to a driver before they land.',
        'extra_faqs' => [
            ['q' => 'Can travelers book an airport transfer outside office hours?', 'a' => 'Yes. The booking website takes airport transfer bookings 24/7 and shows the fare before the traveler confirms.'],
            ['q' => 'Can I show prices in different currencies for international travelers?', 'a' => 'Yes. LimoSchedule supports multiple currencies, including USD, EUR, GBP and AED.'],
        ],
        'related' => ['hotel-resort-transfers', 'taxi-companies', 'corporate-travel'],
    ],

    'corporate-travel' => [
        'intro' => 'Corporate clients book often and need clear records for every trip. LimoSchedule gives your business travelers a professional, always-available booking website and a customer panel with their full trip history and invoices.',
        'pains' => [
            'Assistants book the same trips by email every week.',
            'Finance teams ask for invoices and trip records after the fact.',
            'International staff need prices and pages in their own language.',
        ],
        'workflow' => [
            ['Traveler or assistant books', 'Through your branded website or their customer account.'],
            ['Your team dispatches', 'Assign drivers and vehicles from the admin dashboard.'],
            ['Records are ready', 'Trip history and invoices are stored in the client’s account.'],
        ],
        'features' => [
            ['Trip history', 'Every ride a client has taken, listed in their customer panel.'],
            ['Invoices', 'Clients can download invoices for expense reporting.'],
            ['Multi-language & currency', 'Serve global teams in their language and currency.'],
            ['Reports', 'See bookings and revenue in the admin dashboard.'],
        ],
        'scenario' => 'An executive assistant books three airport runs and a full-day chauffeur for visiting directors in one sitting. At month end, the finance team downloads every invoice from the client account.',
        'extra_faqs' => [
            ['q' => 'Can corporate clients keep a record of all their trips?', 'a' => 'Yes. The Customer Panel stores each client’s trip history and invoices.'],
            ['q' => 'Can I manage corporate bookings alongside regular customers?', 'a' => 'Yes. All bookings, corporate or private, are managed in the same admin dashboard.'],
        ],
        'related' => ['executive-transportation', 'black-car-services', 'airport-transfers'],
    ],

    'wedding-transportation' => [
        'intro' => 'Wedding transportation has to be right the first time. LimoSchedule lets couples and planners book online with clear pricing, and keeps every wedding booking, vehicle and driver organized in one dashboard.',
        'pains' => [
            'Couples want to see prices and vehicles before they reach out.',
            'Wedding days involve several vehicles and pickup points.',
            'Details agreed months earlier are hard to keep track of.',
        ],
        'workflow' => [
            ['Couple or planner books', 'They choose the vehicle, date, pickup points and stops.'],
            ['You plan the day', 'Assign drivers and vehicles in the admin dashboard well ahead of time.'],
            ['Drivers know the plan', 'Each driver sees their assigned trip and timing in the Driver Panel.'],
        ],
        'features' => [
            ['Multiple stops', 'Bookings can include more than one stop — ceremony, photos, reception.'],
            ['Vehicle showcase', 'Show your limousines and luxury cars on your own website.'],
            ['Online deposits & payments', 'Take payment through Stripe or PayPal at booking.'],
            ['Organized calendar', 'Every booking is stored with its date, vehicle and driver.'],
        ],
        'scenario' => 'A planner books a stretch limo and two sedans for a June wedding back in January. All three bookings sit in your dashboard, and a week before the day you assign drivers, who see their trips in the Driver Panel.',
        'extra_faqs' => [
            ['q' => 'Can a wedding booking include several stops?', 'a' => 'Yes. The booking website supports multiple stops, such as the ceremony, a photo location and the reception.'],
            ['q' => 'Can couples pay online when they book?', 'a' => 'Yes. Payments can be taken through Stripe or PayPal at the time of booking.'],
        ],
        'related' => ['limo-services', 'event-transportation', 'party-bus-services'],
    ],

    'event-transportation' => [
        'intro' => 'Events mean many guests, several vehicles and tight timing. LimoSchedule helps you take event bookings online and keep every vehicle and driver coordinated from a single admin dashboard.',
        'pains' => [
            'Group bookings involve many vehicles at once.',
            'Drivers need to know exactly when and where to be.',
            'Pricing for different vehicle types is calculated by hand.',
        ],
        'workflow' => [
            ['Organizer books the rides', 'Vehicles, times and pickup points, with fares calculated automatically.'],
            ['You assign the fleet', 'Assign drivers and vehicles to each booking from the dashboard.'],
            ['Drivers run the schedule', 'Each driver follows their trips and updates status as they go.'],
        ],
        'features' => [
            ['Fleet management', 'Keep track of vehicles and which bookings they are assigned to.'],
            ['Driver assignment', 'Match drivers to trips quickly from the admin dashboard.'],
            ['Automatic pricing', 'Fares per vehicle type based on your own rules.'],
            ['Live statuses', 'See which trips are assigned, on the way and completed.'],
        ],
        'scenario' => 'A conference organizer books six vans to shuttle speakers between the hotel and the venue. Each booking is assigned to a driver, and your team watches the statuses change in the dashboard throughout the day.',
        'extra_faqs' => [
            ['q' => 'Can I manage several vehicles for one event?', 'a' => 'Yes. Each ride is a booking in the admin dashboard that you assign to a driver and vehicle, so you can coordinate a whole fleet for one event.'],
            ['q' => 'Do drivers get their event schedule digitally?', 'a' => 'Yes. Assigned trips appear in each driver’s Driver Panel.'],
        ],
        'related' => ['party-bus-services', 'wedding-transportation', 'tour-travel-transportation'],
    ],

    'hotel-resort-transfers' => [
        'intro' => 'Hotel and resort guests expect transfers to be easy to book and right on time. LimoSchedule gives your transfer service a branded booking website guests can use from any device, plus a dashboard to keep every transfer on schedule.',
        'pains' => [
            'Guests book through the front desk, phone or email.',
            'International guests need prices in their own currency.',
            'Arrival and departure transfers change at short notice.',
        ],
        'workflow' => [
            ['Guest books the transfer', 'From their phone, with pickup time, passengers and luggage needs.'],
            ['You confirm and assign', 'The transfer appears in the dashboard to assign a driver.'],
            ['Guest is picked up', 'The driver follows the trip in the Driver Panel.'],
        ],
        'features' => [
            ['Mobile booking', 'Guests can book easily from their phone.'],
            ['Multi-language & currency', 'Welcome international guests in their language and currency.'],
            ['Customer panel', 'Guests can check and manage their upcoming transfers.'],
            ['White-label', 'Your brand and domain — or the look of your hotel partner.'],
        ],
        'scenario' => 'A guest at a beach resort books a return transfer to the airport from her room the night before checkout. The booking is in your dashboard immediately and a driver is assigned for the morning.',
        'extra_faqs' => [
            ['q' => 'Can hotel guests book transfers from their phone?', 'a' => 'Yes. The booking website and Customer Panel are fully mobile responsive.'],
            ['q' => 'Can I show prices in the guest’s currency?', 'a' => 'Yes. LimoSchedule supports multiple currencies and languages.'],
        ],
        'related' => ['airport-transfers', 'tour-travel-transportation', 'chauffeur-services'],
    ],

    'tour-travel-transportation' => [
        'intro' => 'Tour operators juggle multi-stop itineraries and travelers from many countries. LimoSchedule lets travelers book tours and transfers online in their own language and currency, while you manage every trip in one dashboard.',
        'pains' => [
            'Itineraries have several stops and long durations.',
            'Travelers come from different countries and currencies.',
            'Group and private tours are tracked in separate tools.',
        ],
        'workflow' => [
            ['Traveler books the tour', 'Hourly or multi-stop booking, priced automatically.'],
            ['You assign guide-drivers', 'Assign the right driver and vehicle from the dashboard.'],
            ['Trips run to plan', 'Drivers see stops and timing in the Driver Panel.'],
        ],
        'features' => [
            ['Hourly & multi-stop', 'Book by the hour or with unlimited stops.'],
            ['Multi-currency', 'Prices shown in the traveler’s currency.'],
            ['Multi-language', 'Your booking site in the languages your travelers speak.'],
            ['One dashboard', 'Private tours, groups and transfers managed together.'],
        ],
        'scenario' => 'A couple from Spain books a six-hour city tour with four stops. They see the website and price in Spanish and euros, and the tour is assigned to a driver from your dashboard.',
        'extra_faqs' => [
            ['q' => 'Can travelers book tours by the hour?', 'a' => 'Yes. The booking website supports hourly bookings as well as one-way and round trips.'],
            ['q' => 'Can a tour booking include several stops?', 'a' => 'Yes. Bookings can include multiple stops.'],
        ],
        'related' => ['hotel-resort-transfers', 'event-transportation', 'airport-transfers'],
    ],

    'party-bus-services' => [
        'intro' => 'Party bus bookings are big, high-value and often last-minute. LimoSchedule lets groups see prices and book your party bus online, and keeps every booking, vehicle and payment organized in one admin dashboard.',
        'pains' => [
            'Groups want a price straight away, often late at night.',
            'Pricing depends on hours, vehicle and demand.',
            'Deposits and payments are chased by phone.',
        ],
        'workflow' => [
            ['Group books online', 'Choose the bus, date and hours and see the fare instantly.'],
            ['Payment taken at booking', 'Through Stripe or PayPal, so you’re not chasing deposits.'],
            ['You assign the driver', 'From the dashboard, with the booking details ready.'],
        ],
        'features' => [
            ['Fare calculator', 'Prices from your own rules, including hourly bookings.'],
            ['Dynamic pricing', 'Adjust pricing for busy nights from the admin panel.'],
            ['Online payments', 'Collect payment when the group books.'],
            ['Coupon codes', 'Run promotions for birthdays, proms and holidays.'],
        ],
        'scenario' => 'A group of friends books a party bus for a birthday at midnight on a Thursday. They see the price for four hours, apply a promo code, pay online and get confirmation immediately.',
        'extra_faqs' => [
            ['q' => 'Can groups pay for a party bus online?', 'a' => 'Yes. Payment can be taken through Stripe or PayPal at the time of booking.'],
            ['q' => 'Can I run discounts or promo codes?', 'a' => 'Yes. The booking website supports coupon codes.'],
        ],
        'related' => ['event-transportation', 'wedding-transportation', 'limo-services'],
    ],

    'executive-transportation' => [
        'intro' => 'Executive clients value discretion, punctuality and a seamless booking experience. LimoSchedule gives your executive transportation service a premium, fully branded platform with customer, driver and admin panels working together.',
        'pains' => [
            'Executives and their assistants expect fast, self-service booking.',
            'Schedules change often and need to reach drivers quickly.',
            'Clients expect your brand — not a third-party app.',
        ],
        'workflow' => [
            ['Assistant books the ride', 'From the client’s account, in a few clicks.'],
            ['Office assigns a chauffeur', 'Matched to the right vehicle in the dashboard.'],
            ['Chauffeur is updated', 'Changes appear in the Driver Panel right away.'],
        ],
        'features' => [
            ['Client accounts', 'Upcoming rides, history and invoices for every executive client.'],
            ['Chauffeur workspace', 'Assigned trips and status updates in the Driver Panel.'],
            ['Role-based admin', 'Give your team access to the admin dashboard with the right permissions.'],
            ['Fully white-label', 'Your brand on every screen, on your own domain.'],
        ],
        'scenario' => 'An executive’s assistant moves a pickup forward by an hour from the client account. The change shows up in the dashboard and the assigned chauffeur sees the new time in the Driver Panel.',
        'extra_faqs' => [
            ['q' => 'Can assistants book rides on behalf of executives?', 'a' => 'Yes. Rides can be booked through the client’s account on the branded website.'],
            ['q' => 'Can several staff members use the admin dashboard?', 'a' => 'Yes. The admin panel supports team members with role-based access.'],
        ],
        'related' => ['corporate-travel', 'black-car-services', 'chauffeur-services'],
    ],
];
