<?= $this->extend('\Modules\Kepegawaian\Views\layout') ?>
<?= $this->section('content_kepegawaian') ?>

<h5 class="mb-3">
  <?= isset($laporan) ? 'Edit' : 'Tambah' ?> Laporan Harian
</h5>

<form action="<?= site_url('laporan-harian/save') ?>" method="post" class="bg-white rounded shadow-sm p-4">
  <?= csrf_field() ?>
  <?php if (isset($laporan['id'])): ?>
    <input type="hidden" name="id" value="<?= $laporan['id'] ?>">
  <?php endif; ?>

  <div class="mb-3">
    <label class="form-label">Tanggal</label>
    <input type="date" name="tanggal" value="<?= esc($laporan['tanggal'] ?? date('Y-m-d')) ?>" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Catatan</label>
    <textarea name="catatan" class="form-control" rows="3" minlength="20" required><?= esc($laporan['catatan'] ?? '') ?></textarea>
    <small class="text-muted">Minimal 20 karakter.</small>
  </div>

  <div class="mb-3">
    <label class="form-label">Output / Hasil Kerja</label>
    <textarea name="output" class="form-control" rows="3"><?= esc($laporan['output'] ?? '') ?></textarea>
  </div>

  <div class="d-flex justify-content-between">
    <a href="<?= site_url('laporanh-arian') ?>" class="btn btn-outline-secondary">Kembali</a>
    <button class="btn btn-success">Simpan</button>
  </div>
</form>

<?= $this->endSection() ?>
