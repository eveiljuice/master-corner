<?php
/**
 * Уголок Мастера - Front Controller
 * 
 * All requests are routed through this file.
 */

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Autoload
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = BASE_PATH . '/src/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Load helpers
require BASE_PATH . '/src/Helpers/functions.php';

// Start session
App\Core\Session::start();

// Create router
$router = new App\Core\Router();

// =====================================================
// ROUTES
// =====================================================

// Public pages
$router->get('/', 'HomeController@index');
$router->get('/about', 'HomeController@about');
$router->get('/contacts', 'HomeController@contacts');
$router->post('/contacts', 'HomeController@sendContact');
$router->get('/delivery', 'HomeController@delivery');
$router->get('/faq', 'HomeController@faq');

// Catalog
$router->get('/catalog', 'CatalogController@index');
$router->get('/product/{id}', 'CatalogController@show');

// Artisans
$router->get('/artisans', 'ArtisanController@index');
$router->get('/artisan/{id}', 'ArtisanController@show');

// Authentication
$router->get('/login', 'AuthController@loginForm');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@registerForm');
$router->post('/register', 'AuthController@register');
$router->get('/logout', 'AuthController@logout');
$router->post('/logout', 'AuthController@logout');

// Profile (authenticated)
$router->get('/profile', 'ProfileController@index');
$router->get('/profile/edit', 'ProfileController@edit');
$router->post('/profile/edit', 'ProfileController@update');

// Cart (authenticated)
$router->get('/cart', 'CartController@index');
$router->post('/cart/add', 'CartController@add');
$router->post('/cart/update', 'CartController@update');
$router->post('/cart/remove', 'CartController@remove');

// Checkout & Orders (authenticated)
$router->get('/checkout', 'OrderController@checkout');
$router->post('/checkout', 'OrderController@store');
$router->get('/orders', 'OrderController@index');
$router->get('/orders/{id}', 'OrderController@show');
$router->post('/orders/{id}/cancel', 'OrderController@cancel');

// Reviews (authenticated)
$router->post('/reviews/add', 'ReviewController@store');

// Workshop (artisan)
$router->get('/workshop', 'WorkshopController@index');
$router->get('/workshop/products', 'WorkshopController@products');
$router->get('/workshop/products/add', 'WorkshopController@create');
$router->post('/workshop/products/add', 'WorkshopController@store');
$router->get('/workshop/products/{id}/edit', 'WorkshopController@edit');
$router->post('/workshop/products/{id}/edit', 'WorkshopController@update');
$router->post('/workshop/products/{id}/delete', 'WorkshopController@delete');
$router->get('/workshop/orders', 'WorkshopController@orders');
$router->get('/workshop/orders/{id}', 'WorkshopController@orderShow');
$router->post('/workshop/orders/{id}/status', 'WorkshopController@updateStatus');
$router->get('/workshop/reviews', 'WorkshopController@reviews');
$router->get('/workshop/profile', 'WorkshopController@profile');
$router->post('/workshop/profile', 'WorkshopController@updateProfile');

// Admin
$router->get('/admin', 'AdminController@index');
$router->get('/admin/users', 'AdminController@users');
$router->post('/admin/users/{id}/role', 'AdminController@updateRole');
$router->post('/admin/users/{id}/block', 'AdminController@toggleBlock');
$router->get('/admin/categories', 'AdminController@categories');
$router->get('/admin/categories/add', 'AdminController@createCategory');
$router->post('/admin/categories/add', 'AdminController@storeCategory');
$router->get('/admin/categories/{id}/edit', 'AdminController@editCategory');
$router->post('/admin/categories/{id}/edit', 'AdminController@updateCategory');
$router->post('/admin/categories/{id}/delete', 'AdminController@deleteCategory');
$router->get('/admin/products', 'AdminController@products');
$router->post('/admin/products/{id}/hide', 'AdminController@hideProduct');
$router->post('/admin/products/{id}/delete', 'AdminController@deleteProduct');
$router->get('/admin/reviews', 'AdminController@reviews');
$router->post('/admin/reviews/{id}/hide', 'AdminController@hideReview');
$router->post('/admin/reviews/{id}/delete', 'AdminController@deleteReview');
$router->get('/admin/orders', 'AdminController@orders');

// Dispatch request
$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

$router->dispatch($uri, $method);
