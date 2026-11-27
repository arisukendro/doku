<?php

$routes->group('notifikasi', ['namespace' => 'Modules\Notifikasi\Controllers'], function($routes) {
    $routes->get('/', 'Notifikasi::index');
    $routes->get('baca/(:num)', 'Notifikasi::baca/$1');
    $routes->POST('tandaiSemuaDibaca', 'Notifikasi::tandaiSemuaDibaca');
});
