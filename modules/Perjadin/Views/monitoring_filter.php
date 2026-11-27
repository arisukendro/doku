<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>
<?php $canManagePerjadin = in_array(session('level'), ['admin', 'operator', 'super'], true); ?>
<style>
.card,
.card-body {
    overflow: visible !important;
}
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
</style>

  <div class="perjadin-head mb-3">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
      <div>
        <h5 class="me-auto mb-1">📝 Perjalanan Dinas</h5>
        <small class="perjadin-head-sub">Filter dan cetak monitoring perjalanan dinas</small>
      </div>
      <div class="d-flex gap-2 flex-wrap">
      <?php if ($canManagePerjadin): ?>
        <a href="<?= site_url('perjadin/create') ?>" class="btn btn-light">
          <i class="bi bi-plus-circle"></i> Baru
        </a>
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

  <h6 class="fw-semibold mb-1">Monitoring Bulanan</h6>
  <div class="text-muted mb-2 small">Filter dan cetak rekap monitoring perjalanan dinas.</div>

  <div class="card shadow-sm">
    <div class="card-body">

      <form method="get" action="<?= site_url('perjadin/monitoring') ?>" target="_blank">

        <div class="row">
          <div class="col-md-3 mb-3">
            <label class="form-label">Bulan</label>
            <select name="bulan" class="form-select select2" required>
              <?php for ($b=1; $b<=12; $b++): ?>
                <option value="<?= $b ?>"><?= bulanIndo($b) ?></option>
              <?php endfor ?>
            </select>
          </div>

          <div class="col-md-2 mb-3">
            <label class="form-label">Tahun</label>
            <input type="number"
                   name="tahun"
                   class="form-control"
                   value="<?= date('Y') ?>"
                   required>
          </div>

          <div class="col-md-3 mb-3">
            <label class="form-label">Sumber Dana</label>
            <select name="sumber_dana" class="form-select" required>
              <option value="apbn" selected>APBN</option>
              <option value="pilgub">Pilgub</option>
              <option value="pilbup">Pilbup</option>
            </select>
          </div>

          <div class="col-md-4 mb-3">
            <label class="form-label">Kelompok Pegawai</label>
            <select name="kelompok" class="form-select">
              <option value="">Semua</option>
              <option value="sekretariat">Sekretariat</option>
              <option value="komisioner">Komisioner</option>
            </select>
          </div>

          <div class="col-12">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="tampilkan_detil" value="1" id="tampilkanDetil">
              <label class="form-check-label" for="tampilkanDetil">
                Tampilkan Detil
              </label>
            </div>
          </div>
        </div>

        <div class="mt-3">
          <button class="btn btn-primary">
            <i class="bi bi-printer"></i> Tampilkan Monitoring
          </button>

          <a href="<?= site_url('perjadin') ?>" class="btn btn-outline-secondary">
            Kembali
          </a>
        </div>

      </form>

    </div>
  </div>

  <div class="card shadow-sm mt-3">
    <div class="card-body">
      <h6 class="mb-3 text-muted">
        <i class="bi bi-journal-text"></i> Agenda Surat Tugas
      </h6>

      <form method="get" action="<?= site_url('perjadin/agenda-surat-tugas') ?>" target="_blank">
        <div class="row">
          <div class="col-md-3 mb-3">
            <label class="form-label">Tanggal Awal</label>
            <input type="date" name="tanggal_awal" class="form-control" required value="<?= date('Y-m-01') ?>">
          </div>

          <div class="col-md-3 mb-3">
            <label class="form-label">Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir" class="form-control" required value="<?= date('Y-m-d') ?>">
          </div>

          <div class="col-md-3 mb-3">
            <label class="form-label">Kelompok Pegawai</label>
            <select name="kelompok" class="form-select">
              <option value="">Semua</option>
              <option value="sekretariat">Sekretariat</option>
              <option value="komisioner">Komisioner</option>
            </select>
          </div>

          <div class="col-md-3 mb-3">
            <label class="form-label">Sumber Dana</label>
            <select name="sumber_dana" class="form-select" required>
              <option value="apbn" selected>APBN</option>
              <option value="pilgub">Pilgub</option>
              <option value="pilbup">Pilbup</option>
            </select>
          </div>

          <div class="col-md-3 mb-3">
            <label class="form-label">Output</label>
            <select name="format" class="form-select">
              <option value="pdf">PDF</option>
              <option value="excel">Excel</option>
            </select>
          </div>
        </div>

        <div class="mt-2">
          <button class="btn btn-primary">
            <i class="bi bi-download"></i> Proses Agenda
          </button>
        </div>
      </form>
    </div>
  </div>
<?= $this->endSection() ?>
