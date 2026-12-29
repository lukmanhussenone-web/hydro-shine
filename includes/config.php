<?php

// ==========================================
// HYDRO SHINE - CONFIGURATION
// ==========================================

// Set timezone
date_default_timezone_set('Asia/Dhaka');

// Website information
define('SITE_NAME', 'HYDRO SHINE');
define('SITE_TAGLINE', 'Premium Car Wash & Detailing');
define('SITE_URL', 'http://localhost/hydro-shine');

// Business details (replace with the client's real ones)
define('BUSINESS_PHONE', '+880 1000-000000');
define('BUSINESS_EMAIL', 'hello@hydroshine.com');
define('BUSINESS_ADDRESS', 'Your Business Address, Bangladesh');
define('CURRENCY', '$');

// Opening hours by weekday (1 = Monday ... 7 = Sunday)
$openingHours = [
    1 => ['08:00', '20:00'], 2 => ['08:00', '20:00'], 3 => ['08:00', '20:00'],
    4 => ['08:00', '20:00'], 5 => ['08:00', '20:00'],
    6 => ['09:00', '19:00'], 7 => ['09:00', '17:00']
];

// On the live server, define DB_* in includes/config.local.php
if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}

// Database configuration
defined('DB_HOST') || define('DB_HOST', 'localhost');
defined('DB_NAME') || define('DB_NAME', 'hydroshine_db');
defined('DB_USER') || define('DB_USER', 'root');
defined('DB_PASS') || define('DB_PASS', '');

// Database connection
function getDBConnection()
{
    static $pdo = null;

    if ($pdo === null) {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
    }

    return $pdo;
}

// ==========================================
// WASH PACKAGES
// ==========================================

$packages = [
    [
        'id' => 1,
        'name' => 'Express Exterior',
        'price' => 15,
        'duration' => '30–40 min',
        'description' => 'A quick exterior refresh for your vehicle.',
        'features' => [
            'Exterior hand wash',
            'Wheel cleaning',
            'Window cleaning',
            'Hand drying'
        ]
    ],

    [
        'id' => 2,
        'name' => 'Deluxe Wash',
        'price' => 28,
        'duration' => '45–60 min',
        'description' => 'A complete exterior cleaning experience.',
        'features' => [
            'Everything in Express',
            'Tire shine',
            'Interior vacuum',
            'Dashboard cleaning'
        ]
    ],

    [
        'id' => 3,
        'name' => 'Full Interior',
        'price' => 45,
        'duration' => '60–90 min',
        'description' => 'Deep cleaning for a fresh interior.',
        'features' => [
            'Interior vacuum',
            'Seat cleaning',
            'Dashboard detailing',
            'Carpet cleaning'
        ]
    ],

    [
        'id' => 4,
        'name' => 'Wax & Ceramic',
        'price' => 85,
        'duration' => '2–3 hours',
        'description' => 'Premium protection and shine for your vehicle.',
        'features' => [
            'Exterior wash',
            'Paint decontamination',
            'Premium wax treatment',
            'Protective finish'
        ]
    ]
];

// ==========================================
// HELPER FUNCTIONS
// ==========================================

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect($url)
{
    header("Location: " . $url);
    exit;
}