<?php

declare(strict_types=1);

return [
    'app' => [
        'name' => env('APP_NAME', 'FindVan'),
        'env' => env('APP_ENV', 'production'),
        'debug' => filter_var(env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOL),
        'url' => env('APP_URL', 'http://localhost:8080'),
        'key' => env('APP_KEY', 'change-me'),
        'session_name' => env('SESSION_NAME', 'findvan_session'),
        'cancel_window_hours' => (int) env('CANCEL_WINDOW_HOURS', '12'),
    ],
    'db' => [
        'host' => env('DB_HOST', 'db'),
        'port' => env('DB_PORT', '3306'),
        'database' => env('DB_DATABASE', 'findvan'),
        'username' => env('DB_USERNAME', 'findvan'),
        'password' => env('DB_PASSWORD', 'findvan123'),
    ],
    'whatsapp' => [
        'provider' => env('WHATSAPP_PROVIDER', 'mock'),
        'endpoint' => env('WHATSAPP_ENDPOINT', ''),
        'token' => env('WHATSAPP_TOKEN', ''),
    ],
];
