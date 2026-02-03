<?php
/**
 * Public directory proxy
 * Forwards all requests to public directory while keeping clean URLs
 */

// Get the requested path (without query string)
$requestUri = $_SERVER['REQUEST_URI'];
$urlPath = parse_url($requestUri, PHP_URL_PATH);

// Check if request is for a static file in public directory
$publicPath = __DIR__ . '/public' . $urlPath;

if (file_exists($publicPath) && is_file($publicPath)) {
    // Serve static file with appropriate headers
    $mimeTypes = [
        'css' => 'text/css',
        'js' => 'application/javascript',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'webp' => 'image/webp',
        'ico' => 'image/x-icon',
    ];
    
    $extension = strtolower(pathinfo($publicPath, PATHINFO_EXTENSION));
    $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';
    
    header('Content-Type: ' . $mimeType);
    readfile($publicPath);
    exit;
}

// Otherwise, forward to public/index.php
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/public/index.php';
$_SERVER['SCRIPT_NAME'] = '/index.php';
chdir(__DIR__ . '/public');

require __DIR__ . '/public/index.php';
