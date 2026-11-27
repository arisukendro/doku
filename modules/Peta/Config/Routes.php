<?php

$routes->group('peta', ['namespace' => 'Modules\Peta\Controllers'], function($routes) {
    $routes->get('/', 'Peta::index');
    $routes->get('import', 'Peta::importGeojson');
});
