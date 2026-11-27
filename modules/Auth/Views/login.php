<?= $this->extend('\Modules\Core\Views\layout\login') ?>
<?= $this->section('content') ?>
<?= view('Modules\Core\Views\layout\flash') ?>

<h3 class="mb-4">Login</h3>
<form action="<?= site_url('auth/attempt') ?>" method="post">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label for="username" class="form-label">Username</label>
    <input type="text" name="username" id="username" class="form-control" value="<?= old('username') ?>" required>
  </div>

  <div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <div class="input-group">
      <input type="password" name="password" id="password" class="form-control" required>
      <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#password">
        👁️
      </button>
    </div>
  </div>

  <div class="mb-3">
    <label for="captcha" class="form-label">Berapa <?= session('captcha.a') ?> + <?= session('captcha.b') ?> ?</label>
    <input type="number" name="captcha" id="captcha" class="form-control" required>
  </div>

  <div class="mb-3 form-check">
    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
    <label class="form-check-label" for="remember">Ingat saya</label>
  </div>

  <button class="btn btn-primary w-100" type="submit">Masuk</button>
</form>

<?= $this->endSection() ?>
