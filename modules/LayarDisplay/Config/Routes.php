<?php

$routes->group('layar_display', ['namespace' => 'Modules\LayarDisplay\Controllers'], function ($routes) {
    // Publik (tanpa login)
    $routes->get('', 'LayarDisplay::index');
});

// Admin index dibuat publik sesuai permintaan (tanpa login).
$routes->group('admin/layar_display', ['namespace' => 'Modules\LayarDisplay\Controllers'], function ($routes) {
    $routes->get('', 'Admin::index');
});

// Aksi tulis tetap butuh login.
$routes->group('admin/layar_display', ['filter' => 'auth', 'namespace' => 'Modules\LayarDisplay\Controllers'], function ($routes) {
    $routes->post('setting', 'Admin::saveSetting');
    $routes->post('upload', 'Admin::upload');
    $routes->post('toggle/(:num)', 'Admin::toggle/$1');
    $routes->post('rotate/(:num)', 'Admin::rotate/$1');
    $routes->post('delete/(:num)', 'Admin::delete/$1');
});
