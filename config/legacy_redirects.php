<?php

return [
    'enabled' => env('LEGACY_REDIRECTS_ENABLED', true),

    'path_map' => [
        '/index.php' => '/',
        '/index2.php' => '/',
        '/propiedades_sitemap.xml' => '/sitemap.xml',
    ],

    'qs_exact_map' => [
        'rentals' => '/rentals',
        'propiedades_sitemap.xml' => '/sitemap.xml',
    ],

    'qs_prefix_map' => [
        'rentals/' => '/rentals/',
    ],
];
