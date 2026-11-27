<?php

$routes->group('permohonan-informasi', ['namespace' => 'Modules\DaftarInformasi\Controllers', 'filter' => 'auth'], function ($routes) {
    $routes->get('', 'PermohonanInformasi::index');
    $routes->get('detil/(:num)', 'PermohonanInformasi::detil/$1');
    $routes->get('edit/(:num)', 'PermohonanInformasi::edit/$1');
    $routes->post('update/(:num)', 'PermohonanInformasi::update/$1');
    $routes->get('cetak-formulir/(:num)', 'PermohonanInformasi::cetakFormulir/$1');
    $routes->post('simpan-ttd-penerima/(:num)', 'PermohonanInformasi::simpanTandaTanganPenerima/$1');
    $routes->post('update-status/(:num)', 'PermohonanInformasi::updateStatus/$1');
    $routes->post('cetak-register', 'PermohonanInformasi::cetakRegister');
    $routes->get('pengaturan-logo', 'DaftarInformasi::pengaturan');
    $routes->post('pengaturan-logo/save', 'DaftarInformasi::savePengaturan');
});

$routes->group('daftar-informasi', ['namespace' => 'Modules\DaftarInformasi\Controllers', 'filter' => 'auth'], function ($routes) {
    $routes->get('', 'DaftarInformasi::index');
    $routes->get('grup', 'DaftarInformasi::grup');
    $routes->get('kategori', 'DaftarInformasi::grup'); // backward compatibility
    $routes->get('preview', 'DaftarInformasi::preview');
    $routes->get('preview/pdf', 'DaftarInformasi::previewPdf');
    $routes->get('grup-options', 'DaftarInformasi::grupOptions');
    $routes->get('jenis-pemilu-options', 'DaftarInformasi::jenisPemiluOptions');
    $routes->get('jra-search', 'DaftarInformasi::jraSearch');
    $routes->get('detil/(:num)', 'DaftarInformasi::detil/$1');
    $routes->get('item/tambah', 'DaftarInformasi::createItem');
    $routes->get('item/edit/(:num)', 'DaftarInformasi::editItem/$1');
    $routes->post('laporan-link/update-status/(:num)', 'PermohonanInformasi::updateLinkReportStatus/$1');

    $routes->post('grup/store', 'DaftarInformasi::storeGrup');
    $routes->post('grup/update/(:num)', 'DaftarInformasi::updateGrup/$1');
    $routes->post('grup/delete/(:num)', 'DaftarInformasi::deleteGrup/$1');
    $routes->post('kategori/store', 'DaftarInformasi::storeGrup'); // backward compatibility
    $routes->post('kategori/update/(:num)', 'DaftarInformasi::updateGrup/$1'); // backward compatibility
    $routes->post('kategori/delete/(:num)', 'DaftarInformasi::deleteGrup/$1'); // backward compatibility

    $routes->post('item/store', 'DaftarInformasi::storeItem');
    $routes->post('item/update/(:num)', 'DaftarInformasi::updateItem/$1');
    $routes->post('item/delete/(:num)', 'DaftarInformasi::deleteItem/$1');
});
