<?php

$routes->group('suratmasuk', ['namespace' => 'Modules\SuratMasuk\Controllers'], function($routes) {
    $routes->get('', 'SuratMasuk::index');
    $routes->post('store', 'SuratMasuk::store');
    $routes->post('update/(:num)', 'SuratMasuk::update/$1');
    $routes->post('delete/(:num)', 'SuratMasuk::delete/$1');
    $routes->get('detil/(:num)', 'SuratMasuk::detil/$1');
    $routes->post('disposisi/(:num)', 'SuratMasuk::disposisi/$1');
    $routes->post('hapusdisposisi/(:num)', 'SuratMasuk::hapusDisposisi/$1');
    $routes->get('cari', 'SuratMasuk::cari');
    $routes->get('cetak', 'SuratMasuk::cetak');
    $routes->post('cetak', 'SuratMasuk::cetak');
    $routes->get('hapuslampiran/(:num)', 'SuratMasuk::hapusLampiran/$1');
});

$routes->group('disposisi', ['namespace' => 'Modules\SuratMasuk\Controllers'], function($routes) {
    $routes->get('', 'Disposisi::index');
    $routes->post('kirim', 'Disposisi::kirim');
});
