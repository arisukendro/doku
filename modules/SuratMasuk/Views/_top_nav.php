<div class="sm-head d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <div>
    <?php
      $uri = service('uri');
      $isIndexSuratMasuk = $uri->getSegment(1) === 'suratmasuk' && empty($uri->getSegment(2));
      $titleClass = $isIndexSuratMasuk ? 'text-white' : 'text-dark';
      $subClass = $isIndexSuratMasuk ? 'sm-head-sub' : 'text-dark';
    ?>
    <h5 class="me-auto mb-1">
      <a href="<?= site_url('suratmasuk') ?>" class="text-decoration-none <?= $titleClass ?> d-inline-flex align-items-center gap-2">
        <i class="bi bi-inbox"></i>
        <span>Surat Masuk</span>
      </a>
    </h5>
    <small class="<?= $subClass ?>">Pengelolaan surat masuk dan disposisi internal</small>
  </div>

  <?php if (((string) session('level') === 'admin' || has_legacy_operator_access() || has_app_role('operator_surat_masuk')) && $isIndexSuratMasuk): ?>

  <div class="d-flex gap-2">
    <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalTambah">
      <i class="bi bi-plus-circle"></i> Baru
    </button>
    <button class="btn btn-outline-light" data-bs-toggle="modal"  data-bs-target="#modalPrint">
      <i class="bi bi-printer"></i> Katalog
    </button>

  </div>
  <?php endif ?>
</div>
