<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Public website languages
    |--------------------------------------------------------------------------
    |
    | French is the default language. Arabic is rendered right-to-left.
    |
    */

    'locales' => ['fr', 'ar'],

    'default_locale' => 'fr',

    'rtl_locales' => ['ar'],

    /*
    |--------------------------------------------------------------------------
    | Core catalogue categories
    |--------------------------------------------------------------------------
    |
    | The four categories requested by the pharmacy. They are created by the
    | CategorySeeder and cannot be deleted from the admin panel (they can be
    | renamed or hidden).
    |
    */

    'core_categories' => [
        'soins-de-la-peau',
        'bebe-enfants',
        'complements-alimentaires',
        'dispositifs-medicaux',
    ],

    /*
    |--------------------------------------------------------------------------
    | Uploads
    |--------------------------------------------------------------------------
    |
    | Uploaded images are validated (type + size), then re-encoded server-side
    | with GD: this strips metadata and any non-image payload, and resizes
    | large photos so pages stay fast on mobile networks.
    |
    */

    'uploads' => [
        'max_kilobytes' => 4096,
        'accepted_mime_types' => ['image/jpeg', 'image/png', 'image/webp'],
        'max_dimension' => 1400,
        'quality' => 82,
    ],

    'products_per_page' => 24,

];
