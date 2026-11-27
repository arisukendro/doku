<?php

$routes->group('jrakpu', ['namespace' => 'Modules\JraKpu\Controllers'], function ($routes) {
    $routes->get('/', 'JraKpu::index');
    $routes->post('store', 'JraKpu::store');
    $routes->post('delete/(:num)', 'JraKpu::delete/$1');
});
