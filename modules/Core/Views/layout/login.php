<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>.Doku - Login</title>

  <!-- Early Theme Init (Mencegah FOUC / flash layar putih) -->
  <script>
    (function () {
      const storedTheme = localStorage.getItem('doku_theme');
      const theme = storedTheme || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
      document.documentElement.setAttribute('data-bs-theme', theme);
    })();
  </script>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --login-bg-1: #e8f3ff;
      --login-bg-2: #f8fbff;
      --login-primary: #0f5cd6;
      --login-primary-dark: #0b4298;
      --login-border: #d9e6f7;
      --login-text: #1d2a3d;
      --login-muted: #5f6f87;
    }

    [data-bs-theme="dark"] {
      --login-bg-1: #0b1120;
      --login-bg-2: #0f172a;
      --login-primary: #2563eb;
      --login-primary-dark: #1d4ed8;
      --login-border: #334155;
      --login-text: #f1f5f9;
      --login-muted: #94a3b8;
    }

    * {
      font-family: "Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
    }

    body {
      min-height: 100vh;
      background:
        radial-gradient(circle at 10% 15%, #d9ecff 0, transparent 34%),
        radial-gradient(circle at 85% 90%, #e4f5ec 0, transparent 32%),
        linear-gradient(145deg, var(--login-bg-1), var(--login-bg-2));
      color: var(--login-text);
    }

    .login-container {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
    }

    .login-box {
      width: 100%;
      max-width: 1040px;
      background: rgba(255, 255, 255, .96);
      border: 1px solid var(--login-border);
      border-radius: 20px;
      box-shadow: 0 24px 45px rgba(12, 44, 92, .14);
      overflow: hidden;
    }

    .login-left {
      min-height: 520px;
      position: relative;
      padding: 2rem;
      background:
        linear-gradient(160deg, #0f5cd6 0%, #0f75d6 55%, #19a26a 130%);
      color: #fff;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .brand-logo {
      max-width: 210px;
      width: 100%;
      display: block;
    }

    .left-caption h2 {
      font-size: 1.9rem;
      font-weight: 700;
      line-height: 1.3;
      margin-bottom: .5rem;
    }

    .left-caption p {
      margin: 0;
      opacity: .92;
      font-size: .95rem;
    }

    .left-points {
      display: grid;
      gap: .75rem;
      margin-top: 1.2rem;
    }

    .left-point {
      background: rgba(255, 255, 255, .13);
      border: 1px solid rgba(255, 255, 255, .2);
      border-radius: 12px;
      padding: .7rem .85rem;
      font-size: .9rem;
      display: flex;
      align-items: center;
      gap: .55rem;
    }

    .left-point i {
      font-size: 1rem;
    }

    .login-right {
      padding: 2rem;
      background: #fff;
      display: flex;
      align-items: center;
    }

    .login-form-wrap {
      width: 100%;
      max-width: 420px;
      margin: 0 auto;
    }

    .login-title {
      font-size: 1.55rem;
      font-weight: 700;
      margin-bottom: .25rem;
      color: #10243f;
    }

    .login-subtitle {
      color: var(--login-muted);
      margin-bottom: 1.25rem;
      font-size: .92rem;
    }

    .form-label {
      font-weight: 600;
      font-size: .88rem;
      color: #2f4568;
      margin-bottom: .35rem;
    }

    .form-control {
      border-radius: .7rem;
      border: 1px solid #cfdcf0;
      padding: .64rem .8rem;
      font-size: .95rem;
    }

    .form-control:focus {
      border-color: #84aee8;
      box-shadow: 0 0 0 .2rem rgba(15, 92, 214, .15);
    }

    .input-group .btn {
      border-radius: 0 .7rem .7rem 0 !important;
      border: 1px solid #cfdcf0;
      border-left: 0;
      min-width: 46px;
    }

    .btn-login {
      border: 0;
      border-radius: .8rem;
      padding: .72rem 1rem;
      font-weight: 700;
      background: linear-gradient(120deg, var(--login-primary), #1e8fe7);
      color: #fff;
      box-shadow: 0 10px 20px rgba(15, 92, 214, .24);
    }

    .btn-login:hover {
      background: linear-gradient(120deg, var(--login-primary-dark), #1776c5);
      color: #fff;
    }

    .captcha-box {
      border: 1px dashed #c7d7ef;
      border-radius: .7rem;
      background: #f6f9ff;
      padding: .6rem .75rem;
      font-size: .9rem;
      color: #2b4470;
      margin-bottom: .5rem;
    }

    .login-meta {
      margin-top: 1.75rem;
      text-align: center;
      color: #52637d;
      font-size: .86rem;
      line-height: 1.45;
    }

    .login-meta a {
      color: #0f5cd6;
      text-decoration: none;
    }

    .login-meta a:hover {
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .login-container {
        padding: .85rem;
      }
      .login-box {
        border-radius: 14px;
      }
      .login-left {
        min-height: auto;
        padding: 1.1rem 1rem;
      }
      .left-caption h2 {
        font-size: 1.25rem;
      }
      .left-points {
        display: none;
      }
      .brand-logo {
        max-width: 140px;
      }
      .login-right {
        padding: 1.2rem 1rem 1.3rem;
      }
      .login-title {
        font-size: 1.3rem;
      }
      .login-meta {
        margin-top: 1.2rem;
      }
    }

    /* ============================================================
       DARK MODE STYLES
       ============================================================ */
    [data-bs-theme="dark"] body {
      background:
        radial-gradient(circle at 10% 15%, #172641 0, transparent 36%),
        radial-gradient(circle at 85% 90%, #152b28 0, transparent 34%),
        linear-gradient(145deg, #0b1120, #0f172a);
      color: #f1f5f9;
    }

    [data-bs-theme="dark"] .login-box {
      background: #1e293b;
      border: 1px solid #334155;
      box-shadow: 0 24px 50px rgba(0, 0, 0, .55);
    }

    [data-bs-theme="dark"] .login-left {
      background: linear-gradient(160deg, #0c3882 0%, #0f4ea6 55%, #13694b 130%);
      border-right: 1px solid #334155;
    }

    [data-bs-theme="dark"] .left-point {
      background: rgba(255, 255, 255, .08);
      border-color: rgba(255, 255, 255, .12);
    }

    [data-bs-theme="dark"] .login-right {
      background: #1e293b;
    }

    [data-bs-theme="dark"] .login-title {
      color: #f1f5f9;
    }

    [data-bs-theme="dark"] .login-subtitle {
      color: #94a3b8;
    }

    [data-bs-theme="dark"] .form-label {
      color: #cbd5e1;
    }

    [data-bs-theme="dark"] .form-control {
      background-color: #151e2e;
      border-color: #334155;
      color: #f1f5f9;
    }

    [data-bs-theme="dark"] .form-control:focus {
      background-color: #151e2e;
      border-color: #3b82f6;
      color: #f1f5f9;
      box-shadow: 0 0 0 .2rem rgba(59, 130, 246, .25);
    }

    [data-bs-theme="dark"] .form-control::placeholder {
      color: #64748b;
    }

    [data-bs-theme="dark"] .input-group .btn {
      background-color: #243044;
      border-color: #334155;
      color: #cbd5e1;
    }

    [data-bs-theme="dark"] .input-group .btn:hover {
      background-color: #334155;
      color: #f1f5f9;
    }

    [data-bs-theme="dark"] .captcha-box {
      background-color: #151e2e;
      border-color: #334155;
      color: #93c5fd;
    }

    [data-bs-theme="dark"] .captcha-box strong {
      color: #60a5fa;
    }

    [data-bs-theme="dark"] .form-check-label {
      color: #cbd5e1;
    }

    [data-bs-theme="dark"] .form-check-input {
      background-color: #151e2e;
      border-color: #334155;
    }

    [data-bs-theme="dark"] .form-check-input:checked {
      background-color: #0d6efd;
      border-color: #0d6efd;
    }

    [data-bs-theme="dark"] .btn-login {
      background: linear-gradient(120deg, #1d6fe9, #2563eb);
      box-shadow: 0 10px 20px rgba(29, 111, 233, .3);
    }

    [data-bs-theme="dark"] .btn-login:hover {
      background: linear-gradient(120deg, #2563eb, #1d4ed8);
    }

    [data-bs-theme="dark"] .login-meta {
      color: #94a3b8;
    }

    [data-bs-theme="dark"] .login-meta a {
      color: #60a5fa;
    }

    [data-bs-theme="dark"] #themeToggleBtn {
      background-color: #1e293b !important;
      border-color: #334155 !important;
      color: #f1f5f9 !important;
    }

    [data-bs-theme="dark"] #themeToggleBtn:hover {
      background-color: #243044 !important;
      border-color: #475569 !important;
    }

    [data-bs-theme="dark"] .modal-content {
      background-color: #1e293b;
      border-color: #334155;
      color: #e2e8f0;
    }

    [data-bs-theme="dark"] .modal-header {
      border-bottom-color: #334155;
    }

    [data-bs-theme="dark"] .modal-footer {
      background-color: #243044;
      border-top-color: #334155;
    }

    [data-bs-theme="dark"] .modal-title {
      color: #f1f5f9;
    }

    [data-bs-theme="dark"] .btn-close {
      filter: invert(1) grayscale(100%) brightness(200%);
    }
  </style>
</head>

<body>

<!-- THEME TOGGLE BUTTON -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1050;">
  <button id="themeToggleBtn" type="button" class="btn btn-sm btn-outline-secondary rounded-pill d-flex align-items-center gap-2 shadow-sm px-3 py-2 bg-body" title="Beralih Mode Gelap/Terang">
    <i id="themeToggleIcon" class="bi bi-moon-stars"></i>
    <span id="themeToggleText" class="small fw-semibold">Mode Gelap</span>
  </button>
</div>

<div class="login-container">
  <div class="login-box row g-0">

    <div class="login-left col-12 col-md-6 order-1 order-md-0">
      <div>
        <img src="<?= base_url('assets/images/doku_teks.png') ?>" alt="Doku" class="brand-logo">
      </div>
      <div class="left-caption">
        <h2>Urip iku Urup</h2>
        <p>Masuk dengan akun resmi untuk mengelola surat, arsip, absensi, dan layanan kepegawaian.</p>
        <div class="left-points">
          <div class="left-point">
            <i class="bi bi-shield-lock"></i> Login aman dengan validasi captcha
          </div>
          <div class="left-point">
            <i class="bi bi-envelope-check"></i> Monitoring surat masuk dan disposisi
          </div>
          <div class="left-point">
            <i class="bi bi-folder2-open"></i> Arsip, produk hukum, dan perjalanan dinas
          </div>
        </div>
      </div>
    </div>

    <div class="login-right col-12 col-md-6 order-2">
      <div class="login-form-wrap">
        <h1 class="login-title">Login Akun</h1>
        <p class="login-subtitle">Gunakan username dan password yang terdaftar.</p>

        <?php if(session()->getFlashdata('error')): ?>
          <div class="alert alert-danger py-2"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <form action="<?= site_url('auth/attempt') ?>" method="post">
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username" class="form-control" required>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
              <input type="password" name="password" id="password" class="form-control" required>
              <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#password">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>

          <div class="mb-3">
            <label for="captcha" class="form-label">Validasi Keamanan</label>
            <div class="captcha-box">
              Berapa <strong><?= session('captcha.a') ?></strong> + <strong><?= session('captcha.b') ?></strong> ?
            </div>
            <input type="number" name="captcha" id="captcha" class="form-control" required>
          </div>

          <div class="mb-3 form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
            <label class="form-check-label" for="remember">Ingat saya</label>
          </div>

          <button class="btn btn-login w-100" type="submit">Masuk</button>
        </form>
      </div>
    </div>

  </div>
  <div class="login-meta">
    <div>Dari <a href="https://ardhani.my.id" target="_blank">Kendro</a> untuk KPU</div>
    <div>
      <a href="#" data-bs-toggle="modal" data-bs-target="#modalCopyleft">
        Copyleft &copy; 2026
      </a>
    </div>
  </div>
</div>

<?= $this->include('Modules\Core\Views\layout\_modal_lisensi') ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  (function () {
    const btn = document.getElementById('themeToggleBtn');
    const icon = document.getElementById('themeToggleIcon');
    const text = document.getElementById('themeToggleText');

    function updateThemeUI(theme) {
      if (!btn || !icon) return;
      if (theme === 'dark') {
        icon.className = 'bi bi-sun-fill text-warning fs-6';
        if (text) text.textContent = 'Mode Terang';
        btn.setAttribute('title', 'Beralih ke Mode Terang');
      } else {
        icon.className = 'bi bi-moon-stars fs-6';
        if (text) text.textContent = 'Mode Gelap';
        btn.setAttribute('title', 'Beralih ke Mode Gelap');
      }
    }

    const currentTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
    updateThemeUI(currentTheme);

    btn?.addEventListener('click', function () {
      const current = document.documentElement.getAttribute('data-bs-theme') || 'light';
      const nextTheme = current === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-bs-theme', nextTheme);
      localStorage.setItem('doku_theme', nextTheme);
      updateThemeUI(nextTheme);
    });
  })();

  document.addEventListener('DOMContentLoaded', function () {
    const toggles = document.querySelectorAll('.toggle-password');
    toggles.forEach(function (toggle) {
      toggle.addEventListener('click', function () {
        const input = document.querySelector(toggle.getAttribute('data-target'));
        const icon = toggle.querySelector('i');
        if (input.type === 'password') {
          input.type = 'text';
          if (icon) {
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
          }
        } else {
          input.type = 'password';
          if (icon) {
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
          }
        }
      });
    });
  });
</script>

</body>
</html>
