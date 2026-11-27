<!-- ===================== -->
<!-- Modal Tambah Berkas -->
<!-- ===================== -->
<div class="modal fade" id="modalUpload" tabindex="-1">
  <div class="modal-dialog">
    <form method="post"
          action="<?= site_url('berkas-pegawai/store') ?>"
          enctype="multipart/form-data"
          class="modal-content">

      <?= csrf_field() ?>
      <input type="hidden" name="pegawai_id" value="<?= $pegawai['id'] ?>">

      <div class="modal-header">
        <h5 class="modal-title">Upload Berkas Pegawai</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Nama Berkas</label>
          <input type="text"
                 name="nama"
                 class="form-control"
                 placeholder="Contoh: KTP, NPWP, Surat Pernyataan"
                 required>
        </div>

        <div class="mb-3">
          <label class="form-label">File</label>
          <input type="file"
                 name="file"
                 class="form-control"
                 accept=".pdf,.jpg,.jpeg,.png"
                 required>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-success">
          <i class="bi bi-upload"></i> Upload
        </button>
      </div>

    </form>
  </div>
</div>


<!-- ===================== -->
<!-- Modal Edit Berkas -->
<!-- ===================== -->
<div class="modal fade" id="modalEditBerkas" tabindex="-1">
  <div class="modal-dialog">
    <form method="post"
          action="<?= site_url('berkas-pegawai/update') ?>"
          enctype="multipart/form-data"
          class="modal-content">

      <?= csrf_field() ?>

      <!-- 🔥 ID UNIK (WAJIB) -->
      <input type="hidden" name="id" id="edit-berkas-id">
      <input type="hidden" name="pegawai_id" value="<?= $pegawai['id'] ?>">

      <div class="modal-header">
        <h5 class="modal-title">Edit Berkas Pegawai</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <div class="mb-3">
          <label class="form-label">Nama Berkas</label>
          <input type="text"
                 name="nama"
                 id="edit-berkas-nama"
                 class="form-control"
                 required>
        </div>

        <div class="mb-3">
          <label class="form-label">Ganti File (opsional)</label>
          <input type="file"
                 name="file"
                 class="form-control"
                 accept=".pdf,.jpg,.jpeg,.png">
          <small class="text-muted">
            Kosongkan jika tidak ingin mengganti file
          </small>
        </div>

      </div>

      <div class="modal-footer">
        <button type="button"
                class="btn btn-secondary"
                data-bs-dismiss="modal">
          Batal
        </button>

        <button type="submit"
                class="btn btn-warning">
          <i class="bi bi-save"></i> Simpan
        </button>
      </div>

    </form>
  </div>
</div>


<!-- ===================== -->
<!-- Modal Hapus Berkas -->
<!-- ===================== -->
<div class="modal fade" id="modalHapusBerkas" tabindex="-1">
  <div class="modal-dialog">
    <form method="post"
          action=""
          id="formHapusBerkas"
          class="modal-content">

      <?= csrf_field() ?>

      <div class="modal-header">
        <h5 class="modal-title">Hapus Berkas</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p>Yakin ingin menghapus berkas berikut?</p>
        <div class="fw-bold" id="namaBerkas"></div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-danger">
          <i class="bi bi-trash"></i> Hapus
        </button>
        <button type="button"
                class="btn btn-secondary"
                data-bs-dismiss="modal">
          Batal
        </button>
      </div>

    </form>
  </div>
</div>
