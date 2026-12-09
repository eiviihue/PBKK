<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'DashboardController::index', ['filter' => 'auth']);

// Auth Routes
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::store');
$routes->get('logout', 'AuthController::logout');

// Protected Routes (All authenticated users: admin & user)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('barang', 'BarangController::index');
});

// Admin-only Routes (CRUD & File Upload)
$routes->group('barang', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('create', 'BarangController::create');
    $routes->post('store', 'BarangController::store');
    $routes->get('edit/(:num)', 'BarangController::edit/$1');
    $routes->post('update/(:num)', 'BarangController::update/$1');
    $routes->post('delete/(:num)', 'BarangController::delete/$1');
});
