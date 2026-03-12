<?php

return [
    'use_cdn' => env('USE_CDN', true),
    'service_worker' => env('ENABLE_SERVICE_WORKER', true),
    'enable_preload' => env('ENABLE_ASSET_PRELOAD', true),
    'libraries' => [
        'tailwind' => [
            'cdn' => 'https://cdn.tailwindcss.com',
            'local' => 'assets/js/tailwindcss.js',
        ],
        'alpine' => [
            'cdn' => 'https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js',
            'local' => 'assets/js/alpine.min.js',
        ],
        'lucide' => [
            'cdn' => 'https://unpkg.com/lucide@0.542.0/dist/umd/lucide.min.js',
            'local' => 'assets/js/lucide.min.js',
        ],
        'leaflet' => [
            'css_cdn' => 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
            'js_cdn' => 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
            'css_local' => 'assets/css/leaflet.min.css',
            'js_local' => 'assets/js/leaflet.min.js',
            'css_sri' => 'sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=',
            'js_sri' => 'sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=',
        ],
        'chartjs' => [
            'cdn' => 'https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js',
            'local' => 'assets/js/chart.umd.min.js',
        ],
        'bootstrap' => [
            'css_cdn' => 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css',
            'js_cdn' => 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js',
            'css_local' => 'assets/css/bootstrap.min.css',
            'js_local' => 'assets/js/bootstrap.bundle.min.js',
            'css_sri' => 'sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN',
            'js_sri' => 'sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL',
        ],
        'fontawesome' => [
            'css_cdn' => 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
            'css_local' => 'assets/css/fontawesome.min.css',
        ],
    ],
];
