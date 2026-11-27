<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
  .sm-head {
    background: linear-gradient(135deg, #0d5ca8 0%, #1783d1 58%, #56b9ff 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(13, 92, 168, 0.2);
  }
  .sm-head h5 { margin: 0; font-weight: 700; }
  .sm-head-sub { color: rgba(255,255,255,.9); }
</style>

<div class="sm-head d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
  <div>
    <h5 class="mb-1 d-inline-flex align-items-center gap-2">
      <i class="bi bi-calendar-event"></i>
      <span>Hari Libur</span>
    </h5>
    <small class="sm-head-sub">Pengaturan hari libur nasional dan internal</small>
  </div>
  <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
  <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalTambah">
    <i class="bi bi-plus-circle"></i> Tambah Hari Libur
  </button>
  <?php endif ?>
</div>

<!-- Filter Tahun -->
<form method="get" class="mb-3 bg-light border rounded p-3 shadow-sm">
  <div class="input-group" style="max-width: 320px;">
    <select name="tahun" class="form-select" onchange="this.form.submit()">
      <?php foreach ($tahunList as $t): ?>
        <option value="<?= $t['tahun'] ?>" <?= $t['tahun'] == $tahun ? 'selected' : '' ?>>
          <?= $t['tahun'] ?>
        </option>
      <?php endforeach ?>
    </select>
    <button class="btn btn-secondary" type="submit"><i class="bi bi-filter"></i> Terapkan</button>
    <a href="<?= site_url('admin/hari-libur') ?>" class="btn btn-outline-secondary">Reset</a>
  </div>
</form>

<!-- Table Hari Libur -->
<div class="table-responsive bg-light rounded p-3 shadow-sm">
  <table class="table table-striped table-hover align-middle mb-0">
    <thead class="table-light">
      <tr>
        <th>#</th>
        <th>Tanggal</th>
        <th>Keterangan</th>
        <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
        <th width="80">Aksi</th>
        <?php endif ?>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($list)): ?>
        <?php foreach ($list as $i => $d): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><?= esc(nama_hari_indonesia($d['tanggal'])) ?>, <?= esc(tanggal_indonesia_mid($d['tanggal'])) ?></td>
            <td><?= esc($d['keterangan']) ?></td>
            <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
            <td>
              <button type="button" class="btn btn-sm btn-danger"
                      data-bs-toggle="modal"
                      data-bs-target="#modalHapus"
                      data-id="<?= $d['id'] ?>"
                      data-keterangan="<?= esc($d['keterangan']) ?>"
                      data-tanggal="<?= date('d-m-Y', strtotime($d['tanggal'])) ?>">
                <i class="bi bi-trash"></i>
              </button>
            </td>
            <?php endif ?>
          </tr>
        <?php endforeach ?>
      <?php else: ?>
        <tr>
          <td colspan="<?= in_array(session('level'), ['admin','operator']) ? 4 : 3 ?>" class="text-center text-muted">
            Belum ada data hari libur yang ditambahkan.
          </td>
        </tr>
      <?php endif ?>
    </tbody>
  </table>
</div>

<div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
  <div><?= $pager->links('harilibur', 'bootstrap') ?></div>
  <small class="text-muted">Total Data: <?= (int) $pager->getTotal('harilibur') ?></small>
</div>

<!-- Modal Tambah Hari Libur -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('admin/hari-libur/store') ?>" class="modal-content shadow-lg border-0">
      <?= csrf_field() ?>
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalTambahLabel">Tambah Hari Libur</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="tanggal" class="form-label">Tanggal Libur</label>
          <input type="date" name="tanggal" id="tanggal" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="keterangan" class="form-label">Keterangan</label>
          <input type="text" name="keterangan" id="keterangan" class="form-control" placeholder="Contoh: Tahun Baru Hijriah" required>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" type="submit">💾 Simpan</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" id="formHapus" class="modal-content border-0 shadow-lg">
      <?= csrf_field() ?>
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="modalHapusLabel">Konfirmasi Hapus</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <p>Apakah Anda yakin ingin menghapus hari libur berikut?</p>
        <div class="alert alert-light border text-center">
          <strong id="hapusTanggal">-</strong><br>
          <small id="hapusKeterangan" class="text-muted"></small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger">🗑️ Hapus</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  const modalHapus = document.getElementById('modalHapus');
  modalHapus.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const keterangan = button.getAttribute('data-keterangan');
    const tanggal = button.getAttribute('data-tanggal');

    document.getElementById('hapusTanggal').textContent = tanggal;
    document.getElementById('hapusKeterangan').textContent = keterangan;
    document.getElementById('formHapus').action = "<?= site_url('admin/hari-libur/delete/') ?>" + id;
  });
</script>
<?= $this->endSection() ?>
