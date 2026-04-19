<?php

return [
    /*
     * Routes that should have CORS headers applied.
     */
    'paths' => ['api/*'],

    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],

    'allowed_origins' => array_values(array_filter([
        env('FRONTEND_URL', 'http://localhost:3000'),
        env('LARAVEL_VITE_URL', 'http://localhost:5173'),
        'https://vcet.edu.in',
        'http://vcet.edu.in',
        'https://www.vcet.edu.in',
        'http://www.vcet.edu.in',
        'https://vcet-edu-in.vercel.app',
        'https://old.vcet.edu.in'
    ])),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 86400,

    'supports_credentials' => true,
];
