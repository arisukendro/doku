<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
  .sm-head {
    background: linear-gradient(135deg, #0f6a45 0%, #1c9363 58%, #62c995 100%);
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(15, 106, 69, 0.2);
  }
  .sm-head,
  .sm-head h5,
  .sm-head small,
  .sm-head span {
    color: #fff !important;
  }
  .sm-head h5 { margin: 0; font-weight: 700; }
  .sm-head-sub { color: rgba(255,255,255,.95) !important; }
  .sm-subject {
    background: #fff;
    border: 1px solid #d8efe4;
    border-left: 5px solid #1c9363;
    border-radius: .85rem;
    box-shadow: 0 8px 20px rgba(8, 59, 36, 0.08);
    padding: 1rem 1.1rem;
  }
  .sm-subject-label {
    font-size: .78rem;
    letter-spacing: .04em;
    text-transform: uppercase;
    color: #64748b;
    font-weight: 700;
    margin-bottom: .35rem;
  }
  .sm-subject-title {
    margin: 0;
    color: #0f2f53;
    font-size: 1.05rem;
    font-weight: 400;
    line-height: 1.35;
  }
  .sm-info-title {
    color: #163a66;
    font-weight: 700;
    margin-bottom: .75rem;
  }
  .sm-info-card {
    background: #fff;
    border: 1px solid #e7edf7;
    border-radius: .8rem;
    padding: .85rem .9rem;
    height: 100%;
    box-shadow: 0 2px 8px rgba(15, 45, 80, 0.05);
  }
  .sm-info-card small {
    color: #6b7f99;
  }
</style>

<div class="sm-head mb-3">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <h5 class="mb-1">Detail Surat Keluar</h5>
      <small class="sm-head-sub d-block">Ringkasan surat keluar dan lampiran</small>
    </div>
    <?php if ($surat['berkas']) : ?>
      <a href="<?= base_url('uploads/surat_keluar/' . $surat['berkas']) ?>"
         class="btn btn-outline-light"
         target="_blank">
        <i class="bi bi-download"></i> Unduh Surat
      </a>
    <?php endif ?>
  </div>
</div>

<div class="sm-subject mb-3">
  <div class="sm-subject-label">Perihal Surat</div>
  <h2 class="sm-subject-title"><?= esc($surat['perihal'] ?? '-') ?></h2>
</div>

<div class="mb-4">
  <div class="sm-info-title">Informasi Surat</div>
  <div class="row g-3 text-muted">
    <div class="col-md-4">
      <div class="sm-info-card d-flex gap-2 align-items-start">
        <i class="bi bi-envelope-paper fs-5 text-primary"></i>
        <div>
          <small>Tujuan</small><br>
          <span><?= esc($surat['tujuan']) ?></span>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="sm-info-card d-flex gap-2 align-items-start">
        <i class="bi bi-hash fs-5 text-primary"></i>
        <div>
          <small>Nomor Surat</small><br>
          <span><?= esc($surat['nomor_surat']) ?></span>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="sm-info-card d-flex gap-2 align-items-start">
        <i class="bi bi-journal-text fs-5 text-primary"></i>
        <div>
          <small>No. Register</small><br>
          <span><?= esc($surat['no_register']) ?></span>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="sm-info-card d-flex gap-2 align-items-start">
        <i class="bi bi-calendar-check fs-5 text-primary"></i>
        <div>
          <small>Tanggal Surat</small><br>
          <span><?= tanggal_indonesia($surat['tanggal_surat']) ?></span>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="sm-info-card d-flex gap-2 align-items-start">
        <i class="bi bi-tags fs-5 text-primary"></i>
        <div>
          <small>Tags</small><br>
          <?php if (!empty($surat['tags'])): ?>
            <span class="badge bg-info text-dark text-wrap"><?= esc($surat['tags']) ?></span>
          <?php else: ?>
            <span class="text-muted">-</span>
          <?php endif ?>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="sm-info-card d-flex gap-2 align-items-start">
        <i class="bi bi-shield-lock fs-5 text-primary"></i>
        <div>
          <small>Sifat Surat</small><br>
          <?php $isRahasia = (($surat['sifat_surat'] ?? 'Biasa') === 'Rahasia'); ?>
          <span class="badge <?= $isRahasia ? 'bg-danger' : 'bg-secondary' ?>">
            <?= esc($surat['sifat_surat'] ?? 'Biasa') ?>
          </span>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="sm-info-card d-flex gap-2 align-items-start">
        <i class="bi bi-person-fill fs-5 text-primary"></i>
        <div>
          <small>Dibuat oleh</small><br>
          <?php if (!empty($surat['nama_pembuat'])): ?>
            <span><?= esc($surat['nama_pembuat']) ?></span>
          <?php else: ?>
            <span class="text-muted">-</span>
          <?php endif ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- =========================
     TAB NAVIGATION
========================= -->
<ul class="nav nav-tabs mb-3">
  <li class="nav-item">
    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-surat">
      <i class="bi bi-file-earmark-text"></i> Surat
    </button>
  </li>

  <li class="nav-item">
    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-lampiran">
      <i class="bi bi-paperclip"></i> Lampiran

      <?php if (!empty($lampiran)): ?>
        <span class="badge bg-secondary ms-1">
          <?= count($lampiran) ?>
        </span>
      <?php endif ?>
    </button>
  </li>

</ul>

<div class="tab-content">

  <!-- TAB SURAT -->
  <div class="tab-pane fade show active" id="tab-surat">

    <?php if (!$surat['berkas']): ?>
      <div class="alert alert-warning">
        <strong>Nomor dipesan:</strong> Berkas surat belum diunggah.
      </div>

      <form action="<?= site_url('suratkeluar/upload_berkas/' . $surat['id']) ?>"
            method="post"
            enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label">Unggah Berkas (PDF / PPT)</label>
          <input type="file"
                 name="berkas"
                 class="form-control"
                 accept=".pdf,.ppt,.pptx"
                 required>
        </div>
        <button class="btn btn-primary">
          <i class="bi bi-upload"></i> Upload Surat
        </button>
      </form>
    <?php else: ?>
      <iframe src="<?= base_url('uploads/surat_keluar/' . $surat['berkas']) ?>"
              class="w-100 border rounded"
              style="height: 550px;"></iframe>
    <?php endif ?>

  </div>

  <!-- TAB LAMPIRAN -->
  <div class="tab-pane fade" id="tab-lampiran">
    <?php
      $canDeleteLampiran = (string) (session('level') ?? '') === 'admin' || has_legacy_operator_access() || has_app_role('operator_surat_keluar')
        || ((int) (session('pegawai_id') ?? 0) === (int) ($surat['created_by'] ?? 0));
    ?>

    <?php if (!empty($lampiran)): ?>
      <div class="list-group">

        <?php foreach ($lampiran as $l): ?>
          <div class="list-group-item d-flex justify-content-between align-items-center">

            <div>
              <i class="bi bi-paperclip text-secondary"></i>
              <?= esc($l['nama_file']) ?>
            </div>

            <div class="d-flex gap-1">
              <a href="<?= base_url('uploads/surat_keluar/' . $l['file_path']) ?>"
                 class="btn btn-sm btn-outline-success"
                 target="_blank">
                <i class="bi bi-download"></i>
              </a>

              <?php if ($canDeleteLampiran): ?>
              <button type="button"
                      class="btn btn-sm btn-outline-danger"
                      data-bs-toggle="modal"
                      data-bs-target="#modalHapusLampiran"
                      onclick="setHapusLampiran('<?= $l['id'] ?>','<?= esc($l['nama_file']) ?>')">
                <i class="bi bi-trash"></i>
              </button>
              <?php endif ?>
            </div>

          </div>
        <?php endforeach ?>

      </div>
    <?php else: ?>
      <div class="alert alert-secondary">
        Tidak ada lampiran.
      </div>
    <?php endif ?>

  </div>

</div>


<!-- =========================
     MODAL HAPUS LAMPIRAN
========================= -->
<div class="modal fade"
     id="modalHapusLampiran"
     tabindex="-1"
     aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">
    <form method="post" id="formHapusLampiran">
      <?= csrf_field() ?>

      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title">
            <i class="bi bi-exclamation-triangle-fill"></i>
            Konfirmasi Hapus Lampiran
          </h5>
          <button type="button"
                  class="btn-close btn-close-white"
                  data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <p class="mb-2">
            Apakah Anda yakin ingin menghapus lampiran berikut?
          </p>

          <div class="alert alert-warning py-2">
            <strong id="namaLampiran"></strong>
          </div>

          <small class="text-muted">
            File akan dihapus permanen dari sistem.
          </small>
        </div>

        <div class="modal-footer">
          <button type="button"
                  class="btn btn-secondary"
                  data-bs-dismiss="modal">
            Batal
          </button>

          <button type="submit"
                  class="btn btn-danger">
            <i class="bi bi-trash"></i> Ya, Hapus
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
function setHapusLampiran(id, nama) {
  document.getElementById('namaLampiran').innerText = nama;
  document.getElementById('formHapusLampiran').action =
    '<?= site_url('suratkeluar/hapus_lampiran') ?>/' + id;
}
</script>

<?= $this->endSection() ?>
