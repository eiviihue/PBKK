<?php
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'HomeController::index');
$routes->get('about', 'HomeController::about');
$routes->get('contact', 'HomeController::contact');
$routes->get('catalog', 'ProductController::catalog');
$routes->get('product/(:num)', 'ProductController::detail/$1');

// Authentication
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::store');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');
$routes->get('logout', 'AuthController::logout');

// Customer Cart & Checkout & Orders
$routes->group('', ['filter' => 'auth:customer'], static function ($routes) {
    $routes->get('customer/dashboard', 'DashboardController::customer');
    $routes->get('cart', 'CartController::index');
    $routes->post('cart/add', 'CartController::add');
    $routes->post('cart/update/(:num)', 'CartController::update/$1');
    $routes->post('cart/remove/(:num)', 'CartController::remove/$1');
    $routes->get('checkout', 'OrderController::checkout');
    $routes->post('checkout/place', 'OrderController::placeOrder');
    $routes->get('orders', 'OrderController::history');
    $routes->get('orders/(:num)', 'OrderController::detail/$1');
    $routes->post('orders/(:num)/payment', 'OrderController::uploadPayment/$1');
});

// Operator Dashboard
$routes->get('operator/dashboard', 'DashboardController::operator', ['filter' => 'auth:operator']);

// Admin & Operator Management
$routes->group('admin', ['filter' => 'auth:admin,operator'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::admin', ['filter' => 'auth:admin']);
    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/create', 'CategoryController::create');
    $routes->post('categories/store', 'CategoryController::store');
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'CategoryController::delete/$1');

    $routes->get('products', 'ProductController::index');
    $routes->get('products/create', 'ProductController::create');
    $routes->post('products/store', 'ProductController::store');
    $routes->get('products/edit/(:num)', 'ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'ProductController::update/$1');
    $routes->post('products/delete/(:num)', 'ProductController::delete/$1');

    $routes->get('orders', 'AdminOrderController::index');
    $routes->get('orders/(:num)', 'AdminOrderController::detail/$1');
    $routes->post('orders/(:num)/verify', 'AdminOrderController::verifyPayment/$1');
    $routes->post('orders/(:num)/shipment', 'AdminOrderController::updateShipment/$1');
});
