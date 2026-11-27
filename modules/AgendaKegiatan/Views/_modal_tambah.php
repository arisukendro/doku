<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="<?= site_url('agenda-kegiatan/store') ?>">
      <?= csrf_field() ?>

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Tambah Agenda Kegiatan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label>Judul</label>
          <input type="text" name="judul" class="form-control" required minlength="10">
        </div>
        <div class="mb-3">
          <label>Tanggal</label>
          <input type="text" name="tanggal" class="form-control datepicker" required>
        </div>
        <div class="mb-3">
          <label>Keyword </label>
          <input type="text" name="tags" class="form-control" placeholder="Contoh: Pembinaan pegawai, rapat pleno" required>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-primary" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>
