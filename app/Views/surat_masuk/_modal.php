
<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form action="<?= site_url('suratmasuk/store') ?>" method="post" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Surat Masuk</h5>
        <button class="btn-close" data-bs-dismiss="modal" type="button"></button>
      </div>
      <div class="modal-body row g-3">
        <div class="col-md-6">
          <label>No. Agenda (sebelumnya: <?= esc($lastAgenda) ?>)</label>
          <input type="text" name="no_agenda" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label>Pengirim</label>
          <input type="text" name="pengirim" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label>Perihal</label>
          <input type="text" name="perihal" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label>Nomor Surat</label>
          <input type="text" name="nomor_surat" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label>Tanggal Surat</label>
          <input type="date" name="tanggal_surat" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label>Tanggal Diterima</label>
          <input type="date" name="tanggal_diterima" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label>Tags (pisahkan dengan koma)</label>
          <input type="text" name="tags" class="form-control" placeholder="misal: sengketa pilkada,penting,rahasia" required>
        </div>

        <div class="col-12">
          <label>Berkas (PDF)</label>
          <input type="file" name="berkas" class="form-control" accept=".pdf" required>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Batal</button>
        <button class="btn btn-primary" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form method="post" enctype="multipart/form-data" class="modal-content" id="formEdit">
      <div class="modal-header">
        <h5 class="modal-title">Edit Surat Masuk</h5>
        <button class="btn-close" data-bs-dismiss="modal" type="button"></button>
      </div>
      <div class="modal-body row g-3">
        <input type="hidden" name="id" id="edit-id">

        <div class="col-md-6">
          <label>No. Agenda</label>
          <input type="text" name="no_agenda" id="edit-no_agenda" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label>Pengirim</label>
          <input type="text" name="pengirim" id="edit-pengirim" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label>Perihal</label>
          <input type="text" name="perihal" id="edit-perihal" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label>Nomor Surat</label>
          <input type="text" name="nomor_surat" id="edit-nomor_surat" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label>Tanggal Surat</label>
          <input type="date" name="tanggal_surat" id="edit-tanggal_surat" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label>Tanggal Diterima</label>
          <input type="date" name="tanggal_diterima" id="edit-tanggal_diterima" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label>Tags (pisahkan dengan koma)</label>
          <input type="text" name="tags" id="edit-tags" class="form-control" value="<?= esc($surat['tags'] ?? '') ?>" required>
        </div>
        <div class="col-12">
          <label>Ganti Berkas PDF (Opsional)</label>
          <input type="file" name="berkas" class="form-control" accept=".pdf">
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Batal</button>
        <button class="btn btn-primary" type="submit">Update</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="modalDelete" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" class="modal-content" id="formDelete">
      <?= csrf_field() ?>
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Konfirmasi Hapus</h5>
        <button class="btn-close" type="button" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Yakin ingin menghapus surat dengan perihal:</p>
        <p><strong id="delete-perihal" class="text-danger"></strong></p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-danger" type="submit">Hapus</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Cetak PDF -->
<div class="modal fade" id="modalPrint" tabindex="-1" aria-labelledby="modalPrintLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formCetak"  action="<?= site_url('suratmasuk/print') ?>" method="post" target="_blank" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Cetak Katalog Surat Masuk</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Bulan</label>
          <select name="bulan" class="form-select">
            <option value="all">– Semua Bulan –</option>
            <?php foreach ($bulanList as $num => $name): ?>
              <option value="<?= $num ?>"><?= $name ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Tahun</label>
          <select name="tahun" class="form-select">
            <?php foreach ($tahunList as $t): ?>
              <option value="<?= $t['tahun'] ?>"><?= $t['tahun'] ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Output</label>
          <select name="output" class="form-select">
            <option value="pdf">PDF</option>
            <option value="excel">Excel</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" type="submit"><i class="bi bi-printer"></i> Cetak</button>
      </div>
    </form>
  </div>
</div>


<script>
  document.getElementById('formCetak').addEventListener('submit', function () {
    const modal = bootstrap.Modal.getInstance(document.getElementById('modalPrint'));
    modal.hide();
  });
</script>

