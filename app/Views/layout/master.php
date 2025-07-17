<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>.Doku</title>
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <!-- Summernote CSS -->
  <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">

  <!-- Dropzone CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" rel="stylesheet">

  <!-- Select2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

   <!-- Local Style CSS -->
  <link href=<?= base_url()."assets/css/style.css"?> rel="stylesheet">

  <style>
    /* override summernote bold style*/
    .note-editable, 
      .note-editable p, 
      .note-editable span {
        font-weight: 400 !important;
      }
  </style>
  <?= $this->renderSection('head') ?>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-light custom-navbar">
    <div class="container d-flex justify-content-between align-items-center">
      <!-- Kiri: Brand -->
      <div class="d-flex align-items-center">
        <a class="navbar-brand me-3 text-dark" href="<?= site_url('dashboard') ?>">.Doku</a>
      </div>

      <!-- Tengah: Menu dengan background seperti dock -->
      <div class="menu-wrapper px-4 py-2 rounded-pill bg-light shadow-sm">
        <ul class="navbar-nav flex-row gap-3">
          <li class="nav-item">
            <a class="nav-link <?= service('uri')->getSegment(1) === 'kegiatan' ? 'active' : '' ?>" href="<?= site_url('kegiatan') ?>">Catatan Kegiatan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= service('uri')->getSegment(1) === 'suratmasuk' ? 'active' : '' ?>" href="<?= site_url('suratmasuk') ?>">Surat Masuk</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= service('uri')->getSegment(1) === 'suratkeluar' ? 'active' : '' ?>" href="<?= site_url('suratkeluar') ?>">Surat Keluar</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= service('uri')->getSegment(1) === 'produkhukum' ? 'active' : '' ?>" href="<?= site_url('produkhukum') ?>">Produk Hukum</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= service('uri')->getSegment(1) === 'kepegawaian' ? 'active' : '' ?>" href="<?= site_url('kepegawaian') ?>">Kepegawaian</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= service('uri')->getSegment(1) === 'surattugas' ? 'active' : '' ?>" href="<?= site_url('surattugas') ?>">SPD</a>
          </li>
        </ul>
      </div>

      <!-- Kanan: Notifikasi dan Profil -->
      <ul class="navbar-nav d-flex flex-row gap-3 align-items-center">
      <!-- Tombol Pengaturan -->
      <li class="nav-item">
        <a class="nav-link" href="<?= site_url('pengaturan') ?>" title="Pengaturan">
          ⚙️
        </a>
      </li>

      <?php if (session('level') === 'pejabat'): ?>
        <!-- Dropdown Notifikasi -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown">
            🔔
            <?php if ($jumlahNotifBaru > 0): ?>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                <?= $jumlahNotifBaru ?>
              </span>
            <?php endif ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notifDropdown">
            <?php foreach ($notifs as $n): ?>
              <li>
                <a class="dropdown-item<?= !$n['is_read'] ? ' fw-bold' : '' ?>" href="<?= site_url('notifikasi/baca/' . $n['id']) ?>">
                  <?= esc($n['judul']) ?><br>
                  <small class="text-muted"><?= date('d/m/Y H:i', strtotime($n['created_at'])) ?></small>
                </a>
              </li>
            <?php endforeach ?>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-center" href="<?= site_url('notifikasi') ?>">Lihat Semua</a></li>
          </ul>
        </li>
      <?php endif ?>



        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-dark" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle me-1"></i> <?= esc(session('nama')) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
            <li><a class="dropdown-item" href="<?= site_url('profil') ?>"><i class="bi bi-person"></i> Profil</a></li>
            <li><a class="dropdown-item" href="<?= site_url('profil/password') ?>"><i class="bi bi-key"></i> Ganti Password</a></li>
            <?php if (session('level') === 'admin'): ?>
              <li><a class="dropdown-item" href="<?= site_url('user') ?>"><i class="bi bi-people"></i> Manajemen User</a></li>
            <?php endif ?>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="<?= site_url('auth/logout') ?>"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>


  
  <!-- main body  -->
  <div class="container mt-4">
    <?= $this->renderSection('content') ?>
  </div>

  <!-- Footer -->
<footer class="text-center mt-5 mb-3 text-muted small">
  <div>Dari <a href="https://ardhani.my.id" target="_blank">Kendro</a> untuk KPU</div>
  <div>Copyleft © <?= date('Y') ?></div>
</footer>

  <!-- JS Libraries -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <!-- Summernote (pastikan cocok dengan Bootstrap) -->
  <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.js"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <script>
  $(document).ready(function () {
    // Inisialisasi Select2
    $('.select2').select2({
      placeholder: "Pilih Pegawai...",
      allowClear: true,
      width: '100%'
    });

    $('#catatan').summernote({
    placeholder: 'Tulis catatan di sini...',
    height: 200,
    toolbar: [
      ['style', ['bold', 'italic', 'underline', 'clear']],
      ['para', ['ul', 'ol']],
      ['insert', ['link', 'hr']],
      ['view', ['codeview']]
    ]

  });

    // Dropzone konfigurasi umum
    Dropzone.autoDiscover = false;
    new Dropzone("#dropzoneForm", {
      paramName: "lampiran",
      maxFilesize: 5, // MB
      acceptedFiles: ".jpg,.jpeg,.png,.webp",
      success: function () {
        setTimeout(() => window.location.reload(), 1000);
      }
    });

    // Toggle password 👁️
    document.querySelectorAll('.toggle-password').forEach(function (toggle) {
      toggle.addEventListener('click', function () {
        const input = document.querySelector(toggle.getAttribute('data-target'));
        if (input.type === 'password') {
          input.type = 'text';
          toggle.textContent = '🙈';
        } else {
          input.type = 'password';
          toggle.textContent = '👁️';
        }
      });
    });
  });

  </script>

<?= $this->renderSection('script') ?>

</body>
</html>
