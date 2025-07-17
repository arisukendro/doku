<?= $this->extend('layout/master') ?>
<?= $this->section('content') ?>
<?= view('layout/flash') ?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h4 class="me-auto mb-0">📝 Menimbang</h4>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
    <i class="bi bi-plus-circle"></i> Tambah
  </button>
</div>

<div class="bg-light p-4 rounded">
  <!-- Form Pencarian -->
  <form method="get" action="<?= site_url('menimbang') ?>" class="mb-3">
    <div class="input-group">
      <input type="text" name="q" class="form-control" placeholder="Cari isi..." value="<?= esc($keyword ?? '') ?>">
      <button class="btn btn-outline-secondary" type="submit">
        <i class="bi bi-search"></i>
      </button>
    </div>
  </form>

  <!-- Tabel Data -->
  <div class="table-responsive">
    <table class="table table-striped table-hover table-sm">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Isi</th>
          <th>Urutan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($menimbang as $m): ?>
        <tr>
          <td><?= esc($m['id']) ?></td>
          <td><?= esc($m['isi']) ?></td>
          <td><?= esc($m['urutan']) ?></td>
          <td>
            <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal"
              data-bs-target="#modalEdit<?= $m['id'] ?>">
              <i class="bi bi-pencil"></i>
            </button>
            <form action="<?= site_url('menimbang/delete/' . $m['id']) ?>" method="post" class="d-inline">
              <?= csrf_field() ?>
              <button class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">
                <i class="bi bi-trash"></i>
              </button>
            </form>
          </td>
        </tr>

        <!-- Modal Edit -->
        <div class="modal fade" id="modalEdit<?= $m['id'] ?>" tabindex="-1">
          <div class="modal-dialog">
            <form method="post" action="<?= site_url('menimbang/update/' . $m['id']) ?>" class="modal-content">
              <?= csrf_field() ?>
              <div class="modal-header">
                <h5 class="modal-title">Edit Menimbang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label for="isi" class="form-label">Isi</label>
                  <textarea name="isi" class="form-control" required><?= esc($m['isi']) ?></textarea>
                </div>
                <div class="mb-3">
                  <label for="urutan" class="form-label">Urutan</label>
                  <input type="number" name="urutan" class="form-control" value="<?= esc($m['urutan']) ?>" required>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>

        <?php endforeach ?>
        <?php if (empty($menimbang)): ?>
        <tr><td colspan="4" class="text-center">Tidak ada data.</td></tr>
        <?php endif ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('menimbang/store') ?>" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title">Tambah Menimbang</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="isi" class="form-label">Isi</label>
          <textarea name="isi" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
          <label for="urutan" class="form-label">Urutan</label>
          <input type="number" name="urutan" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
