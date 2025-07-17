<?php if (in_array(session('level'), ['admin', 'operator'])): ?>
<!-- Modal Tambah Surat Keluar -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="<?= site_url('suratkeluar/store') ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Tambah Surat Keluar</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <!-- No Register & Tujuan -->
          <div class="row mb-3">
            <div class="col-md-6">
              <label>No. Register</label>
              <input type="text" name="no_register" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label>Tujuan</label>
              <input type="text" name="tujuan" class="form-control" required>
            </div>
          </div>

          <!-- Nomor Surat & Tanggal Surat -->
          <div class="row mb-3">
            <div class="col-md-6">
              <label>Nomor Surat</label>
              <input type="text" name="nomor_surat" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label>Tanggal Surat</label>
              <input type="date" name="tanggal_surat" class="form-control" required>
            </div>
          </div>

          <!-- Perihal -->
          <div class="mb-3">
            <label>Perihal</label>
            <input type="text" name="perihal" class="form-control" required>
          </div>

          <!-- Tags -->
          <div class="mb-3">
            <label>Tags</label>
            <input type="text" name="tags" class="form-control" placeholder="Contoh: undangan, penting" required>
          </div>

          <!-- Upload -->
          <div class="mb-3">
            <label>Upload Berkas PDF (Opsional)</label>
            <input type="file" name="berkas" class="form-control" accept=".pdf">
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>


<!-- Modal Edit Surat Keluar -->
<?php foreach ($surat as $s): ?>
  <div class="modal fade" id="modalEdit<?= $s['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <form action="<?= site_url('suratkeluar/update/' . $s['id']) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-content">
          <div class="modal-header bg-warning">
            <h5 class="modal-title">Edit Surat Keluar</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">
            <div class="mb-3">
              <label>No. Register</label>
              <input type="text" name="no_register" class="form-control" value="<?= esc($s['no_register']) ?>" required>
            </div>
            <div class="mb-3">
              <label>Tujuan</label>
              <input type="text" name="tujuan" class="form-control" value="<?= esc($s['tujuan']) ?>" required>
            </div>
            <div class="mb-3">
              <label>Perihal</label>
              <input type="text" name="perihal" class="form-control" value="<?= esc($s['perihal']) ?>" required>
            </div>
            <div class="mb-3">
              <label>Nomor Surat</label>
              <input type="text" name="nomor_surat" class="form-control" value="<?= esc($s['nomor_surat']) ?>" required>
            </div>
            <div class="mb-3">
              <label>Tanggal Surat</label>
              <input type="date" name="tanggal_surat" class="form-control" value="<?= $s['tanggal_surat'] ?>" required>
            </div>
            <div class="mb-3">
              <label>Tags</label>
              <input type="text" name="tags" class="form-control" value="<?= esc($s['tags']) ?>" required>
            </div>
            <div class="mb-3">
              <label>Ganti Berkas (PDF)</label>
              <input type="file" name="berkas" class="form-control" accept=".pdf">
              <small class="text-muted">Abaikan jika tidak ingin mengganti berkas.</small>
            </div>
          </div>

          <div class="modal-footer">
            <button class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          </div>
        </div>
      </form>
    </div>
  </div>
<?php endforeach ?>

<!-- Modal Hapus Surat Keluar -->
<div class="modal fade" id="modalHapusSuratKeluar" tabindex="-1" aria-labelledby="hapusSuratLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" id="formHapusSuratKeluar">
      <?= csrf_field() ?>
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="hapusSuratLabel"><i class="bi bi-exclamation-triangle-fill"></i> Konfirmasi Hapus</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p>Apakah Anda yakin ingin menghapus surat ini?</p>
          <input type="hidden" name="id" id="hapusSuratId">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Ya, Hapus</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Modal Cetak -->
<div class="modal fade" id="modalPrint" tabindex="-1" aria-labelledby="modalPrintLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formCetak" action="<?= site_url('suratkeluar/print') ?>" method="post" target="_blank" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Cetak Katalog Surat Keluar</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="bulan" class="form-label">Bulan</label>
          <select name="bulan" id="bulan" class="form-select">
            <option value="all">– Semua Bulan –</option>
            <?php foreach ($bulanList as $num => $name): ?>
              <option value="<?= $num ?>"><?= $name ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="mb-3">
          <label for="tahun" class="form-label">Tahun</label>
          <select name="tahun" id="tahun" class="form-select">
            <?php foreach ($tahunList as $t): ?>
              <option value="<?= $t['tahun'] ?>"><?= $t['tahun'] ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="mb-3">
          <label for="output" class="form-label">Output</label>
          <select name="output" id="output" class="form-select">
            <option value="pdf">PDF</option>
            <option value="excel">Excel</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak</button>
      </div>
    </form>
  </div>
</div>


<?= $this->section('script') ?>

<script>
  document.getElementById('formCetak').addEventListener('submit', function () {
    const modal = bootstrap.Modal.getInstance(document.getElementById('modalPrint'));
    modal.hide();
  });
</script>
<?= $this->endSection() ?>

<?php endif ?>
