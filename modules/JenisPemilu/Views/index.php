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
    <h5 class="me-auto mb-1 d-inline-flex align-items-center gap-2">
      <i class="bi bi-ballot"></i>
      <span>Jenis Pemilu</span>
    </h5>
    <small class="sk-head-sub">Master jenis pemilu sebagai referensi arsip dan berkas</small>
  </div>
  <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
  <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalForm">
    <i class="bi bi-plus-circle"></i> Baru
  </button>
  <?php endif ?>
</div>

<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
  <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<div class="filter-content">
  <form method="get" class="bg-light border rounded p-3 mb-4 shadow-sm">
    <div class="row g-2 align-items-end">
      <div class="col-12 col-md-5">
        <label class="form-label small text-muted mb-1">Kata kunci</label>
        <input type="text"
               name="q"
               value="<?= esc($q ?? '') ?>"
               class="form-control"
               placeholder="Cari nama pemilu atau nama singkat">
      </div>
      <div class="col-12 col-md-3">
        <label class="form-label small text-muted mb-1">Tahun</label>
        <input type="number" name="tahun" value="<?= esc($tahun ?? '') ?>" class="form-control" min="0">
      </div>
      <div class="col-12 col-md-4 d-flex gap-2">
        <button class="btn btn-secondary w-100" type="submit">
          <i class="bi bi-search"></i> Terapkan
        </button>
        <a href="<?= site_url('jenispemilu') ?>" class="btn btn-outline-secondary w-100">Reset</a>
      </div>
    </div>
  </form>
</div>


<div class="table-responsive bg-light rounded p-3 shadow-sm">
  <table class="table table-striped table-hover align-middle mb-0">
    <thead class="bg-light fw-semibold text-secondary">
      <tr>
        <th class="px-3 py-2">#</th>
        <th class="px-3 py-2">Nama Pemilu</th>
        <th class="px-3 py-2">Nama Singkat</th>
        <th class="px-3 py-2">Tahun</th>
        <th class="px-3 py-2 text-center" style="width:120px;">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1 + ($pager->getCurrentPage('jenis_pemilu') - 1) * $pager->getPerPage('jenis_pemilu'); ?>
      <?php if (!empty($jenis_pemilu)): ?>
        <?php foreach ($jenis_pemilu as $j): ?>
          <tr>
            <td class="px-3"><?= $no++ ?></td>
            <td class="px-3"><?= esc($j['nama']) ?></td>
            <td class="px-3"><?= esc($j['nama_singkat']) ?></td>
            <td class="px-3"><?= esc($j['tahun']) ?></td>
            <td class="px-3 text-center text-nowrap">
              <button class="btn btn-sm btn-outline-warning"
                      data-bs-toggle="modal"
                      data-bs-target="#modalForm"
                      data-id="<?= $j['id'] ?>"
                      data-nama="<?= esc($j['nama']) ?>"
                      data-nama_singkat="<?= esc($j['nama_singkat']) ?>"
                      data-tahun="<?= esc($j['tahun']) ?>">
                <i class="bi bi-pencil"></i>
              </button>

              <button class="btn btn-sm btn-outline-danger"
                      data-bs-toggle="modal"
                      data-bs-target="#modalDelete"
                      data-id="<?= $j['id'] ?>"
                      data-nama="<?= esc($j['nama']). ' Tahun '. esc($j['tahun']) ?>">
                <i class="bi bi-trash"></i>
              </button>
            </td>
          </tr>
        <?php endforeach ?>
      <?php else: ?>
        <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data</td></tr>
      <?php endif ?>
    </tbody>
  </table>
</div>

<div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
  <div><?= $pager->links('jenis_pemilu', 'bootstrap') ?></div>
  <div class="small text-muted">Total Data: <?= $pager->getTotal('jenis_pemilu') ?></div>
</div>

<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modalForm" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('jenispemilu/store') ?>" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="pemilu-id">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Form Jenis Pemilu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Nama Pemilu</label>
          <input type="text" name="nama" id="pemilu-nama" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Nama Singkat</label>
          <input type="text" name="nama_singkat" id="pemilu-nama-singkat" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Tahun</label>
          <input type="number" name="tahun" id="pemilu-tahun" class="form-control" value="0" min="0">
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">💾 Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Delete -->
<div class="modal fade" id="modalDelete" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" id="formDelete" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Konfirmasi Hapus</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Apakah Anda yakin ingin menghapus data berikut?</p>
        <div class="alert alert-light border text-center">
          <strong id="delete-nama">-</strong>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger">Hapus</button>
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
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const nama = button.getAttribute('data-nama');
    const namaSingkat = button.getAttribute('data-nama_singkat');
    const tahun = button.getAttribute('data-tahun');

    modal.querySelector('#pemilu-id').value = id || '';
    modal.querySelector('#pemilu-nama').value = nama || '';
    modal.querySelector('#pemilu-nama-singkat').value = namaSingkat || '';
    modal.querySelector('#pemilu-tahun').value = tahun || '';
    modal.querySelector('.modal-title').textContent = id ? '✏️ Edit Jenis Pemilu' : '➕ Tambah Jenis Pemilu';
  });

  // Modal Delete
  const modalDelete = document.getElementById('modalDelete');
  modalDelete.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const nama = button.getAttribute('data-nama');

    modalDelete.querySelector('#delete-nama').textContent = nama;
    const form = modalDelete.querySelector('#formDelete');
    form.action = "<?= site_url('jenispemilu/delete') ?>/" + id;
  });
</script>
<?= $this->endSection() ?>
