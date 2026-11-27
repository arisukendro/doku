<?php

$routes->group('admin/pengaturan-aplikasi', [ 'namespace' => 'Modules\PengaturanAplikasi\Controllers',  'filter' => 'auth'], function($routes) {
    $routes->get('', 'PengaturanAplikasi::index');
    $routes->post('update', 'PengaturanAplikasi::update');
});
