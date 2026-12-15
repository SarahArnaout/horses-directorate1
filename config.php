<?php
declare(strict_types=1);

// Single settings file: place beside public_html, in horses-private/config.php.
return [
    'db' => [
        'host' => 'localhost',
        'port' => 3306,
        'name' => 'u134026298_hor',
        'user' => 'u134026298_hor',
        'password' => 'Hor-1997',
    ],
    // Management application
    'base_url' => null,
    'secure_cookie' => true,
    // Public website (subdomain root)
    'APP_URL' => 'https://sy-horses.orca-apps.digital',
    'BASE_URL' => '',
    'APP_ENV' => 'production',
    'APP_DEBUG' => false,
    'TRUST_PROXY_HEADERS' => false,
    'PUBLIC_REGISTRATION_ENABLED' => false,
    'PUBLIC_REGISTRATION_ROLE_ID' => 0,
    'LOGIN_MAX_ATTEMPTS' => 5,
    'LOGIN_WINDOW_SECONDS' => 900,
    'SESSION_IDLE_TIMEOUT' => 1800,
    'SECURITY_STORAGE_PATH' => dirname(__DIR__) . '/storage/security',
    'PUBLIC_HORSE_TATTOO_MIN' => 1001,
    'PUBLIC_HORSE_TATTOO_MAX' => 1012,
];
