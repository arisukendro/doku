<?php
$routes->setDefaultNamespace('Modules\Perjadin\Controllers');

$routes->group('perjadin', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'SuratTugas::index');
    $routes->get('create', 'SuratTugas::create');
    $routes->post('store', 'SuratTugas::store');
    $routes->get('penandatangan/(:alpha)', 'SuratTugas::getPenandatanganOptions/$1');
    $routes->get('generate-nomor/(:segment)/(:segment)', 'SuratTugas::generateNomor/$1/$2');
    $routes->get('view/(:num)', 'SuratTugas::view/$1');
    $routes->get('cetak-pdf/(:num)', 'SuratTugas::cetakPDF/$1');
    $routes->get('edit/(:num)', 'SuratTugas::edit/$1');
    $routes->post('update/(:num)', 'SuratTugas::update/$1');
    $routes->post('delete/(:num)', 'SuratTugas::delete/$1');

    $routes->post('simpan-laporan', 'SuratTugas::simpanLaporan');
    $routes->get('cetak-laporan/(:num)', 'SuratTugas::cetakLaporan/$1');

    $routes->post('upload-dokumentasi/(:num)', 'SuratTugas::uploadDokumentasi/$1');
    $routes->post('hapus-dokumentasi/(:num)', 'SuratTugas::hapusDokumentasi/$1');

    $routes->post('upload-berkas/(:num)', 'SuratTugas::uploadBerkas/$1');
    $routes->post('hapus-berkas/(:num)', 'SuratTugas::hapusBerkas/$1');

    $routes->get('monitoring-filter', 'SuratTugas::monitoringFilter');
    $routes->get('monitoring', 'SuratTugas::monitoring');
    $routes->get('agenda-surat-tugas', 'SuratTugas::agendaSuratTugas');


});

$routes->group('pengaturan-surattugas', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'PengaturanSuratTugas::index');
    $routes->post('simpan', 'PengaturanSuratTugas::simpan');
});

$routes->group('menimbang', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'Menimbang::index');
    $routes->post('store', 'Menimbang::store');
    $routes->post('update/(:num)', 'Menimbang::update/$1');
    $routes->post('delete/(:num)', 'Menimbang::delete/$1');
});

$routes->group('spd', ['filter' => 'auth'], function ($routes) {
    $routes->get('form/(:num)/(:num)', 'Spd::form/$1/$2');
    $routes->post('save', 'Spd::save');
    $routes->get('generate-nomor', 'Spd::ajaxGenerateNomor');
    $routes->post('delete', 'Spd::delete');
    $routes->get('cetak/(:num)/(:num)', 'Spd::cetakSpd/$1/$2');

    $routes->post('simpanPengeluaran', 'Spd::simpanPengeluaran');
    $routes->get('pengeluaran/(:num)', 'Spd::getPengeluaran/$1');
    
    $routes->get('cetak-kuitansi-um/(:num)', 'Spd::cetakKuitansiUm/$1');
    $routes->get('cetak-kuitansi-rampung/(:num)', 'Spd::cetakKuitansiRampung/$1');
});
