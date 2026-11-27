  <?php 
  $totalSegments = service('uri')->getTotalSegments();
  $uri1 = $totalSegments >= 1 ? service('uri')->getSegment(1) : ''; 
  $uri2 = $totalSegments >= 2 ? service('uri')->getSegment(2) : '';
  ?>


<!-- Dashboard -->
<div class="nav-item">
    <a href="<?= site_url('/dashboard') ?>" class="nav-link <?= $uri1=='dashboard' ? 'active' : '' ?>">
    <i class="bi bi-house-door"></i><span class="label">Dashboard</span>
    </a>
</div>


<!-- Surat masuk-->
<div class="nav-item">
    <a href="<?= site_url('suratmasuk') ?>" class="nav-link <?= $uri1=='suratmasuk' ? 'active' : '' ?>">
    <i class="bi-inbox"></i><span class="label">Surat Masuk</span>
    <?php if ((int) ($suratMasukNewCount ?? 0) > 0): ?><span class="menu-new-badge"><?= (int) $suratMasukNewCount ?></span><?php endif; ?>
    </a>
</div>
<!-- Surat Keluar-->
<div class="nav-item">
    <a href="<?= site_url('suratkeluar') ?>" class="nav-link <?= $uri1=='suratkeluar' ? 'active' : '' ?>">
    <i class="bi-send"></i><span class="label">Surat Keluar</span>
    <?php if ((int) ($suratKeluarNewCount ?? 0) > 0): ?><span class="menu-new-badge"><?= (int) $suratKeluarNewCount ?></span><?php endif; ?>
    </a>
</div>
<!-- Agenda Kegiatan -->
<div class="nav-item">
    <a href="<?= site_url('agenda-kegiatan') ?>" class="nav-link <?= $uri1=='agenda-kegiatan' ? 'active' : '' ?>">
    <i class="bi bi-calendar-event"></i><span class="label">Agenda Kegiatan</span>
    <?php if ((int) ($kegiatanNewCount ?? 0) > 0): ?><span class="menu-new-badge"><?= (int) $kegiatanNewCount ?></span><?php endif; ?>
    </a>
</div>


<!-- gudang Arsip -->
<div class="nav-item">
    <a href="<?= site_url('arsipgudang') ?>" class="nav-link <?= $uri1=='arsipgudang' ? 'active' : '' ?>">
    <i class="bi bi-archive"></i><span class="label">Gudang Arsip</span>
    <?php if ((int) ($arsipNewCount ?? 0) > 0): ?><span class="menu-new-badge"><?= (int) $arsipNewCount ?></span><?php endif; ?>
    </a>
</div>

<!-- Daftar Informasi Publik -->
<div class="nav-item">
    <a href="<?= site_url('daftar-informasi') ?>" class="nav-link <?= $uri1=='daftar-informasi' ? 'active' : '' ?>">
    <i class="bi bi-table"></i><span class="label">Daftar Informasi</span>
    <?php if ((int) ($daftarInformasiNewCount ?? 0) > 0): ?><span class="menu-new-badge"><?= (int) $daftarInformasiNewCount ?></span><?php endif; ?>
    </a>
</div>

<!-- Produk Hukum -->
<div class="nav-item">
    <a href="<?= site_url('produkhukum') ?>" class="nav-link <?= $uri1=='produkhukum' ? 'active' : '' ?>">
    <i class="bi bi-file-earmark-text"></i><span class="label">Produk Hukum</span>
    <?php if ((int) ($produkHukumNewCount ?? 0) > 0): ?><span class="menu-new-badge"><?= (int) $produkHukumNewCount ?></span><?php endif; ?>
    </a>
</div>

<!-- Perjadin -->
<div class="nav-item">
    <a href="<?= site_url('perjadin') ?>" class="nav-link <?= $uri1=='perjadin' ? 'active' : '' ?>">
    <i class="bi bi-briefcase"></i><span class="label">Perjalanan Dinas</span>
    <?php if ((int) ($perjadinNewCount ?? 0) > 0): ?><span class="menu-new-badge"><?= (int) $perjadinNewCount ?></span><?php endif; ?>
    </a>
</div>

<!-- Jadwal Piket -->
<div class="nav-item">
    <a href="<?= site_url('jadwal-piket') ?>" class="nav-link <?= $uri1=='jadwal-piket' ? 'active' : '' ?>">
    <i class="bi <?= $uri1=='jadwal-piket' ? 'bi-record-circle' : 'bi-calendar-week' ?>"></i><span class="label">Jadwal Piket</span>
    </a>
</div>

