<?php

// Publik: akses tanpa login
$routes->group('bukutamu', ['namespace' => 'Modules\BukuTamu\Controllers'], function ($routes) {
    $routes->get('', 'BukuTamu::index');
    $routes->post('store', 'BukuTamu::store');
});

// Admin: butuh login
$routes->group('admin_buku_tamu', ['filter' => 'auth', 'namespace' => 'Modules\BukuTamu\Controllers'], function ($routes) {
    $routes->get('', 'Admin::index');
    $routes->post('delete/(:num)', 'Admin::delete/$1');
});

