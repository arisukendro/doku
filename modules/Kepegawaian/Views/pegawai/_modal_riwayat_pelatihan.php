<!-- Modal Tambah Pelatihan -->
<div class="modal fade" id="modalTambahPelatihan" tabindex="-1">
  <div class="modal-dialog">
    <form method="post"
          action="<?= site_url('riwayat-pelatihan/store') ?>"
          enctype="multipart/form-data"
          class="modal-content">

      <?= csrf_field() ?>
      <input type="hidden" name="pegawai_id" value="<?= $pegawai['id'] ?>">

      <div class="modal-header">
        <h5 class="modal-title">Tambah Riwayat Pelatihan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="text" name="nama_pelatihan" class="form-control mb-2" placeholder="Nama Pelatihan" required>
        <input type="text" name="penyelenggara" class="form-control mb-2" placeholder="Penyelenggara" required>
        <input type="number" name="tahun" class="form-control mb-2" placeholder="Tahun" required>
        <input type="file" name="berkas" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
      </div>

      <div class="modal-footer">
        <button class="btn btn-success">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit Pelatihan -->
<div class="modal fade" id="modalEditPelatihan" tabindex="-1">
  <div class="modal-dialog">
    <form method="post"
          action="<?= site_url('riwayat-pelatihan/update') ?>"
          enctype="multipart/form-data"
          class="modal-content">

      <?= csrf_field() ?>

      <!-- 🔥 ID UNIK -->
      <input type="hidden" name="pelatihan_id" id="edit-pelatihan-id">
      <input type="hidden" name="pegawai_id" value="<?= $pegawai['id'] ?>">

      <div class="modal-header">
        <h5 class="modal-title">Edit Riwayat Pelatihan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="text" name="nama_pelatihan" id="edit-pelatihan-nama" class="form-control mb-2" required>
        <input type="text" name="penyelenggara" id="edit-pelatihan-penyelenggara" class="form-control mb-2" required>
        <input type="number" name="tahun" id="edit-pelatihan-tahun" class="form-control mb-2" required>
        <input type="file" name="berkas" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
      </div>

      <div class="modal-footer">
        <button class="btn btn-success">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Hapus Pelatihan -->
<div class="modal fade" id="modalHapusPelatihan" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="" id="formHapusPelatihan" class="modal-content">
      <?= csrf_field() ?>

      <div class="modal-header">
        <h5 class="modal-title">Hapus Riwayat Pelatihan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p>Yakin ingin menghapus pelatihan berikut?</p>
        <div class="fw-bold" id="namaPelatihan"></div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-danger">Hapus</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>
