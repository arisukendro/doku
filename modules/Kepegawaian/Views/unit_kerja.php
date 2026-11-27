<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
  .sk-head {
    background: linear-gradient(135deg, #0f6a45 0%, #1c9363 58%, #62c995 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(15, 106, 69, 0.2);
  }
  .sk-head h5 { margin: 0; font-weight: 700; }
  .sk-head-sub { color: rgba(255,255,255,.9); }
</style>

<div class="sk-head d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
  <div>
    <h5 class="mb-1 d-inline-flex align-items-center gap-2">
      <i class="bi bi-building"></i>
      <span>Unit Kerja</span>
    </h5>
    <small class="sk-head-sub">Master unit kerja dan pengelompokan organisasi</small>
  </div>
  <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalForm">
    <i class="bi bi-plus-circle"></i> Baru
  </button>
</div>

<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
  <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<div class="filter-content">
  <form method="get" action="<?= site_url('admin/unit-kerja') ?>" class="bg-light border rounded p-3 mb-4 shadow-sm">
    <div class="row g-2 align-items-end">
      <div class="col-12 col-md-5">
        <label class="form-label small text-muted mb-1">Kelompok</label>
        <select name="kelompok" class="form-select">
          <option value="">Semua Kelompok</option>
          <option value="komisioner" <?= ($kelompok ?? '') === 'komisioner' ? 'selected' : '' ?>>Komisioner</option>
          <option value="sekretariat" <?= ($kelompok ?? '') === 'sekretariat' ? 'selected' : '' ?>>Sekretariat</option>
        </select>
      </div>
      <div class="col-12 col-md-4 d-flex gap-2">
        <button class="btn btn-secondary w-100" type="submit">
          <i class="bi bi-search"></i> Terapkan
        </button>
        <a href="<?= site_url('admin/unit-kerja') ?>" class="btn btn-outline-secondary w-100">Reset</a>
      </div>
    </div>
  </form>
</div>

<!-- Table -->
<div class="table-responsive bg-light rounded p-3 shadow-sm">
  <table class="table table-striped table-hover align-middle mb-0">
    <thead class="bg-light fw-semibold text-secondary">
      <tr>
        <th class="px-3 py-2">#</th>
        <th class="px-3 py-2">Nama Unit Kerja</th>
        <th class="px-3 py-2">Singkatan</th>
        <th class="px-3 py-2">Jenis</th>
        <th class="px-3 py-2">Kelompok</th>
        <th class="px-3 py-2 text-center" style="width:120px;">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1 + ($pager->getCurrentPage('unitKerja') - 1) * $pager->getPerPage('unitKerja'); ?>
      <?php if (!empty($unitKerja)): ?>
        <?php foreach ($unitKerja as $u): ?>
          <tr>
            <td class="px-3"><?= $no++ ?></td>
            <td class="px-3"><?= esc($u['nama']) ?></td>
            <td class="px-3"><?= esc($u['singkatan'] ?: '-') ?></td>
            <td class="px-3"><?= esc(ucwords(str_replace('_', ' ', $u['jenis'] ?? '-'))) ?></td>
            <td class="px-3">
              <span class="badge bg-<?= $u['kelompok'] === 'komisioner' ? 'danger' : 'success' ?>">
                <?= ucfirst($u['kelompok']) ?>
              </span>
            </td>
            <td class="px-3 text-center text-nowrap">
              <button class="btn btn-sm btn-outline-warning"
                      data-bs-toggle="modal"
                      data-bs-target="#modalForm"
                      data-id="<?= $u['id'] ?>"
                      data-nama="<?= esc($u['nama']) ?>"
                      data-singkatan="<?= esc($u['singkatan']) ?>"
                      data-jenis="<?= esc($u['jenis']) ?>"
                      data-kelompok="<?= esc($u['kelompok']) ?>">
                <i class="bi bi-pencil"></i>
              </button>

              <button class="btn btn-sm btn-outline-danger"
                      data-bs-toggle="modal"
                      data-bs-target="#modalDelete"
                      data-id="<?= $u['id'] ?>"
                      data-nama="<?= esc($u['nama']) ?>">
                <i class="bi bi-trash"></i>
              </button>
            </td>
          </tr>
        <?php endforeach ?>
      <?php else: ?>
        <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada data unit kerja</td></tr>
      <?php endif ?>
    </tbody>
  </table>
</div>

<div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
  <div><?= $pager->links('unitKerja', 'bootstrap') ?></div>
  <div class="small text-muted">Total Data: <?= $pager->getTotal('unitKerja') ?></div>
</div>

<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modalForm" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('admin/unit-kerja/store') ?>" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="unit-id">

      <div class="modal-header">
        <h5 class="modal-title">Form Unit Kerja</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Kelompok</label>
          <select name="kelompok" id="unit-kelompok" class="form-select" required>
            <option value="">- Pilih Kelompok -</option>
            <option value="komisioner">Komisioner</option>
            <option value="sekretariat">Sekretariat</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Nama Unit Kerja</label>
          <input type="text" name="nama" id="unit-nama" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Singkatan</label>
          <input type="text" name="singkatan" id="unit-singkatan" class="form-control">
        </div>

        <div class="mb-3">
          <label class="form-label">Jenis Unit</label>
          <select name="jenis" id="unit-jenis" class="form-select">
            <option value="">- Pilih Jenis -</option>
            <option value="divisi">Divisi</option>
            <option value="sub_bagian">Sub Bagian</option>
            <option value="sekretaris">Sekretaris</option>
          </select>
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">💾 Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="modalDelete" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" id="formDelete" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Konfirmasi Hapus</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Apakah Anda yakin ingin menghapus unit kerja berikut?</p>
        <div class="alert alert-light border text-center">
          <strong id="delete-nama">-</strong>
        </div>
        <div id="delete-relasi-info" class="mt-2"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" id="btnDeleteSubmit" class="btn btn-danger">Hapus</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  // Modal Tambah/Edit
  const modal = document.getElementById('modalForm');
  modal.addEventListener('show.bs.modal', function (event) {
    const btn = event.relatedTarget;
    const id = btn.getAttribute('data-id');
    const nama = btn.getAttribute('data-nama');
    const singkatan = btn.getAttribute('data-singkatan');
    const jenis = btn.getAttribute('data-jenis');
    const kelompok = btn.getAttribute('data-kelompok');

    modal.querySelector('#unit-id').value = id || '';
    modal.querySelector('#unit-nama').value = nama || '';
    modal.querySelector('#unit-singkatan').value = singkatan || '';
    modal.querySelector('#unit-jenis').value = jenis || '';
    modal.querySelector('#unit-kelompok').value = kelompok || '';
    modal.querySelector('.modal-title').textContent = id ? '✏️ Edit Unit Kerja' : '➕ Tambah Unit Kerja';
  });

  // Modal Delete
  const modalDelete = document.getElementById('modalDelete');
  modalDelete.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const nama = button.getAttribute('data-nama');
    const infoBox = modalDelete.querySelector('#delete-relasi-info');
    const deleteBtn = modalDelete.querySelector('#btnDeleteSubmit');
    const formDelete = modalDelete.querySelector('#formDelete');

    modalDelete.querySelector('#delete-nama').textContent = nama;
    formDelete.action = "<?= site_url('admin/unit-kerja/delete') ?>/" + id;
    deleteBtn.disabled = false;
    deleteBtn.textContent = 'Hapus';
    infoBox.innerHTML = '<div class="alert alert-secondary mb-0">Memeriksa relasi pegawai...</div>';

    fetch("<?= site_url('admin/unit-kerja/relasi') ?>/" + id)
      .then(resp => resp.json())
      .then(json => {
        if (!json || json.status !== 'ok') {
          infoBox.innerHTML = '<div class="alert alert-warning mb-0">Gagal memeriksa relasi pegawai.</div>';
          deleteBtn.disabled = false;
          return;
        }

        if (json.can_delete) {
          infoBox.innerHTML = '<div class="alert alert-success mb-0">Unit kerja ini belum dipakai pegawai. Aman untuk dihapus.</div>';
          deleteBtn.disabled = false;
          return;
        }

        const names = Array.isArray(json.pegawai) ? json.pegawai : [];
        const preview = names.slice(0, 12).map(n => `<li>${n}</li>`).join('');
        const more = names.length > 12 ? `<div class="small text-muted mt-1">dan ${names.length - 12} pegawai lainnya.</div>` : '';

        infoBox.innerHTML = `
          <div class="alert alert-danger mb-0">
            <div class="fw-semibold mb-1">
              Unit kerja {${json.unit_nama}} tidak dapat dihapus karena masih dipakai oleh ${json.jumlah_pegawai} pegawai.
            </div>
            <ul class="mb-0 ps-3">${preview}</ul>
            ${more}
          </div>`;
        deleteBtn.disabled = true;
      })
      .catch(() => {
        infoBox.innerHTML = '<div class="alert alert-warning mb-0">Gagal memeriksa relasi pegawai.</div>';
        deleteBtn.disabled = false;
      });
  });
</script>
<?= $this->endSection() ?>
