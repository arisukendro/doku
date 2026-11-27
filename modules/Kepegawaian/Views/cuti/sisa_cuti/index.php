<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
  .sk-head {
    background: linear-gradient(135deg, #0f6a45 0%, #1c9363 58%, #62c995 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(15, 106, 69, 0.2);
  }
  .sk-head h5 { margin: 0; font-weight: 700; }
  .sk-head-sub { color: rgba(255,255,255,.9); }
</style>

<div class="sk-head d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
    <div>
        <h5 class="mb-1 d-inline-flex align-items-center gap-2">
            <i class="bi bi-calendar2-check"></i>
            <span>Cuti Pegawai</span>
        </h5>
        <small class="sk-head-sub">Data sisa cuti pegawai sebagai bagian dari pengelolaan cuti</small>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap">
        <a href="<?= site_url('admin/cuti') ?>" class="btn btn-sm btn-outline-light">
            <i class="bi bi-arrow-left me-1"></i>Daftar Cuti
        </a>
        <a href="<?= site_url('admin/rekap-cuti') ?>" class="btn btn-sm btn-outline-light">
            <i class="bi bi-printer me-1"></i>Rekap Cuti
        </a>
        <button type="button" class="btn btn-sm btn-outline-light" data-bs-toggle="modal" data-bs-target="#modalDownloadSisaCuti">
            <i class="bi bi-download me-1"></i>Download
        </button>
        <button type="button" class="btn btn-sm btn-light text-success fw-semibold" data-bs-toggle="modal" data-bs-target="#modalGenerateSisaCuti">
            <i class="bi bi-gear me-1"></i>Generate Data
        </button>
    </div>
</div>

<?php
  $tahunCek = $kelengkapan['tahun_cek'] ?? [$tahunSekarang, $tahunSekarang - 1, $tahunSekarang - 2];
  $tahunCekLabel = implode(', ', array_map(static fn($t) => (string) $t, $tahunCek));
  $totalPegawai = (int) ($kelengkapan['total_pegawai'] ?? 0);
  $sudahLengkap = (int) ($kelengkapan['sudah_lengkap'] ?? 0);
  $belumLengkap = $kelengkapan['belum_lengkap'] ?? [];
  $jumlahBelum = count($belumLengkap);
?>

<?php if ($totalPegawai > 0): ?>
  <?php if ($jumlahBelum === 0): ?>
    <div class="alert alert-success py-2">
      Semua pegawai sekretariat <strong>PNS/PPPK</strong> (<strong><?= $totalPegawai ?></strong> orang) sudah memiliki data sisa cuti untuk tahun <strong><?= esc($tahunCekLabel) ?></strong>.
    </div>
  <?php else: ?>
    <div class="alert alert-warning">
      <div class="mb-1">
        Data sisa cuti belum lengkap untuk pegawai sekretariat <strong>PNS/PPPK</strong> pada tahun <strong><?= esc($tahunCekLabel) ?></strong>.
        Sudah lengkap: <strong><?= $sudahLengkap ?></strong> dari <strong><?= $totalPegawai ?></strong> pegawai.
      </div>
      <div class="small text-muted mb-1">Pegawai yang belum punya data:</div>
      <div>
        <?php foreach ($belumLengkap as $idx => $p): ?>
          <span class="badge bg-light text-dark border me-1 mb-1">
            <?= ($idx + 1) ?>. <?= esc($p['nama']) ?>
            (kurang: <?= esc(implode(', ', $p['missing_years'] ?? [])) ?>)
          </span>
        <?php endforeach; ?>
      </div>
      <div class="small mt-2">
        Jalankan tombol <strong>Generate Data</strong> untuk membuat data yang belum ada.
      </div>
    </div>
  <?php endif; ?>
<?php endif; ?>

<!-- FILTER -->
<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
    <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<div class="filter-content">
    <form method="get" class="bg-light border rounded p-3 mb-4 shadow-sm">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-8">
                <label class="form-label small text-muted mb-1">Nama Pegawai</label>
                <input type="text"
                       name="keyword"
                       class="form-control"
                       placeholder="Cari nama pegawai..."
                       value="<?= esc($keyword ?? '') ?>">
            </div>
            <div class="col-12 col-md-4 d-flex gap-2">
                <button class="btn btn-secondary w-100" type="submit">
                    <i class="bi bi-search"></i> Terapkan
                </button>
                <a href="<?= site_url('admin/sisa-cuti') ?>" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </div>
    </form>
</div>

<div class="table-responsive bg-light rounded p-3 shadow-sm">
<table class="table table-striped table-hover align-middle mb-0">
    <thead class="bg-light fw-semibold text-secondary text-center">
        <tr>
            <th class="px-3 py-2" rowspan="2" style="width:40px">No</th>
            <th class="px-3 py-2 text-start" rowspan="2">Nama Pegawai</th>
            <th class="px-3 py-2" colspan="3"><?= $tahunSekarang ?></th>
            <th class="px-3 py-2" colspan="3"><?= $tahunSekarang - 1 ?></th>
            <th class="px-3 py-2" colspan="3"><?= $tahunSekarang - 2 ?></th>
        </tr>
        <tr>
            <th class="px-3 py-2">Hak</th>
            <th class="px-3 py-2">Pakai</th>
            <th class="px-3 py-2">Sisa</th>
            <th class="px-3 py-2">Hak</th>
            <th class="px-3 py-2">Pakai</th>
            <th class="px-3 py-2">Sisa</th>
            <th class="px-3 py-2">Hak</th>
            <th class="px-3 py-2">Pakai</th>
            <th class="px-3 py-2">Sisa</th>
        </tr>
    </thead>

    <tbody>
    <?php if (empty($pegawaiCuti)): ?>
        <tr>
            <td colspan="11" class="text-center py-4 text-muted">
                Data sisa cuti belum tersedia
            </td>
        </tr>
    <?php else: ?>
        <?php
        $perPage     = 10;
        $currentPage = $pager->getCurrentPage('pegawaiCuti') ?? 1;
        $no          = 1 + ($perPage * ($currentPage - 1));

        foreach ($pegawaiCuti as $row):
        ?>
        <tr>
            <td class="px-3 text-center"><?= $no++ ?></td>
            <td class="px-3"><?= esc($row['nama']) ?></td>

            <!-- ====== TAHUN N ====== -->
            <td class="px-3 text-center"><?= $row['hak_cuti_N'] ?? 0 ?></td>
            <td class="px-3 text-center"><?= $row['terpakai_N'] ?? 0 ?></td>
            <td class="px-3 text-center fw-bold">
                <div class="d-inline-flex align-items-center justify-content-center gap-1">
                    <span><?= $row['sisa_N'] ?? 0 ?></span>
                    <?php if (!empty($row['id_N'])): ?>
                        <a href="<?= site_url('admin/sisa-cuti/edit/'.$row['id_N']) ?>"
                           class="btn btn-outline-warning btn-sm py-0 px-1"
                           title="Edit sisa cuti <?= $tahunSekarang ?>">
                           <i class="bi bi-pencil"></i>
                        </a>
                    <?php endif ?>
                </div>
            </td>

            <!-- ====== TAHUN N-1 ====== -->
            <td class="px-3 text-center"><?= $row['hak_cuti_N1'] ?? 0 ?></td>
            <td class="px-3 text-center"><?= $row['terpakai_N1'] ?? 0 ?></td>
            <td class="px-3 text-center">
                <div class="d-inline-flex align-items-center justify-content-center gap-1">
                    <span><?= $row['sisa_N1'] ?? 0 ?></span>
                    <?php if (!empty($row['id_N1'])): ?>
                        <a href="<?= site_url('admin/sisa-cuti/edit/'.$row['id_N1']) ?>"
                           class="btn btn-outline-warning btn-sm py-0 px-1"
                           title="Edit sisa cuti <?= $tahunSekarang - 1 ?>">
                           <i class="bi bi-pencil"></i>
                        </a>
                    <?php endif ?>
                </div>
            </td>

            <!-- ====== TAHUN N-2 ====== -->
            <td class="px-3 text-center"><?= $row['hak_cuti_N2'] ?? 0 ?></td>
            <td class="px-3 text-center"><?= $row['terpakai_N2'] ?? 0 ?></td>
            <td class="px-3 text-center">
                <div class="d-inline-flex align-items-center justify-content-center gap-1">
                    <span><?= $row['sisa_N2'] ?? 0 ?></span>
                    <?php if (!empty($row['id_N2'])): ?>
                        <a href="<?= site_url('admin/sisa-cuti/edit/'.$row['id_N2']) ?>"
                           class="btn btn-outline-warning btn-sm py-0 px-1"
                           title="Edit sisa cuti <?= $tahunSekarang - 2 ?>">
                           <i class="bi bi-pencil"></i>
                        </a>
                    <?php endif ?>
                </div>
            </td>
        </tr>
        <?php endforeach ?>
    <?php endif ?>
    </tbody>
</table>
</div>

<!-- PAGINATION -->
<div class="d-flex justify-content-between align-items-center mt-3">
    <div>
        <?= $pager->links('pegawaiCuti', 'bootstrap') ?>
    </div>
    <div class="text-muted small">
        Total Data: <?= (int) $pager->getTotal('pegawaiCuti') ?>
    </div>
</div>

<div class="modal fade" id="modalGenerateSisaCuti" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="<?= site_url('admin/sisa-cuti/generate-awal') ?>" method="post" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Generate Data Awal Sisa Cuti</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          Generate akan membuat data sisa cuti <strong>hanya untuk data yang belum ada</strong>, untuk:
        </div>
        <ul class="mb-3">
          <li>Pegawai sekretariat dengan status kepegawaian <strong>PNS/PPPK</strong>.</li>
          <li>Tahun <strong><?= esc($tahunCekLabel) ?></strong>.</li>
          <li>Data yang sudah ada tidak ditimpa.</li>
        </ul>
        <div class="alert alert-light border mb-0">
          Kondisi saat ini:
          <strong><?= $sudahLengkap ?></strong> dari <strong><?= $totalPegawai ?></strong> pegawai sudah lengkap.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Lanjut Generate</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="modalDownloadSisaCuti" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="<?= site_url('admin/sisa-cuti/download') ?>" method="get" target="_blank" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Download Rekap Sisa Cuti</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">Pilih format unduhan:</div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="output" id="downloadPdf" value="pdf" checked>
          <label class="form-check-label" for="downloadPdf">PDF</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="output" id="downloadExcel" value="excel">
          <label class="form-check-label" for="downloadExcel">Excel</label>
        </div>
        <input type="hidden" name="keyword" value="<?= esc($keyword ?? '') ?>">
        <div class="small text-muted mt-3">
          Data yang diunduh mengikuti filter pencarian nama saat ini.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Download</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
