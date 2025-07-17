<?= $this->extend('layout/master') ?>
<?= $this->section('content') ?>
<?= view('layout/flash') ?>

<a href="<?= site_url('suratkeluar') ?>" class="btn btn-secondary mb-3">
  <i class="bi bi-arrow-left-circle"></i> Kembali ke Daftar 
</a>

<h4 class="mb-3"><?= esc($surat['perihal']) ?></h4>

<div class="row text-muted mb-4">
  <div class="col-md-4 mb-2">
    <i class="bi bi-person-fill"></i> <strong>Tujuan:</strong> <?= esc($surat['tujuan']) ?>
  </div>
  <div class="col-md-4 mb-2">
    <i class="bi bi-hash"></i> <strong>Nomor Surat:</strong> <?= esc($surat['nomor_surat']) ?>
  </div>
  <div class="col-md-4 mb-2">
    <i class="bi bi-journal-text"></i> <strong>No. Register:</strong> <?= esc($surat['no_register']) ?>
  </div>
  <div class="col-md-4 mb-2">
    <i class="bi bi-calendar-check"></i> <strong>Tanggal Surat:</strong> <?= date('d-m-Y', strtotime($surat['tanggal_surat'])) ?>
  </div>
  <div class="col-md-4 mb-2">
    <i class="bi bi-tags"></i> <strong>Tags:</strong>
    <span class="badge bg-info"><?= esc($surat['tags']) ?></span>
  </div>
  <div class="col-md-4 mb-2 text-end">
    <?php if ($surat['berkas']) : ?>
      <a href="<?= base_url('uploads/surat_keluar/' . $surat['berkas']) ?>" class="btn btn-outline-success btn-sm" target="_blank">
        <i class="bi bi-download"></i> Unduh Berkas
      </a>
    <?php endif ?>
  </div>
</div>


<!-- //nomor dipesan  -->
<?php if (!$surat['berkas']): ?>
  <div class="alert alert-warning">
    <strong>Nomor dipesan:</strong> Belum ada berkas yang diunggah
  </div>

  <!-- Form Upload -->
  <form action="<?= site_url('suratkeluar/upload_berkas/' . $surat['id']) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="mb-3">
      <label for="berkas" class="form-label">Unggah Berkas PDF:</label>
      <input type="file" class="form-control" name="berkas" accept=".pdf" required>
    </div>
    <button type="submit" class="btn btn-primary">Upload Berkas</button>
  </form>
<?php else: ?>
  <!-- Tampilkan berkas jika ada -->
    <iframe src="<?= base_url('uploads/surat_keluar/' . $surat['berkas']) ?>" class="w-100" style="height: 500px; border: none;"></iframe>

<?php endif ?>


<?= $this->endSection() ?>
