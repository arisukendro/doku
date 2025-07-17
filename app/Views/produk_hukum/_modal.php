<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form id="formProduk" action="<?= site_url('produkhukum/store') ?>" method="post" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Produk Hukum</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

          <div id="ajaxError" class="alert alert-danger d-none"></div>

          <!-- No Register + Kategori -->
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="no_register" class="form-label">Nomor Register</label>
              <input type="text" name="no_register" id="no_register" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label for="kategori" class="form-label">Kategori</label>
              <select name="kategori" id="kategori" class="form-select" required>
                <option value="">Pilih Kategori</option>
                <?php foreach ($kategoriList as $k): ?>
                  <option value="<?= $k['id'] ?>"><?= esc($k['nama']) ?></option>
                <?php endforeach ?>
              </select>
            </div>
          </div>

          <!-- Tanggal + Nomor Produk Hukum -->
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="tanggal" class="form-label">Tanggal</label>
              <input type="date" name="tanggal" id="tanggal" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label for="nomor" class="form-label">Nomor Produk Hukum</label>
              <input type="text" name="nomor" id="nomor" class="form-control">
            </div>
          </div>

          <!-- Judul -->
          <div class="mb-3">
            <label for="judul" class="form-label">Judul Produk Hukum</label>
            <input type="text" name="judul" id="judul" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="tags" class="form-label">Tags (Opsional)</label>
            <input type="text" name="tags" id="tags" class="form-control" placeholder="Pisahkan dengan koma (,)">
          </div>
          <!-- Upload Dokumen -->
          <label>Upload Dokumen:</label>
          <small class="text-muted d-block mb-2">Boleh kosong jika belum tersedia. File yang belum tersedia akan dilabeli [Dipesan]</small>

          <div id="file-container">
            <div class="row g-2 mb-2 file-row">
              <div class="col-md-6">
                <input type="text" name="nama_file[]" class="form-control" placeholder="Nama File (contoh: SK Penetapan)">
              </div>
              <div class="col-md-5">
                <input type="file" name="berkas[]" class="form-control">
              </div>
              <div class="col-md-1">
                <button type="button" class="btn btn-danger btnRemove"><i class="bi bi-x"></i></button>
              </div>
            </div>
          </div>

          <button type="button" id="btnAddRow" class="btn btn-secondary btn-sm mt-2">
            <i class="bi bi-plus-circle"></i> Tambah Baris
          </button>
        </div>

        <div class="modal-footer">
          <button type="submit" id="btnSubmit" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="modalDelete" tabindex="-1" aria-labelledby="modalDeleteLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" id="formDelete" action="">
      <?= csrf_field() ?>
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="modalDeleteLabel">Konfirmasi Hapus</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <p>Yakin ingin menghapus produk hukum berikut?</p>
          <strong id="delete-judul" class="text-danger"></strong>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Hapus</button>
        </div>
      </div>
    </form>
  </div>
</div>


<!-- Modal Cetak Katalog -->
<div class="modal fade" id="modalPrint" tabindex="-1" aria-labelledby="modalPrintLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formCetak" action="<?= site_url('produkhukum/print') ?>" method="post" target="_blank" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title" id="modalPrintLabel">Cetak Katalog Produk Hukum</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="kategori" class="form-label">Kategori</label>
          <select name="kategori" class="form-select" required>
            <?php foreach ($kategoriList as $k): ?>
              <option value="<?= $k['id'] ?>"><?= esc($k['nama']) ?></option>
            <?php endforeach ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="tahun" class="form-label">Tahun</label>
          <select name="tahun" class="form-select" required>
            <?php foreach ($tahunList as $t): ?>
              <option value="<?= $t ?>"><?= $t ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Output</label>
          <select name="output" class="form-select" required>
            <option value="pdf">PDF</option>
            <option value="excel">Excel</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">
          <i class="bi bi-printer"></i> Cetak
        </button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>
