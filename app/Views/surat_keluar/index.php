<?= $this->extend('layout/master') ?>
<?= $this->section('content') ?>
<?= view('layout/flash') ?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h4 class="me-auto mb-0">📄 Surat Keluar</h4>
    <div class="d-flex gap-2">
      <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
          <i class="bi bi-plus-circle"></i> Tambah
        </button>
        <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalPrint">
          <i class="bi bi-printer"></i> Katalog
        </button>
      <?php endif ?>
      </div>
    </div>
    
<div class="bg-light p-4 rounded">
  <!-- filter pencarian  -->
  <div class="mb-4 row justify-content-center">
    <div class="col-12 col-lg-8">
      <form method="get" action="<?= site_url('suratkeluar') ?>">
        <div class="input-group input-group-md">
          <!-- Input Pencarian -->
          <input type="text" name="q" class="form-control" 
                placeholder="Cari perihal / tujuan / nomor / tags" 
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
              <option value="<?= $t['tahun'] ?>" <?= $tahun == $t['tahun'] ? 'selected' : '' ?>><?= $t['tahun'] ?></option>
            <?php endforeach ?>
          </select>
          <!-- Tombol Cari -->
          <button class="btn btn-outline-secondary" type="submit">
            <i class="bi bi-search"></i>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Tabel Surat Keluar -->
  <div class="table-responsive">
    <table class="table table-striped table-hover table-sm">
      <thead class="table-light">
        <tr>
          <th>No. Reg</th>
          <th>Tujuan</th>
          <th>Perihal</th>
          <th>Nomor Surat</th>
          <th>Tanggal Surat</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($surat): ?>
          <?php foreach ($surat as $s): ?>
            <tr>
              <td><?= esc($s['no_register']) ?>
                  <?php if (!$s['berkas']) : ?>
                      <span class="badge bg-warning text-dark">Dipesan</span>
                  <?php endif ?>    
              </td>
              <td><?= esc($s['tujuan']) ?></td>
              <td><?= esc($s['perihal']) ?></td>
              <td><?= esc($s['nomor_surat']) ?>                  
              </td>
              
              <td><?= date('d-m-Y', strtotime($s['tanggal_surat'])) ?></td>
              <td>
                <a href="<?= site_url('suratkeluar/detil/' . $s['id']) ?>" class="btn btn-outline-primary btn-sm">
                  <i class="bi bi-eye"></i>
                </a>
                <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
                  <button class="btn btn-outline-warning btn-sm btnEdit" data-bs-toggle="modal"
                    data-bs-target="#modalEdit<?= $s['id'] ?>"><i class="bi bi-pencil"></i>
                  </button>

                  <a href="#" class="btn btn-outline-danger btn-sm btnDelete" 
                      data-bs-toggle="modal" 
                      data-bs-target="#modalHapusSuratKeluar"
                      onclick="setHapusSurat('<?= $s['id'] ?>')">
                      <i class="bi bi-trash"></i>
                  </a>
                <?php endif ?>
              </td>
            </tr>
          <?php endforeach ?>
        <?php else: ?>
          <tr><td colspan="8" class="text-center">Tidak ada data surat keluar.</td></tr>
        <?php endif ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-between align-items-center mt-3">
  <div class="small text-muted">
    Total Data: <?= $pager->getTotal() ?>
  </div>
  <div>
    <?= $pager->links('default', 'bootstrap') ?>
  </div>
</div>

<!-- Modal Tambah & Edit -->
<?= $this->include('surat_keluar/_modal') ?>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  function setHapusSurat(id) {
    document.getElementById('hapusSuratId').value = id;
    document.getElementById('formHapusSuratKeluar').action = '<?= site_url('suratkeluar/delete') ?>/' + id;
  }
</script>

<?= $this->endSection() ?>
