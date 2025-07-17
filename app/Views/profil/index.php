<?= $this->extend('layout/master') ?>
<?= $this->section('content') ?>
<?= view('layout/flash') ?>

<h4>Profil Saya</h4>


<div class="bg-light p-4 rounded">
    
  <form action="<?= site_url('profil/update') ?>" method="post" class="mt-3">
    <div class="mb-3">
      <label>Nama</label>
      <input type="text" name="nama" value="<?= esc($user['nama']) ?>" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Username</label>
      <input type="text" class="form-control" value="<?= esc($user['username']) ?>" disabled>
    </div>

    <div class="mb-3">
      <label>Jabatan</label>
      <input type="text" name="jabatan" value="<?= esc($user['jabatan']) ?>" class="form-control">
    </div>

    <button class="btn btn-primary">Simpan Perubahan</button>
  </form>
</div>

<?= $this->endSection() ?>
