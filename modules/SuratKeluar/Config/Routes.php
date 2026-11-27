<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->setDefaultNamespace('Modules\SuratKeluar\Controllers');

$routes->group('suratkeluar', ['filter' => 'auth'], function ($routes) {

    $routes->get('', 'SuratKeluar::index');
    $routes->post('store', 'SuratKeluar::store');
    $routes->post('update/(:num)', 'SuratKeluar::update/$1');
    $routes->post('delete/(:num)', 'SuratKeluar::delete/$1');
    $routes->get('detil/(:num)', 'SuratKeluar::detil/$1');

    $routes->post('upload_berkas/(:num)', 'SuratKeluar::upload_berkas/$1');
    $routes->post('hapus_lampiran/(:num)', 'SuratKeluar::hapus_lampiran/$1');

    $routes->get('cetak', 'SuratKeluar::cetak');
    $routes->post('cetak', 'SuratKeluar::cetak');
    $routes->get('dipesan-list', 'SuratKeluar::dipesanList');
});
