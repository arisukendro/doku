<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<?php
  $operatorRoles = $operatorRoles ?? ['operator_surat_masuk' => 'Operator Surat Masuk', 'operator_surat_keluar' => 'Operator Surat Keluar'];
  $canAssignOperatorRoles = $canAssignOperatorRoles ?? false;
?>

<style>
  .sm-head {
    background: linear-gradient(135deg, #0d5ca8 0%, #1783d1 58%, #56b9ff 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(13, 92, 168, 0.2);
  }
  .sm-head h5 { margin: 0; font-weight: 700; }
  .sm-head-sub { color: rgba(255,255,255,.9); }
</style>

<!-- Header dan Tombol -->
<div class="sm-head d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
  <div>
    <h5 class="me-auto mb-1 d-inline-flex align-items-center gap-2">
      <i class="bi bi-person-gear"></i>
      <span>Manajemen User</span>
    </h5>
    <small class="sm-head-sub">Pengelolaan akun pengguna dan role akses modul</small>
  </div>
  <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
    <i class="bi bi-plus-circle"></i> Tambah
  </button>
</div>

<!-- Filter -->
<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
  <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<div class="filter-content">
  <form method="get" action="<?= site_url('admin/user') ?>" class="bg-light border rounded p-3 mb-4 shadow-sm">
    <div class="row g-2 align-items-end">
      <div class="col-12 col-lg-5">
        <label class="form-label small text-muted mb-1">Kata kunci</label>
        <input type="text" name="search" value="<?= esc($search) ?>" class="form-control" placeholder="Cari nama / username">
      </div>
      <div class="col-6 col-lg-2">
        <label class="form-label small text-muted mb-1">Level User</label>
        <select name="level" class="form-select">
          <option value="">Semua Level</option>
          <option value="admin" <?= $level == 'admin' ? 'selected' : '' ?>>Admin</option>
          <option value="operator" <?= $level == 'operator' ? 'selected' : '' ?>>Operator</option>
          <option value="biasa" <?= $level == 'biasa' ? 'selected' : '' ?>>Biasa</option>
        </select>
      </div>
      <div class="col-6 col-lg-2">
        <label class="form-label small text-muted mb-1">Status</label>
        <select name="status" class="form-select">
          <option value="">Semua Status</option>
          <option value="aktif" <?= $status == 'aktif' ? 'selected' : '' ?>>Aktif</option>
          <option value="nonaktif" <?= $status == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
        </select>
      </div>
      <div class="col-12 col-lg-3 d-flex gap-2">
        <button class="btn btn-secondary w-100" type="submit">
          <i class="bi bi-search"></i> Terapkan
        </button>
        <a href="<?= site_url('admin/user') ?>" class="btn btn-outline-secondary w-100">Reset</a>
      </div>
    </div>
  </form>
</div>

<!-- Tabel -->
<div class="bg-light p-4 rounded shadow-sm">
  <?php
    $usersAktif = array_values(array_filter($users, static fn($u) => ($u['status'] ?? '') === 'aktif'));
    $usersNonaktif = array_values(array_filter($users, static fn($u) => ($u['status'] ?? '') === 'nonaktif'));
    $no = 1 + (($pager->getCurrentPage() - 1) * $pager->getPerPage());
  ?>

  <?php if (!empty($usersAktif)): ?>
  <h6 class="fw-bold mb-3">User Aktif</h6>
  <div class="table-responsive">
  <table class="table table-striped table-hover align-middle mb-0">
    <thead class="table-light">
      <tr>
        <th>#</th>
        <th>Pegawai</th>
        <th>Username</th>
        <th>Level</th>
        <th>Status</th>
        <th>Terakhir Login</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($usersAktif as $user): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= esc($user['nama_pegawai'] ?? '-') ?></td>
          <td><?= esc($user['username']) ?></td>
          <td>
            <?php
              $badge = match($user['level']) {
                'admin' => 'danger',
                'operator' => 'primary',
                'biasa' => 'secondary',
                default => 'light'
              };
            ?>
            <span class="badge bg-<?= $badge ?>"><?= ucfirst($user['level']) ?></span>
            <?php foreach (($user['operator_roles'] ?? []) as $role): ?>
              <span class="badge bg-info text-dark"><?= esc($operatorRoles[$role] ?? $role) ?></span>
            <?php endforeach; ?>
          </td>

          <td>
            <?php if ($user['status'] === 'aktif'): ?>
              <span class="badge bg-success">Aktif</span>
            <?php else: ?>
              <span class="badge bg-secondary">Nonaktif</span>
            <?php endif; ?>
          </td>

          <td>
            <?php if (!empty($user['last_login'])): ?>
              <div><?= esc(nama_hari_indonesia($user['last_login'])) ?>, <?= esc(tanggal_indonesia_mid($user['last_login'])) ?></div>
              <small class="text-muted"><?= esc(date('H:i:s', strtotime($user['last_login']))) ?></small>
            <?php else: ?>
              <span class="text-muted">-</span>
            <?php endif; ?>
          </td>

          <td>
            <button 
                class="btn btn-outline-warning btn-sm btn-edit bi bi-pencil"
                data-id="<?= $user['id'] ?>"
                data-nama="<?= esc($user['nama_pegawai']) ?>"
                data-username="<?= esc($user['username']) ?>"
                data-level="<?= esc($user['level']) ?>"
                data-roles="<?= esc(json_encode($user['operator_roles'] ?? []), 'attr') ?>"
                data-status="<?= esc($user['status']) ?>"
                data-pegawai-id="<?= esc($user['pegawai_id']) ?>">
              </button>


            <?php         
            $isSuperAdmin = in_array(session('level'), ['super']);
            if ($isSuperAdmin):
            ?> 
              <!-- User nonaktifkan -->
              <button 
                class="btn btn-danger btn-sm btn-delete bi bi-trash"
                data-id="<?= $user['id'] ?>"
                data-nama="<?= esc($user['nama_pegawai']) ?>">
              </button>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table>
  </div>
  <?php endif; ?>

  <?php if (!empty($usersNonaktif)): ?>
  <h6 class="fw-bold mb-3 mt-4">User Nonaktif</h6>
  <div class="table-responsive">
  <table class="table table-striped table-hover align-middle mb-0">
    <thead class="table-light">
      <tr>
        <th>#</th>
        <th>Pegawai</th>
        <th>Username</th>
        <th>Level</th>
        <th>Status</th>
        <th>Terakhir Login</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($usersNonaktif as $user): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= esc($user['nama_pegawai'] ?? '-') ?></td>
          <td><?= esc($user['username']) ?></td>
          <td>
            <?php
              $badge = match($user['level']) {
                'admin' => 'danger',
                'operator' => 'primary',
                'biasa' => 'secondary',
                default => 'light'
              };
            ?>
            <span class="badge bg-<?= $badge ?>"><?= ucfirst($user['level']) ?></span>
            <?php foreach (($user['operator_roles'] ?? []) as $role): ?>
              <span class="badge bg-info text-dark"><?= esc($operatorRoles[$role] ?? $role) ?></span>
            <?php endforeach; ?>
          </td>
          <td><span class="badge bg-secondary">Nonaktif</span></td>
          <td>
            <?php if (!empty($user['last_login'])): ?>
              <div><?= esc(nama_hari_indonesia($user['last_login'])) ?>, <?= esc(tanggal_indonesia_mid($user['last_login'])) ?></div>
              <small class="text-muted"><?= esc(date('H:i:s', strtotime($user['last_login']))) ?></small>
            <?php else: ?>
              <span class="text-muted">-</span>
            <?php endif; ?>
          </td>
          <td>
            <button
                class="btn btn-outline-warning btn-sm btn-edit bi bi-pencil"
                data-id="<?= $user['id'] ?>"
                data-nama="<?= esc($user['nama_pegawai']) ?>"
                data-username="<?= esc($user['username']) ?>"
                data-level="<?= esc($user['level']) ?>"
                data-roles="<?= esc(json_encode($user['operator_roles'] ?? []), 'attr') ?>"
                data-status="<?= esc($user['status']) ?>"
                data-pegawai-id="<?= esc($user['pegawai_id']) ?>">
            </button>

            <!-- User nonaktif sudah tidak perlu aksi nonaktifkan -->
          </td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table>
  </div>
  <?php endif; ?>

  <?php if (empty($usersAktif) && empty($usersNonaktif)): ?>
    <div class="text-center text-muted py-4">Tidak ada data user.</div>
  <?php endif; ?>

  <div class="d-flex justify-content-between align-items-center mt-3">
    <div><?= $pager->links('default', 'bootstrap') ?></div>
    <div class="small text-muted">Total Data: <?= $pager->getTotal() ?></div>
  </div>
</div>

<!-- Modal Tambah User -->
<div class="modal fade" id="modalTambahUser" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="<?= site_url('admin/user/create') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="return_query" value="<?= esc(http_build_query($_GET)) ?>">
      <div class="modal-header">
        <h5 class="modal-title">Tambah User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label>Pegawai</label>
          <select name="pegawai_id" id="tambah_pegawai_id" class="form-select select2">
            <option value="">-- Pilih Pegawai --</option>
            <?php foreach ($pegawaiList as $p): ?>
              <option 
                value="<?= $p['id'] ?>"
                data-email="<?= esc($p['email']) ?>">
                <?= esc($p['nama']) ?> (NIP. <?= esc($p['nip']) ?>)
              </option>

            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-2">
          <label>Username</label>
          <input type="text" name="username" id="tambah_username"  class="form-control" required minlength="3">
          <input type="hidden" name="username_auto" id="username_auto">

        </div>

        <div class="mb-2">
          <label>Password</label>
          <div class="input-group">
            <input type="password" name="password" id="password" class="form-control" required minlength="6">
            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#password">👁️</button>
          </div>
        </div>

        <div class="mb-2">
          <label>Konfirmasi Password</label>
          <div class="input-group">
            <input type="password" name="konfirmasi_password" id="konfirmasi_password" class="form-control" required>
            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#konfirmasi_password">👁️</button>
          </div>
        </div>

        <div class="mb-2">
          <label>Level</label>
          <select name="level" id="tambah_level" class="form-select" required>
            <option value="biasa">Biasa</option>
            <option value="operator">Operator</option>
            <?php if ($canAssignOperatorRoles): ?><option value="admin">Admin</option><?php endif; ?>
          </select>
        </div>

        <?php if ($canAssignOperatorRoles): ?>
        <div class="mb-2 operator-role-options" data-level-select="#tambah_level" style="display:none">
          <label class="form-label">Role Operator (bisa pilih lebih dari satu)</label>
          <?php foreach ($operatorRoles as $role => $label): ?>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="roles[]" value="<?= esc($role) ?>" id="create_role_<?= esc($role) ?>">
              <label class="form-check-label" for="create_role_<?= esc($role) ?>"><?= esc($label) ?></label>
            </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="mb-2">
          <label>Status</label>
          <select name="status" class="form-select" required>
            <option value="aktif">Aktif</option>
            <option value="nonaktif">Nonaktif</option>
          </select>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit User -->
<div class="modal fade" id="modalEditUser" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="post" id="formEditUser">
      <?= csrf_field() ?>
      <input type="hidden" name="return_query" value="<?= esc(http_build_query($_GET)) ?>">

      <div class="modal-header">
        <h5 class="modal-title">Edit User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="id" id="edit_id">

        <div class="mb-2" id="group_username">
          <label>Username</label>
          <input type="text" name="username" id="edit_username" class="form-control" disabled>
        </div>

        <div class="mb-2">
          <label>Password Baru (Opsional)</label>
          <input type="password" name="password" id="edit_password" class="form-control">
        </div>

        <div class="mb-2">
          <label>Level</label>
          <select name="level" id="edit_level" class="form-select" required>
            <option value="admin">Admin</option>
            <option value="operator">Operator</option>
            <option value="biasa">Biasa</option>
          </select>
        </div>

        <?php if ($canAssignOperatorRoles): ?>
        <div class="mb-2 operator-role-options" data-level-select="#edit_level" style="display:none">
          <label class="form-label">Role Operator (bisa pilih lebih dari satu)</label>
          <?php foreach ($operatorRoles as $role => $label): ?>
            <div class="form-check">
              <input class="form-check-input edit-role-checkbox" type="checkbox" name="roles[]" value="<?= esc($role) ?>" id="edit_role_<?= esc($role) ?>">
              <label class="form-check-label" for="edit_role_<?= esc($role) ?>"><?= esc($label) ?></label>
            </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="mb-2">
          <label>Status</label>
          <select name="status" id="edit_status" class="form-select" required>
            <option value="aktif">Aktif</option>
            <option value="nonaktif">Nonaktif</option>
          </select>
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Nonaktifkan User -->
<div class="modal fade" id="modalHapusUser" tabindex="-1" aria-labelledby="hapusUserLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" id="formDeleteUser">
      <?= csrf_field() ?>
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="hapusUserLabel"><i class="bi bi-exclamation-triangle-fill"></i> Konfirmasi Nonaktifkan</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p>Apakah Anda yakin ingin menonaktifkan user <strong id="hapus_nama"></strong>?</p>
          <input type="hidden" name="id" id="hapusUserId">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Ya, Nonaktifkan</button>
        </div>
      </div>
    </form>
  </div>
</div>


<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {

  function bindOperatorRoleVisibility(levelSelect, roleGroup) {
    if (!levelSelect || !roleGroup) return;
    const updateVisibility = function () {
      const showRoles = levelSelect.value === 'operator';
      roleGroup.style.display = showRoles ? '' : 'none';
      roleGroup.querySelectorAll('input[name="roles[]"]').forEach(input => {
        input.disabled = !showRoles;
        if (!showRoles) input.checked = false;
      });
    };
    levelSelect.addEventListener('change', updateVisibility);
    updateVisibility();
  }

  bindOperatorRoleVisibility(
    document.getElementById('tambah_level'),
    document.querySelector('#modalTambahUser .operator-role-options')
  );
  bindOperatorRoleVisibility(
    document.getElementById('edit_level'),
    document.querySelector('#modalEditUser .operator-role-options')
  );

  // ======================================================
  // TOGGLE PASSWORD VISIBILITY (Tambah & Edit)
  // ======================================================
  document.querySelectorAll('.toggle-password').forEach(button => {
    button.addEventListener('click', function () {
      const target = document.querySelector(this.dataset.target);
      if (!target) return;

      target.type = target.type === 'password' ? 'text' : 'password';
      this.innerText = target.type === 'password' ? '👁️' : '🙈';
    });
  });

  // ======================================================
  // MODAL EDIT USER
  // ======================================================
  document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.addEventListener('click', () => {

      const id       = btn.dataset.id;
      const username = btn.dataset.username;
      const level    = btn.dataset.level;
      const status   = btn.dataset.status;
      let roles = [];
      try { roles = JSON.parse(btn.dataset.roles || '[]'); } catch (error) { roles = []; }

      const editId       = document.getElementById('edit_id');
      const editUsername = document.getElementById('edit_username');
      const editLevel    = document.getElementById('edit_level');
      const editStatus   = document.getElementById('edit_status');
      const formEdit     = document.getElementById('formEditUser');

      if (!editId || !editUsername || !editLevel || !editStatus || !formEdit) return;

      editId.value       = id;
      editUsername.value = username;
      editLevel.value    = level;
      editStatus.value   = status;
      document.querySelectorAll('#modalEditUser .edit-role-checkbox').forEach(checkbox => {
        checkbox.checked = roles.includes(checkbox.value);
      });
      const editRoleGroup = document.querySelector('#modalEditUser .operator-role-options');
      if (editRoleGroup) {
        const showRoles = level === 'operator';
        editRoleGroup.style.display = showRoles ? '' : 'none';
        editRoleGroup.querySelectorAll('input[name="roles[]"]').forEach(input => input.disabled = !showRoles);
      }

      formEdit.action = '<?= site_url("admin/user/edit/") ?>' + id;

      new bootstrap.Modal(document.getElementById('modalEditUser')).show();
    });
  });

  // ======================================================
  // MODAL DELETE USER
  // ======================================================
  document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', function () {

      const id   = this.dataset.id;
      const nama = this.dataset.nama;

      const hapusNama = document.getElementById('hapus_nama');
      const formHapus = document.getElementById('formDeleteUser');

      if (!hapusNama || !formHapus) return;

      hapusNama.innerText = nama;
      formHapus.action = '<?= site_url("admin/user/delete/") ?>' + id;

      new bootstrap.Modal(document.getElementById('modalHapusUser')).show();
    });
  });

  // ======================================================
  // AUTO USERNAME DARI EMAIL PEGAWAI (SUPPORT SELECT2)
  // ======================================================
  const selectPegawai   = document.getElementById('tambah_pegawai_id');
  const inputUsername  = document.getElementById('tambah_username');
  const hiddenUsername = document.getElementById('username_auto');

  function applyUsernameFromPegawai(optionEl) {
    if (!optionEl) return;

    const email = optionEl.getAttribute('data-email');

    if (email) {
      inputUsername.value = email;
      inputUsername.setAttribute('disabled', 'disabled');
      if (hiddenUsername) hiddenUsername.value = email;
    } else {
      inputUsername.value = '';
      inputUsername.removeAttribute('disabled');
      if (hiddenUsername) hiddenUsername.value = '';
    }
  }

  if (selectPegawai && inputUsername) {

    // 1️⃣ Native select (fallback)
    selectPegawai.addEventListener('change', function () {
      const opt = this.options[this.selectedIndex];
      applyUsernameFromPegawai(opt);
    });

    // 2️⃣ Select2 event (INI YANG UTAMA)
    if (window.jQuery && $(selectPegawai).hasClass('select2')) {
      $(selectPegawai).on('select2:select', function (e) {
        const data = e.params.data;
        if (!data || !data.element) return;
        applyUsernameFromPegawai(data.element);
      });

      // optional: saat clear
      $(selectPegawai).on('select2:clear', function () {
        inputUsername.value = '';
        inputUsername.removeAttribute('disabled');
        if (hiddenUsername) hiddenUsername.value = '';
      });
    }
  }


});
</script>
<?= $this->endSection() ?>