<!-- Tools -->
<div class="nav-item">
    <a class="nav-link d-flex align-items-center <?= in_array($uri1,['wallpaper','wallpaper-studio','backdrop','watermark','website-tools']) ? '' : 'collapsed' ?>"
        data-bs-toggle="collapse"
        href="#menuTools"
        aria-expanded="<?= in_array($uri1,['wallpaper','wallpaper-studio','backdrop','watermark','website-tools']) ? 'true' : 'false' ?>">
    <i class="bi bi-tools"></i><span class="label">Tools</span>
    <i class="bi bi-chevron-right arrow"></i>
    </a>

    <div class="collapse submenu <?= in_array($uri1,['wallpaper','wallpaper-studio','backdrop','watermark','website-tools']) ? 'show' : '' ?>"
        id="menuTools"
        data-bs-parent="#sidebar">
    <a href="<?= site_url('backdrop') ?>" class="nav-link <?= in_array($uri1, ['wallpaper','wallpaper-studio','backdrop']) ? 'active' : '' ?>">
        <i class="bi <?= in_array($uri1, ['wallpaper','wallpaper-studio','backdrop']) ? 'bi-record-circle' : 'bi-circle' ?>"></i>Backdrop
    </a>
    <a href="<?= site_url('watermark') ?>" class="nav-link <?= $uri1=='watermark' ? 'active' : '' ?>">
        <i class="bi <?= $uri1=='watermark' ? 'bi-record-circle' : 'bi-circle' ?>"></i>Watermark
    </a>

    </div>

    <div class="sidebar-popout" aria-hidden="true">
    <a href="<?= site_url('backdrop') ?>" class="nav-link <?= in_array($uri1, ['wallpaper','wallpaper-studio','backdrop']) ? 'active' : '' ?>">
        <i class="bi <?= in_array($uri1, ['wallpaper','wallpaper-studio','backdrop']) ? 'bi-record-circle' : 'bi-circle' ?>"></i>Backdrop
    </a>
    <a href="<?= site_url('watermark') ?>" class="nav-link <?= $uri1=='watermark' ? 'active' : '' ?>">
        <i class="bi <?= $uri1=='watermark' ? 'bi-record-circle' : 'bi-circle' ?>"></i>Watermark
    </a>

    </div>
</div>

<?php
  $isLayarDisplayActive = ($uri1 === 'admin' && $uri2 === 'layar_display');
  $isBukuTamuActive = ($uri1 === 'admin_buku_tamu');
  $isPermohonanInformasiActive = ($uri1 === 'permohonan-informasi');
  $isLayananPublikActive = $isLayarDisplayActive || $isBukuTamuActive || $isPermohonanInformasiActive;
?>
<!-- Layanan Publik -->
<div class="nav-item">
    <a class="nav-link d-flex align-items-center <?= $isLayananPublikActive ? '' : 'collapsed' ?>"
        data-bs-toggle="collapse"
        href="#menuLayananPublik"
        aria-expanded="<?= $isLayananPublikActive ? 'true' : 'false' ?>">
    <i class="bi bi-broadcast"></i><span class="label">Layanan Publik</span>
    <i class="bi bi-chevron-right arrow"></i>
    </a>

    <div class="collapse submenu <?= $isLayananPublikActive ? 'show' : '' ?>"
        id="menuLayananPublik"
        data-bs-parent="#sidebar">
      <a href="<?= site_url('admin/layar_display') ?>" class="nav-link <?= $isLayarDisplayActive ? 'active' : '' ?>">
          <i class="bi <?= $isLayarDisplayActive ? 'bi-record-circle' : 'bi-circle' ?>"></i><span class="label ms-1">Layar Display</span>
      </a>
      <a href="<?= site_url('admin_buku_tamu') ?>" class="nav-link <?= $isBukuTamuActive ? 'active' : '' ?>">
          <i class="bi <?= $isBukuTamuActive ? 'bi-record-circle' : 'bi-circle' ?>"></i><span class="label ms-1">Buku Tamu</span>
      </a>
      <a href="<?= site_url('permohonan-informasi') ?>" class="nav-link <?= $isPermohonanInformasiActive ? 'active' : '' ?>">
          <i class="bi <?= $isPermohonanInformasiActive ? 'bi-record-circle' : 'bi-circle' ?>"></i><span class="label ms-1">Permohonan Informasi</span>
          <?php if ((int) ($permohonanInformasiNewCount ?? 0) > 0): ?><span class="menu-new-badge"><?= (int) $permohonanInformasiNewCount ?></span><?php endif; ?>
      </a>
    </div>

    <div class="sidebar-popout" aria-hidden="true">
      <a href="<?= site_url('admin/layar_display') ?>" class="nav-link <?= $isLayarDisplayActive ? 'active' : '' ?>">
          <i class="bi <?= $isLayarDisplayActive ? 'bi-record-circle' : 'bi-circle' ?>"></i><span class="label ms-1">Layar Display</span>
      </a>
      <a href="<?= site_url('admin_buku_tamu') ?>" class="nav-link <?= $isBukuTamuActive ? 'active' : '' ?>">
          <i class="bi <?= $isBukuTamuActive ? 'bi-record-circle' : 'bi-circle' ?>"></i><span class="label ms-1">Buku Tamu</span>
      </a>
      <a href="<?= site_url('permohonan-informasi') ?>" class="nav-link <?= $isPermohonanInformasiActive ? 'active' : '' ?>">
          <i class="bi <?= $isPermohonanInformasiActive ? 'bi-record-circle' : 'bi-circle' ?>"></i><span class="label ms-1">Permohonan Informasi</span>
          <?php if ((int) ($permohonanInformasiNewCount ?? 0) > 0): ?><span class="menu-new-badge"><?= (int) $permohonanInformasiNewCount ?></span><?php endif; ?>
      </a>
    </div>
