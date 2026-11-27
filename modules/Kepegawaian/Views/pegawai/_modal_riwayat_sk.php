<!-- Modal Tambah SK -->
<div class="modal fade" id="modalTambahSk" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('riwayat-sk/store') ?>" enctype="multipart/form-data" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="pegawai_id" value="<?= $pegawai['id'] ?>">
      
      <div class="modal-header">
        <h5 class="modal-title">Tambah Riwayat SK</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">

  <!-- Judul & Tanggal SK -->
  <div class="d-flex align-items-center mb-2 flex-wrap">
    <label class="me-2 mb-0" style="width: 120px;">Judul SK</label>
    <input type="text" name="judul_sk" class="form-control me-4 mb-2" style="max-width: 300px;" placeholder="Judul SK" required>

    <label class="me-2 mb-0" style="width: 120px;">Tanggal SK</label>
    <input type="date" name="tanggal_sk" class="form-control mb-2" style="max-width: 300px;" required>
  </div>

  <!-- Masa Kerja -->
  <div class="d-flex align-items-center mb-2 flex-wrap">
    <label class="me-2 mb-0" style="width: 120px;">Masa Kerja</label>
    <div class="d-flex align-items-center gap-2">
      <div class="input-group" style="width: 150px;">
        <input type="number" name="masa_kerja_tahun" class="form-control text-end" min="0" value="0" required>
        <span class="input-group-text">tahun</span>
      </div>
      <div class="input-group" style="width: 142px;">
        <input type="number" name="masa_kerja_bulan" class="form-control text-end" min="0" max="11" value="0" required>
        <span class="input-group-text">bulan</span>
      </div>
    </div>
  </div>
  <div class="mb-2">
    <small class="text-muted">Jika tidak ada masa kerja isi dengan 0</small>
  </div>

  <!-- Berkas SK -->
  <div class="d-flex align-items-center mb-2 flex-wrap">
    <label class="me-2 mb-0" style="width: 120px;">Berkas SK</label>
    <input type="file" name="berkas" class="form-control" style="max-width: 300px;" accept=".pdf,.jpg,.jpeg,.png">
  </div>

</div>

      <div class="modal-footer">
        <button class="btn btn-success">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit SK -->
<div class="modal fade" id="modalEditSk" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('riwayat-sk/update') ?>" enctype="multipart/form-data" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="edit-sk-id">
      <input type="hidden" name="pegawai_id" value="<?= $pegawai['id'] ?>">
      <div class="modal-header">
        <h5 class="modal-title">Edit Riwayat SK</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <!-- Judul & Tanggal SK -->
        <div class="d-flex align-items-center mb-2 flex-wrap">
          <label class="me-2 mb-0" style="width: 120px;">Judul SK</label>
          <input type="text" name="judul_sk" id="edit-judul-sk"  class="form-control me-4 mb-2" style="max-width: 300px;" placeholder="Judul SK" required>

          <label class="me-2 mb-0" style="width: 120px;">Tanggal SK</label>
          <input type="date" name="tanggal_sk" id="edit-tanggal-sk"  class="form-control mb-2" style="max-width: 300px;" required>
        </div>
        
        <!-- Masa Kerja -->
        <div class="d-flex align-items-center mb-2 flex-wrap">
          <label class="me-2 mb-0" style="width: 120px;">Masa Kerja</label>
          <div class="d-flex align-items-center gap-2">
            <div class="input-group" style="width: 150px;">
              <input type="number" name="masa_kerja_tahun" id="edit-masa-kerja-tahun" class="form-control text-end" min="0" required>
              <span class="input-group-text">tahun</span>
            </div>
            <div class="input-group" style="width: 142px;">
              <input type="number" name="masa_kerja_bulan" id="edit-masa-kerja-bulan" class="form-control text-end" min="0" max="11" required>
              <span class="input-group-text">bulan</span>
            </div>
          </div>
        </div>

        <!-- Berkas SK -->
      <div class="d-flex align-items-center mb-2 flex-wrap">
        <label class="me-2 mb-0" style="width: 120px;">Berkas SK</label>
        <input type="file" name="berkas" class="form-control" style="max-width: 300px;" accept=".pdf,.jpg,.jpeg,.png">
      </div>

      </div>
      <div class="modal-footer">
        <button class="btn btn-success">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Hapus SK -->
<div class="modal fade" id="modalHapusSk" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="" id="formHapusSk" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title">Hapus Riwayat SK</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Yakin ingin menghapus SK berikut?</p>
        <div class="fw-bold" id="judulSk"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-danger">Hapus</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>
