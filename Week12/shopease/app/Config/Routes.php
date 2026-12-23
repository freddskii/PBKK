<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Publik
$routes->setAutoRoute(false);

$routes->get('/', 'HomeController::index', ['as' => 'home']);
$routes->get('about', 'AboutController::index', ['as' => 'about']);
$routes->get('contact', 'ContactController::index', ['as' => 'contact']);
$routes->post('contact/send', 'ContactController::send', ['as' => 'contact.send']);
$routes->get('products', 'ProductController::index');
$routes->get('products/(:segment)', 'ProductController::show/$1');
$routes->get('register', 'AuthController::register', ['filter' => 'guest']);
$routes->post('register', 'AuthController::store', ['filter' => 'guest']);
$routes->get('login', 'AuthController::login', ['filter' => 'guest']);
$routes->post('login', 'AuthController::attempt', ['filter' => 'guest']);
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);
$routes->get('akun', 'AccountController::index', ['filter' => 'auth']);

// Customer
$routes->group('', ['filter' => 'auth:customer'], static function ($routes) {
    $routes->get('cart', 'CartController::index');
    $routes->post('cart/add', 'CartController::add');
    $routes->post('cart/update/(:num)', 'CartController::update/$1');
    $routes->post('cart/remove/(:num)', 'CartController::remove/$1');
    $routes->get('checkout', 'CheckoutController::index');
    $routes->post('checkout', 'CheckoutController::store');
    $routes->post('addresses', 'CheckoutController::storeAddress');
    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/(:num)', 'OrderController::show/$1');
    $routes->post('orders/(:num)/payment', 'OrderController::pay/$1');
    $routes->post('orders/(:num)/complete', 'OrderController::complete/$1');
    $routes->post('orders/(:num)/cancel', 'OrderController::cancel/$1');
});

// Bukti bayar: pemilik pesanan atau admin (dicek di controller)
$routes->get('orders/(:num)/proof', 'OrderController::proof/$1', ['filter' => 'auth:customer,admin']);

// Admin dan operator: pemenuhan pesanan
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'auth:admin,operator'], static function ($routes) {
    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/(:num)', 'OrderController::show/$1');
    $routes->post('orders/(:num)/ship', 'OrderController::ship/$1');
    $routes->post('orders/(:num)/complete', 'OrderController::complete/$1');
});

// Khusus admin
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'auth:admin'], static function ($routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('reports', 'DashboardController::report');
    $routes->post('orders/(:num)/verify', 'OrderController::verify/$1');
    $routes->post('orders/(:num)/cancel', 'OrderController::cancel/$1');

    foreach (['categories' => 'CategoryController', 'products' => 'ProductController'] as $path => $controller) {
        $routes->get($path, "{$controller}::index");
        $routes->get("{$path}/new", "{$controller}::form");
        $routes->post($path, "{$controller}::save");
        $routes->get("{$path}/(:num)/edit", "{$controller}::form/$1");
        $routes->post("{$path}/(:num)", "{$controller}::save/$1");
        $routes->post("{$path}/(:num)/delete", "{$controller}::delete/$1");
    }

    $routes->get('users', 'UserController::index');
    $routes->post('users/(:num)/toggle', 'UserController::toggle/$1');
});
