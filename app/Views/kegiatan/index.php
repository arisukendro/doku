<!-- index.php  -->
<?= $this->extend('layout/master') ?>
<?= $this->section('content') ?>
<?= view('layout/flash') ?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h4 class="me-auto">📋 Catatan Kegiatan</h4>
  <div class="d-flex gap-2">
    <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
    <button class="btn btn-md btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
      <i class="bi bi-plus-circle"></i> Tambah
    </button>
    <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalPrint">
      <i class="bi bi-printer"></i> Katalog
    </button>
    <?php endif ?>
  </div>
</div>


<div class="bg-light p-4 rounded">
  <div class="mb-4 row justify-content-center">
    <div class="col-12 col-lg-6">
      <form method="get" action="<?= site_url('kegiatan') ?>">
        <div class="input-group input-group-md">
          <input type="text" name="q" class="form-control" placeholder="Cari judul atau tags..." value="<?= esc($keyword ?? '') ?>">

          <select class="form-select w-auto flex-grow-0" name="tahun" style="max-width: 100px;">
            <option value="">Tahun</option>
            <?php foreach ($tahunList as $th): ?>
              <option value="<?= $th ?>" <?= ($tahun ?? '') == $th ? 'selected' : '' ?>><?= $th ?></option>
            <?php endforeach ?>
          </select>

          <button class="btn btn-outline-secondary" type="submit">
            <i class="bi bi-search"></i>
          </button>
        </div>
      </form>
    </div>
  </div>

  <?php if (empty($kegiatan)): ?>
    <div class="text-center text-muted py-5">
      <i class="bi bi-clipboard-x fs-2 mb-2"></i>
      <p class="mb-0">Tidak ada data yang ditemukan.</p>
    </div>
  <?php else: ?>
    <?php foreach ($kegiatan as $row): ?>
      <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
        <!-- Tanggal -->
        <div class="text-muted fw-bold" style="width: 80px;">
          <?= tanggal_id($row['tanggal']) ?>
        </div>

        <!-- Judul dan tombol -->
        <div class="d-flex flex-grow-1 justify-content-between align-items-center">
          <!-- Judul -->
          <a href="<?= site_url('kegiatan/detil/' . $row['id']) ?>" class="text-dark text-decoration-none">
            <?= esc($row['judul']) ?>
          </a>

          <!-- Tombol aksi -->
          <div class="d-flex gap-2 ms-3">
            <a href="<?= site_url('kegiatan/detil/' . $row['id']) ?>" class="btn btn-outline-primary btn-sm">
              <i class="bi bi-eye"></i>
            </a>

            <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
            <button class="btn btn-outline-warning btn-sm btnEdit"
              data-id="<?= $row['id'] ?>"
              data-judul="<?= esc($row['judul']) ?>"
              data-tanggal="<?= $row['tanggal'] ?>"
              data-tags="<?= esc($row['tags']) ?>"
              data-bs-toggle="modal" data-bs-target="#modalEdit">
              <i class="bi bi-pencil"></i>
            </button>

            <button class="btn btn-outline-danger btn-sm btnDelete"
              data-id="<?= $row['id'] ?>"
              data-judul="<?= esc($row['judul']) ?>"
              data-bs-toggle="modal" data-bs-target="#modalDelete">
              <i class="bi bi-trash"></i>
            </button>
            <?php endif ?>
          </div>
        </div>
      </div>
    <?php endforeach ?>
  <?php endif ?>

  
</div>

<div class="mt-5">
  <?= $pager->links('kegiatan', 'bootstrap') ?>
</div>

<?= $this->include('kegiatan/_modal_tambah') ?>
<?= $this->include('kegiatan/_modal_edit') ?>
<?= $this->include('kegiatan/_modal_hapus') ?>
<?= $this->include('kegiatan/_modal_cetak') ?>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  document.querySelectorAll('.btnEdit').forEach(btn => {
    btn.addEventListener('click', function () {
      const id = this.dataset.id;
      document.getElementById('formEdit').action = '<?= site_url('kegiatan/update') ?>/' + id;
      document.getElementById('edit-id').value = id;
      document.getElementById('edit-judul').value = this.dataset.judul;
      document.getElementById('edit-tanggal').value = this.dataset.tanggal;
      document.getElementById('edit-tags').value = this.dataset.tags;
    });
  });

  document.querySelectorAll('.btnDelete').forEach(btn => {
    btn.addEventListener('click', function () {
      const id = this.dataset.id;
      document.getElementById('formDelete').action = '<?= site_url('kegiatan/delete') ?>/' + id;
      document.getElementById('delete-judul').innerText = this.dataset.judul;
    });
  });
</script>

<?= $this->endSection() ?>
