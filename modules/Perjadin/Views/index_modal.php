
<!-- modal delete ST -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="deleteForm" method="post" action="">
      <?= csrf_field() ?>
      <div class="modal-content">
        <div class="modal-header  bg-danger text-white">
          <h5 class="modal-title" id="deleteModalLabel">Hapus Surat Tugas</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          Apakah Anda yakin ingin menghapus surat tugas <strong id="stNomor"></strong>?
          <p class="text-danger mt-2" id="deleteWarning"></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Hapus</button>
        </div>
      </div>
    </form>
  </div>
</div>