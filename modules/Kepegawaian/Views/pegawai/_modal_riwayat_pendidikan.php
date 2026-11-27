
<!-- Modal Tambah Pendidikan -->
<div class="modal fade" id="modalTambahPendidikan" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('riwayat-pendidikan/store') ?>" enctype="multipart/form-data" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="pegawai_id" value="<?= $pegawai['id'] ?>">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Riwayat Pendidikan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">

        <!-- Tingkat -->
        <div class="d-flex align-items-center mb-2 flex-wrap">
          <label class="me-2 mb-0" style="width: 130px;">Tingkat</label>
          <input type="text" name="tingkat" class="form-control" placeholder="Misal: S1, SMA" style="max-width: 300px;" required>
        </div>

        <!-- Nama Instansi -->
        <div class="d-flex align-items-center mb-2 flex-wrap">
          <label class="me-2 mb-0" style="width: 130px;">Nama Sekolah/Universitas</label>
          <input type="text" name="nama_instansi" class="form-control" style="max-width: 300px;" required>
        </div>

        <!-- Jurusan -->
        <div class="d-flex align-items-center mb-2 flex-wrap">
          <label class="me-2 mb-0" style="width: 130px;">Jurusan</label>
          <input type="text" name="jurusan" class="form-control" style="max-width: 300px;">
        </div>

        <!-- Tahun Lulus -->
        <div class="d-flex align-items-center mb-2 flex-wrap">
          <label class="me-2 mb-0" style="width: 130px;">Tahun Lulus</label>
          <input type="number" name="tahun_lulus" class="form-control" style="max-width: 150px;" required>
        </div>

        <!-- Berkas Ijazah -->
        <div class="d-flex align-items-center mb-2 flex-wrap">
          <label class="me-2 mb-0" style="width: 130px;">Berkas Ijazah</label>
          <input type="file" name="berkas" class="form-control" style="max-width: 300px;" accept=".pdf,.jpg,.jpeg,.png">
        </div>

      </div>

      <div class="modal-footer">
        <button class="btn btn-success">Simpan</button>
      </div>
    </form>
  </div>
</div>


<!-- Modal Edit Riwayat Pendidikan  -->
<div class="modal fade" id="modalEditPendidikan" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('riwayat-pendidikan/update') ?>" enctype="multipart/form-data" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="edit-id">
      <input type="hidden" name="pegawai_id" value="<?= $pegawai['id'] ?>">

      <div class="modal-header">
        <h5 class="modal-title">Edit Riwayat Pendidikan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label>Tingkat</label>
          <input type="text" name="tingkat" id="edit-tingkat" class="form-control" required>
        </div>
        <div class="mb-2">
          <label>Nama Instansi</label>
          <input type="text" name="nama_instansi" id="edit-instansi" class="form-control" required>
        </div>
        <div class="mb-2">
          <label>Jurusan</label>
          <input type="text" name="jurusan" id="edit-jurusan" class="form-control">
        </div>
        <div class="mb-2">
          <label>Tahun Lulus</label>
          <input type="number" name="tahun_lulus" id="edit-tahun" class="form-control" required>
        </div>
        <div class="mb-2">
          <label>Ijazah (opsional)</label>
          <input type="file" name="berkas" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Hapus  -->
<div class="modal fade" id="modalHapusPendidikan" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="" id="formHapusPendidikan" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title">Hapus Riwayat Pendidikan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Yakin ingin menghapus riwayat pendidikan berikut?</p>
        <div class="fw-bold" id="namaPendidikan"></div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-danger">Hapus</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>


