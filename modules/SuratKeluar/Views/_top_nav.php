<!-- === TOMBOL AKSI === -->
<div class="sk-head d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <div>
    <?php
      $uri = service('uri');
      $isIndexSuratKeluar = $uri->getSegment(1) === 'suratkeluar' && empty($uri->getSegment(2));
      $titleClass = $isIndexSuratKeluar ? 'text-white' : 'text-dark';
      $subClass = $isIndexSuratKeluar ? 'sk-head-sub' : 'text-dark';
    ?>
    <h5 class="me-auto mb-1">
      <a href="<?= site_url('suratkeluar') ?>"
         class="text-decoration-none <?= $titleClass ?> d-inline-flex align-items-center gap-2">
        <i class="bi bi-send"></i>
        <span>Surat Keluar</span>
      </a>
    </h5>
    <small class="<?= $subClass ?>">Pengelolaan surat keluar dan lampiran naskah</small>
  </div>

  <?php if ($isIndexSuratKeluar): ?>

    <div class="d-flex gap-2 flex-wrap">
      <?php if ((string) session('level') === 'admin' || has_legacy_operator_access() || has_app_role('operator_surat_keluar')): ?>
        <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalTambah">
          <i class="bi bi-plus-circle"></i> Baru
        </button>
      <?php endif; ?>

      <a href="<?= site_url('klasifikasiarsip') ?>" class="btn btn-outline-light">
        <i class="bi bi-tags"></i> Klasifikasi Naskah
      </a>

      <?php if ((string) session('level') === 'admin' || has_legacy_operator_access() || has_app_role('operator_surat_keluar')): ?>
        <button class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#modalPrint">
          <i class="bi bi-printer"></i> Katalog
        </button>
      <?php endif; ?>
    </div>
  <?php endif ?>
</div>
