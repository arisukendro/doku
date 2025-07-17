<div class="modal fade" id="modalEdit" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" class="modal-content" id="formEdit">
      <div class="modal-header">
        <h5 class="modal-title">Edit Kegiatan</h5>
        <button class="btn-close" data-bs-dismiss="modal" type="button"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="edit-id">
        <div class="mb-3">
          <label>Judul</label>
          <input type="text" name="judul" id="edit-judul" class="form-control" required minlength="10">
        </div>
        <div class="mb-3">
          <label>Tanggal</label>
          <input type="date" name="tanggal" id="edit-tanggal" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Tags</label>
          <input type="text" name="tags" id="edit-tags" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Batal</button>
        <button class="btn btn-primary" type="submit">Update</button>
      </div>
    </form>
  </div>
</div>
