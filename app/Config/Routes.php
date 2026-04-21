<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Home redirect ke login
$routes->get('/', 'Auth::index');

// Auth Routes
$routes->group('auth', function ($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::login');
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::register');
    $routes->get('logout', 'Auth::logout');
    $routes->get('profile', 'Auth::profile');
    $routes->post('profile', 'Auth::profile');
});

// Dashboard
$routes->get('dashboard', 'Dashboard::index');

// Alat Routes
$routes->group('alat', function ($routes) {
    $routes->get('/', 'Alat::index');
    $routes->get('create', 'Alat::create');
    $routes->post('store', 'Alat::store');
    $routes->get('edit/(:num)', 'Alat::edit/$1');
    $routes->post('update/(:num)', 'Alat::update/$1');
    $routes->get('delete/(:num)', 'Alat::delete/$1');
    $routes->get('detail/(:num)', 'Alat::detail/$1');
});

// Kategori Routes
$routes->group('kategori', function ($routes) {
    $routes->get('/', 'Kategori::index');
    $routes->get('create', 'Kategori::create');
    $routes->post('store', 'Kategori::store');
    $routes->get('edit/(:num)', 'Kategori::edit/$1');
    $routes->post('update/(:num)', 'Kategori::update/$1');
    $routes->get('delete/(:num)', 'Kategori::delete/$1');
});

// Peminjaman Routes
$routes->group('peminjaman', function ($routes) {
    $routes->get('/', 'Peminjaman::index');
    $routes->get('create', 'Peminjaman::create');
    $routes->post('store', 'Peminjaman::store');
    $routes->get('pending', 'Peminjaman::pending');
    $routes->post('approve/(:num)', 'Peminjaman::approve/$1');
    $routes->post('reject/(:num)', 'Peminjaman::reject/$1');
    $routes->get('handover/(:num)', 'Peminjaman::handover/$1');
    $routes->post('return/(:num)', 'Peminjaman::return/$1');
    $routes->get('detail/(:num)', 'Peminjaman::detail/$1');
});

// User Routes
$routes->group('user', function ($routes) {
    $routes->get('/', 'User::index');
    $routes->get('create', 'User::create');
    $routes->post('store', 'User::store');
    $routes->get('edit/(:num)', 'User::edit/$1');
    $routes->post('update/(:num)', 'User::update/$1');
    $routes->get('delete/(:num)', 'User::delete/$1');
    $routes->get('toggle-status/(:num)', 'User::toggleStatus/$1');
});

// Laporan Routes
$routes->group('laporan', function ($routes) {
    $routes->get('/', 'Laporan::index');
    $routes->get('peminjaman', 'Laporan::peminjaman');
    $routes->get('alat', 'Laporan::alat');
    $routes->get('aktivitas', 'Laporan::aktivitas');
    $routes->get('export-peminjaman', 'Laporan::exportPeminjaman');
});
