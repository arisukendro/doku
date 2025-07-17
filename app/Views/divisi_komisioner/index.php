<?= $this->extend('layout/kepegawaian') ?>
<?= $this->section('content_kepegawaian') ?>

<h5>📁 Divisi Komisioner</h5>

<form method="post" action="<?= site_url('divisikomisioner/store') ?>" class="mb-3">
  <?= csrf_field() ?>
  <div class="input-group">
    <input type="text" name="nama" class="form-control" placeholder="Tambah divisi baru" required>
    <button class="btn btn-primary" type="submit">Simpan</button>
  </div>
</form>

<table class="table table-bordered">
  <thead>
    <tr><th>#</th><th>Nama</th><th>Aksi</th></tr>
  </thead>
  <tbody>
    <?php foreach ($list as $i => $d): ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td><?= esc($d['nama']) ?></td>
        <td>
          <form action="<?= site_url('divisikomisioner/delete/' . $d['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
            <?= csrf_field() ?>
            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
          </form>
        </td>
      </tr>
    <?php endforeach ?>
  </tbody>
</table>

<?= $this->endSection() ?>
