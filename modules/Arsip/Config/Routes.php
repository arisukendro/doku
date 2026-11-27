<?php

$routes->group('klasifikasiarsip', ['namespace' => 'Modules\Arsip\Controllers'], function($routes) {
    $routes->get('/', 'KlasifikasiArsip::index');
    $routes->post('store', 'KlasifikasiArsip::store');
    $routes->post('delete/(:num)', 'KlasifikasiArsip::delete/$1');
});

// $routes->group('arsipberkas', ['namespace' => 'Modules\Arsip\Controllers'], function($routes) {
//     $routes->get('/', 'ArsipBerkas::index');
//     $routes->post('store', 'ArsipBerkas::store');
//     $routes->get('detail/(:num)', 'ArsipBerkas::detail/$1');
//     $routes->match(['get', 'post'], 'delete/(:num)', 'ArsipBerkas::delete/$1');
//     $routes->post('update/(:num)', 'ArsipBerkas::update/$1');
//     $routes->post('delete/(:num)', 'ArsipBerkas::delete/$1');
//     $routes->post('exportExcel', 'ArsipBerkas::exportExcel');

// });

$routes->group('arsipgudang', ['namespace' => 'Modules\Arsip\Controllers'], function($routes) {

    $routes->get('/', 'ArsipGudang::index');

    $routes->get('create', 'ArsipGudang::create');
    $routes->get('edit/(:num)', 'ArsipGudang::edit/$1');
    $routes->get('detail/(:num)', 'ArsipGudang::detail/$1');

    $routes->post('store', 'ArsipGudang::store');
    $routes->post('delete/(:num)', 'ArsipGudang::delete/$1');

    // cetak label boks
    $routes->get('cetak-label-sampul/(:num)', 'ArsipGudang::cetakLabelSampul/$1');
    $routes->post('cetak-label-sampul-banyak', 'ArsipGudang::cetakLabelSampulBanyak');
    $routes->get('register-options', 'ArsipGudang::registerOptions');
    $routes->get('register-suggestion', 'ArsipGudang::registerSuggestion');

    // EXPORT INDEX (yang sudah ada)
    $routes->get('exportExcel', 'ArsipGudang::exportExcel');

    // ✅ REKAP (PDF / EXCEL)
    $routes->get('cetak-rekap', 'ArsipGudang::cetakRekap');
    $routes->get('boks-by-unit/(:num)', 'ArsipGudang::boksByUnit/$1');
    $routes->get('klasifikasi-options', 'ArsipGudang::klasifikasiOptions');
    $routes->get('jenis-pemilu-options', 'ArsipGudang::jenisPemiluOptions');
    $routes->get('jra-search', 'ArsipGudang::jraSearch');


});

$routes->group('arsip-boks', ['namespace' => 'Modules\Arsip\Controllers'], function($routes) {
    $routes->get('/', 'ArsipBoks::index');
    $routes->get('create', 'ArsipBoks::create');
    $routes->post('store', 'ArsipBoks::store');
    $routes->get('edit/(:num)', 'ArsipBoks::edit/$1');
    $routes->get('delete/(:num)', 'ArsipBoks::delete/$1');
    $routes->get('cetak-label/(:num)', 'ArsipBoks::cetakLabel/$1');
    $routes->post('cetak-label-banyak', 'ArsipBoks::cetakLabelBanyak');
    $routes->get('detail/(:num)', 'ArsipBoks::detail/$1');

    $routes->get('search-arsip', 'ArsipBoks::searchArsip');
    $routes->post('assign-arsip', 'ArsipBoks::assignArsip');
    $routes->post('remove-arsip', 'ArsipBoks::removeArsip');

});
