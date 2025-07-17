<?= $this->extend('layout/kepegawaian') ?>
<?= $this->section('content_kepegawaian') ?>
<?= view('layout/flash') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0">📁 Divisi Komisioner</h5>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
    <i class="bi bi-plus-circle"></i> Tambah
  </button>
</div>

<div class="table-responsive bg-light rounded p-3">
  <table class="table table-striped">
    <thead>
      <tr>
        <th>#</th>
        <th>Nama Divisi</th>
        <th>Singkatan</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1 + ($pager->getCurrentPage('divisi') - 1) * $pager->getPerPage('divisi'); ?>
      <?php foreach ($divisi as $d): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= esc($d['nama']) ?></td>
          <td><?= esc($d['singkatan_divisi'] ?? '-') ?></td>
          <td>
            <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
              data-bs-target="#modalTambah"
              data-id="<?= $d['id'] ?>"
              data-nama="<?= esc($d['nama']) ?>"
              data-singkatan="<?= esc($d['singkatan_divisi']) ?>">
              <i class="bi bi-pencil"></i>
            </button>
            <form action="<?= site_url('divisikomisioner/delete/' . $d['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
              <?= csrf_field() ?>
              <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table>
</div>

<!-- Pagination -->
<div class="mt-3">
  <?= $pager->links('divisi', 'bootstrap') ?>
</div>

<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('divisikomisioner/store') ?>" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="divisi-id">
      <div class="modal-header">
        <h5 class="modal-title">Form Divisi Komisioner</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="divisi-nama" class="form-label">Nama Divisi</label>
          <input type="text" name="nama" id="divisi-nama" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="divisi-singkatan" class="form-label">Singkatan</label>
          <input type="text" name="singkatan_divisi" id="divisi-singkatan" class="form-control">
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

    modal.querySelector('#divisi-id').value = id || '';
    modal.querySelector('#divisi-nama').value = nama || '';
    modal.querySelector('#divisi-singkatan').value = singkatan || '';
  });
</script>
<?= $this->endSection() ?>
