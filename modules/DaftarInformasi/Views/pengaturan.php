<?= $this->extend('\\Modules\\Core\\Views\\layout\\master') ?>
<?= $this->section('content') ?>

<?= view('Modules\\DaftarInformasi\\Views\\_top_nav', ['canManage' => $canManage ?? false]) ?>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success"><?= esc((string) session()->getFlashdata('success')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc((string) session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <h5 class="mb-1">Pengaturan Logo Portal</h5>
    <p class="text-muted mb-3">Unggah logo portal dan logo KPU untuk ditampilkan pada halaman publik.</p>

    <form method="post" action="<?= site_url('permohonan-informasi/pengaturan-logo/save') ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-md-6">
          <div class="border rounded p-3 h-100 bg-light-subtle">
            <h6 class="mb-2">Logo Portal</h6>
            <?php if (!empty($logoPortalExists)): ?>
              <img src="<?= base_url($logoPortalPath) ?>?v=<?= time() ?>" alt="Logo Portal" class="img-thumbnail mb-2" style="max-height:140px;">
            <?php else: ?>
              <div class="text-muted small mb-2">Belum ada file logo portal.</div>
            <?php endif; ?>
            <input type="file" name="logo_portal" class="form-control" accept=".png,.jpg,.jpeg,.webp">
            <small class="text-muted">Disimpan sebagai: <code>uploads/logo/logo_portal.png</code></small>
          </div>
        </div>
        <div class="col-md-6">
          <div class="border rounded p-3 h-100 bg-light-subtle">
            <h6 class="mb-2">Logo KPU</h6>
            <?php if (!empty($logoKpuExists)): ?>
              <img src="<?= base_url($logoKpuPath) ?>?v=<?= time() ?>" alt="Logo KPU" class="img-thumbnail mb-2" style="max-height:140px;">
            <?php else: ?>
              <div class="text-muted small mb-2">Belum ada file logo KPU.</div>
            <?php endif; ?>
            <input type="file" name="logo_kpu" class="form-control" accept=".png,.jpg,.jpeg,.webp">
            <small class="text-muted">Disimpan sebagai: <code>uploads/logo/kpukab.png</code></small>
          </div>
        </div>
      </div>

      <div class="mt-3">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-save"></i> Simpan Pengaturan
        </button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
