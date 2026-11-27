<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form id="formProduk" action="<?= site_url('produkhukum/store') ?>" method="post" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Tambah Produk Hukum</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <?= csrf_field() ?>

          <div id="ajaxError" class="alert alert-danger d-none"></div>

          <!-- No Register + Kategori -->
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="kategori" class="form-label">Kategori</label>
              <select name="kategori" id="kategori" class="form-select" required>
                <option value="">Pilih Kategori</option>
                <?php foreach ($kategoriList as $k): ?>
                  <option value="<?= $k['id'] ?>"><?= esc($k['nama']) ?></option>
                <?php endforeach ?>
              </select>
            </div>
            <div class="col-md-6">
              <label for="no_register" class="form-label">Nomor Register</label>
              <input type="text" name="no_register" id="no_register" class="form-control" required>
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
            <label for="tags" class="form-label">Kata kunci pencarian <small class="text-muted">(Opsional)</small></label>
            <input type="text" name="tags" id="tags" class="form-control" placeholder="Contoh: Sengketa MK #KTP palsu">
            <small class="text-muted">Pisahkan dengan tanda #</small>
          </div>
          <!-- Upload Dokumen -->
          <label>Upload Dokumen:</label>
          <small class="text-muted d-block mb-2">Boleh kosong jika belum tersedia. File yang belum tersedia akan dilabeli [Dipesan]</small>

          <div id="file-container">
            <div class="row g-2 mb-2 file-row">
              <div class="col-md-6">
                <input type="text" name="nama_file[]" class="form-control" placeholder="Nama File (contoh: SK Penetapan Asli)">
              </div>
              <div class="col-md-5">
                <input type="file" name="berkas[]" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
              </div>
              <div class="col-md-1">
                <button type="button" class="btn btn-danger btnRemove"><i class="bi bi-x"></i></button>
              </div>
            </div>
          </div>

          <button type="button" id="btnAddRow" class="btn btn-outline-secondary btn-sm mt-2">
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
          <select name="kategori" id="printKategoriSelect" class="form-select" required>
            <?php foreach ($kategoriList as $k): ?>
              <option value="<?= $k['id'] ?>" <?= (string) ($kategoriId ?? '') === (string) $k['id'] ? 'selected' : '' ?>>
                <?= esc($k['nama']) ?>
              </option>
            <?php endforeach ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="tahun" class="form-label">Tahun</label>
          <select name="tahun" id="printTahunSelect" class="form-select" required>
            <?php foreach ($tahunList as $t): ?>
              <option value="<?= $t ?>" <?= (string) ($tahun ?? '') === (string) $t ? 'selected' : '' ?>>
                <?= $t ?>
              </option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Tanggal Cetak</label>
          <input type="date" name="tanggal_cetak" class="form-control" value="<?= date('Y-m-d') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Penandatangan</label>
          <select name="penandatangan_id" class="form-select select2">
            <option value="">-- Pilih --</option>
            <?php foreach (($penandatanganList ?? []) as $p): ?>
              <option value="<?= $p['id'] ?>">
                <?= esc($p['nama']) ?> - <?= esc($p['nama_jabatan'] ?? '-') ?>
              </option>
            <?php endforeach; ?>
          </select>
          <div class="form-text">
            Pilih nama hanya jika ingin menampilkan tanda tangan.
          </div>
        </div>
        <div class="mb-3">
          <label class="d-block mb-2">Metode Tanda Tangan</label>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="metode_ttd" id="ttdFileProduk" value="file" checked>
            <label class="form-check-label" for="ttdFileProduk">Tersimpan</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="metode_ttd" id="ttdCanvasProduk" value="canvas">
            <label class="form-check-label" for="ttdCanvasProduk">Canvas</label>
          </div>
        </div>
        <div id="ttdCanvasWrapProduk" class="mb-3 d-none">
          <label class="form-label">Tanda Tangan (Canvas)</label>
          <div class="border rounded p-2 bg-light">
            <canvas id="ttdCanvasAreaProduk" height="170" style="width:100%; background:#fff; border:1px dashed #8bb7ff;"></canvas>
            <div class="d-flex justify-content-between align-items-center mt-2">
              <small class="text-muted">Gunakan mouse atau sentuhan. Warna tinta biru.</small>
              <button type="button" class="btn btn-sm btn-outline-secondary" id="btnClearTtdCanvasProduk">
                Bersihkan
              </button>
            </div>
          </div>
          <input type="hidden" name="tanda_tangan_canvas" id="ttdCanvasDataProduk">
          <input type="hidden" name="tanda_tangan_canvas_filled" id="ttdCanvasFilledProduk" value="0">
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

<!-- Modal Daftar Produk Hukum Status Dipesan -->
<div class="modal fade" id="modalDipesanProduk" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-warning-subtle">
        <h5 class="modal-title">
          <i class="bi bi-hourglass-split me-1"></i> Daftar Produk Hukum Status Dipesan
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
          <table class="table table-sm table-striped table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="width:55px;">No</th>
                <th style="width:90px;">Reg</th>
                <th style="width:170px;">Nomor</th>
                <th>Judul</th>
                <th style="width:120px;">Tanggal</th>
                <th style="width:90px;" class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody id="phDipesanTbody">
              <tr><td colspan="6" class="text-center text-muted py-3">Memuat data...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="small text-muted" id="phDipesanInfo">-</div>
        <nav aria-label="Pagination dipesan">
          <ul class="pagination pagination-sm mb-0" id="phDipesanPager"></ul>
        </nav>
      </div>
    </div>
  </div>
</div>
