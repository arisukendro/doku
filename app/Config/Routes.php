<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Auth::login');

$routes->get('auth/login', 'Auth::login');
$routes->post('auth/attempt', 'Auth::attempt');
$routes->get('auth/logout', 'Auth::logout');

// Grup halaman yang butuh login
$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    $routes->group('user', ['filter' => 'admin'], function($routes) {
        $routes->get('', 'User::index');
        $routes->post('create', 'User::create');
        $routes->post('edit/(:num)', 'User::edit/$1');
        $routes->get('delete/(:num)', 'User::delete/$1');
    });

    $routes->group('kegiatan', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'Kegiatan::index');
        $routes->post('store', 'Kegiatan::store');
        $routes->post('update/(:num)', 'Kegiatan::update/$1');
        $routes->get('delete/(:num)', 'Kegiatan::delete/$1');
        $routes->get('detil/(:num)', 'Kegiatan::detil/$1');
        $routes->post('simpan-catatan/(:num)', 'Kegiatan::simpanCatatan/$1');
        $routes->post('print', 'Kegiatan::print');

        // Upload lampiran (dokumen/gambar/audio)
        $routes->post('upload/(:num)/(:alpha)', 'Kegiatan::upload/$1/$2');        
        $routes->post('hapus-lampiran/(:num)', 'Kegiatan::hapusLampiran/$1');
        $routes->post('upload-audio/(:num)', 'Kegiatan::uploadAudio/$1');
        $routes->get('transkrip-audio/(:num)', 'Kegiatan::transkripAudio/$1');

    });

    $routes->group('suratkeluar', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'SuratKeluar::index');
        $routes->post('store', 'SuratKeluar::store');
        $routes->post('update/(:num)', 'SuratKeluar::update/$1');
        $routes->post('delete/(:num)', 'SuratKeluar::delete/$1');
        $routes->get('detil/(:num)', 'SuratKeluar::detil/$1');
        $routes->post('upload_berkas/(:num)', 'SuratKeluar::upload_berkas/$1');
        $routes->post('print', 'SuratKeluar::print');

    });

    $routes->group('suratmasuk', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'SuratMasuk::index');
        $routes->post('store', 'SuratMasuk::store');
        $routes->post('update/(:num)', 'SuratMasuk::update/$1');
        $routes->post('delete/(:num)', 'SuratMasuk::delete/$1');
        $routes->get('detil/(:num)', 'SuratMasuk::detil/$1');
        $routes->post('disposisi/(:num)', 'SuratMasuk::disposisi/$1');
        $routes->get('hapusdisposisi/(:num)', 'SuratMasuk::hapusDisposisi/$1');
        $routes->get('cari', 'SuratMasuk::cari');
        $routes->post('print', 'SuratMasuk::print');
    });

    $routes->group('profil', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'Profil::index');
        $routes->post('update', 'Profil::update');
        $routes->get('password', 'Profil::passwordForm');
        $routes->post('password', 'Profil::changePassword');
    });

    $routes->group('notifikasi', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'Notifikasi::index');
        $routes->get('baca/(:num)', 'Notifikasi::baca/$1');  
    });

    $routes->group('produkhukum', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'ProdukHukum::index');
        $routes->post('store', 'ProdukHukum::store');
        $routes->post('delete/(:num)', 'ProdukHukum::delete/$1');
        $routes->get('detil/(:num)', 'ProdukHukum::detil/$1');
        $routes->get('edit/(:num)', 'ProdukHukum::edit/$1');
        $routes->post('update/(:num)', 'ProdukHukum::update/$1');
        $routes->get('hapusfile/(:num)', 'ProdukHukum::hapusFile/$1');
        $routes->post('print', 'ProdukHukum::print');
    });  

    $routes->group('produkhukumkategori', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'ProdukHukumKategori::index');
        $routes->post('store', 'ProdukHukumKategori::store');
        $routes->post('delete/(:num)', 'ProdukHukumKategori::delete/$1');
    }); 

    $routes->group('divisikomisioner', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'DivisiKomisioner::index');
        $routes->post('store', 'DivisiKomisioner::store');
        $routes->post('delete/(:num)', 'DivisiKomisioner::delete/$1');
    }); 

    $routes->group('subbagiansekretariat', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'SubbagianSekretariat::index');
        $routes->post('store', 'SubbagianSekretariat::store');
        $routes->post('delete/(:num)', 'SubbagianSekretariat::delete/$1');
    });

    $routes->group('kepegawaian', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'Kepegawaian::index');
    }); 

    $routes->group('divisikomisioner', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'DivisiKomisioner::index');
        $routes->post('store', 'DivisiKomisioner::store');
        $routes->post('delete/(:num)', 'DivisiKomisioner::delete/$1');
    });

    $routes->group('jabatan/komisioner', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'JabatanKomisioner::index');
        $routes->post('store', 'JabatanKomisioner::store');
        $routes->post('delete/(:num)', 'JabatanKomisioner::delete/$1');
    });

    $routes->group('jabatan/sekretariat', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'JabatanSekretariat::index');
        $routes->post('store', 'JabatanSekretariat::store');
        $routes->post('delete/(:num)', 'JabatanSekretariat::delete/$1');
    });

    $routes->group('pegawai', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'Pegawai::index');
        $routes->get('form', 'Pegawai::form'); // tambah
        $routes->get('form/(:num)', 'Pegawai::form/$1'); // edit
        $routes->post('save', 'Pegawai::save');
        $routes->post('delete/(:num)', 'Pegawai::delete/$1');
        $routes->get('detil/(:num)', 'Pegawai::detil/$1');
        $routes->post('upload', 'Pegawai::upload');
        $routes->post('delete-berkas/(:num)', 'Pegawai::deleteBerkas/$1');
        $routes->get('import', 'Pegawai::formImport');
        $routes->post('import', 'Pegawai::import');
    });

    $routes->group('pengaturan', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'Pengaturan::index');
        $routes->post('simpan', 'Pengaturan::simpan');
        $routes->post('delete/(:num)', 'Pengaturan::delete/$1'); // ✅ tambahkan ini
    });

    $routes->group('surattugas', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'SuratTugas::index');
        $routes->get('create', 'SuratTugas::create');
        $routes->post('store', 'SuratTugas::store');
        $routes->get('penandatangan/(:alpha)', 'SuratTugas::getPenandatanganOptions/$1');
        $routes->get('generate-nomor/(:segment)', 'SuratTugas::generateNomor/$1');
        $routes->get('generate-nomor/(:segment)/(:segment)', 'SuratTugas::generateNomor/$1/$2');
        $routes->get('generate-nomor/(:segment)/(:any)', 'SuratTugas::generateNomor/$1/$2');

    });

    $routes->group('pengaturan-surattugas', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'PengaturanSuratTugas::index');
        $routes->post('simpan', 'PengaturanSuratTugas::simpan');
    });

    $routes->group('menimbang', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'Menimbang::index');
        $routes->post('store', 'Menimbang::store');
        $routes->post('update/(:num)', 'Menimbang::update/$1');
        $routes->post('delete/(:num)', 'Menimbang::delete/$1');
    });

});
