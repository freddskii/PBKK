<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ---- Public
$routes->get('/', 'EventController::home');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');

// ---- Authentication
$routes->get('login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('auth/register', 'AuthController::processRegister');
$routes->post('logout', 'AuthController::logout');
$routes->get('forgot-password', 'AuthController::forgot');
$routes->post('forgot-password', 'AuthController::processForgot');
$routes->get('reset-password/(:segment)', 'AuthController::reset/$1');
$routes->post('reset-password/(:segment)', 'AuthController::processReset/$1');
$routes->get('profile', 'AuthController::profile', ['filter' => 'role']);
$routes->post('profile', 'AuthController::updateProfile', ['filter' => 'role']);

// ---- Payment gateway callback (no session; protected by HMAC signature, CSRF-exempt in Filters.php)
$routes->post('webhooks/payment', 'PaymentController::webhook');

// ---- Customer
$routes->group('customer', ['filter' => 'role:customer'], static function ($routes) {
    $routes->get('dashboard', 'CustomerController::index');
    $routes->get('bookings', 'BookingController::index');
    $routes->post('bookings', 'BookingController::store');
    $routes->get('bookings/(:segment)', 'BookingController::show/$1');
    $routes->post('bookings/(:segment)/cancel', 'BookingController::cancel/$1');
    $routes->get('promo-preview', 'BookingController::promoPreview');           // JSON, informational only
    $routes->post('payments', 'PaymentController::create');
    $routes->get('payments/(:segment)', 'PaymentController::show/$1');
    $routes->post('payments/(:segment)/simulate', 'PaymentController::simulate/$1'); // sandbox "gateway"
    $routes->get('tickets', 'ETicketController::index');
    $routes->get('tickets/(:segment)/pdf', 'ETicketController::pdf/$1');
});

// ---- Admin / Organizer / Officer (data scoping per event is enforced inside the controllers)
$routes->group('admin', ['filter' => 'role:admin,organizer,officer'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('checkin', 'ValidationController::index');
    $routes->post('checkin/scan', 'ValidationController::scan');
});

$routes->group('admin', ['filter' => 'role:admin,organizer'], static function ($routes) {
    $routes->get('events', 'AdminEventController::index');
    $routes->get('events/new', 'AdminEventController::form');
    $routes->get('events/(:num)/edit', 'AdminEventController::form/$1');
    $routes->post('events/save', 'AdminEventController::save');                 // create (no id) or update (id)
    $routes->post('events/(:num)/archive', 'AdminEventController::archive/$1');  // soft delete
    $routes->get('events/(:num)/tickets', 'AdminEventController::tickets/$1');
    $routes->post('events/(:num)/tickets', 'AdminEventController::saveTicket/$1');
    $routes->post('events/(:num)/officers', 'AdminEventController::addOfficer/$1');
    $routes->post('events/(:num)/officers/(:num)/remove', 'AdminEventController::removeOfficer/$1/$2');

    $routes->get('bookings', 'BookingController::adminIndex');
    $routes->get('payments', 'PaymentController::adminIndex');
    $routes->post('payments/(:num)/verify', 'PaymentController::verify/$1');    // manual confirmation
    $routes->get('etickets', 'ETicketController::adminIndex');

    $routes->get('reports', 'ReportController::index');
    $routes->get('reports/export/(:segment)/(:segment)', 'ReportController::export/$1/$2');
});

$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('users', 'AdminController::users');
    $routes->post('users/save', 'AdminController::saveUser');
    $routes->get('categories', 'AdminController::categories');
    $routes->post('categories/save', 'AdminController::saveCategory');
    $routes->get('logs', 'AdminController::logs');
});
