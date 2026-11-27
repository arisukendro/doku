<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<div class="bg-white border rounded shadow-sm p-4 mb-4">

  <!-- Judul dan Tombol Unduh Template -->
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h5 class="m-0">📥 Import Data Pegawai (Excel)</h5>
    <a href="<?= base_url('assets/template_import_pegawai.xlsx') ?>" class="btn btn-outline-primary btn-sm">
      <i class="bi bi-download"></i> Unduh Template
    </a>
  </div>

  <!-- Form Upload -->
  <form action="<?= site_url('pegawai/import') ?>" method="post" enctype="multipart/form-data" class="bg-light p-4 rounded">
    <?= csrf_field() ?>
    
    <div class="mb-3">
      <label class="form-label">Unggah file data pegawai sesuai template (.xls/.xlsx)</label>
      <input type="file" name="file_excel" accept=".xls,.xlsx" class="form-control" required>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-success">Import</button>
      <a href="<?= site_url('pegawai') ?>" class="btn btn-secondary">Kembali</a>
    </div>
  </form>
</div>

<?= $this->endSection() ?>
