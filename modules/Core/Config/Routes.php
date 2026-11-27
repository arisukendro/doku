<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->group('', [
    'filter'    => 'auth',
    'namespace' => 'Modules\Core\Controllers',
], function (RouteCollection $routes) {

    // Dashboard
    $routes->get('dashboard', 'Pages::index');

});


// HOME PEGAWAI (legacy) -> dashboard
$routes->group('', ['namespace' => 'Modules\Core\Controllers'], function($routes) {
    $routes->get('/home', 'Pages::index');
});
