<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman publik (PBKK 2-2: router dan controller)
$routes->get('/', 'Page::index');
$routes->get('about', 'Page::about');
$routes->get('contact', 'Page::contact');

// Login (PBKK 2-7)
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/login', 'Auth::attempt');
$routes->post('auth/logout', 'Auth::logout');

// Seluruh halaman admin wajib login
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'login'], static function ($routes) {
    $routes->get('/', 'Overview::index');

    // CRUD produk (PBKK 2-5)
    $routes->get('products', 'Products::index');
    $routes->get('products/add', 'Products::add');
    $routes->post('products/add', 'Products::save');
    $routes->get('products/edit/(:segment)', 'Products::edit/$1');
    $routes->post('products/edit/(:segment)', 'Products::save/$1');
    $routes->post('products/delete/(:segment)', 'Products::delete/$1');

    // Upload avatar (PBKK 2-6)
    $routes->get('setting', 'Setting::index');
    $routes->post('setting/avatar', 'Setting::uploadAvatar');
    $routes->post('setting/avatar/remove', 'Setting::removeAvatar');
});
