<?= $this->extend('layout/master') ?>
<?= $this->section('content') ?>
<?= view('layout/flash') ?>


<!-- Header & Tombol Aksi -->
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h4 class="me-auto mb-0">📥 Surat Masuk</h4>
  <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
    <div class="d-flex gap-2">
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-circle"></i> Tambah
      </button>
      <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalPrint">
        <i class="bi bi-printer"></i> Katalog
      </button>
    </div>
    <?php endif ?>
  </div>
  
<div class="bg-light p-4 rounded">
<!-- Form Filter -->
<div class="mb-4 row justify-content-center">
  <div class="col-12 col-lg-8">
    <form method="get" action="<?= site_url('suratmasuk') ?>">
      <div class="input-group input-group-md">
        <!-- Input Pencarian -->
        <input type="text" name="q" class="form-control" 
              placeholder="Cari perihal / pengirim / nomor / tags"
              value="<?= esc($keyword) ?>" 
              style="flex-basis: 50%; min-width: 160px;">

        <!-- Dropdown Bulan -->
        <select name="bulan" class="form-select w-auto flex-grow-0" style="max-width: 140px;">
          <option value="all" <?= $bulan === 'all' ? 'selected' : '' ?>>– Semua Bulan –</option>
          <?php foreach ($bulanList as $num => $name): ?>
            <option value="<?= $num ?>" <?= $bulan == $num ? 'selected' : '' ?>><?= $name ?></option>
          <?php endforeach ?>
        </select>

        <!-- Dropdown Tahun -->
        <select name="tahun" class="form-select w-auto flex-grow-0" style="max-width: 100px;">
          <?php foreach ($tahunList as $t): ?>
            <option value="<?= $t['tahun'] ?>" <?= $tahun == $t['tahun'] ? 'selected' : '' ?>>
              <?= $t['tahun'] ?>
            </option>
          <?php endforeach ?>
        </select>

        <!-- Tombol -->
        <button class="btn btn-outline-secondary" type="submit">
          <i class="bi bi-search"></i>
        </button>
      </div>
    </form>
  </div>
</div>

  <div class="table-responsive">
    <table class="table table-striped table-hover table-sm">
      <thead class="table-light">
        <tr>
          <th>No. Reg</th>
          <th>Pengirim</th>
          <th>Perihal</th>
          <th>Nomor Surat</th>
          <th>Tanggal Surat</th>
          <th>Tanggal Diterima</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($surat): ?>

        <?php foreach ($surat as $i => $s): ?>
          <tr>
            <td><?= esc($s['no_agenda']) ?></td>
            <td><?= esc($s['pengirim']) ?></td>
            <td><?= esc($s['perihal']) ?></td>
            <td><?= esc($s['nomor_surat']) ?></td>
            <td><?= date('d-m-Y', strtotime($s['tanggal_surat'])) ?></td>
            <td><?= date('d-m-Y', strtotime($s['tanggal_diterima'])) ?></td>
            <td >
              <div class="d-flex  gap-1 flex-wrap">
                <a href="<?= site_url('suratmasuk/detil/' . $s['id']) ?>" class="btn btn-outline-primary btn-sm">
                  <i class="bi bi-eye"></i>
                </a>

                <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
                  <button class="btn btn-outline-warning btn-sm btnEdit"
                          data-id="<?= $s['id'] ?>"
                          data-no_agenda="<?= esc($s['no_agenda']) ?>"
                          data-pengirim="<?= esc($s['pengirim']) ?>"
                          data-perihal="<?= esc($s['perihal']) ?>"
                          data-nomor_surat="<?= esc($s['nomor_surat']) ?>"
                          data-tanggal_surat="<?= $s['tanggal_surat'] ?>"
                          data-tanggal_diterima="<?= $s['tanggal_diterima'] ?>"
                          data-tags="<?= esc($s['tags']) ?>"
                          data-bs-toggle="modal" data-bs-target="#modalEdit">
                    <i class="bi bi-pencil"></i>
                  </button>

                  <button class="btn btn-outline-danger btn-sm btnDelete"
                          data-id="<?= $s['id'] ?>"
                          data-perihal="<?= esc($s['perihal']) ?>"
                          data-bs-toggle="modal" data-bs-target="#modalDelete">
                    <i class="bi bi-trash"></i>
                  </button>
                <?php endif ?>
              </div>
            </td>

          </tr>
        <?php endforeach ?>
        <?php else: ?>
          <tr><td colspan="8" class="text-center">Tidak ada data surat masuk.</td></tr>
        <?php endif ?>
      </tbody>
    </table>
  </div>
</div>
<!-- pagination  -->
<div class="d-flex justify-content-between align-items-center mt-3">
  <div class="small text-muted">
    Total Data: <?= $pager->getTotal() ?>
  </div>
  <div>
    <?= $pager->links('default', 'bootstrap') ?>
  </div>
</div>

<!-- Modal -->
<?= view('surat_masuk/_modal') ?>

<script>
  // Isi data modal edit
  document.querySelectorAll('.btnEdit').forEach(btn => {
    btn.addEventListener('click', function () {
      document.getElementById('formEdit').action = '<?= site_url('suratmasuk/update') ?>/' + this.dataset.id;
      document.getElementById('edit-id').value = this.dataset.id;
      document.getElementById('edit-no_agenda').value = this.dataset.no_agenda;
      document.getElementById('edit-pengirim').value = this.dataset.pengirim;
      document.getElementById('edit-perihal').value = this.dataset.perihal;
      document.getElementById('edit-nomor_surat').value = this.dataset.nomor_surat;
      document.getElementById('edit-tanggal_surat').value = this.dataset.tanggal_surat;
      document.getElementById('edit-tanggal_diterima').value = this.dataset.tanggal_diterima;
      document.getElementById('edit-tags').value = this.dataset.tags;
    });
  });

  // Hapus
  document.querySelectorAll('.btnDelete').forEach(btn => {
    btn.addEventListener('click', function () {
      document.getElementById('formDelete').action = '<?= site_url('suratmasuk/delete') ?>/' + this.dataset.id;
      document.getElementById('delete-perihal').textContent = this.dataset.perihal;
    });
  });
</script>

<?= $this->endSection() ?>
