<?= $this->extend('layout/master') ?>
<?= $this->section('content') ?>
<?= view('layout/flash') ?>


  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="me-auto mb-0">📚 Produk Hukum</h4>

    <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
    <div class="d-flex gap-2">
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-circle"></i> Tambah
      </button>
      
      <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalPrint">
        <i class="bi bi-printer"></i> Katalog
      </button>

      <a href="<?= site_url('produkhukumkategori') ?>" class="btn btn-secondary">
        <i class="bi bi-tags"></i> Kelola Kategori
      </a>
    </div>
    <?php endif ?>
  </div>

<div class="bg-light p-4 rounded">
  <!-- filter / pencarian  -->
  <div class="mb-4 row justify-content-center">
    <div class="col-12 col-lg-8">
      <form method="get" action="<?= site_url('produkhukum') ?>">
        <div class="input-group input-group-md">
          <!-- Input Keyword -->
          <input type="text" name="keyword" class="form-control" 
                placeholder="Cari judul..." 
                value="<?= esc($request->getGet('keyword')) ?>" 
                style="flex-basis: 50%; min-width: 160px;">

          <!-- Dropdown Kategori -->
          <select name="kategori" class="form-select w-auto flex-grow-0" style="max-width: 180px;">
            <option value="">Kategori</option>
            <?php foreach ($kategoriList as $k): ?>
              <option value="<?= esc($k['nama']) ?>" <?= ($k['nama'] == $request->getGet('kategori')) ? 'selected' : '' ?>>
                <?= esc($k['nama']) ?>
              </option>
            <?php endforeach ?>
          </select>

          <!-- Dropdown Tahun -->
          <select name="tahun" class="form-select w-auto flex-grow-0" style="max-width: 100px;">
            <option value="">Tahun</option>
            <?php foreach ($tahunList as $t): ?>
              <option value="<?= $t ?>" <?= ($request->getGet('tahun') == $t) ? 'selected' : '' ?>>
                <?= $t ?>
              </option>
            <?php endforeach ?>
          </select>
          
          <!-- Tombol Tampilkan -->
          <button type="submit" class="btn btn-outline-secondary">
            <i class="bi bi-search"></i>
          </button>

        </div>
      </form>
    </div>
  </div>

  <!-- Daftar Produk -->
  <div class="table-responsive">
  <table class="table table-striped table-hover table-sm">
    <thead class="table-light">
      <tr>
        <th>#</th>
        <th>Nomor</th>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Tanggal</th>
        <th>Aksi</th>
      </tr>
    </thead>

    <tbody id="produkBody">
      <?php $start = 1 + ($pager->getCurrentPage('produk') - 1) * $pager->getPerPage('produk'); ?>
      
      <?php if (empty($produkList)): ?>
        <tr>
          <td colspan="6" class="text-center text-muted py-4">
            <em>Tidak ada data.</em>
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($produkList as $i => $p): ?>
          <tr>
            <td><?= $start + $i ?></td>
            <td>
              <?= esc($p['nomor']) ?>
              <?php if (empty($p['file_count']) || $p['file_count'] == 0): ?>
                <span class="badge bg-warning text-dark fw-normal small ms-2">Nomor Dipesan</span>
              <?php endif ?>
            </td>
            <td><?= esc($p['judul']) ?></td>
            <td><?= esc($p['kategori_nama'] ?? '-') ?></td>
            <td><?= date('d-m-Y', strtotime($p['tanggal'])) ?></td>
            <td>
              <a href="<?= site_url('produkhukum/detil/' . $p['id']) ?>" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-eye"></i>
              </a>
              <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
              <a href="<?= site_url('produkhukum/edit/' . $p['id']) ?>" class="btn btn-outline-warning btn-sm btnEdit">
                <i class="bi bi-pencil"></i>
              </a>
              <button class="btn btn-outline-danger btn-sm btnDelete"
                      data-bs-toggle="modal"
                      data-bs-target="#modalDelete"
                      data-id="<?= $p['id'] ?>"
                      data-judul="<?= esc($p['judul']) ?>">
                <i class="bi bi-trash"></i>
              </button>
              <?php endif ?>
            </td>
          </tr>
        <?php endforeach ?>
      <?php endif ?>
    </tbody>


    </table>
  </div>
</div>

<!-- !-- Pagination -->
<div class="d-flex justify-content-between align-items-center mt-3">
  <div class="small text-muted">
    Total Data
  </div>
  <div>
    <?= $pager->links('default', 'bootstrap') ?>
  </div>
</div>


<?= view('produk_hukum/_modal') ?>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
  <?= view('produk_hukum/_script') ?>
<?= $this->endSection() ?>