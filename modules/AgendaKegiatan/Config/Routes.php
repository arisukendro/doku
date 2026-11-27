<?php

$routes->group('agenda-kegiatan', [
    'namespace' => 'Modules\AgendaKegiatan\Controllers',
    'filter' => 'auth'
], function($routes) {

    $routes->get('', 'AgendaKegiatan::index');
    $routes->post('store', 'AgendaKegiatan::store');
    $routes->post('update/(:num)', 'AgendaKegiatan::update/$1');
    $routes->get('delete/(:num)', 'AgendaKegiatan::delete/$1');
    $routes->get('detil/(:num)', 'AgendaKegiatan::detil/$1');
    $routes->post('simpan-catatan/(:num)', 'AgendaKegiatan::simpanCatatan/$1');

    $routes->get('cetak', 'AgendaKegiatan::cetak');
    $routes->post('cetak', 'AgendaKegiatan::cetak');

    $routes->post('upload/(:num)/(:alpha)', 'AgendaKegiatan::upload/$1/$2');
    $routes->post('hapus-lampiran/(:num)', 'AgendaKegiatan::hapusLampiran/$1');
    $routes->post('upload-audio/(:num)', 'AgendaKegiatan::uploadAudio/$1');
    $routes->get('transkrip-audio/(:num)', 'AgendaKegiatan::transkripAudio/$1');
});
