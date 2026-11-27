<?= $this->extend('\Modules\ProdukHukum\Views\layout') ?>
<?= $this->section('content_produkhukum') ?>

<?php foreach ($kategori as $k): ?>
  <?php if ($k['id'] == $kategoriAktif): ?>
    <div class="mb-3">
      <h5 class="mb-1">📚 <?= esc($k['nama']) ?> <small class="text-muted">| Detil</small></h5>
    </div>
  <?php endif ?>
<?php endforeach ?>

<?php if ($msg = session()->getFlashdata('success')): ?>
  <div class="alert alert-success"><?= esc($msg) ?></div>
<?php endif ?>
<?php if ($msg = session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc($msg) ?></div>
<?php endif ?>
<?php $errors = session()->getFlashdata('errors'); ?>
<?php if (!empty($errors) && is_array($errors)): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($errors as $error): ?>
        <li><?= esc($error) ?></li>
      <?php endforeach ?>
    </ul>
  </div>
<?php endif ?>

<div class="content-inner">
  <div class="mb-4">

    <div class="mb-2 d-flex">
      <div class="me-2" style="width:120px;">
        <i class="bi bi-card-text me-1"></i> Judul
      </div>
      <div class="fw-bold "><?= esc($produk['judul']) ?></div>
    </div>

    <div class="mb-2 d-flex">
      <div class="me-2" style="width:120px;">
        <i class="bi bi-hash me-1"></i> Nomor
      </div>
      <div>
        <?php if (empty($files)): ?>
          <?= esc($produk['nomor']) ?> <span class="badge bg-warning text-dark">dipesan</span>
        <?php else: ?>
            <?= esc($produk['nomor']) ?>
        <?php endif ?>
      </div>
    </div>

    <div class="mb-2 d-flex flex-wrap gap-2">
      <div class="me-2" style="width:120px;">
        <i class="bi bi-tags me-1"></i> Kategori
      </div>
      <div class="d-flex flex-wrap align-items-center gap-3">
        <div>
          <?php foreach ($kategori as $k): ?>
            <?php if ($k['id'] == $kategoriAktif): ?>
              <span class="badge bg-primary"><?= esc($k['nama']) ?></span>
            <?php endif ?>
          <?php endforeach ?>
        </div>
        <div class="text-muted">•</div>
        <div>
          <i class="bi bi-calendar-event me-1"></i>
          <?= date('d-m-Y', strtotime($produk['tanggal'])) ?>
        </div>
        <div class="text-muted">•</div>
        <div>
          <i class="bi bi-tag me-1"></i>
          <?php if (!empty($produk['tags'])): ?>
            <?php foreach (explode(',', $produk['tags']) as $tag): ?>
              <span class="badge bg-info text-dark me-1"><?= trim($tag) ?></span>
            <?php endforeach ?>
          <?php else: ?>
            <span class="text-muted">-</span>
          <?php endif ?>
        </div>
        <div class="text-muted">•</div>
        <div>
          <i class="bi bi-person-badge me-1"></i>
          Dibuat oleh <?= esc($produk['created_by_nama'] ?? '-') ?>
        </div>
      </div>
    </div>

  </div>


  <div class="mt-4 mb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <h6 class="mb-0">Dokumen Lampiran:</h6>
    <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
      <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahLampiran">
        <i class="bi bi-paperclip"></i> Tambah Lampiran
      </button>
    <?php endif ?>
  </div>

  <?php if (empty($files)): ?>
    <p class="text-muted">Belum ada dokumen yang diunggah.</p>
  <?php else: ?>
    <ul class="list-group">
      <?php foreach ($files as $f): ?>
        <?php $ext = strtolower(pathinfo($f['file'], PATHINFO_EXTENSION)); ?>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <div>
            <?= esc($f['nama']) ?>
            <span class="text-primary fw-normal px-2 py-2 small">
              .<?= $ext ?>
            </span>
          </div>
          <button type="button"
                  class="btn btn-sm btn-outline-primary btnPreviewFile"
                  data-url="<?= base_url($f['path'] . $f['file']) ?>"
                  data-ext="<?= esc($ext) ?>">
            <i class="bi bi-eye"></i> Preview
          </button>
        </li>
      <?php endforeach ?>
    </ul>
  <?php endif ?>
</div>

<?php if (in_array(session('level'), ['admin', 'operator'])): ?>
  <div class="modal fade" id="modalTambahLampiran" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <form action="<?= site_url('produkhukum/tambahfile/' . $produk['id']) ?>" method="post" enctype="multipart/form-data" class="modal-content">
        <?= csrf_field() ?>
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title"><i class="bi bi-paperclip me-1"></i> Tambah Lampiran</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div id="lampiranContainer">
            <div class="row g-2 mb-2 lampiran-row">
              <div class="col-md-6">
                <input type="text" name="nama_file[]" class="form-control" placeholder="Nama file (contoh: SK Penetapan)">
              </div>
              <div class="col-md-5">
                <input type="file" name="berkas[]" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
              </div>
              <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger btnRemoveLampiran"><i class="bi bi-x"></i></button>
              </div>
            </div>
          </div>
          <button type="button" class="btn btn-outline-secondary btn-sm mt-2" id="btnTambahLampiranRow">
            <i class="bi bi-plus-circle"></i> Tambah Baris
          </button>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan Lampiran
          </button>
        </div>
      </form>
    </div>
</div>
<?php endif ?>

<div class="modal fade" id="modalPreviewFile" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-file-earmark-text"></i> Preview Lampiran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <iframe id="previewFrame" src="" style="width:100%; height:75vh; border:0; display:none;"></iframe>
        <div id="previewFallback" class="p-4 text-center text-muted" style="display:none;">
          Preview embed tersedia untuk PDF. File ini akan dibuka di tab baru.
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  $(function () {
    const previewModal = new bootstrap.Modal(document.getElementById('modalPreviewFile'));

    $(document).on('click', '.btnPreviewFile', function () {
      const url = $(this).data('url');
      const ext = String($(this).data('ext') || '').toLowerCase();

      if (ext === 'pdf') {
        $('#previewFallback').hide();
        $('#previewFrame').attr('src', url).show();
        previewModal.show();
      } else {
        $('#previewFrame').attr('src', '').hide();
        $('#previewFallback').show();
        previewModal.show();
        window.open(url, '_blank');
      }
    });

    $('#modalPreviewFile').on('hidden.bs.modal', function () {
      $('#previewFrame').attr('src', '');
      $('#previewFallback').hide();
    });

    <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
    $('#btnTambahLampiranRow').on('click', function () {
      const row = `
        <div class="row g-2 mb-2 lampiran-row">
          <div class="col-md-6">
            <input type="text" name="nama_file[]" class="form-control" placeholder="Nama file (contoh: SK Penetapan)">
          </div>
          <div class="col-md-5">
            <input type="file" name="berkas[]" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
          </div>
          <div class="col-md-1">
            <button type="button" class="btn btn-outline-danger btnRemoveLampiran"><i class="bi bi-x"></i></button>
          </div>
        </div>
      `;
      $('#lampiranContainer').append(row);
    });

    $('#lampiranContainer').on('click', '.btnRemoveLampiran', function () {
      if ($('#lampiranContainer .lampiran-row').length > 1) {
        $(this).closest('.lampiran-row').remove();
      } else {
        $(this).closest('.lampiran-row').find('input').val('');
      }
    });
    <?php endif ?>
  });
</script>
<?= $this->endSection() ?>
