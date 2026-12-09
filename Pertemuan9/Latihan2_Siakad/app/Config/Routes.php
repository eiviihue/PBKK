<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'DashboardController::index', ['filter' => 'auth']);

$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');
$routes->get('logout', 'AuthController::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('mahasiswa', 'MahasiswaController::index');
    $routes->get('dosen', 'DosenController::index');
    $routes->get('matakuliah', 'MatakuliahController::index');
    $routes->get('krs', 'KrsController::index');
    $routes->post('krs/store', 'KrsController::store');
});

$routes->group('', ['filter' => 'auth:admin,dosen'], static function ($routes) {
    $routes->post('krs/nilai/(:num)', 'KrsController::updateNilai/$1');
});

$routes->group('', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->post('mahasiswa/store', 'MahasiswaController::store');
    $routes->post('mahasiswa/delete/(:num)', 'MahasiswaController::delete/$1');
    $routes->post('dosen/store', 'DosenController::store');
    $routes->post('dosen/delete/(:num)', 'DosenController::delete/$1');
    $routes->post('matakuliah/store', 'MatakuliahController::store');
    $routes->post('matakuliah/delete/(:num)', 'MatakuliahController::delete/$1');
    $routes->post('krs/delete/(:num)', 'KrsController::delete/$1');
});
