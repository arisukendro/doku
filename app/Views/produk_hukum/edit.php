<?= $this->extend('layout/master') ?>
<?= $this->section('content') ?>
<?= view('layout/flash') ?>

<div class="alert alert-danger d-none" id="editError"></div>

<h4>Edit Produk Hukum</h4>

<form id="formEdit" action="<?= site_url('produkhukum/update/' . $produk['id']) ?>" method="post" enctype="multipart/form-data">
  <div class="row">
    <!-- Form Utama -->
    <div class="col-md-7">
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
            <label for="tags" class="form-label">Tags (Opsional)</label>
            <input type="text" name="tags" id="tags" class="form-control" value="<?= esc($produk['tags']) ?>" placeholder="Pisahkan dengan koma (,)">
          </div>

        </div>
      </div>
    </div>

    <!-- Form Upload Dokumen -->
    <div class="col-md-5">
      <div class="card mb-4">
        <div class="card-header fw-bold bg-light">Upload Dokumen Lampiran</div>
        <div class="card-body">

          <div class="mb-2 text-muted small">Dokumen bersifat opsional. File yang diunggah akan ditambahkan.</div>

          <div id="file-container">
            <div class="row g-2 mb-2 file-row">
              <div class="col-7">
                <input type="text" name="nama_file[]" class="form-control" placeholder="Nama File (contoh: SK Penetapan)">
              </div>
              <div class="col-4">
                <input type="file" name="berkas[]" class="form-control">
              </div>
              <div class="col-1">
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
    <a href="<?= site_url('produkhukum') ?>" class="btn btn-secondary">
      <i class="bi bi-arrow-left"></i> Batal
    </a>
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
  </div>
</form>


<h5 class="mt-4">File yang Sudah Ada</h5>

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

<?= $this->endSection() ?>


<?= $this->section('script') ?>
<script>
  // Hapus baris
  document.addEventListener('click', e => {
    if (e.target.closest('.btnRemove')) {
      e.target.closest('.file-row').remove();
    }
  });

  // Tambah baris
  document.getElementById('btnAddRow').addEventListener('click', () => {
    const container = document.getElementById('file-container');
    const row = container.querySelector('.file-row');
    const clone = row.cloneNode(true);
    clone.querySelectorAll('input').forEach(input => input.value = '');
    container.appendChild(clone);
  });


  $(document).ready(function () {
    console.log("Document ready!");

  $('#formEdit').on('submit', function (e) {
    e.preventDefault();
    console.log("Form submitted via AJAX!");

    const formData = new FormData(this);

    $.ajax({
      url: this.action,
      method: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      success: function (res) {
        console.log("Success:", res);
        if (res.success) {
          window.location.href = res.redirect;
        }
      },
      error: function (xhr) {
        let res = xhr.responseJSON;
        console.log("Error:", res);
        let errorMsg = '<ul>';
        res.errors.forEach(err => {
          errorMsg += `<li>${err}</li>`;
        });
        errorMsg += '</ul>';

        $('#editError').html(errorMsg).removeClass('d-none');
      }
    });
  });
});

</script>

<?= $this->endSection() ?>
