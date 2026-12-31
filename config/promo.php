<?php

/*
 | Limited-time offer shown in the site header, pricing cards and conversion CTAs.
 | It switches itself off after `ends_at`; set PROMO_ENABLED=false in .env to stop it early.
 */
return [
    'enabled'  => env('PROMO_ENABLED', true),
    'percent'  => 50,
    'name'     => 'New Year Offer',
    'ends_at'  => env('PROMO_ENDS_AT', '2027-01-31 23:59:59'),
    'timezone' => 'Asia/Karachi',

    // Regular one-time price => offer price
    'prices' => [
        999  => 499,
        1999 => 999,
        2297 => 1149,
    ],

    'whatsapp' => '923460820722',
    'notify_email' => 'support@limoschedule.com',
];
