<?php
/**
 * Application Configuration
 * Уголок Мастера
 */

return [
    'name'        => 'Уголок Мастера',
    'url'         => getenv('APP_URL') ?: 'http://localhost',
    'debug'       => getenv('APP_DEBUG') ?: false,
    
    // Pagination
    'per_page'    => 12,
    
    // Upload settings
    'upload' => [
        'max_size'    => 5 * 1024 * 1024, // 5 MB
        'allowed'     => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
        'extensions'  => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
        'products'    => 'uploads/products/',
        'avatars'     => 'uploads/avatars/',
    ],
    
    // Session settings
    'session' => [
        'lifetime'    => 7200, // 2 hours
        'cookie_name' => 'ugolok_session',
    ],
    
    // Cache settings
    'cache' => [
        'enabled' => true,
        'ttl'     => 600, // 10 minutes
        'path'    => __DIR__ . '/../cache/',
    ],
];
