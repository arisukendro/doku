<?php

$routes->group('informasi-publik', ['namespace' => 'Modules\InformasiPublik\Controllers'], function ($routes) {
    $routes->get('', 'InformasiPublik::index');
    $routes->get('pencarian', 'InformasiPublik::pencarian');
    $routes->get('jenis-pemilu', 'InformasiPublik::jenisPemilu');
    $routes->get('jenis-informasi', 'InformasiPublik::jenisInformasi');
    $routes->get('jenis-informasi/(:segment)', 'InformasiPublik::jenisInformasi/$1');
    $routes->get('detil/(:num)', 'InformasiPublik::detil/$1');
    $routes->get('unduh/(:num)', 'InformasiPublik::unduh/$1');
    $routes->get('sumber-url/(:num)', 'InformasiPublik::sumberUrl/$1');
    $routes->post('report-link/(:num)', 'InformasiPublik::reportLink/$1');
    $routes->get('permohonan', 'InformasiPublik::permohonan');
    $routes->post('permohonan/store', 'InformasiPublik::storePermohonan');
    $routes->get('permohonan/lacak', 'InformasiPublik::lacakPermohonan');
});
