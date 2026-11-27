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
      <i class="bi bi-folder2-open"></i>
      <span>Data Klasifikasi</span>
    </h5>
    <small class="sk-head-sub">Master klasifikasi arsip untuk referensi pencatatan</small>
  </div>
  <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
  <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalForm">
    <i class="bi bi-plus-circle"></i> Baru
  </button>
  <?php endif ?>
</div>

<!-- Filter -->
<!-- Tombol toggle hanya muncul di mobile -->
<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
  <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<!-- FILTER CONTENT -->
<div class="filter-content">
  <form method="get" class="bg-light border rounded p-3 mb-4 shadow-sm">
    <div class="row g-2 align-items-end">
      <div class="col-12 col-md-3">
        <label class="form-label small text-muted mb-1">Kategori</label>
        <select name="kategori" class="form-select">
          <option value="">Semua Kategori</option>
          <option value="Substantif" <?= ($kategori ?? '') === 'Substantif' ? 'selected' : '' ?>>Substantif</option>
          <option value="Fasilitatif" <?= ($kategori ?? '') === 'Fasilitatif' ? 'selected' : '' ?>>Fasilitatif</option>
        </select>
      </div>

      <div class="col-12 col-md-5">
        <label class="form-label small text-muted mb-1">Kata kunci</label>
        <input type="text" name="q" value="<?= esc($q ?? '') ?>" class="form-control" placeholder="Cari kode, nama, atau kategori...">
      </div>
      <div class="col-12 col-md-4 d-flex gap-2">
        <button class="btn btn-secondary w-100" type="submit">
          <i class="bi bi-search"></i> Terapkan
        </button>
        <a href="<?= site_url('klasifikasiarsip') ?>" class="btn btn-outline-secondary w-100">Reset</a>
      </div>
    </div>
  </form>
</div>
<!-- Tabel Data -->
<div class="table-responsive bg-light rounded p-3 shadow-sm">
  <table class="table table-striped table-hover align-middle mb-0">
    <thead class="bg-light fw-semibold text-secondary">
      <tr>
        <th class="px-3 py-2" width="5%">#</th>
        <th class="px-3 py-2" width="10%">Kode</th>
        <th class="px-3 py-2">Nama</th>
        <th class="px-3 py-2" width="15%">Kategori</th>
        <th class="px-3 py-2" width="20%">Parent</th>
        <th class="px-3 py-2" width="8%">Level</th>
        <th class="px-3 py-2" width="10%">Status</th>
        <th class="px-3 py-2 text-center" width="10%">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1 + ($pager->getCurrentPage('klasifikasi') - 1) * $pager->getPerPage('klasifikasi'); ?>
      <?php if (!empty($klasifikasi)): ?>
        <?php foreach ($klasifikasi as $r): ?>
          <tr>
            <td class="px-3"><?= $no++ ?></td>
            <td class="px-3"><?= esc($r['kode']) ?></td>
            <td class="px-3"><?= esc($r['nama']) ?></td>
            <td class="px-3">
                <?= esc($r['kategori']) ?>
            </td>
            <td class="px-3">
              <?= esc($r['parent_kode'] ?? '-') ?><br>
              <small class="text-muted"><?= esc($r['parent_nama'] ?? '') ?></small>
            </td>
            <td class="px-3"><?= esc($r['level']) ?></td>
            <td class="px-3">
                <span class="badge bg-<?= $r['aktif'] ? 'success' : 'secondary' ?>">
                    <?= $r['aktif'] ? 'Aktif' : 'Nonaktif' ?>
                </span>
            </td>
            <td class="px-3 text-center text-nowrap">
              <button class="btn btn-sm btn-outline-warning"
                      data-bs-toggle="modal"
                      data-bs-target="#modalForm"
                      data-id="<?= $r['id'] ?>"
                      data-kode="<?= esc($r['kode']) ?>"
                      data-nama="<?= esc($r['nama']) ?>"
                      data-kategori="<?= esc($r['kategori']) ?>"
                      data-parent="<?= esc($r['parent_id']) ?>"
                      data-deskripsi="<?= esc($r['deskripsi'] ?? '') ?>"
                      data-aktif="<?= esc($r['aktif']) ?>"
                      data-level="<?= esc($r['level']) ?>">
                <i class="bi bi-pencil"></i>
              </button>
              <button class="btn btn-sm btn-outline-danger"
                      data-bs-toggle="modal"
                      data-bs-target="#modalDelete"
                      data-id="<?= $r['id'] ?>"
                      data-nama="<?= esc($r['nama']) ?>">
                <i class="bi bi-trash"></i>
              </button>
            </td>
          </tr>
        <?php endforeach ?>
      <?php else: ?>
        <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada data klasifikasi arsip</td></tr>
      <?php endif ?>
    </tbody>
  </table>
