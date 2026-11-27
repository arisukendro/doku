<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<div class="container py-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Manajemen Shift</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalShift">Tambah Shift</button>
  </div>

  <form class="mb-3" method="get">
    <div class="row g-2">
      <div class="col-md-4"><input name="q" value="<?= esc($q ?? '') ?>" class="form-control" placeholder="Cari nama shift..."></div>
      <div class="col-md-2"><button class="btn btn-secondary">Cari</button></div>
    </div>
  </form>

  <div class="card">
    <div class="card-body p-0">
      <table class="table table-striped mb-0">
        <thead>
          <tr><th>#</th><th>Nama</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Keterangan</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          <?php foreach ($list as $s): ?>
          <tr>
            <td><?= $s['id'] ?></td>
            <td><?= esc($s['nama_shift']) ?></td>
            <td><?= esc($s['jam_masuk']) ?></td>
            <td><?= esc($s['jam_pulang']) ?></td>
            <td><?= esc($s['keterangan']) ?></td>
            <td>
              <a href="<?= site_url('admin/shift/edit/'.$s['id']) ?>" class="btn btn-sm btn-outline-warning">Edit</a>
              <a href="<?= site_url('admin/shift/delete/'.$s['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus?')">Hapus</a>
            </td>
          </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>
    <div class="card-footer">
      <?= $pager->links('default', 'bootstrap') ?>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalShift" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="<?= site_url('admin/shift/store') ?>">
      <?= csrf_field() ?>
      <div class="modal-header"><h5 class="modal-title">Tambah Shift</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <label>Nama</label>
        <input name="nama_shift" class="form-control" required>
        <label class="mt-2">Jam Masuk</label>
        <input type="time" name="jam_masuk" class="form-control" required>
        <label class="mt-2">Jam Pulang</label>
        <input type="time" name="jam_pulang" class="form-control" required>
        <label class="mt-2">Keterangan</label>
        <input name="keterangan" class="form-control">
      </div>
      <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Simpan</button></div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
