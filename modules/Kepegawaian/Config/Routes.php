<?php

$routes->setDefaultNamespace('Modules\Kepegawaian\Controllers');

//akses untuk semua pegawai
$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('profil', 'Pegawai::profil');
    $routes->get('form-pegawai', 'Pegawai::form'); 
    $routes->post('pegawai/save', 'Pegawai::save');
    $routes->post('pegawai/upload', 'Pegawai::upload');
    //$routes->post('pegawai/delete-berkas', 'Pegawai::deleteBerkas');
});

//khusus admin dan operator
$routes->group('AdminPegawai', ['filter' => 'auth'], function ($routes) {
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

$routes->group('laporan-harian', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'LaporanHarian::index');
    $routes->get('form', 'LaporanHarian::form');
    $routes->get('form/(:num)', 'LaporanHarian::form/$1');
    $routes->post('save', 'LaporanHarian::save');
    $routes->post('delete', 'LaporanHarian::delete');
    $routes->post('cetakPDF', 'LaporanHarian::cetakPDF');
});

$routes->group('laporan-bawahan', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'LaporanHarian::semuaPegawai');
});

$routes->group('cuti', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Cuti::index');
    $routes->get('detail/(:num)', 'Cuti::detail/$1');

    $routes->get('form', 'Cuti::form');
    $routes->post('store', 'Cuti::store');
    
    $routes->get('form-edit/(:num)', 'Cuti::formEdit/$1');
    $routes->post('update/(:num)', 'Cuti::update/$1');
    
    $routes->post('upload-lampiran/(:num)', 'Cuti::uploadLampiran/$1');

    // persetujuan
    $routes->GET('persetujuan', 'Cuti::persetujuan');
    $routes->GET('persetujuan/(:num)', 'Cuti::persetujuanDetail/$1');
    $routes->POST('persetujuan/(:num)', 'Cuti::prosesPersetujuan/$1');
    
    $routes->POST('persetujuan/proses', 'Cuti::prosesPersetujuan');

    // pembatalan
    $routes->POST('batal/(:num)', 'Cuti::batal/$1');

    $routes->get('cetak/(:num)', 'Cuti::cetakCuti/$1');

});

$routes->group('riwayat-pendidikan', ['filter' => 'auth'], function ($routes) {
    $routes->post('store', 'RiwayatPendidikan::store');        
    $routes->post('delete/(:num)', 'RiwayatPendidikan::delete/$1'); 
    $routes->post('update', 'RiwayatPendidikan::update');    
});

$routes->group('riwayat-sk', ['filter' => 'auth'], function ($routes) {
    $routes->post('store', 'RiwayatSk::store');        
    $routes->post('delete/(:num)', 'RiwayatSk::delete/$1'); 
    $routes->post('update', 'RiwayatSk::update');    
});

$routes->group('riwayat-pelatihan', ['filter' => 'auth'], function ($routes) {
    $routes->post('store', 'RiwayatPelatihan::store');
    $routes->post('update', 'RiwayatPelatihan::update');
    $routes->post('delete/(:num)', 'RiwayatPelatihan::delete/$1');
});

$routes->group('berkas-pegawai', ['filter' => 'auth'], function ($routes) {
    $routes->post('store', 'BerkasPegawai::store');
    $routes->post('update', 'BerkasPegawai::update');
    $routes->post('delete/(:num)', 'BerkasPegawai::delete/$1');
    $routes->get('download/(:num)', 'BerkasPegawai::download/$1');
});


$routes->group('admin/jabatan', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'Jabatan::index');
    $routes->post('store', 'Jabatan::store');
    $routes->post('delete/(:num)', 'Jabatan::delete/$1');
});

$routes->group('admin/unit-kerja', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'UnitKerja::index');
    $routes->post('store', 'UnitKerja::store');
    $routes->get('relasi/(:num)', 'UnitKerja::relasi/$1');
    $routes->post('delete/(:num)', 'UnitKerja::delete/$1');
});

$routes->group('admin/hari-libur', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'HariLibur::index'); // tampilkan daftar hari libur
    $routes->post('store', 'HariLibur::store'); // tambah/ubah hari libur
    $routes->post('delete/(:num)', 'HariLibur::delete/$1'); // hapus hari libur
});

$routes->group('admin/laporan-harian', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'AdminLaporanHarian::index');
    // $routes->get('form', 'AdminLaporanHarian::form');
    // $routes->get('form/(:num)', 'AdminLaporanHarian::form/$1');
    // $routes->post('save', 'AdminLaporanHarian::save');
    // $routes->post('delete', 'AdminLaporanHarian::delete');
    // form pilih & generate PDF laporan harian
    $routes->get('cetak', 'AdminLaporanHarian::cetakForm');
    $routes->post('cetakPDF', 'AdminLaporanHarian::cetakPDF');
});