</div>

<div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
  <div><?= $pager->links('klasifikasi', 'bootstrap') ?></div>
  <div class="small text-muted">Total Data: <?= $pager->getTotal('klasifikasi') ?></div>
</div>

<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modalForm" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form method="post" action="<?= site_url('klasifikasiarsip/store') ?>" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="klasifikasi-id">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Formulir Klasifikasi Arsip</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" id="klasifikasi-kategori" class="form-select" required>
              <option value="">-- Pilih --</option>
              <option value="Substantif">Substantif</option>
              <option value="Fasilitatif">Fasilitatif</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Kode</label>
            <input type="text" name="kode" id="klasifikasi-kode" class="form-control" required>
          </div>
          <div class="col-md-7">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" id="klasifikasi-nama" class="form-control" required>
          </div>
        </div>

                <div class="col-12 mt-2">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" id="klasifikasi-deskripsi" class="form-control" rows="2"></textarea>
        </div>
        <hr>
        <div class="row g-3 mt-2">
          <div class="col-md-7">
            <label class="form-label">Parent</label>
            <select name="parent_id" id="klasifikasi-parent" class="form-select select2">
              <option value="">-- Tidak ada (Level 1) --</option>
              <?php foreach ($klasifikasi as $p): ?>
                <option value="<?= $p['id'] ?>">
                  <?= esc($p['kode'].' - '.$p['nama']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-2 ">
            <label class="form-label">Level</label>
            <input type="number" name="level" id="klasifikasi-level" class="form-control" min="1" value="1">
          </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="aktif" id="klasifikasi-aktif" class="form-select">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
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
        <p>Apakah Anda yakin ingin menghapus klasifikasi berikut?</p>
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
    const kode = button.getAttribute('data-kode');
    const nama = button.getAttribute('data-nama');
    const kategori = button.getAttribute('data-kategori');
    const parent = button.getAttribute('data-parent');
    const level = button.getAttribute('data-level');
    const deskripsi = button.getAttribute('data-deskripsi');
    const aktif = button.getAttribute('data-aktif');

    modal.querySelector('#klasifikasi-id').value = id || '';
    modal.querySelector('#klasifikasi-kode').value = kode || '';
    modal.querySelector('#klasifikasi-nama').value = nama || '';
    modal.querySelector('#klasifikasi-kategori').value = kategori || '';
    modal.querySelector('#klasifikasi-level').value = level || 1;
    modal.querySelector('#klasifikasi-deskripsi').value = deskripsi || '';
    modal.querySelector('#klasifikasi-aktif').value = aktif || '1';

    // Jika pakai Select2, perlu trigger 'change'
    const parentSelect = $('#klasifikasi-parent');
    parentSelect.val(parent || '').trigger('change');

    modal.querySelector('.modal-title').textContent = id 
        ? '✏️ Edit Klasifikasi Arsip' 
        : '➕ Tambah Klasifikasi Arsip';
    });


  // Modal Delete
  const modalDelete = document.getElementById('modalDelete');
  modalDelete.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const nama = button.getAttribute('data-nama');
    modalDelete.querySelector('#delete-nama').textContent = nama;
    modalDelete.querySelector('#formDelete').action = "<?= site_url('klasifikasiarsip/delete') ?>/" + id;
  });
</script>
<?= $this->endSection() ?>
