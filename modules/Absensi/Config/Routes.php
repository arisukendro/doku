<?php

// ==========================

// ABSENSI ROUTES
$routes->group('', ['namespace' => 'Modules\Absensi\Controllers'], function($routes) {

    $routes->GET('/absensi', 'AbsensiController::index');          
    $routes->GET('/riwayat-absen', 'AbsensiController::riwayatAbsen'); 
    
    // actions
    $routes->POST('/absensi/submit', 'AbsensiController::submit');  
    $routes->POST('/device/register', 'DeviceController::register');
    $routes->POST('/device/check', 'DeviceController::check');
    $routes->GET('/absen-bawahan', 'AbsensiController::semuaPegawai');

});

// Perangkat Saya (pegawai)
$routes->group('perangkat-hp',  ['namespace' => 'Modules\Absensi\Controllers'], function($r){
    $r->get('/', 'PerangkatPegawaiController::index');
    $r->post('ajukan', 'PerangkatPegawaiController::ajukan');
});


// ==========================
// ADMIN ABSENSI
// ==========================
$routes->group('admin/absensi', ['filter' => 'auth' , 'namespace' => 'Modules\Absensi\Controllers'], function ($routes) {
    $routes->GET('', 'AdminAbsensi::index');
    $routes->GET('wfa', 'AdminAbsensi::wfaIndex');
    $routes->post('wfa/store', 'AdminAbsensi::wfaStore');
    $routes->post('wfa/delete/(:num)', 'AdminAbsensi::wfaDelete/$1');
    $routes->post('create', 'AdminAbsensi::create'); 
    $routes->post('update', 'AdminAbsensi::updateManual');
    $routes->post('delete', 'AdminAbsensi::deleteManual');
    $routes->get('cetak', 'AdminAbsensi::cetakForm');
    $routes->post('cetakPDF', 'AdminAbsensi::cetakPDF');
    $routes->post('update-mode-lokasi', 'AdminAbsensi::updateModeLokasi');
    $routes->post('wfa-bulk', 'AdminAbsensi::bulkWfa');
});


// ==========================
// ADMIN DEVICE
// ==========================
$routes->group('admin', ['namespace' => 'Modules\Absensi\Controllers'], function($routes) {
    $routes->GET('perangkat-pegawai', 'AdminDeviceController::index');
    $routes->GET('device/approve/(:num)', 'AdminDeviceController::approve/$1');
    $routes->GET('device/reject/(:num)', 'AdminDeviceController::reject/$1');
    $routes->GET('device/disable/(:num)', 'AdminDeviceController::disable/$1');
});


// ==========================
// ADMIN SHIFT
// ==========================
$routes->group('admin/shift', ['namespace' => 'Modules\Absensi\Controllers'], function($routes) {
    $routes->GET('/', 'AdminShiftController::index');
    $routes->GET('create', 'AdminShiftController::create');
    $routes->POST('store', 'AdminShiftController::store');
    $routes->GET('edit/(:num)', 'AdminShiftController::edit/$1');
    $routes->POST('update/(:num)', 'AdminShiftController::update/$1');
    $routes->POST('delete/(:num)', 'AdminShiftController::delete/$1');
});


// ==========================
// ADMIN PEGAWAI SHIFT
// ==========================
$routes->group('admin/pegawai-shift', ['namespace' => 'Modules\Absensi\Controllers'], function($routes) {
    $routes->GET('/', 'AdminPegawaiShiftController::index');
    $routes->GET('create', 'AdminPegawaiShiftController::create');
    $routes->POST('store', 'AdminPegawaiShiftController::store');
    $routes->GET('edit/(:num)', 'AdminPegawaiShiftController::edit/$1');
    $routes->POST('update/(:num)', 'AdminPegawaiShiftController::update/$1');
    $routes->GET('delete/(:num)', 'AdminPegawaiShiftController::delete/$1');
});


// ==========================
// ADMIN LOKASI UNIT KERJA
// ==========================
$routes->group('admin', ['namespace' => 'Modules\Absensi\Controllers'], function($routes) {
    $routes->GET('lokasi-unit-kerja', 'LokasiUnitKerjaController::index');
    $routes->POST('lokasi-unit-kerja/update', 'LokasiUnitKerjaController::updateLokasi');
});
