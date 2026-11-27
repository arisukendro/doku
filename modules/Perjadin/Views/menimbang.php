<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>
<?php $canManagePerjadin = in_array(session('level'), ['admin', 'operator', 'super'], true); ?>

<style>
  .perjadin-head {
    background: linear-gradient(135deg, #b4232c 0%, #d63b44 58%, #ef6b73 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(182, 35, 44, 0.22);
  }
  .perjadin-head h5 { margin: 0; font-weight: 700; }
  .perjadin-head-sub { color: rgba(255,255,255,.88); }
  .pengaturan-tabs .nav-link {
    color: #6c757d;
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: .5rem;
    font-weight: 600;
    padding: .45rem .85rem;
  }
  .pengaturan-tabs .nav-link.active {
    background: #f8d7da;
    border-color: #f1aeb5;
    color: #842029;
  }
</style>

<div class="perjadin-head mb-3">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <h5 class="me-auto mb-1">📝 Perjalanan Dinas</h5>
      <small class="perjadin-head-sub">Kelola klausul menimbang per jenis surat tugas</small>
    </div>
    <div class="d-flex gap-2 flex-wrap">
    <?php if ($canManagePerjadin): ?>
      <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-circle"></i> Baru
      </button>
      <a href="<?= site_url('pengaturan-surattugas') ?>" class="btn btn-outline-light">
        <i class="bi bi-gear"></i> Pengaturan
      </a>
      <a href="<?= site_url('menimbang') ?>" class="btn btn-outline-light">
        <i class="bi bi-card-list"></i> Klausul Menimbang
      </a>
      <a href="<?= site_url('perjadin/monitoring-filter') ?>" class="btn btn-outline-light">
        <i class="bi bi-calendar3"></i> Monitoring
      </a>
    <?php endif; ?>
    </div>
  </div>
</div>

<h6 class="fw-semibold mb-1">Klausul Menimbang</h6>
<div class="text-muted mb-2 small">Kelola klausul menimbang untuk setiap jenis surat tugas.</div>

<!-- Tabs -->
<ul class="nav nav-pills mb-3 gap-2 flex-wrap pengaturan-tabs" role="tablist">
  <li class="nav-item">
    <a class="nav-link active" data-bs-toggle="tab" href="#tab-apbn">APBN</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" data-bs-toggle="tab" href="#tab-pilgub">Pilgub</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" data-bs-toggle="tab" href="#tab-pilbup">Pilbup</a>
  </li>
</ul>

<div class="tab-content bg-light p-3 border rounded">
  <div class="tab-pane fade show active" id="tab-apbn">
    <?= view('Modules\Perjadin\Views\menimbang_tabel', [
      'menimbang' => $apbn,
      'jenis_st' => 'APBN',
      'canManagePerjadin' => $canManagePerjadin
    ]) ?>
  </div>
  <div class="tab-pane fade" id="tab-pilgub">
    <?= view('Modules\Perjadin\Views\menimbang_tabel', [
      'menimbang' => $pilgub,
      'jenis_st' => 'Pilgub',
      'canManagePerjadin' => $canManagePerjadin
    ]) ?>
  </div>
  <div class="tab-pane fade" id="tab-pilbup">
    <?= view('Modules\Perjadin\Views\menimbang_tabel', [
      'menimbang' => $pilbup,
      'jenis_st' => 'Pilbup',
      'canManagePerjadin' => $canManagePerjadin
    ]) ?>
  </div>
</div>


<?= $this->endSection() ?>
