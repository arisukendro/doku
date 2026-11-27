<?php

$routes->group('jenispemilu', ['namespace' => 'Modules\JenisPemilu\Controllers'], function($routes) {
    $routes->get('/', 'JenisPemilu::index');
    $routes->post('store', 'JenisPemilu::store');
    $routes->post('delete/(:num)', 'JenisPemilu::delete/$1');
    $routes->get('jenispemilu/json', 'JenisPemilu::json');
});
