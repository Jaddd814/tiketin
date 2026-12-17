<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Semua route dibungkus filter csrf (perlindungan CSRF untuk setiap form POST)
$routes->group('', ['filter' => 'csrf'], static function ($routes) {

    // ===== Publik =====
    $routes->get('/', 'HomeController::index');
    $routes->get('events', 'EventController::index');
    $routes->get('events/(:segment)', 'EventController::show/$1');

    // ===== Autentikasi =====
    $routes->get('login', 'AuthController::login');
    $routes->get('register', 'AuthController::register');
    $routes->post('auth/login', 'AuthController::processLogin');
    $routes->post('auth/register', 'AuthController::processRegister');
    $routes->post('logout', 'AuthController::logout');

    // ===== Customer =====
    $routes->group('customer', ['filter' => 'role:customer'], static function ($routes) {
        $routes->get('dashboard', 'CustomerController::dashboard');
        $routes->get('bookings', 'BookingController::index');
        $routes->post('bookings', 'BookingController::store');
        $routes->get('bookings/(:segment)', 'BookingController::show/$1');
        $routes->post('bookings/(:segment)/pay', 'BookingController::pay/$1');
        $routes->post('bookings/(:segment)/cancel', 'BookingController::cancel/$1');
    });

    // ===== Admin =====
    $routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'role:admin'], static function ($routes) {
        $routes->get('dashboard', 'DashboardController::index');

        // CRUD Acara
        $routes->get('events', 'EventController::index');
        $routes->get('events/create', 'EventController::create');
        $routes->post('events/store', 'EventController::store');
        $routes->get('events/(:num)/edit', 'EventController::edit/$1');
        $routes->post('events/(:num)/update', 'EventController::update/$1');
        $routes->post('events/(:num)/delete', 'EventController::delete/$1');

        // CRUD Kategori Acara
        $routes->get('categories', 'CategoryController::index');
        $routes->post('categories/store', 'CategoryController::store');
        $routes->get('categories/(:num)/edit', 'CategoryController::edit/$1');
        $routes->post('categories/(:num)/update', 'CategoryController::update/$1');
        $routes->post('categories/(:num)/delete', 'CategoryController::delete/$1');

        // Transaksi & Laporan
        $routes->get('bookings', 'BookingController::index');
        $routes->get('reports', 'ReportController::index');
        $routes->get('reports/pdf', 'ReportController::pdf');
    });
});
