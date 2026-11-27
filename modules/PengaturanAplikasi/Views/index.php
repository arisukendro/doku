<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<h4 class="mb-4">⚙️ Pengaturan Aplikasi</h4>

<form method="post" action="<?= site_url('admin/pengaturan-aplikasi/update') ?>" class="bg-light p-4 rounded">
  <?= csrf_field() ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Kabupaten/Kota</label>
      <input type="text" name="kabkota" class="form-control <?= session('errors.kabkota') ? 'is-invalid' : '' ?>"
        value="<?= old('kabkota', $pengaturan['kabkota'] ?? '') ?>" required>
      <?php if (session('errors.kabkota')): ?>
        <div class="invalid-feedback"><?= session('errors.kabkota') ?></div>
      <?php endif ?>
    </div>

    <div class="col-md-6">
      <label class="form-label">Ibu Kota</label>
      <input type="text" name="nama_kota" class="form-control <?= session('errors.nama_kota') ? 'is-invalid' : '' ?>"
        value="<?= old('nama_kota', $pengaturan['nama_kota'] ?? '') ?>" required>
      <?php if (session('errors.nama_kota')): ?>
        <div class="invalid-feedback"><?= session('errors.nama_kota') ?></div>
      <?php endif ?>
    </div>

    <div class="col-md-12">
      <label class="form-label">Alamat</label>
      <input type="text" name="alamat" class="form-control <?= session('errors.alamat') ? 'is-invalid' : '' ?>"
        value="<?= old('alamat', $pengaturan['alamat'] ?? '') ?>" required>
      <?php if (session('errors.alamat')): ?>
        <div class="invalid-feedback"><?= session('errors.alamat') ?></div>
      <?php endif ?>
    </div>

    <div class="col-md-6">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control <?= session('errors.email') ? 'is-invalid' : '' ?>"
        value="<?= old('email', $pengaturan['email'] ?? '') ?>" required>
      <?php if (session('errors.email')): ?>
        <div class="invalid-feedback"><?= session('errors.email') ?></div>
      <?php endif ?>
    </div>

    <div class="col-md-6">
      <label class="form-label">Website</label>
      <input type="url" name="website" class="form-control <?= session('errors.website') ? 'is-invalid' : '' ?>"
        value="<?= old('website', $pengaturan['website'] ?? '') ?>" required>
      <?php if (session('errors.website')): ?>
        <div class="invalid-feedback"><?= session('errors.website') ?></div>
      <?php endif ?>
    </div>

    <div class="col-md-6">
      <label class="form-label">Telepon</label>
      <input type="text" name="telepon" class="form-control"
        value="<?= old('telepon', $pengaturan['telepon'] ?? '') ?>">
    </div>

    <div class="col-md-6">
      <label class="form-label">WhatsApp</label>
      <input type="text" name="whatsapp" class="form-control"
        value="<?= old('whatsapp', $pengaturan['whatsapp'] ?? '') ?>">
    </div>
  </div>

  <div class="text-end mt-4">
    <button type="submit" class="btn btn-primary">
      <i class="bi bi-save"></i> Simpan Pengaturan
    </button>
  </div>
</form>

<?= $this->endSection() ?>
