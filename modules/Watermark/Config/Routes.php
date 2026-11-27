<?php

$routes->setDefaultNamespace('Modules\Watermark\Controllers');

$routes->group('watermark', function($routes) {
    $routes->get('/', 'Watermark::index');
    $routes->post('upload', 'Watermark::upload');
});
