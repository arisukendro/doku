<?= $this->extend('layout/master') ?>
<?= $this->section('content') ?>

<a href="<?= site_url('produkhukum') ?>" class="btn btn-secondary mb-3">
  <i class="bi bi-arrow-left-circle"></i> Kembali ke Daftar 
</a>

<h4 class="mb-3">Detil Produk Hukum</h4>

<div class="row g-3 mb-4">
  <div class="col-md-6">
    <div class="mb-2">
      <i class="bi bi-card-text me-2"></i><strong>Judul:</strong> <?= esc($produk['judul']) ?>
    </div>
    <div class="mb-2">
      <i class="bi bi-hash me-2"></i><strong>Nomor:</strong> <?= esc($produk['nomor']) ?>
    </div>
    <div class="mb-2">
      <i class="bi bi-tags me-2"></i><strong>Kategori:</strong> <?= esc($produk['kategori_nama']) ?>
    </div>
  </div>

  <div class="col-md-6">
    <div class="mb-2">
      <i class="bi bi-calendar-event me-2"></i><strong>Tanggal:</strong> <?= date('d-m-Y', strtotime($produk['tanggal'])) ?>
    </div>
    <?php if (!empty($produk['tags'])): ?>
      <div class="mb-2">
        <i class="bi bi-tag me-2"></i><strong>Tags:</strong>
        <?php foreach (explode(',', $produk['tags']) as $tag): ?>
          <span class="badge bg-info text-dark me-1"><?= trim($tag) ?></span>
        <?php endforeach ?>
      </div>
    <?php endif ?>
  </div>
</div>

<h5 class="mt-4">Dokumen Lampiran:</h5>

<?php if (empty($files)): ?>
  <p class="text-muted">Belum ada dokumen yang diunggah.</p>
<?php else: ?>
  <ul class="list-group">
    <?php foreach ($files as $f): ?>
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <div>
          <strong><?= esc($f['nama']) ?></strong><span class="text-primary fw-normal px-2 py-2 small">
      .<?= pathinfo($f['file'], PATHINFO_EXTENSION) ?>
    </span>
        </div>
        <a href="<?= base_url($f['path'] . $f['file']) ?>" target="_blank" class="btn btn-sm btn-success">
          <i class="bi bi-download"></i> Unduh
        </a>
      </li>
    <?php endforeach ?>
  </ul>
<?php endif ?>

<?= $this->endSection() ?>
