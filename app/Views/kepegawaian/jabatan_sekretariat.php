<?= $this->extend('layout/kepegawaian') ?>
<?= $this->section('content_kepegawaian') ?>
<?= view('layout/flash') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0">🧑‍💼 Jabatan Sekretariat</h5>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalForm">
    <i class="bi bi-plus-circle"></i> Tambah
  </button>
</div>

<div class="table-responsive bg-light rounded p-3">
  <table class="table table-striped">
    <thead>
      <tr>
        <th>#</th>
        <th>Nama Jabatan</th>
        <th>Urutan</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1 + ($pager->getCurrentPage('jabatan') - 1) * $pager->getPerPage('jabatan'); ?>
      <?php foreach ($jabatan as $j): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= esc($j['nama']) ?></td>
          <td><?= esc($j['urutan']) ?></td>
          <td>
            <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
              data-bs-target="#modalForm"
              data-id="<?= $j['id'] ?>"
              data-nama="<?= esc($j['nama']) ?>"
              data-urutan="<?= esc($j['urutan']) ?>">
              <i class="bi bi-pencil"></i>
            </button>
            <form action="<?= site_url('jabatan/sekretariat/delete/' . $j['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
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
  <?= $pager->links('jabatan', 'bootstrap') ?>
</div>

<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modalForm" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('jabatan/sekretariat/store') ?>" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="jabatan-id">
      <div class="modal-header">
        <h5 class="modal-title">Form Jabatan Sekretariat</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="jabatan-nama" class="form-label">Nama Jabatan</label>
          <input type="text" name="nama" id="jabatan-nama" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="jabatan-urutan" class="form-label">Urutan</label>
          <input type="number" name="urutan" id="jabatan-urutan" class="form-control" value="0" min="0">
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
  const modal = document.getElementById('modalForm');
  modal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const nama = button.getAttribute('data-nama');
    const urutan = button.getAttribute('data-urutan');

    modal.querySelector('#jabatan-id').value = id || '';
    modal.querySelector('#jabatan-nama').value = nama || '';
    modal.querySelector('#jabatan-urutan').value = urutan || 0;
  });
</script>
<?= $this->endSection() ?>
