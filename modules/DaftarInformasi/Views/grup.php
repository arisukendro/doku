<?= $this->extend('\\Modules\\Core\\Views\\layout\\master') ?>
<?= $this->section('content') ?>

<?= view('Modules\\DaftarInformasi\\Views\\_top_nav', ['canManage' => $canManage]) ?>
<?= view('Modules\\Core\\Views\\layout\\flash') ?>

<div class="card shadow-sm mb-4 border-0">
  <div class="card-header bg-light d-flex justify-content-between align-items-center">
    <h6 class="mb-0">Grup Hirarki</h6>
    <?php if ($canManage): ?>
      <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalGrupTambah">
        <i class="bi bi-plus-circle"></i> Tambah Grup
      </button>
    <?php endif; ?>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th width="70">ID</th>
            <th width="80">Kode</th>
            <th>Nama</th>
            <th width="110">Tipe</th>
            <th width="100">Urutan</th>
            <th width="110">Parent</th>
            <?php if ($canManage): ?><th width="120">Aksi</th><?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($grup)): ?>
            <?php foreach ($grup as $k): ?>
              <tr>
                <td><?= (int) $k['id'] ?></td>
                <td><?= esc($k['kode'] ?? '-') ?></td>
                <td><?= esc($k['nama']) ?></td>
                <td><span class="badge bg-info text-dark"><?= esc($k['tipe']) ?></span></td>
                <td><?= (int) ($k['urutan'] ?? 0) ?></td>
                <td><?= (int) ($k['parent_id'] ?? 0) ?: '-' ?></td>
                <?php if ($canManage): ?>
                  <td>
                    <button class="btn btn-sm btn-outline-warning btn-edit-grup"
                            data-id="<?= (int) $k['id'] ?>"
                            data-kode="<?= esc((string) ($k['kode'] ?? ''), 'attr') ?>"
                            data-nama="<?= esc((string) ($k['nama'] ?? ''), 'attr') ?>"
                            data-tipe="<?= esc((string) ($k['tipe'] ?? ''), 'attr') ?>"
                            data-urutan="<?= (int) ($k['urutan'] ?? 0) ?>"
                            data-parent="<?= (int) ($k['parent_id'] ?? 0) ?>"
                            data-aktif="<?= (int) ($k['aktif'] ?? 1) ?>"
                            data-bs-toggle="modal" data-bs-target="#modalGrupEdit">
                      <i class="bi bi-pencil"></i>
                    </button>
                    <form action="<?= site_url('daftar-informasi/grup/delete/' . $k['id']) ?>" method="post" class="d-inline">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus grup ini?')">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </td>
                <?php endif; ?>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="<?= $canManage ? 7 : 6 ?>" class="text-center text-muted">Belum ada grup.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php if ($canManage): ?>
<div class="modal fade" id="modalGrupTambah" tabindex="-1">
  <div class="modal-dialog">
    <form action="<?= site_url('daftar-informasi/grup/store') ?>" method="post" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header bg-primary text-white"><h5 class="modal-title">Tambah Grup</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
      <div class="modal-body row g-2">
        <div class="col-4"><label class="form-label">Kode</label><input type="text" name="kode" class="form-control"></div>
        <div class="col-8"><label class="form-label">Nama</label><input type="text" name="nama" class="form-control" required></div>
        <div class="col-6">
          <label class="form-label">Tipe</label>
          <select name="tipe" class="form-select" required>
            <option value="group">Group</option>
            <option value="subgroup" selected>Subgroup</option>
          </select>
        </div>
        <div class="col-6"><label class="form-label">Urutan</label><input type="number" name="urutan" class="form-control" value="0"></div>
        <div class="col-12">
          <label class="form-label">Parent (opsional)</label>
          <select name="parent_id" class="form-select">
            <option value="">Tanpa Parent</option>
            <?php foreach (($grup ?? []) as $k): ?>
              <option value="<?= (int) $k['id'] ?>"><?= esc(($k['kode'] ? $k['kode'] . '. ' : '') . $k['nama']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-12 form-check ms-1"><input class="form-check-input" type="checkbox" name="aktif" value="1" checked><label class="form-check-label">Aktif</label></div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
    </form>
  </div>
</div>

<div class="modal fade" id="modalGrupEdit" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" class="modal-content" id="formGrupEdit">
      <?= csrf_field() ?>
      <div class="modal-header bg-warning"><h5 class="modal-title">Edit Grup</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body row g-2">
        <div class="col-4"><label class="form-label">Kode</label><input type="text" name="kode" id="editGrupKode" class="form-control"></div>
        <div class="col-8"><label class="form-label">Nama</label><input type="text" name="nama" id="editGrupNama" class="form-control" required></div>
        <div class="col-6">
          <label class="form-label">Tipe</label>
          <select name="tipe" id="editGrupTipe" class="form-select" required>
            <option value="group">Group</option>
            <option value="subgroup">Subgroup</option>
          </select>
        </div>
        <div class="col-6"><label class="form-label">Urutan</label><input type="number" name="urutan" id="editGrupUrutan" class="form-control" value="0"></div>
        <div class="col-12">
          <label class="form-label">Parent (opsional)</label>
          <select name="parent_id" id="editGrupParent" class="form-select">
            <option value="">Tanpa Parent</option>
            <?php foreach (($grup ?? []) as $k): ?>
              <option value="<?= (int) $k['id'] ?>"><?= esc(($k['kode'] ? $k['kode'] . '. ' : '') . $k['nama']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-12 form-check ms-1"><input class="form-check-input" type="checkbox" name="aktif" id="editGrupAktif" value="1"><label class="form-check-label">Aktif</label></div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-warning">Simpan</button></div>
    </form>
  </div>
</div>

<script>
  document.querySelectorAll('.btn-edit-grup').forEach(function(btn) {
    btn.addEventListener('click', function() {
      document.getElementById('formGrupEdit').action = '<?= site_url('daftar-informasi/grup/update') ?>/' + btn.dataset.id;
      document.getElementById('editGrupKode').value = btn.dataset.kode || '';
      document.getElementById('editGrupNama').value = btn.dataset.nama || '';
      document.getElementById('editGrupTipe').value = btn.dataset.tipe || 'subgroup';
      document.getElementById('editGrupUrutan').value = btn.dataset.urutan || '0';
      document.getElementById('editGrupParent').value = (btn.dataset.parent && btn.dataset.parent !== '0') ? btn.dataset.parent : '';
      document.getElementById('editGrupAktif').checked = btn.dataset.aktif === '1';
    });
  });
</script>
<?php endif; ?>

<?= $this->endSection() ?>
