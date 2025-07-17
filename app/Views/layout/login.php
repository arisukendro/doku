<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>.Doku</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .login-container {
      display: flex;
      height: 100vh;
      align-items: center;
      justify-content: center;
    }
    .login-box {
      width: 100%;
      max-width: 900px;
      display: flex;
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    .login-left {
      flex: 1;
      background: url('<?= base_url('assets/images/logo_doku.png') ?>') center center no-repeat;
      background-size: contain;
      background-color: #f8f9fa;
    }
    .login-right {
      flex: 1;
      padding: 40px;
    }
  </style>
</head>
<body>
<div class="login-container">
  <div class="login-box">
    <div class="login-left"></div>
    <div class="login-right">
      <?= $this->renderSection('content') ?>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const toggles = document.querySelectorAll('.toggle-password');
    toggles.forEach(function (toggle) {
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
</body>
</html>
