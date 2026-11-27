<?= $this->extend('\Modules\Core\Views\layout\master') ?>

<?= $this->section('content') ?>
<?= view('Modules\Core\Views\layout\flash') ?>

<div class="container-fluid px-0">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-semibold mb-0"><i class="bi bi-speedometer2 text-primary"></i> Control Panel</h4>
    <span class="badge bg-light text-dark">Administrator Mode</span>
  </div>

  <div class="row g-4">
    <!-- User Management -->
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center mb-3">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
              <i class="bi bi-people fs-4"></i>
            </div>
            <h6 class="ms-3 mb-0 fw-semibold">Manajemen Pengguna</h6>
          </div>
          <p class="text-muted small mb-3">Tambah, ubah, atau nonaktifkan akun pengguna sistem.</p>
          <a href="<?= site_url('user') ?>" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-arrow-right"></i> Kelola
          </a>
        </div>
      </div>
    </div>

    <!-- Pegawai -->
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center mb-3">
            <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
              <i class="bi bi-wrench-adjustable fs-4"></i>
            </div>
            <h6 class="ms-3 mb-0 fw-semibold">Kepegawaian</h6>
          </div>
          <p class="text-muted small mb-3">Kelola data pegawai, jabatan, dan riwayat cuti mereka.</p>

          <!-- daftar sub tools -->
          <div class="list-group list-group-flush small">
            <a href="<?= site_url('unitkerja') ?>" class="list-group-item list-group-item-action d-flex align-items-center">
              <i class="bi bi-image text-info me-2"></i> Data Unit Kerja
            </a>
            <a href="<?= site_url('jabatan') ?>" class="list-group-item list-group-item-action d-flex align-items-center">
              <i class="bi bi-droplet-half text-info me-2"></i> Data Jabatan
            </a>
            <a href="<?= site_url('harilibur') ?>" class="list-group-item list-group-item-action d-flex align-items-center">
              <i class="bi bi-grid text-info me-2"></i> Data Hari Libur
            </a>
            <a href="<?= site_url('preferensi') ?>" class="list-group-item list-group-item-action d-flex align-items-center">
              <i class="bi bi-sliders text-info me-2"></i> Data Sisa Cuti
            </a>
            <a href="<?= site_url('preferensi') ?>" class="list-group-item list-group-item-action d-flex align-items-center">
              <i class="bi bi-sliders text-info me-2"></i> Pengaturan Cuti
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Arsip -->
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center mb-3">
            <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
              <i class="bi bi-archive fs-4"></i>
            </div>
            <h6 class="ms-3 mb-0 fw-semibold">Arsip & Dokumen</h6>
          </div>
          <p class="text-muted small mb-3">Atur dan klasifikasikan arsip, surat, dan dokumen penting.</p>
          <a href="<?= site_url('arsipberkas') ?>" class="btn btn-outline-warning btn-sm">
            <i class="bi bi-arrow-right"></i> Kelola
          </a>
        </div>
      </div>
    </div>

    <!-- Tools -->
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center mb-3">
            <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
              <i class="bi bi-wrench-adjustable fs-4"></i>
            </div>
            <h6 class="ms-3 mb-0 fw-semibold">Tools</h6>
          </div>
          <p class="text-muted small mb-3">Pengaturan tampilan dan utilitas sistem.</p>

          <!-- daftar sub tools -->
          <div class="list-group list-group-flush small">
            <a href="<?= site_url('backdrop') ?>" class="list-group-item list-group-item-action d-flex align-items-center">
              <i class="bi bi-image text-info me-2"></i> Backdrop
            </a>
            <a href="<?= site_url('watermark') ?>" class="list-group-item list-group-item-action d-flex align-items-center">
              <i class="bi bi-droplet-half text-info me-2"></i> Watermark
            </a>
            <a href="<?= site_url('template') ?>" class="list-group-item list-group-item-action d-flex align-items-center">
              <i class="bi bi-grid text-info me-2"></i> Template Tampilan
            </a>
            <a href="<?= site_url('preferensi') ?>" class="list-group-item list-group-item-action d-flex align-items-center">
              <i class="bi bi-sliders text-info me-2"></i> Preferensi
            </a>
          </div>
        </div>
      </div>
    </div>


    <!-- Pengaturan -->
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center mb-3">
            <div class="bg-secondary bg-opacity-10 text-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
              <i class="bi bi-gear fs-4"></i>
            </div>
            <h6 class="ms-3 mb-0 fw-semibold">Pengaturan Aplikasi</h6>
          </div>
          <p class="text-muted small mb-3">Konfigurasi global aplikasi dan integrasi sistem.</p>
          <a href="<?= site_url('pengaturan-aplikasi') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-right"></i> Buka
          </a>
        </div>
      </div>
    </div>

    <!-- Statistik -->
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center mb-3">
            <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
              <i class="bi bi-graph-up-arrow fs-4"></i>
            </div>
            <h6 class="ms-3 mb-0 fw-semibold">Statistik Aktivitas</h6>
          </div>
          <p class="text-muted small mb-3">Pantau aktivitas pengguna, login, dan perubahan data sistem.</p>
          <a href="<?= site_url('statistik') ?>" class="btn btn-outline-danger btn-sm">
            <i class="bi bi-arrow-right"></i> Lihat
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
