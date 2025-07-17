<?= $this->extend('layout/master') ?>
<?= $this->section('content') ?>
<?= view('layout/flash') ?>

<h4>Ganti Password</h4>

<div class="bg-light p-4 rounded">
  <form action="<?= site_url('profil/password') ?>" method="post" class="mt-3">
    <div class="mb-3">
      <label>Password Lama</label>
      <div class="input-group">
        <input type="password" name="password_lama" id="oldPass" class="form-control" required>
        <span class="input-group-text toggle-password" data-target="#oldPass">👁️</span>
      </div>
    </div>

    <div class="mb-3">
      <label>Password Baru</label>
      <div class="input-group">
        <input type="password" name="password_baru" id="newPass" class="form-control" required>
        <span class="input-group-text toggle-password" data-target="#newPass">👁️</span>
      </div>
    </div>

    <div class="mb-3">
      <label>Konfirmasi Password Baru</label>
      <div class="input-group">
        <input type="password" name="konfirmasi" id="confirmPass" class="form-control" required>
        <span class="input-group-text toggle-password" data-target="#confirmPass">👁️</span>
      </div>
    </div>

    <button class="btn btn-success">Ganti Password</button>
  </form>
</div>

<script>
  document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', function () {
      const target = document.querySelector(this.dataset.target);
      if (target.type === 'password') {
        target.type = 'text';
        this.textContent = '🙈';
      } else {
        target.type = 'password';
        this.textContent = '👁️';
      }
    });
  });
</script>


<?= $this->endSection() ?>