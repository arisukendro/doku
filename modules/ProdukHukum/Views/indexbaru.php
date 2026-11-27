<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<div class="row">
  <!-- Sidebar kategori -->
  <div class="col-lg-3 mb-3">
    <div class="list-group">
      <a href="<?= site_url('produkhukum?kategori=all') ?>" 
         class="list-group-item list-group-item-action <?= $kategoriId === 'all' ? 'active' : '' ?>">
        Semua Kategori
      </a>
      <?php foreach ($kategoriList as $k): ?>
        <a href="<?= site_url('produkhukum?kategori=' . $k['id']) ?>"
           class="list-group-item list-group-item-action <?= $kategoriId == $k['id'] ? 'active' : '' ?>">
          <?= esc($k['nama']) ?>
        </a>
      <?php endforeach ?>
    </div>
  </div>

  <!-- Konten produk hukum -->
  <div class="col-lg-9">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
      <h4 class="me-auto mb-0">📚 Produk Hukum</h4>
      <?php if ((string) session('level') === 'admin' || ((string) session('level') === 'operator' && has_app_role('operator_produk_hukum'))): ?>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
          <i class="bi bi-plus-circle"></i> Tambah
        </button>
      <?php endif ?>
    </div>

    <div class="bg-light p-3 rounded mb-3">
      <form method="get" action="<?= site_url('produkhukum') ?>">
        <div class="input-group input-group-md">
          <!-- input pencarian -->
          <input type="text" name="q" class="form-control"
                 placeholder="Cari nomor / judul / tentang"
                 value="<?= esc($keyword) ?>">

          <!-- hidden kategori agar tetap terfilter -->
          <input type="hidden" name="kategori" value="<?= esc($kategoriId) ?>">

          <button class="btn btn-outline-secondary" type="submit">
            <i class="bi bi-search"></i>
          </button>
        </div>
      </form>
    </div>

    <div class="table-responsive">
      <table class="table table-striped table-hover table-sm">
        <thead class="table-light">
          <tr>
            <th>Nomor</th>
            <th>Judul</th>
            <th>Tanggal</th>
            <?php if ((string) session('level') === 'admin' || ((string) session('level') === 'operator' && has_app_role('operator_produk_hukum'))): ?><th>Aksi</th><?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php if ($produk): ?>
            <?php foreach ($produk as $p): ?>
              <tr>
                <td><?= esc($p['nomor']) ?></td>
                <td><?= esc($p['judul']) ?></td>
                <td><?= date('d-m-Y', strtotime($p['tanggal'])) ?></td>
                <?php if ((string) session('level') === 'admin' || ((string) session('level') === 'operator' && has_app_role('operator_produk_hukum'))): ?><td>
                  <a href="<?= site_url('produkhukum/detil/' . $p['id']) ?>" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-eye"></i>
                  </a>
                  <?php if ((string) session('level') === 'admin' || ((string) session('level') === 'operator' && has_app_role('operator_produk_hukum'))): ?>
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
                </td><?php endif; ?>
              </tr>
            <?php endforeach ?>
          <?php else: ?>
            <tr>
              <td colspan="5" class="text-center">Tidak ada data produk hukum.</td>
            </tr>
          <?php endif ?>
        </tbody>
      </table>
    </div>

    <!-- pagination -->
    <div class="d-flex justify-content-between align-items-center mt-3">
      <div class="small text-muted">
        Total Data: <?= $pager->getTotal() ?>
      </div>
      <div>
        <?= $pager->links('default', 'bootstrap') ?>
      </div>
    </div>
  </div>
</div>

<!-- modal -->
<?= view('Modules\ProdukHukum\Views\_modal') ?>

<script>
  // isi modal edit
  document.querySelectorAll('.btnEdit').forEach(btn => {
    btn.addEventListener('click', function () {
      document.getElementById('formEdit').action = '<?= site_url('produkhukum/update') ?>/' + this.dataset.id;
      document.getElementById('edit-id').value = this.dataset.id;
      document.getElementById('edit-nomor').value = this.dataset.nomor;
      document.getElementById('edit-judul').value = this.dataset.judul;
      document.getElementById('edit-tentang').value = this.dataset.tentang;
      document.getElementById('edit-tanggal').value = this.dataset.tanggal;
      document.getElementById('edit-file-lama').value = this.dataset.file;
    });
  });

  // hapus
  document.querySelectorAll('.btnDelete').forEach(btn => {
    btn.addEventListener('click', function () {
      document.getElementById('formDelete').action = '<?= site_url('produkhukum/delete') ?>/' + this.dataset.id;
      document.getElementById('delete-judul').textContent = this.dataset.judul;
    });
  });
</script>

<?= $this->endSection() ?>
