<?php 
  $uri1 = 'admin'; 
  $uri2 = service('uri')->getSegment(2);
  $uri3 = service('uri')->getTotalSegments() >= 3 ? service('uri')->getSegment(3) : '';
  $kepegawaianSegments = ['pegawai', 'laporan-harian', 'cuti', 'sisa-cuti', 'periode-penggajian'];
  $isKepegawaianActive = in_array($uri2, $kepegawaianSegments, true);
  $isCutiActive = in_array($uri2, ['cuti', 'sisa-cuti'], true);
  $uriMember = service('uri')->getSegment(1);
  $masterAdminSegments = ['hari-libur', 'jabatan', 'unit-kerja', 'data-tunjangan'];
  $isMasterAdminActive = in_array($uri2, $masterAdminSegments, true) || in_array($uriMember, ['klasifikasiarsip', 'jenispemilu', 'jrakpu'], true);
?>

<div class="card mt-2">
    <div class="sidebar-section mt-3 mb-2 px-3">
        <div class="text-uppercase small fw-semibold text-danger mb-1">Admin Area</div>
        <hr class="mt-0 mb-2 opacity-25">
    </div>

    <!-- Kepegawaian -->
    <div class="nav-item">
        <a class="nav-link d-flex align-items-center <?= $isKepegawaianActive ? '' : 'collapsed' ?>"
            data-bs-toggle="collapse" href="#menuPegawai"
            aria-expanded="<?= $isKepegawaianActive ? 'true' : 'false' ?>">
            <i class="bi bi-people"></i><span class="label">Kepegawaian</span>
            <i class="bi bi-chevron-right arrow"></i>
        </a>

        <div class="collapse submenu <?= $isKepegawaianActive ? 'show' : '' ?>"
            id="menuPegawai"
            data-bs-parent="#sidebar">

            <a href="<?= site_url('admin/pegawai') ?>" class="nav-link <?=$uri2=='pegawai' ? 'active' : '' ?>">
                <i class="bi <?= $uri2=='pegawai' ? 'bi-record-circle' : 'bi-person-badge' ?>"></i> Data Pegawai
            </a>

            <a href="<?= site_url('admin/laporan-harian') ?>" class="nav-link <?=$uri2=='laporan-harian' ? 'active' : '' ?>">
                <i class="bi <?= $uri2=='laporan-harian' ? 'bi-record-circle' : 'bi-journal-text' ?>"></i> Laporan Harian
            </a>

            <a href="<?= site_url('admin/cuti') ?>" class="nav-link <?= $isCutiActive ? 'active' : '' ?>">
                <i class="bi <?= $isCutiActive ? 'bi-record-circle' : 'bi-clock-history' ?>"></i> Cuti
            </a>

            <a href="<?= site_url('admin/periode-penggajian') ?>" class="nav-link <?=$uri2=='periode-penggajian' ? 'active' : '' ?>">
                <i class="bi <?= $uri2=='periode-penggajian' ? 'bi-record-circle' : 'bi-cash-coin' ?>"></i> Periode Penggajian
            </a>

        </div>
    </div>

    <!-- Absensi -->
    <div class="nav-item">
        <a class="nav-link d-flex align-items-center <?= in_array($uri2,['absensi','perangkat-pegawai','shifts','pegawai-shift','lokasi-unit-kerja']) ? '' : 'collapsed' ?>"
            data-bs-toggle="collapse" href="#menuAbsensi"
            aria-expanded="<?= in_array($uri2,['absensi','perangkat-pegawai','shifts','pegawai-shift','lokasi-unit-kerja']) ? 'true' : 'false' ?>">
            <i class="bi bi-clock"></i><span class="label">Absensi</span>
            <i class="bi bi-chevron-right arrow"></i>
        </a>

        <div class="collapse submenu <?= in_array($uri2,['absensi','perangkat-pegawai','shifts','pegawai-shift','lokasi-unit-kerja']) ? 'show' : '' ?>"
            id="menuAbsensi" data-bs-parent="#sidebar">

            <a href="<?= site_url('admin/absensi') ?>" class="nav-link <?= $uri2=='absensi' && $uri3!='wfa' ? 'active' : '' ?>">
                <i class="bi <?= $uri2=='absensi' && $uri3!='wfa' ? 'bi-record-circle' : 'bi-clipboard-data' ?>"></i> Rekapitulasi Absensi
            </a>

            <a href="<?= site_url('admin/absensi/wfa') ?>" class="nav-link <?= $uri2=='absensi' && $uri3=='wfa' ? 'active' : '' ?>">
                <i class="bi <?= $uri2=='absensi' && $uri3=='wfa' ? 'bi-record-circle' : 'bi-people' ?>"></i> Jadwal WFA
            </a>

            <a href="<?= site_url('admin/perangkat-pegawai') ?>" class="nav-link <?=$uri2=='perangkat-pegawai' ? 'active' : '' ?>">
                <i class="bi <?= $uri2=='perangkat-pegawai' ? 'bi-record-circle' : 'bi-phone' ?>"></i> Perangkat Pegawai
            </a>


            <?php if (session('level') === 'super'): ?>
            <a href="<?= site_url('admin/lokasi-unit-kerja') ?>" class="nav-link <?=$uri2=='lokasi-unit-kerja' ? 'active' : '' ?>">
                <i class="bi <?= $uri2=='lokasi-unit-kerja' ? 'bi-record-circle' : 'bi-geo-alt' ?>"></i> Lokasi Unit Kerja
            </a>
            <?php endif ?>

            <a href="<?= site_url('admin/pegawai-shift') ?>" class="nav-link <?=$uri2=='pegawai-shift' ? 'active' : '' ?>">
                <i class="bi <?= $uri2=='pegawai-shift' ? 'bi-record-circle' : 'bi-people' ?>"></i> Atur Shift Pegawai
            </a>
        </div>
    </div>


    <!--MASTER DATA ADMIN-->
    <div class="nav-item">
        <a class="nav-link d-flex align-items-center <?= $isMasterAdminActive ? '' : 'collapsed' ?>"
            data-bs-toggle="collapse"
            href="#menuMasterAdmin"
            aria-expanded="<?= $isMasterAdminActive ? 'true' : 'false' ?>">
            <i class="bi bi-database"></i><span class="label">Master Data</span>
            <i class="bi bi-chevron-right arrow"></i>
        </a>

        <div class="collapse submenu <?= $isMasterAdminActive ? 'show' : '' ?>"
            id="menuMasterAdmin"
            data-bs-parent="#sidebar">
            <a href="<?= site_url('admin/hari-libur') ?>" class="nav-link <?= $uri2=='hari-libur' ? 'active' : '' ?>">
                <i class="bi <?= $uri2=='hari-libur' ? 'bi-record-circle' : 'bi-circle' ?>"></i><span class="label ms-1">Hari Libur</span>
            </a>

             <a href="<?= site_url('admin/jabatan') ?>" class="nav-link <?= $uri2=='jabatan' ? 'active' : '' ?>">
                <i class="bi <?= $uri2=='jabatan' ? 'bi-record-circle' : 'bi-circle' ?>"></i><span class="label ms-1">Jabatan</span>
            </a>

            <a href="<?= site_url('admin/unit-kerja') ?>" class="nav-link <?= $uri2=='unit-kerja' ? 'active' : '' ?>">
                <i class="bi <?= $uri2=='unit-kerja' ? 'bi-record-circle' : 'bi-circle' ?>"></i><span class="label ms-1">Unit Kerja</span>
            </a>

            <a href="<?= site_url('klasifikasiarsip') ?>" class="nav-link <?= $uriMember=='klasifikasiarsip' ? 'active' : '' ?>">
                <i class="bi <?= $uriMember=='klasifikasiarsip' ? 'bi-record-circle' : 'bi-circle' ?>"></i><span class="label ms-1">Klasifikasi</span>
            </a>

            <a href="<?= site_url('jenispemilu') ?>" class="nav-link <?= $uriMember=='jenispemilu' ? 'active' : '' ?>">
                <i class="bi <?= $uriMember=='jenispemilu' ? 'bi-record-circle' : 'bi-circle' ?>"></i><span class="label ms-1">Jenis Pemilu</span>
            </a>
            <a href="<?= site_url('jrakpu') ?>" class="nav-link <?= $uriMember=='jrakpu' ? 'active' : '' ?>">
                <i class="bi <?= $uriMember=='jrakpu' ? 'bi-record-circle' : 'bi-circle' ?>"></i><span class="label ms-1">Retensi Arsip</span>
            </a>

        </div>

        <div class="sidebar-popout" aria-hidden="true">
            <a href="<?= site_url('admin/hari-libur') ?>" class="nav-link <?= $uri1=='admin/hari-libur' ? 'active' : '' ?>">
                <i class="bi <?= $uri1=='hari-libur' ? 'bi-record-circle' : 'bi-circle' ?>"></i>Hari Libur
            </a>

            <a href="<?= site_url('admin/jabatan') ?>" class="nav-link <?= $uri1=='admin/jabatan' ? 'active' : '' ?>">
                <i class="bi <?= $uri1=='jabatan' ? 'bi-record-circle' : 'bi-circle' ?>"></i>Jabatan
            </a>
            
            <a href="<?= site_url('admin/pengaturan-struktur') ?>" class="nav-link <?= $uri1=='admin/pengaturan-struktur' ? 'active' : '' ?>">
                <i class="bi <?= $uri1=='pengaturan-struktur' ? 'bi-record-circle' : 'bi-circle' ?>"></i>Pengaturan Struktur
            </a>


            <a href="<?= site_url('admin/unit-kerja') ?>" class="nav-link <?= $uri1=='admin/unit-kerja' ? 'active' : '' ?>">
                <i class="bi <?= $uri1=='unit-kerja' ? 'bi-record-circle' : 'bi-circle' ?>"></i>Unit Kerja
            </a>

            <a href="<?= site_url('klasifikasiarsip') ?>" class="nav-link <?= $uriMember=='klasifikasiarsip' ? 'active' : '' ?>">
                <i class="bi <?= $uriMember=='klasifikasiarsip' ? 'bi-record-circle' : 'bi-circle' ?>"></i>Klasifikasi
            </a>

            <a href="<?= site_url('jenispemilu') ?>" class="nav-link <?= $uriMember=='jenispemilu' ? 'active' : '' ?>">
                <i class="bi <?= $uriMember=='jenispemilu' ? 'bi-record-circle' : 'bi-circle' ?>"></i>Jenis Pemilu
            </a>
            <a href="<?= site_url('jrakpu') ?>" class="nav-link <?= $uriMember=='jrakpu' ? 'active' : '' ?>">
                <i class="bi <?= $uriMember=='jrakpu' ? 'bi-record-circle' : 'bi-circle' ?>"></i>Retensi Arsip
            </a>
            <a href="<?= site_url('admin/data-tunjangan') ?>" class="nav-link <?= $uri2=='data-tunjangan' ? 'active' : '' ?>">
                <i class="bi <?= $uri2=='data-tunjangan' ? 'bi-record-circle' : 'bi-circle' ?>"></i>Data Tunjangan
            </a>
            
        </div>
    </div>

    <!-- User -->
    <div class="nav-item">
        <a href="<?= site_url('admin/user') ?>" class="nav-link <?=$uri2=='user' ? 'active' : '' ?>">
            <i class="bi <?= $uri2=='user' ? 'bi-record-circle' : 'bi-people-fill' ?>"></i> Data User
        </a>
    </div>


    <!-- Dokumentasi -->
    <!-- <div class="nav-item">
        <a href="<?= site_url('dokumentasi') ?>" class="nav-link <?= $uriMember=='dokumentasi' ? 'active' : '' ?>">
        <i class="bi bi-journal-text"></i><span class="label">Dokumentasi</span>
        </a>
    </div> -->
</div>
