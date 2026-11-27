<?php

$routes->group('jadwal-piket', [
    'namespace' => 'Modules\JadwalPiket\Controllers',
    'filter' => 'auth',
], function ($routes) {
    $routes->get('', 'JadwalPiket::index');
    $routes->post('store', 'JadwalPiket::store');
    $routes->post('update/(:num)', 'JadwalPiket::update/$1');
    $routes->post('delete/(:num)', 'JadwalPiket::delete/$1');
});
