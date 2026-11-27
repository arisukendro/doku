<?php

$routes->group('dokumentasi', [
    'namespace' => 'Modules\Dokumentasi\Controllers',
    'filter' => 'auth',
], function ($routes) {
    $routes->get('', 'Dokumentasi::index');
});

