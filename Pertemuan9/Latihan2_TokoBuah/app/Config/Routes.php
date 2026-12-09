<?php
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'TokoController::index');
$routes->get('buah/(:num)', 'TokoController::detail/$1');

$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');
$routes->get('logout', 'AuthController::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('cart', 'CartController::index');
    $routes->post('cart/add', 'CartController::add');
    $routes->post('cart/remove/(:num)', 'CartController::remove/$1');
    $routes->post('checkout', 'CartController::checkout');
    $routes->get('orders', 'CartController::orders');
});

$routes->group('admin', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('buah', 'AdminBuahController::index');
    $routes->post('buah/store', 'AdminBuahController::store');
    $routes->post('buah/delete/(:num)', 'AdminBuahController::delete/$1');
    $routes->post('orders/status/(:num)', 'AdminBuahController::updateOrderStatus/$1');
});
