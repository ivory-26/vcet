<?php

return [
    /*
     * Routes that should have CORS headers applied.
     */
    'paths' => ['api/*'],

    'allowed_methods' => ['GET', 'POST', 'OPTIONS'],

    'allowed_origins' => [
        'http://localhost:3000',          // local React dev server
        'https://vcet-edu-in.vercel.app', // Vercel deployment
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['Content-Type', 'Accept'],

    'exposed_headers' => [],

    'max_age' => 86400,

    'supports_credentials' => false,
];
