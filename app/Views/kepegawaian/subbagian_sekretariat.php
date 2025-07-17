<?= $this->extend('layout/kepegawaian') ?>
<?= $this->section('content_kepegawaian') ?>
<?= view('layout/flash') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0">🗂️ Subbagian Sekretariat</h5>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
    <i class="bi bi-plus-circle"></i> Tambah
  </button>
</div>

<div class="table-responsive bg-light rounded p-3">
  <table class="table table-striped">
    <thead>
      <tr>
        <th>#</th>
        <th>Nama Subbagian</th>
        <th>Singkatan</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1 + ($pager->getCurrentPage('subbagian') - 1) * $pager->getPerPage('subbagian'); ?>
      <?php foreach ($subbagian as $s): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= esc($s['nama']) ?></td>
          <td><?= esc($s['singkatan_subbagian'] ?? '-') ?></td>
          <td>
            <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
              data-bs-target="#modalTambah"
              data-id="<?= $s['id'] ?>"
              data-nama="<?= esc($s['nama']) ?>"
              data-singkatan="<?= esc($s['singkatan_subbagian']) ?>">
              <i class="bi bi-pencil"></i>
            </button>
            <form action="<?= site_url('subbagiansekretariat/delete/' . $s['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
              <?= csrf_field() ?>
              <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table>
</div>

<div class="mt-3">
  <?= $pager->links('subbagian', 'bootstrap') ?>
</div>

<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('subbagiansekretariat/store') ?>" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="subbagian-id">
      <div class="modal-header">
        <h5 class="modal-title">Form Subbagian Sekretariat</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="subbagian-nama" class="form-label">Nama Subbagian</label>
          <input type="text" name="nama" id="subbagian-nama" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="subbagian-singkatan" class="form-label">Singkatan</label>
          <input type="text" name="singkatan_subbagian" id="subbagian-singkatan" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  const modal = document.getElementById('modalTambah');
  modal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const nama = button.getAttribute('data-nama');
    const singkatan = button.getAttribute('data-singkatan');

    modal.querySelector('#subbagian-id').value = id || '';
    modal.querySelector('#subbagian-nama').value = nama || '';
    modal.querySelector('#subbagian-singkatan').value = singkatan || '';
  });
</script>
<?= $this->endSection() ?>
