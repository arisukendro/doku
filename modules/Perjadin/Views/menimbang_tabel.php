<?php $canManagePerjadin = $canManagePerjadin ?? in_array(session('level'), ['admin', 'operator', 'super'], true); ?>
<div class="table-responsive">
  <table class="table table-striped table-hover table-sm">
    <thead class="table-light">
      <tr>
        <th>Urutan</th>
        <th>Isi</th>
        <th>Jenis ST</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($menimbang as $m): ?>
        <tr>
          <td><?= esc($m['urutan']) ?></td>
          <td><?= esc($m['isi']) ?></td>
          <td><?= esc($m['jenis_st']) ?></td>
          <td>
            <?php if ($canManagePerjadin): ?>
              <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $m['id'] ?>">
                <i class="bi bi-pencil"></i>
              </button>
              <form action="<?= site_url('menimbang/delete/' . $m['id']) ?>" method="post" class="d-inline">
                <?= csrf_field() ?>
                <button class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            <?php else: ?>
              <span class="text-muted small">Lihat saja</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach ?>
      <?php if (empty($menimbang)): ?>
        <tr><td colspan="4" class="text-center">Belum ada data.</td></tr>
      <?php endif ?>
    </tbody>
  </table>
</div>

<?php if ($canManagePerjadin): ?>
<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('menimbang/store') ?>" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Tambah Menimbang</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="jenis_st" class="form-label">Jenis ST</label>
          <select name="jenis_st" class="form-select" required>
            <option value="">- Pilih -</option>
            <option value="APBN">APBN</option>
            <option value="Pilgub">Pilgub</option>
            <option value="Pilbup">Pilbup</option>
          </select>
        </div>
        <div class="mb-3">
          <label for="urutan" class="form-label">Urutan</label>
          <input type="number" name="urutan" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="isi" class="form-label">Isi</label>
          <textarea name="isi" class="form-control" required></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit Semua Data -->
<?php foreach ($menimbang as $m): ?>
  <div class="modal fade" id="modalEdit<?= $m['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form method="post" action="<?= site_url('menimbang/update/' . $m['id']) ?>" class="modal-content">
        <?= csrf_field() ?>
        <div class="modal-header bg-warning">
          <h5 class="modal-title">Edit Menimbang</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Jenis ST</label>
            <select name="jenis_st" class="form-select" required>
              <option value="">- Pilih -</option>
              <option value="APBN" <?= $m['jenis_st'] === 'APBN' ? 'selected' : '' ?>>APBN</option>
              <option value="Pilgub" <?= $m['jenis_st'] === 'Pilgub' ? 'selected' : '' ?>>Pilgub</option>
              <option value="Pilbup" <?= $m['jenis_st'] === 'Pilbup' ? 'selected' : '' ?>>Pilbup</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Urutan</label>
            <input type="number" name="urutan" class="form-control" value="<?= esc($m['urutan']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Isi</label>
            <textarea name="isi" class="form-control" required><?= esc($m['isi']) ?></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
<?php endforeach ?>
<?php endif; ?>