</div>



<?php if (session('level') === 'operator'): ?>
<?php
  $isHariLiburActive = ($uri1 === 'admin' && $uri2 === 'hari-libur');
  $isMasterDataOperatorActive = in_array($uri1, ['jenispemilu', 'klasifikasiarsip', 'jrakpu'], true) || $isHariLiburActive;
?>
<!--MASTER DATA -->
<div class="nav-item">
    <a class="nav-link d-flex align-items-center <?= $isMasterDataOperatorActive ? '' : 'collapsed' ?>"
        data-bs-toggle="collapse"
        href="#menuMasterMember"
        aria-expanded="<?= $isMasterDataOperatorActive ? 'true' : 'false' ?>">
    <i class="bi bi-database"></i><span class="label">Master Data</span>
    <i class="bi bi-chevron-right arrow"></i>
    </a>

    <div class="collapse submenu <?= $isMasterDataOperatorActive ? 'show' : '' ?>"
        id="menuMasterMember"
        data-bs-parent="#sidebar">
    <a href="<?= site_url('admin/hari-libur') ?>" class="nav-link <?= $isHariLiburActive ? 'active' : '' ?>">
        <i class="bi <?= $isHariLiburActive ? 'bi-record-circle' : 'bi-circle' ?>"></i><span class="label ms-1">Hari Libur</span>
    </a>
    <a href="<?= site_url('klasifikasiarsip') ?>" class="nav-link <?= $uri1=='klasifikasiarsip' ? 'active' : '' ?>">
        <i class="bi <?= $uri1=='klasifikasiarsip' ? 'bi-record-circle' : 'bi-circle' ?>"></i><span class="label ms-1">Klasifikasi</span>
    </a>
    <a href="<?= site_url('jenispemilu') ?>" class="nav-link <?= $uri1=='jenispemilu' ? 'active' : '' ?>">
        <i class="bi <?= $uri1=='jenispemilu' ? 'bi-record-circle' : 'bi-circle' ?>"></i><span class="label ms-1">Jenis Pemilu</span>
    </a>
    <a href="<?= site_url('jrakpu') ?>" class="nav-link <?= $uri1=='jrakpu' ? 'active' : '' ?>">
        <i class="bi <?= $uri1=='jrakpu' ? 'bi-record-circle' : 'bi-circle' ?>"></i><span class="label ms-1">JRA KPU</span>
    </a>
    </div>

    <div class="sidebar-popout" aria-hidden="true">
    <a href="<?= site_url('admin/hari-libur') ?>" class="nav-link <?= $isHariLiburActive ? 'active' : '' ?>">
        <i class="bi <?= $isHariLiburActive ? 'bi-record-circle' : 'bi-circle' ?>"></i>Hari Libur
    </a>
    <a href="<?= site_url('klasifikasiarsip') ?>" class="nav-link <?= $uri1=='klasifikasiarsip' ? 'active' : '' ?>">
        <i class="bi <?= $uri1=='klasifikasiarsip' ? 'bi-record-circle' : 'bi-circle' ?>"></i>Klasifikasi
    </a>
    <a href="<?= site_url('jenispemilu') ?>" class="nav-link <?= $uri1=='jenispemilu' ? 'active' : '' ?>">
        <i class="bi <?= $uri1=='jenispemilu' ? 'bi-record-circle' : 'bi-circle' ?>"></i>Jenis Pemilu
    </a>
    <a href="<?= site_url('jrakpu') ?>" class="nav-link <?= $uri1=='jrakpu' ? 'active' : '' ?>">
        <i class="bi <?= $uri1=='jrakpu' ? 'bi-record-circle' : 'bi-circle' ?>"></i>JRA KPU
    </a>
    </div>
</div>
<?php endif; ?>
