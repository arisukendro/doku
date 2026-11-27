<?php 
  $uri1 = 'admin'; 
  $totalSegments = service('uri')->getTotalSegments();
  $uri2 = $totalSegments >= 2 ? service('uri')->getSegment(2) : '';
  $uriMember = $totalSegments >= 1 ? service('uri')->getSegment(1) : '';
  $isToolsActive = in_array($uriMember, ['website-tools'], true);
?>

<div class="card mt-2">
    <div class="sidebar-section mt-3 mb-2 px-3">
        <div class="text-uppercase small fw-semibold text-danger mb-1">Super User</div>
        <hr class="mt-0 mb-2 opacity-25">
    </div>


     <!-- Pegawai -->
    <div class="nav-item">
        <a href="<?= site_url('admin/pegawai') ?>" class="nav-link <?=$uri2=='pegawai' ? 'active' : '' ?>">
            <i class="bi <?= $uri2=='pegawai' ? 'bi-record-circle' : 'bi-person-badge' ?>"></i> Data Pegawai
        </a>
    </div>
    
    <!-- Lokasi Unit Kerja -->
    <div class="nav-item">
        <a href="<?= site_url('admin/lokasi-unit-kerja') ?>" class="nav-link <?=$uri2=='lokasi-unit-kerja' ? 'active' : '' ?>">
            <i class="bi <?= $uri2=='lokasi-unit-kerja' ? 'bi-record-circle' : 'bi-building' ?>"></i> Lokasi Unit Kerja
        </a>
    </div>

    <!-- pengaturan-aplikasi -->
    <div class="nav-item">
        <a href="<?= site_url('admin/pengaturan-aplikasi') ?>" class="nav-link <?=$uri2=='pengaturan-aplikasi' ? 'active' : '' ?>">
            <i class="bi <?= $uri2=='pengaturan-aplikasi' ? 'bi-record-circle' : 'bi-building' ?>"></i> Pengaturan Aplikasi
        </a>
    </div>

    <!-- User -->
    <div class="nav-item">
        <a href="<?= site_url('admin/user') ?>" class="nav-link <?=$uri2=='user' ? 'active' : '' ?>">
            <i class="bi <?= $uri2=='user' ? 'bi-record-circle' : 'bi-people-fill' ?>"></i> Data User
        </a>
    </div>

    <!-- Dokumentasi -->
    <div class="nav-item">
        <a href="<?= site_url('dokumentasi') ?>" class="nav-link <?= $uriMember=='dokumentasi' ? 'active' : '' ?>">
            <i class="bi <?= $uriMember=='dokumentasi' ? 'bi-record-circle' : 'bi-journal-text' ?>"></i> Dokumentasi
        </a>
    </div>

    <div class="nav-item">
        <a href="<?= site_url('jadwal-piket') ?>" class="nav-link <?= $uriMember=='jadwal-piket' ? 'active' : '' ?>">
            <i class="bi <?= $uriMember=='jadwal-piket' ? 'bi-record-circle' : 'bi-calendar-week' ?>"></i> Jadwal Piket
        </a>
    </div>

    <div class="nav-item">
        <a class="nav-link d-flex align-items-center <?= $isToolsActive ? '' : 'collapsed' ?>"
            data-bs-toggle="collapse"
            href="#menuToolsSuper"
            aria-expanded="<?= $isToolsActive ? 'true' : 'false' ?>">
            <i class="bi bi-tools"></i><span class="label">Tools</span>
            <i class="bi bi-chevron-right arrow"></i>
        </a>

        <div class="collapse submenu <?= $isToolsActive ? 'show' : '' ?>" id="menuToolsSuper" data-bs-parent="#sidebar">
            <a href="<?= site_url('website-tools') ?>" class="nav-link <?= $uriMember=='website-tools' ? 'active' : '' ?>">
                <i class="bi <?= $uriMember=='website-tools' ? 'bi-record-circle' : 'bi-circle' ?>"></i>Website Tools
            </a>
        </div>
    </div>

</div>
