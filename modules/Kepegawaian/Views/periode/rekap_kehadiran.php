<?= $this->extend('Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>
<?php $canManagePayroll = in_array(session('level'), ['admin', 'super'], true); ?>

<div class="card border-0 shadow-sm mb-3" style="background: linear-gradient(120deg, #f8fbff 0%, #eef6ff 100%);">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="text-uppercase small fw-semibold text-primary mb-1">Monitoring Kehadiran</div>
                <h4 class="mb-1">
                    <i class="bi bi-person-check"></i> Rekap Kehadiran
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
                   class="btn btn-outline-primary">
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


<!-- =====================
     FILTER
===================== -->
<div class="card border-0 shadow-sm mb-3">
<div class="card-body">
<form method="get" class="row g-2">

    <div class="col-md-4">
        <input type="text"
               name="keyword"
               class="form-control"
               placeholder="Cari nama pegawai…"
               value="<?= esc($request->getGet('keyword')) ?>">
    </div>

    <div class="col-md-3">
        <button class="btn btn-outline-primary ">
            Filter
        </button>

        <a href="<?= current_url() ?>"
           class="btn btn-outline-secondary">
            Reset
        </a>
    </div>

</form>
</div>
</div>

<div class="card border-0 shadow-sm">
<div class="card-body p-3">
<div class="table-responsive bg-light rounded p-3 shadow-sm">
<table class="table table-striped table-hover align-middle mb-0">
<thead class="table-light fw-semibold text-secondary">
<tr>
    <th class="px-3 py-2" width="50">No</th>
    <th class="px-3 py-2">Nama</th>
    <th>Hari kerja</th>
    <th>Hadir</th>
    <th>Cuti</th>
    <th>Alpa</th>
    <th>SPD Dalam</th>
    <th>SPD Luar</th>
    <th>Tdk Lengkap</th>
    <th>TL</th>
    <th>PSW</th>
    <th>Status</th>
</tr>
</thead>
<tbody>

<?php
$perPage = 15; // HARUS sama dengan paginate() di controller
$page = (int) ($pager->getCurrentPage('rekap_kehadiran') ?? 1);
$no = 1 + ($perPage * ($page - 1));
?>

<?php foreach ($rekap as $r): ?>

<tr>
    <td class="px-3"><?= $no++ ?></td>

    <td class="px-3">
        <?php
        $metaNama = array_filter([
            trim((string) ($r['jabatan'] ?? '')),
            trim((string) ($r['singkatan_unit'] ?? '')),
        ]);
        ?>
        <div class="fw-semibold"><?= esc($r['nama']) ?></div>
        <small class="text-muted"><?= esc($metaNama ? implode(' - ', $metaNama) : '-') ?></small>
    </td>

    <td><?= (int) ($r['hari_kerja'] ?? 0) ?></td>
    <td><?= (int) $r['hadir_kantor'] ?></td>

    <!-- CUTI -->
    <?php
    $cutiDates = !empty($r['detail_cuti'] ?? null)
        ? implode('<br>', json_decode($r['detail_cuti'], true))
        : '-';
    ?>
    <td>
        <span
            data-bs-toggle="tooltip"
            data-bs-html="true"
            title="<?= esc($cutiDates) ?>"
            style="cursor:pointer; text-decoration: underline dotted;">
            <?= (int) $r['cuti'] ?>
        </span>
    </td>

    <!-- ALPA -->
    <?php
    $alpaDates = !empty($r['detail_alpa'] ?? null)
        ? implode('<br>', json_decode($r['detail_alpa'], true))
        : '-';
    ?>
    <td>
        <span
            data-bs-toggle="tooltip"
            data-bs-html="true"
            title="<?= esc($alpaDates) ?>"
            style="cursor:pointer; text-decoration: underline dotted;">
            <?= (int) $r['alpa'] ?>
        </span>
    </td>

    <!-- SPD DALAM -->
    <?php
    $spdDalamDates = !empty($r['detail_spd_dalam'] ?? null)
        ? implode('<br>', json_decode($r['detail_spd_dalam'], true))
        : '-';
    ?>
    <td>
        <span
            data-bs-toggle="tooltip"
            data-bs-html="true"
            title="<?= esc($spdDalamDates) ?>"
            style="cursor:pointer; text-decoration: underline dotted;">
            <?= (int) $r['spd_dalam'] ?>
        </span>
    </td>

    <!-- SPD LUAR -->
    <?php
    $spdLuarDates = !empty($r['detail_spd_luar'] ?? null)
        ? implode('<br>', json_decode($r['detail_spd_luar'], true))
        : '-';
    ?>
    <td>
        <span
            data-bs-toggle="tooltip"
            data-bs-html="true"
            title="<?= esc($spdLuarDates) ?>"
            style="cursor:pointer; text-decoration: underline dotted;">
            <?= (int) $r['spd_luar'] ?>
        </span>
    </td>

    <!-- ABSEN TIDAK LENGKAP -->
    <?php
    $absenTidakLengkapDates = !empty($r['detail_absen_tidak_lengkap'] ?? null)
        ? implode('<br>', json_decode($r['detail_absen_tidak_lengkap'], true))
        : '-';
    ?>
    <td>
        <span
            data-bs-toggle="tooltip"
            data-bs-html="true"
            title="<?= esc($absenTidakLengkapDates) ?>"
            style="cursor:pointer; text-decoration: underline dotted;">
            <?= (int) $r['hari_absen_tidak_lengkap'] ?>
        </span>
    </td>

    <!-- TERLAMBAT (TL) -->
    <?php
    $tlDates = !empty($r['detail_tl'] ?? null)
        ? implode('<br>', json_decode($r['detail_tl'], true))
        : '-';
    ?>
    <td>
        <span
            data-bs-toggle="tooltip"
            data-bs-html="true"
            title="<?= esc($tlDates) ?>"
            style="cursor:pointer; text-decoration: underline dotted;">
            <?= (int) $r['hari_tl'] ?>
        </span>
    </td>

    <!-- PSW -->
    <?php
    $pswDates = !empty($r['detail_psw'] ?? null)
        ? implode('<br>', json_decode($r['detail_psw'], true))
        : '-';
    ?>
    <td>
        <span
            data-bs-toggle="tooltip"
            data-bs-html="true"
            title="<?= esc($pswDates) ?>"
            style="cursor:pointer; text-decoration: underline dotted;">
            <?= (int) $r['hari_psw'] ?>
        </span>
    </td>

    <!-- STATUS -->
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

<?php endforeach; ?>
</tbody>

</table>
</div>
</div>
</div>

<?php if (isset($pager)): ?>
    <div class="d-flex justify-content-center mt-3">
        <?= $pager->links('rekap_kehadiran', 'bootstrap') ?>
    </div>
<?php endif; ?>


<!-- MODAL CETAK  -->
<div class="modal fade" id="modalCetak">
  <div class="modal-dialog">
    <form method="post"
          action="<?= site_url('admin/periode-penggajian/monitoring/'.$periodeId.'/kehadiran/cetak') ?>">
      <?= csrf_field() ?>

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Cetak Rekap Kehadiran</h5>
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
                    <input class="form-check-input" type="checkbox" name="jenis_kepegawaian[]" value="PNS" id="jenisPns" checked>
                    <label class="form-check-label" for="jenisPns">PNS</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="jenis_kepegawaian[]" value="PPPK" id="jenisPppk" checked>
                    <label class="form-check-label" for="jenisPppk">PPPK</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="jenis_kepegawaian[]" value="Tenaga Pendukung" id="jenisTendik" checked>
                    <label class="form-check-label" for="jenisTendik">Tenaga Pendukung</label>
                </div>
            </div>
          </div>
	        <div class="mb-2 form-check">
	            <input class="form-check-input"
	                    type="checkbox"
                    name="with_detail"
                    value="1"
                    id="withDetail"
                    checked>
            <label class="form-check-label" for="withDetail">
                Sertakan Detail Absensi per Pegawai
            </label>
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
