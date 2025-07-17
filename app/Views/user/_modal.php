
<!-- Modal Tambah User -->
<div class="modal fade" id="modalTambahUser" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="<?= site_url('user/create') ?>">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Pengguna</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label>Nama</label>
          <input type="text" name="nama" class="form-control" required minlength="3">
        </div>
        <div class="mb-2">
          <label>Username</label>
          <input type="text" name="username" class="form-control" required minlength="3">
        </div>
        <div class="mb-2">
          <label>Password</label>
          <div class="input-group">
            <input type="password" name="password" id="password" class="form-control" required minlength="6">
            <span class="input-group-text toggle-password" data-target="#password">👁️</span>
          </div>
        </div>
        <div class="mb-2">
          <label>Konfirmasi Password</label>
          <div class="input-group">
            <input type="password" name="konfirmasi_password" id="konfirmasi_password" class="form-control" required>
            <span class="input-group-text toggle-password" data-target="#konfirmasi_password">👁️</span>
          </div>
        </div>
        <div class="mb-2">
          <label>Jabatan</label>
          <input type="text" name="jabatan" class="form-control" required>
        </div>
        <div class="mb-2">
          <label>Level</label>
          <select name="level" class="form-select" required>
            <option value="admin">Admin</option>
            <option value="operator">Operator</option>
            <option value="pejabat">Pejabat</option>
            <option value="biasa">Biasa</option>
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
      <div class="modal-header">
        <h5 class="modal-title">Edit Pengguna</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?php if (session()->getFlashdata('edit_error')): ?>
          <div class="alert alert-danger">
            <?php foreach (session()->getFlashdata('edit_error') as $error): ?>
              <div><?= esc($error) ?></div>
            <?php endforeach ?>
          </div>
        <?php endif ?>

        <input type="hidden" name="id" id="edit_id">
        <div class="mb-2">
          <label>Nama</label>
          <input type="text" name="nama" id="edit_nama" class="form-control" required>
        </div>
        <div class="mb-2">
          <label>Password Baru (opsional)</label>
          <div class="input-group">
            <input type="password" name="password" id="edit_password" class="form-control" minlength="6">
            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#edit_password">👁️</button>
          </div>
        </div>
        <div class="mb-2">
          <label>Konfirmasi Password Baru (jika ganti password)</label>
          <div class="input-group">
            <input type="password" name="konfirmasi_password" id="edit_konfirmasi" class="form-control">
            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#edit_konfirmasi">👁️</button>
          </div>
        </div>
        <div class="mb-2">
          <label>Jabatan</label>
          <input type="text" name="jabatan" id="edit_jabatan" class="form-control" required>
        </div>
        <div class="mb-2">
          <label>Level</label>
          <select name="level" id="edit_level" class="form-select" required>
            <option value="admin">Admin</option>
            <option value="operator">Operator</option>
            <option value="pejabat">Pejabat</option>
            <option value="biasa">Biasa</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Hapus User -->
<div class="modal fade" id="modalHapusUser" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="get" id="formDeleteUser">
      <div class="modal-header">
        <h5 class="modal-title">Konfirmasi Hapus</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Yakin ingin menghapus user <strong id="hapus_nama"></strong>?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger ">Ya, Hapus</button>
      </div>
    </form>
  </div>
</div>
