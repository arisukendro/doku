<?= $this->extend('Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>
<?php $canManagePayroll = in_array(session('level'), ['admin', 'super'], true); ?>

<div class="card border-0 shadow-sm mb-3" style="background: linear-gradient(120deg, #fff9f2 0%, #fff2e8 100%);">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="text-uppercase small fw-semibold text-warning mb-1">Monitoring Uang Makan</div>
                <h4 class="mb-1">
                    <i class="bi bi-cup-hot"></i> Rekap Uang Makan
                </h4>
                <div class="text-muted">
                    Periode: <strong><?= esc($periodeLabel) ?></strong>
                </div>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="<?= site_url('admin/periode-penggajian') ?>"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-list-ul"></i> Daftar Periode
                </a>
                <a href="<?= site_url('admin/periode-penggajian/monitoring/'.$periodeId) ?>"
                   class="btn btn-outline-warning">
                    <i class="bi bi-arrow-left-circle"></i> Monitoring Periode
                </a>
                <button type="button"
                        class="btn btn-outline-danger"
                        data-bs-toggle="modal"
                        data-bs-target="#modalCetak">
                    <i class="bi bi-printer"></i> Cetak
                </button>
            </div>
        </div>
    </div>
</div>

<?php if (!$canManagePayroll): ?>
<div class="alert alert-info">
    Mode baca saja. Perubahan data penggajian hanya dapat dilakukan oleh admin/super.
</div>
<?php endif; ?>

<div class="alert alert-warning" role="alert">
    <i class="bi bi-exclamation-triangle me-1"></i>
    Modul uang makan masih dalam perbaikan. Hasil perhitungan/output saat ini kemungkinan belum valid.
</div>

<div class="card border-0 shadow-sm mb-3">
<div class="card-body">
<form method="get" class="row g-2">
    <div class="col-md-4">
        <input type="text"
               name="nama"
               class="form-control"
               placeholder="Cari nama pegawai..."
               value="<?= esc($filterNama ?? '') ?>">
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>

    <div class="col-md-2">
        <a href="<?= site_url('admin/periode-penggajian/monitoring/'.$periodeId.'/uang-makan') ?>"
           class="btn btn-outline-secondary w-100">
           Reset
        </a>
    </div>
</form>
</div>
</div>

<div class="card border-0 shadow-sm">
<div class="card-body p-0">
<div class="table-responsive">
<table class="table table-bordered table-striped table-hover table-sm mb-0">
<thead>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Hari Kerja</th>
    <th>Hari Dibayar</th>
    <th>Tarif/Hari</th>
    <th>Jumlah</th>
    <th>Pajak</th>
    <th>Total Terima</th>
    <th>Status</th>
</tr>
</thead>
<tbody>
<?php $no = 1 + ($pager->getCurrentPage('uang_makan') - 1) * $pager->getPerPage('uang_makan'); ?>
<?php foreach ($rekap as $r): ?>
<?php
    $totalBruto = (float) ($r['total_uang_makan'] ?? 0);
    $pajakPersen = (float) ($r['pajak_persen'] ?? 0);
    $pajakNominal = $totalBruto * ($pajakPersen / 100);
    $totalTerima = $totalBruto - $pajakNominal;
    if ($totalTerima < 0) {
        $totalTerima = 0;
    }
?>
<tr>
    <td><?= $no++ ?></td>
    <td>
        <div><?= esc($r['nama']) ?></div>
        <small class="text-muted"><?= esc(($r['jabatan'] ?? '-') . ' - ' . ($r['unit'] ?? '-')) ?></small>
    </td>
    <td class="text-center"><?= (int) ($r['hari_kerja'] ?? 0) ?></td>
    <td class="text-center"><?= $r['hari_dibayar'] ?></td>
    <td class="text-end"><?= number_format($r['tarif_per_hari'], 0, ',', '.') ?></td>
    <td class="text-end"><?= number_format($totalBruto, 0, ',', '.') ?></td>
    <td class="text-end">
        <?= number_format($pajakNominal, 0, ',', '.') ?>
        <small class="text-muted d-block">(<?= number_format($pajakPersen, 2, ',', '.') ?>%)</small>
    </td>
    <td class="text-end fw-bold"><?= number_format($totalTerima, 0, ',', '.') ?></td>
    <td>
        <?php if ($r['status_snapshot'] === 'draft'): ?>
            <span class="badge bg-secondary">Draft</span>
        <?php elseif ($r['status_snapshot'] === 'dikoreksi'): ?>
            <span class="badge bg-warning text-dark">Dikoreksi</span>
        <?php else: ?>
            <span class="badge bg-success">Final</span>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach ?>
</tbody>
</table>
</div>
</div>
</div>

<div class="mt-3">
<?= $pager->links('uang_makan', 'bootstrap') ?>
</div>


<!-- MODAL CETAK  -->
<div class="modal fade" id="modalCetak">
  <div class="modal-dialog">
    <form method="post"
          action="<?= site_url('admin/periode-penggajian/monitoring/'.$periodeId.'/uang-makan/cetak') ?>">
      <?= csrf_field() ?>

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Cetak Rekap Uang Makan</h5>
        </div>
        <div class="modal-body">

          <div class="mb-2">
            <label>Tanggal Cetak</label>
            <input type="date"
                   name="tanggal_cetak"
                   value="<?= date('Y-m-d') ?>"
                   class="form-control">
          </div>

	          <div class="mb-2">
	            <label>Penandatangan</label>
	            <select name="penandatangan" class="form-select select2">
                <option value=""> - </option>
                <?php foreach($pegawaiList as $p): ?>
                <option value="<?= $p['id'] ?>">
                    <?= $p['nama'] ?>
                </option>
                <?php endforeach ?>
	            </select>
	          </div>

          <div class="mb-2">
            <label class="form-label mb-1">Filter Status Kepegawaian</label>
            <div class="border rounded p-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="jenis_kepegawaian[]" value="PNS" id="makanJenisPns" checked>
                    <label class="form-check-label" for="makanJenisPns">PNS</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="jenis_kepegawaian[]" value="PPPK" id="makanJenisPppk" checked>
                    <label class="form-check-label" for="makanJenisPppk">PPPK</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="jenis_kepegawaian[]" value="Tenaga Pendukung" id="makanJenisTendik" checked>
                    <label class="form-check-label" for="makanJenisTendik">Tenaga Pendukung</label>
                </div>
            </div>
          </div>

	          <div class="mb-2">
	            <label>Output</label>
            <select name="output" class="form-select">
                <option value="pdf">PDF</option>
                <option value="excel">Excel</option>
            </select>
          </div>

        </div>
        <div class="modal-footer">
          <button class="btn btn-primary">Cetak</button>
          <button type="button"
                  class="btn btn-secondary"
                  data-bs-dismiss="modal">
              Batal
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var tooltipTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="tooltip"]')
    );
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

<?= $this->endSection() ?>
