<!-- Modal Cetak -->
<div class="modal fade" id="modalPrint" tabindex="-1" aria-labelledby="modalPrintLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formCetak" action="<?= site_url('kegiatan/print') ?>" method="post" target="_blank" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Cetak Daftar Kegiatan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <!-- Tahun -->
        <div class="mb-3">
          <label for="tahun" class="form-label">Tahun</label>
          <select name="tahun" id="tahun" class="form-select">
            <?php foreach ($tahunList as $t): ?>
              <option value="<?= $t ?>"><?= $t ?></option>
            <?php endforeach ?>
          </select>
        </div>

        <!-- Output -->
        <div class="mb-3">
          <label for="output" class="form-label">Output</label>
          <select name="output" id="output" class="form-select">
            <option value="pdf">PDF</option>
            <option value="excel">Excel</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" type="submit"><i class="bi bi-printer"></i> Cetak</button>
      </div>
    </form>
  </div>
</div>

<?= $this->section('script') ?>
<script>
  document.getElementById('formCetak').addEventListener('submit', function () {
    const modal = bootstrap.Modal.getInstance(document.getElementById('modalPrint'));
    modal.hide();
  });
</script>
<?= $this->endSection() ?>
