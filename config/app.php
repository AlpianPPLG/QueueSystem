<?php
// config/app.php - Application Configuration

return [
    'name' => env('APP_NAME', 'Q-Lite Pro'),
    'env' => env('APP_ENV', 'production'),
    'debug' => env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost/Q-Lite'),
    
    'timezone' => 'Asia/Jakarta',
    
    'session' => [
        'lifetime' => 120, // minutes
        'cookie_name' => 'qlite_session',
    ],
    
    'security' => [
        'csrf_enabled' => true,
        'password_min_length' => 6,
    ],
    
    'queue' => [
        'auto_cancel_virtual_minutes' => 15,
        'long_poll_timeout' => 30,
    ],
    
    'pagination' => [
        'per_page' => 20,
    ],
];
?>
