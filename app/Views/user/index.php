<?= $this->extend('layout/master') ?>
<?= $this->section('content') ?>
<?= view('layout/flash') ?>

<!-- Judul & Tombol -->
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h4 class="me-auto mb-0">👤 Manajemen Pengguna</h4>
  <div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
      <i class="bi bi-plus-circle"></i> Tambah
    </button>
  </div>
</div>

<div class="bg-light p-4 rounded">
  <!-- Filter Pencarian -->
  <div class="bg-light p-4 rounded">
    <div class="mb-4 mt-2 row justify-content-center">
      <div class="col-12 col-lg-8">
        <form method="get" action="<?= site_url('user') ?>">
          <div class="input-group input-group-md">
            <!-- Input Pencarian -->
            <input type="text" name="search" value="<?= esc($search) ?>" class="form-control" placeholder="Cari nama / username" style="flex-basis: 50%; min-width: 160px;">

            <!-- Dropdown Level -->
            <select name="level" class="form-select w-auto flex-grow-0" style="max-width: 140px;">
              <option value="">Level User</option>
              <option value="admin" <?= $level == 'admin' ? 'selected' : '' ?>>Admin</option>
              <option value="operator" <?= $level == 'operator' ? 'selected' : '' ?>>Operator</option>
              <option value="pejabat" <?= $level == 'pejabat' ? 'selected' : '' ?>>Pejabat</option>
              <option value="biasa" <?= $level == 'biasa' ? 'selected' : '' ?>>Biasa</option>
            </select>

            <!-- Tombol Cari -->
            <button class="btn btn-outline-secondary" type="submit">
              <i class="bi bi-search"></i>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Tabel -->
  <table class="table table-striped table-hover table-sm">
    <thead>
      <tr>
        <th>Nama</th>
        <th>Username</th>
        <th>Level</th>
        <th>Dibuat</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $user): ?>
        <tr>
          <td><?= esc($user['nama']) ?></td>
          <td><?= esc($user['username']) ?></td>
          <td><span class="badge bg-<?= $user['level'] === 'admin' ? 'danger' : 'info' ?>"><?= esc($user['level']) ?></span></td>
          <td><?= date('d-m-Y', strtotime($user['created_at'])) ?></td>
          <td>
            <button 
              class="btn btn-warning btn-sm btn-edit bi bi-pencil" 
              data-id="<?= $user['id'] ?>" 
              data-nama="<?= esc($user['nama']) ?>" 
              data-jabatan="<?= esc($user['jabatan']) ?>" 
              data-level="<?= esc($user['level']) ?>">
              
            </button>
            <button 
              class="btn btn-danger btn-sm btn-delete bi bi-trash"
              data-id="<?= $user['id'] ?>" 
              data-nama="<?= esc($user['nama']) ?>">
              
            </button>
          </td>

        </tr>
      <?php endforeach ?>
    </tbody>
  </table>

</div>

<!-- Pagination -->
<div class="d-flex justify-content-between align-items-center mt-3">
  <div class="small text-muted">
    Total Data: <?= $pager->getTotal() ?>
  </div>
  <div>
    <?= $pager->links('default', 'bootstrap') ?>
  </div>
</div>

<!-- Modal Tambah & Edit -->
<?= $this->include('user/_modal') ?>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>

  // Toggle mata 👁️ untuk semua input password
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-password').forEach(button => {
      button.addEventListener('click', function () {
        const target = document.querySelector(this.dataset.target);
        if (target) {
          target.type = target.type === 'password' ? 'text' : 'password';
          this.innerText = target.type === 'password' ? '👁️' : '🙈';
        }
      });
    });
  });
  
  // Handle edit
  document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.id;
      const nama = btn.dataset.nama;
      const jabatan = btn.dataset.jabatan;
      const level = btn.dataset.level;

      document.getElementById('edit_id').value = id;
      document.getElementById('edit_nama').value = nama;
      document.getElementById('edit_jabatan').value = jabatan;
      document.getElementById('edit_level').value = level;
      document.getElementById('formEditUser').action = '<?= site_url("user/edit/") ?>' + id;

      new bootstrap.Modal(document.getElementById('modalEditUser')).show();
    });
  });

  // Hapus user 
  document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', function () {
      const id = this.dataset.id;
      const nama = this.dataset.nama;

      if (!id || id === 'undefined') {
        alert("ID user tidak valid.");
        return;
      }

      document.getElementById('hapus_nama').innerText = nama;
      document.getElementById('formDeleteUser').action = '<?= site_url("user/delete/") ?>' + id;

      new bootstrap.Modal(document.getElementById('modalHapusUser')).show();
    });
  });
</script>

<?= $this->endSection() ?>
