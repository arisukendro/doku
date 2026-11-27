<?php

$routes->group('api/v1', ['namespace' => 'Modules\Api\Controllers'], static function ($routes) {
    // Public auth
    $routes->post('auth/login', 'AuthApiController::login');

    // Protected routes (Bearer Token)
    $routes->group('', ['filter' => 'api_auth'], static function ($routes) {
        // Auth & FCM
        $routes->post('auth/logout', 'AuthApiController::logout');
        $routes->get('auth/me', 'AuthApiController::me');
        $routes->post('fcm/register', 'AuthApiController::registerFcm');
        $routes->post('fcm/unregister', 'AuthApiController::unregisterFcm');

        // Notifikasi
        $routes->get('notifikasi', 'NotifikasiApiController::index');
        $routes->post('notifikasi/(:num)/read', 'NotifikasiApiController::markRead/$1');
        $routes->post('notifikasi/read-all', 'NotifikasiApiController::markAllRead');

        // Absensi & Device
        $routes->get('absensi/status', 'AbsensiApiController::status');
        $routes->post('absensi/submit', 'AbsensiApiController::submit');
        $routes->get('absensi/riwayat', 'AbsensiApiController::riwayat');
        $routes->post('device/register', 'AbsensiApiController::registerDevice');

        // Cuti & Persetujuan
        $routes->get('cuti', 'CutiApiController::index');
        $routes->get('cuti/jenis', 'CutiApiController::jenisList');
        $routes->get('cuti/persetujuan', 'CutiApiController::persetujuanList');
        $routes->post('cuti/persetujuan/(:num)', 'CutiApiController::prosesPersetujuan/$1');
        $routes->get('cuti/(:num)', 'CutiApiController::detail/$1');
        $routes->post('cuti', 'CutiApiController::store');

        // Surat Masuk & Disposisi
        $routes->get('surat-masuk', 'SuratApiController::suratMasuk');
        $routes->get('surat-masuk/(:num)', 'SuratApiController::suratDetail/$1');
        $routes->get('disposisi', 'SuratApiController::disposisiInbox');
        $routes->get('disposisi/tujuan', 'SuratApiController::disposisiTujuan');
        $routes->post('disposisi/kirim', 'SuratApiController::kirimDisposisi');

        // Agenda Kegiatan & Jadwal Piket
        $routes->get('agenda-kegiatan', 'AgendaPiketApiController::agendaList');
        $routes->get('agenda-kegiatan/(:num)', 'AgendaPiketApiController::agendaDetail/$1');
        $routes->get('jadwal-piket', 'AgendaPiketApiController::jadwalPiket');
    });
});
