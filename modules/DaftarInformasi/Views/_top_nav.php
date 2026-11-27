<?php
  $uri = service('uri');
  $isIndexDip = $uri->getSegment(1) === 'daftar-informasi' && empty($uri->getSegment(2));
  $isGrupPage = $uri->getSegment(1) === 'daftar-informasi' && $uri->getSegment(2) === 'grup';
  $isPreviewPage = $uri->getSegment(1) === 'daftar-informasi' && $uri->getSegment(2) === 'preview';
?>
<style>
  .dip-head {
    background: linear-gradient(135deg, #8a4b08 0%, #c86d14 58%, #f0a03a 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(138, 75, 8, 0.22);
  }
  .dip-head-title-link { color: #fff !important; }
</style>
<div class="dip-head mb-3 d-flex justify-content-between align-items-start flex-wrap gap-2">
  <div>
    <div>
      <h5 class="mb-1 d-flex align-items-center gap-2">
        <i class="bi bi-table"></i>
        <a href="<?= site_url('daftar-informasi') ?>" class="text-decoration-none dip-head-title-link">Daftar Informasi Publik</a>
      </h5>
      <small class="text-white-50">Pengelolaan item informasi publik, grup, berkas, dan retensi</small>
    </div>
  </div>
  <div class="d-flex gap-2 flex-wrap">

    <?php if (!empty($canManage)): ?>
      <?php if ($isIndexDip): ?>
        <a href="<?= site_url('daftar-informasi/item/tambah') ?>" class="btn btn-light">
          <i class="bi bi-plus-circle"></i> Baru
        </a>
      <?php endif; ?>
      <a href="<?= site_url('daftar-informasi/grup') ?>" class="btn <?= $isGrupPage ? 'btn-dark' : 'btn-outline-light' ?>">
        <i class="bi bi-diagram-3"></i> Kelola Grup
      </a>
    <?php endif; ?>
      
      <a href="<?= site_url('daftar-informasi/preview') ?>" class="btn <?= $isPreviewPage ? 'btn-dark' : 'btn-outline-light' ?>">
        <i class="bi bi-layout-text-window-reverse"></i> DIP
      </a>
  </div>
</div>
