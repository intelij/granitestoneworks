<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Business Details
    |--------------------------------------------------------------------------
    |
    | Public-facing business information. All values are environment driven so
    | that no fabricated details are baked into the codebase. Populate the
    | corresponding env vars before launch.
    |
    */

    'name' => env('SITE_NAME', 'Granitestoneworks'),

    'tagline' => 'Premium stone fabrication and memorial craftsmanship in Zimbabwe.',

    'description' => 'Granitestoneworks crafts premium granite kitchen tops, countertops and memorial stonework in Zimbabwe, serving clients at home and abroad.',

    'whatsapp' => env('SITE_WHATSAPP_NUMBER'),

    'phone' => env('SITE_PHONE'),

    'email' => env('SITE_EMAIL'),

    'address' => [
        'street' => env('SITE_ADDRESS_STREET'),
        'city' => env('SITE_ADDRESS_CITY'),
        'country' => 'Zimbabwe',
    ],

    'hours' => env('SITE_BUSINESS_HOURS'),

    'google_business_url' => env('SITE_GOOGLE_BUSINESS_URL'),

    'social' => [
        'facebook' => env('SITE_FACEBOOK_URL'),
        'instagram' => env('SITE_INSTAGRAM_URL'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Lead Handling
    |--------------------------------------------------------------------------
    */

    'quote_notify_email' => env('QUOTE_NOTIFY_EMAIL'),

    /*
    |--------------------------------------------------------------------------
    | Analytics
    |--------------------------------------------------------------------------
    |
    | Analytics providers are only loaded when the matching ID is configured.
    |
    */

    'analytics' => [
        'ga_measurement_id' => env('GA_MEASUREMENT_ID'),
        'meta_pixel_id' => env('META_PIXEL_ID'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Locations Served
    |--------------------------------------------------------------------------
    */

    'service_areas' => [
        'Harare',
        'Bulawayo',
        'Mutare',
        'Gweru',
        'Masvingo',
        'Chitungwiza',
        'Marondera',
        'Kwekwe',
        'Kadoma',
    ],

];
