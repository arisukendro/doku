
<!-- Modal Password -->
<div class="modal fade" id="modalPassword" tabindex="-1">
  <div class="modal-dialog modal-md">
    <form method="post" action="<?= site_url('user/updatePassword') ?>" class="modal-content">
      <?= csrf_field() ?>

       <div class="modal-header">
        <h5 class="modal-title">Ubah Password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="password_lama" class="form-label">Password Lama</label>
          <input type="password" name="password_lama" id="password_lama" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="password_baru" class="form-label">Password Baru</label>
          <input type="password" name="password_baru" id="password_baru" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="konfirmasi" class="form-label">Konfirmasi Password Baru</label>
          <input type="password" name="konfirmasi" id="konfirmasi" class="form-control" required>
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-key"></i> Simpan
        </button>
      </div>
    </form>
  </div>
</div>
