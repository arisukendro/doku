<?php
  $uri = service('uri');
  $isPermohonanPage = $uri->getSegment(1) === 'permohonan-informasi';
?>
<style>
  .permohonan-head {
    background: linear-gradient(135deg, #164e63 0%, #087e8b 58%, #20a4a8 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(8, 126, 139, .2);
  }
  .permohonan-head-title-link { color: #fff !important; }
</style>
<div class="permohonan-head mb-3 d-flex justify-content-between align-items-start flex-wrap gap-2">
  <div>
    <h5 class="mb-1 d-flex align-items-center gap-2">
      <i class="bi bi-envelope-paper"></i>
      <a href="<?= site_url('permohonan-informasi') ?>" class="text-decoration-none permohonan-head-title-link">Permohonan Informasi</a>
    </h5>
    <small class="text-white-50">Pengelolaan permohonan informasi publik dan laporan broken link</small>
  </div>
  <div class="d-flex gap-2 flex-wrap">
    <button type="button" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalRegisterPermohonan">
      <i class="bi bi-printer"></i> Register Permohonan
    </button>
    <a href="<?= site_url('permohonan-informasi/pengaturan-logo') ?>" class="btn btn-outline-light">
      <i class="bi bi-gear-fill"></i> Pengaturan Logo
    </a>
    <a href="<?= site_url('informasi-publik') ?>" class="btn btn-light" target="_blank" rel="noopener noreferrer">
      <i class="bi bi-globe2"></i> Portal Publik
    </a>
  </div>
</div>

<div class="modal fade" id="modalRegisterPermohonan" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="<?= site_url('permohonan-informasi/cetak-register') ?>" method="post" target="_blank" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Cetak Register Permohonan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="registerTanggalAwal" class="form-label">Tanggal Awal</label>
          <input type="date" id="registerTanggalAwal" name="tanggal_awal" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="registerTanggalAkhir" class="form-label">Tanggal Akhir</label>
          <input type="date" id="registerTanggalAkhir" name="tanggal_akhir" class="form-control" required>
        </div>
        <div>
          <label for="registerFormat" class="form-label">Output</label>
          <select id="registerFormat" name="format" class="form-select" required>
            <option value="pdf">PDF</option>
            <option value="xlsx">Excel (XLSX)</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak</button>
      </div>
    </form>
  </div>
</div>