$routes->group('admin/pegawai', ['filter' => 'auth'], function ($routes) {
    $routes->GET('', 'AdminPegawai::index');
    $routes->GET('export-excel', 'AdminPegawai::exportExcel');
    $routes->GET('export-excel-lengkap', 'AdminPegawai::exportExcelLengkap');
    $routes->GET('form', 'AdminPegawai::form'); // tambah
    $routes->GET('form/(:num)', 'AdminPegawai::form/$1'); // edit
    $routes->GET('absensi-policy/(:num)', 'AdminPegawai::formAbsensiPolicy/$1');
    $routes->POST('absensi-policy/(:num)', 'AdminPegawai::saveAbsensiPolicy/$1');
    $routes->POST('save', 'AdminPegawai::save');
    $routes->POST('delete/(:num)', 'AdminPegawai::delete/$1');
    $routes->POST('activate/(:num)', 'AdminPegawai::activate/$1');
    $routes->GET('detil/(:num)', 'AdminPegawai::detil/$1');
    $routes->POST('upload', 'AdminPegawai::upload');
    $routes->POST('delete-berkas/(:num)', 'AdminPegawai::deleteBerkas/$1');
    $routes->GET('import', 'AdminPegawai::formImport');
    $routes->POST('import', 'AdminPegawai::import');
});

$routes->group('admin/cuti', ['filter' => 'auth'], function ($routes) {
    $routes->GET('', 'AdminCuti::index');
    $routes->GET('detail/(:num)', 'AdminCuti::detail/$1');
    $routes->post('catat-eksternal', 'AdminCuti::catatEksternal');
    $routes->get('hitung-hari', 'AdminCuti::hitungHariCuti');
    $routes->post('pengaturan', 'AdminCuti::simpanPengaturan');
    $routes->post('jenis-cuti/save', 'AdminCuti::saveJenisCuti');
    $routes->post('jenis-cuti/delete/(:num)', 'AdminCuti::deleteJenisCuti/$1');
    $routes->get('rekap', 'AdminCuti::rekap');
});

$routes->group('admin/pengaturan-struktur', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'PengaturanStruktur::index');
    $routes->post('save', 'PengaturanStruktur::save');
    $routes->get('delete/(:num)', 'PengaturanStruktur::delete/$1');
    $routes->post('plt/save', 'PengaturanStruktur::savePlt');
    $routes->post('plt/nonaktif/(:num)', 'PengaturanStruktur::nonaktifkanPlt/$1');
    $routes->post('plt/alihkan-cuti/(:num)', 'PengaturanStruktur::alihkanCutiPlt/$1');
});

$routes->group('admin/sisa-cuti', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'SisaCuti::index');
    $routes->get('index', 'SisaCuti::index');
    $routes->get('form', 'SisaCuti::form');
    $routes->post('save', 'SisaCuti::save');
    
    $routes->get('edit/(:num)', 'SisaCuti::edit/$1');
    $routes->post('update/(:num)', 'SisaCuti::update/$1');

    $routes->get('delete/(:num)', 'SisaCuti::delete/$1');

    $routes->post('generate-awal', 'SisaCuti::generateAwal');
    $routes->get('download', 'SisaCuti::download');
});

$routes->get('admin/rekap-cuti', 'SisaCuti::rekap', ['filter' => 'auth']);

$routes->group('admin/data-tunjangan', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'PegawaiTunjangan::index');
    $routes->post('store', 'PegawaiTunjangan::store');
    $routes->post('delete/(:num)', 'PegawaiTunjangan::delete/$1');
    $routes->get('riwayat/(:num)', 'PegawaiTunjangan::riwayat/$1');
    $routes->post('riwayat/delete/(:num)', 'PegawaiTunjangan::deleteRiwayat/$1');
});

$routes->group('admin/periode-penggajian', ['filter' => 'auth'], function ($routes) {

    // CRUD
    $routes->get('/', 'PeriodePenggajian::index');
    $routes->get('form', 'PeriodePenggajian::form');
    $routes->get('form/(:num)', 'PeriodePenggajian::form/$1');
    $routes->post('save', 'PeriodePenggajian::save');
    $routes->post('delete/(:num)', 'PeriodePenggajian::delete/$1');

    // Monitoring
    $routes->get('monitoring/(:num)', 'PeriodePenggajian::monitoring/$1');

    // Rekap Kehadiran
    $routes->get('monitoring/(:num)/kehadiran', 'PeriodePenggajian::rekapKehadiran/$1');
    $routes->post('monitoring/(:num)/kehadiran/generate', 'PeriodePenggajian::generateKehadiran/$1');
    $routes->post('monitoring/(:num)/kehadiran/cetak', 'PeriodePenggajian::cetakRekapKehadiran/$1' );

    // Rekap Tukin
    $routes->get('monitoring/(:num)/tukin', 'PeriodePenggajian::rekapTukin/$1');
    $routes->post('monitoring/(:num)/tukin/generate', 'PeriodePenggajian::generateTukin/$1');
    $routes->post('monitoring/(:num)/tukin/cetak', 'PeriodePenggajian::cetakRekapTukin/$1' );
    $routes->post('monitoring/(:num)/tukin/rapel', 'PeriodePenggajian::simpanRapelTukin/$1');
    $routes->get('monitoring/(:num)/tukin/koreksi/(:num)', 'PeriodePenggajian::koreksiTukin/$1/$2');
    $routes->post('monitoring/(:num)/tukin/koreksi/(:num)', 'PeriodePenggajian::simpanKoreksiTukin/$1/$2');

    // Rekap Uang Makan
    $routes->get('monitoring/(:num)/uang-makan', 'PeriodePenggajian::rekapUangMakan/$1');
    $routes->post('monitoring/(:num)/uang-makan/generate', 'PeriodePenggajian::generateUangMakan/$1');
    $routes->post('monitoring/(:num)/uang-makan/cetak', 'PeriodePenggajian::cetakRekapUangMakan/$1' );


    // Finalisasi
    $routes->post('finalisasi/(:num)', 'PeriodePenggajian::finalisasi/$1');
});
