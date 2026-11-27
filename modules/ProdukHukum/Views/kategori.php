<!-- Modules\ProdukHukum\Views\kategori.php -->

<?= $this->extend('\Modules\ProdukHukum\Views\layout') ?>
<?= $this->section('content_produkhukum') ?>

<h5 class="mb-3"><i class="bi bi-folder"></i> Kategori Produk Hukum</h5>

<?php if (in_array(session('level'), ['admin', 'operator'])): ?>
<form method="post" action="<?= site_url('produkhukumkategori/store') ?>" class="d-flex flex-wrap gap-2 align-items-center mb-3">
  <?= csrf_field() ?>
  
  <!-- Hidden input untuk edit -->
  <input type="hidden" name="id" id="kategori-id">
  <!-- Input kategori -->
  <input type="text" name="nama" class="form-control" id="kategori-nama"
         placeholder="Nama Kategori Baru" required style="flex:1; min-width:200px;">

  <!-- Tombol simpan -->
  <button class="btn btn-primary" id="btn-submit">
    <i class="bi bi-save"></i> Simpan
  </button>
</form>
<?php endif ?>


<table class="table table-bordered table-sm">
  <thead>
    <tr>
      <th>#</th>
      <th>Nama Kategori</th>
      <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
      <th>Aksi</th>
      <?php endif ?>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($kategori as $i => $k): ?>
    <tr>
      <td><?= $i+1 ?></td>
      <td><?= esc($k['nama']) ?></td>
      <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
      <td>
        <button class="btn btn-sm btn-outline-warning btn-edit" 
                data-id="<?= $k['id'] ?>" 
                data-nama="<?= esc($k['nama']) ?>">
          <i class="bi bi-pencil"></i>
        </button>
        <button class="btn btn-sm btn-outline-danger btn-hapus" 
                data-id="<?= $k['id'] ?>" 
                data-nama="<?= esc($k['nama']) ?>" 
                data-bs-toggle="modal" 
                data-bs-target="#modalHapusKategori">
          <i class="bi bi-trash"></i>
        </button>
        
      </td>
      <?php endif ?>
    </tr>
    <?php endforeach ?>
  </tbody>
</table>

<!-- paginasi  -->
 <div class="d-flex justify-content-between align-items-center mt-3">
  <div class="small text-muted">
    Total: <?= $pager->getTotal('kategori') ?> data
  </div>
  <div>
    <?= $pager->links('kategori', 'bootstrap') ?>
  </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="modalHapusKategori" tabindex="-1" aria-labelledby="modalHapusKategoriLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" id="formHapusKategori">
      <?= csrf_field() ?>
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="modalHapusKategoriLabel"><i class="bi bi-exclamation-triangle-fill"></i> Konfirmasi Hapus</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>Apakah Anda yakin ingin menghapus kategori <strong id="namaKategoriHapus"></strong>?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Ya, Hapus</button>
        </div>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  // Untuk tombol edit 
  document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('kategori-id').value = btn.dataset.id;
      document.getElementById('kategori-nama').value = btn.dataset.nama;
      document.getElementById('btn-submit').innerText = 'Update';
    });
  });

  // Untuk modal hapus
  document.querySelectorAll('.btn-hapus').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.id;
      const nama = btn.dataset.nama;

      document.getElementById('namaKategoriHapus').textContent = nama;
      document.getElementById('formHapusKategori').action = '<?= site_url('produkhukumkategori/delete/') ?>' + id;
    });
  });
</script>
<?= $this->endSection() ?>
