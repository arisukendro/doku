<?= $this->extend('\Modules\ProdukHukum\Views\layout') ?>
<?= $this->section('content_produkhukum') ?>

<?php foreach ($kategori as $k): ?>
  <?php if ($produk['kategori_id'] == $k['id']): ?>
    <div class="mb-3">
      <h5 class="mb-1">📚 <?= esc($k['nama']) ?> <small class="text-muted"> | Edit</small></h5>
    </div>
  <?php endif ?>
<?php endforeach ?>

<div class="content-inner">
  <div id="editError" class="d-none"></div>
  <form id="formEdit" action="<?= site_url('produkhukum/update/' . $produk['id']) ?>" method="post" enctype="multipart/form-data">
    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">

    <div class="row">
      <div class="col-12">
        <!-- Informasi Produk Hukum -->
        <div class="card mb-4">
          <div class="card-header fw-bold bg-light">Informasi Produk Hukum</div>
          <div class="card-body">

            <!-- Kategori & No Register -->
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="kategori" class="form-label">Kategori</label>
                <select name="kategori" id="kategori" class="form-select" required>
                  <?php foreach ($kategori as $k): ?>
                    <option value="<?= $k['id'] ?>" <?= $produk['kategori_id'] == $k['id'] ? 'selected' : '' ?>>
                      <?= esc($k['nama']) ?>
                    </option>
                  <?php endforeach ?>
                </select>
              </div>
              <div class="col-md-6">
                <label for="no_register" class="form-label">No. Register</label>
                <input type="text" name="no_register" id="no_register" class="form-control" required value="<?= esc($produk['no_register']) ?>">
              </div>
            </div>

            <!-- Nomor & Tanggal -->
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="nomor" class="form-label">Nomor Produk Hukum</label>
                <input type="text" name="nomor" id="nomor" class="form-control" required value="<?= esc($produk['nomor']) ?>">
              </div>
              <div class="col-md-6">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control" required value="<?= $produk['tanggal'] ?? '' ?>">
              </div>
            </div>

            <!-- Judul -->
            <div class="mb-3">
              <label for="judul" class="form-label">Judul Produk Hukum</label>
              <input type="text" name="judul" id="judul" class="form-control" required value="<?= esc($produk['judul']) ?>">
            </div>

            <!-- Tags -->
            <div class="mb-3">
              <label for="tags" class="form-label">Kata Kunci </label>
              <input type="text" name="tags" id="tags" class="form-control" value="<?= esc($produk['tags']) ?>" placeholder="Contoh: Sengketa MK #Berkas Calon">
              <small class="text-muted">Pisahkan dengan tanda #</small>
            </div>
          </div>
        </div>

        <!-- Upload Dokumen -->
        <div class="card mb-4">
          <div class="card-header fw-bold bg-light">Upload Dokumen Lampiran</div>
          <div class="card-body">

            <div class="mb-2 text-muted small">Dokumen bersifat opsional. File yang diunggah akan ditambahkan.</div>

            <div id="file-container">
              <div class="row g-2 mb-2 file-row">
                <div class="col-md-7 col-12">
                  <input type="text" name="nama_file[]" class="form-control" placeholder="Nama File (contoh: SK Penetapan)">
                </div>
                <div class="col-md-4 col-12">
                  <input type="file" name="berkas[]" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
                </div>
                <div class="col-md-1 col-12">
                  <button type="button" class="btn btn-danger btnRemove"><i class="bi bi-x"></i></button>
                </div>
              </div>
            </div>

            <button type="button" id="btnAddRow" class="btn btn-secondary btn-sm mt-2">
              <i class="bi bi-plus-circle"></i> Tambah Baris
            </button>

          </div>
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-between">

      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
  </form>

  <hr>

  <h6 class="mt-4">Dokumen Lampiran</h6>

  <?php if ($files): ?>
    <ul class="list-group">
      <?php foreach ($files as $f): ?>
        <li class="list-group-item d-flex justify-content-between">
          <div>
            <?= esc($f['nama']) ?>
          </div>
          <div class="btn-group btn-group-sm">
            <a href="<?= base_url($f['path'] . $f['file']) ?>" target="_blank" class="btn btn-outline-primary">
              <i class="bi bi-download"></i> <?= pathinfo($f['file'], PATHINFO_EXTENSION) ?>
            </a>
            <a href="<?= site_url('produkhukum/hapusfile/' . $f['id']) ?>" class="btn btn-outline-danger"
              onclick="return confirm('Yakin ingin menghapus file ini?')">
              <i class="bi bi-trash"></i>
            </a>
          </div>
        </li>
      <?php endforeach ?>
    </ul>
  <?php else: ?>
    <div class="text-muted">Belum ada file</div>
  <?php endif ?>

</div>
<?= $this->endSection() ?>


<?= $this->section('script') ?>
<script>
$(document).ready(function() {
    // Tambah baris file
    $('#btnAddRow').on('click', function() {
        let row = `
        <div class="row g-2 mb-2 file-row">
          <div class="col-7">
            <input type="text" name="nama_file[]" class="form-control" placeholder="Nama File (contoh: SK Penetapan)">
          </div>
          <div class="col-4">
            <input type="file" name="berkas[]" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
          </div>
          <div class="col-1">
            <button type="button" class="btn btn-danger btnRemove"><i class="bi bi-x"></i></button>
          </div>
        </div>`;
        $('#file-container').append(row);
    });

    // Hapus baris file
    $(document).on('click', '.btnRemove', function() {
        $(this).closest('.file-row').remove();
    });


    function showErrors(errors) {
        let errorHtml = '<div class="alert alert-danger"><ul>';
        errors.forEach(error => errorHtml += `<li>${error}</li>`);
        errorHtml += '</ul></div>';
        
        $('#editError').html(errorHtml).removeClass('d-none');
        $('html, body').animate({ scrollTop: $('#editError').offset().top - 100 }, 500);
    }
});
</script>

<style>
.spin {
    animation: spin 1s linear infinite;
}
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
</style>
<?= $this->endSection() ?>
