<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>
<?php
$canManagePerjadin = (bool) ($canManagePerjadin ?? in_array(session('level'), ['admin', 'operator', 'super'], true));
$canManageKuitansi = (bool) ($canManageKuitansi ?? in_array(session('level'), ['admin', 'operator'], true));
$canEditLaporan = (bool) ($canEditLaporan ?? false);
$canUploadDokumentasi = (bool) ($canUploadDokumentasi ?? false);
$canCetakFormulir = (bool) ($canCetakFormulir ?? false);
$lamaHari = 0;
if (!empty($surat['tanggal_berangkat']) && !empty($surat['tanggal_pulang'])) {
  try {
    $tglBerangkat = new DateTime((string) $surat['tanggal_berangkat']);
    $tglPulang = new DateTime((string) $surat['tanggal_pulang']);
    $interval = $tglBerangkat->diff($tglPulang);
    $lamaHari = ((int) $interval->format('%r%a')) + 1;
    if ($lamaHari < 1) {
      $lamaHari = 0;
    }
  } catch (Throwable $e) {
    $lamaHari = 0;
  }
}
?>
<style>
  .perjadin-head {
    background: linear-gradient(135deg, #b4232c 0%, #d63b44 58%, #ef6b73 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(182, 35, 44, 0.22);
  }
  .perjadin-head h5 {
    margin: 0;
    font-weight: 700;
  }
  .perjadin-head-sub {
    color: rgba(255,255,255,.88);
  }
  .laporan-editor {
    min-height: 260px;
    border: 1px solid #ced4da;
    border-radius: .5rem;
    padding: .85rem;
    background: #fff;
    line-height: 1.5;
  }
  .laporan-editor:focus {
    outline: none;
    border-color: #86b7fe;
    box-shadow: 0 0 0 .2rem rgba(13,110,253,.15);
  }
  .laporan-viewer {
    min-height: 260px;
    border: 1px solid #dee2e6;
    border-radius: .5rem;
    padding: .85rem;
    background: #f8f9fa;
  }
  .perjadin-subject {
    background: #fff;
    border: 1px solid #f2d6d8;
    border-left: 5px solid #d63b44;
    border-radius: .85rem;
    box-shadow: 0 8px 20px rgba(93, 15, 21, 0.08);
    padding: 1rem 1.1rem;
  }
  .perjadin-subject-label {
    font-size: .78rem;
    letter-spacing: .04em;
    text-transform: uppercase;
    color: #6b7280;
    font-weight: 700;
    margin-bottom: .35rem;
  }
  .perjadin-subject-title {
    margin: 0;
    color: #1f2937;
    font-size: 1.05rem;
    font-weight: 400;
    line-height: 1.45;
  }
  .perjadin-info-title {
    color: #1f2937;
    font-weight: 700;
    margin-bottom: .75rem;
  }
  .perjadin-info-card {
    background: #fff;
    border: 1px solid #eceff4;
    border-radius: .8rem;
    padding: .85rem .9rem;
    height: 100%;
    box-shadow: 0 2px 8px rgba(31, 41, 55, 0.05);
  }
  .perjadin-info-card small {
    color: #6b7f99;
  }
  [data-bs-theme="dark"] .perjadin-subject {
    background: var(--bs-tertiary-bg, #1e293b);
    border-color: var(--bs-border-color, #334155);
    border-left-color: #ef4444;
    box-shadow: none;
  }
  [data-bs-theme="dark"] .perjadin-subject-label {
    color: #94a3b8;
  }
  [data-bs-theme="dark"] .perjadin-subject-title,
  [data-bs-theme="dark"] .perjadin-info-title {
    color: #f1f5f9;
  }
  [data-bs-theme="dark"] .perjadin-info-card {
    background: var(--bs-tertiary-bg, #1e293b);
    border-color: var(--bs-border-color, #334155);
    box-shadow: none;
  }
  [data-bs-theme="dark"] .perjadin-info-card small {
    color: #94a3b8;
  }
  [data-bs-theme="dark"] .laporan-editor,
  [data-bs-theme="dark"] .laporan-viewer {
    background: var(--bs-body-bg, #0f172a);
    border-color: var(--bs-border-color, #334155);
    color: var(--bs-body-color, #e2e8f0);
  }
</style>

<div class="perjadin-head mb-3">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <h5 class="me-auto mb-1">📝 Perjalanan Dinas</h5>
      <small class="perjadin-head-sub">Detil surat tugas, formulir, kuitansi, laporan, dan dokumentasi</small>
    </div>
    <div class="d-flex gap-2 flex-wrap">
    <?php if ($canManagePerjadin): ?>
      <a href="<?= site_url('perjadin/create') ?>" class="btn btn-light">
        <i class="bi bi-plus-circle"></i> Baru
      </a>
      <a href="<?= site_url('pengaturan-surattugas') ?>" class="btn btn-outline-light">
        <i class="bi bi-gear"></i> Pengaturan
      </a>
      <a href="<?= site_url('menimbang') ?>" class="btn btn-outline-light">
        <i class="bi bi-card-list"></i> Klausul Menimbang
      </a>
      <a href="<?= site_url('perjadin/monitoring-filter') ?>" class="btn btn-outline-light">
        <i class="bi bi-calendar3"></i> Monitoring
      </a>
    <?php endif; ?>
    </div>
  </div>
</div>

<div class="content-inner">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Detil Perjalanan Dinas</h5>

    <button type="button"
            class="btn btn-outline-dark btn-cetak-ttd"
            data-url="<?= site_url('perjadin/cetak-pdf/' . $surat['id']) ?>"
            data-title="Cetak Surat Tugas">
      <i class="bi bi-printer"></i> Surat Tugas
    </button>
  </div>

  <div class="perjadin-subject mb-3">
    <div class="perjadin-subject-label">Keperluan Perjalanan Dinas</div>
    <h2 class="perjadin-subject-title"><?= nl2br(esc($surat['keperluan'])) ?></h2>
  </div>

  <div class="mb-4">
    <div class="perjadin-info-title">Informasi Surat Tugas</div>
    <div class="row g-3 text-muted">
      <div class="col-12">
        <div class="perjadin-info-card">
          <small>Dasar</small><br>
          <span><?= nl2br(esc($surat['dasar'])) ?></span>
        </div>
      </div>

      <div class="col-md-4">
        <div class="perjadin-info-card d-flex gap-2 align-items-start">
          <i class="bi bi-hash fs-5 text-danger"></i>
          <div>
            <small>Nomor Surat Tugas</small><br>
            <span><?= esc($surat['nomor']) ?></span>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="perjadin-info-card d-flex gap-2 align-items-start">
          <i class="bi bi-calendar-event fs-5 text-danger"></i>
          <div>
            <small>Tanggal Berangkat & Kembali</small><br>
            <span><?= format_tanggal($surat['tanggal_berangkat']) ?> s.d. <?= format_tanggal($surat['tanggal_pulang']) ?></span>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="perjadin-info-card d-flex gap-2 align-items-start">
          <i class="bi bi-hourglass-split fs-5 text-danger"></i>
          <div>
            <small>Lama Hari</small><br>
            <span><?= $lamaHari > 0 ? $lamaHari . ' hari' : '-' ?></span>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="perjadin-info-card d-flex gap-2 align-items-start">
          <i class="bi bi-pen fs-5 text-danger"></i>
          <div>
            <small>Tempat, Tgl Ditandatangani</small><br>
            <span><?= esc($surat['tempat_ttd']) . ', ' . formatTanggalIndonesia($surat['tanggal_ditandatangani']) ?></span>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="perjadin-info-card d-flex gap-2 align-items-start">
          <i class="bi bi-person-badge fs-5 text-danger"></i>
          <div>
            <small>Penandatangan</small><br>
            <span>
              <?= esc($surat['nama_penandatangan']) ?>
              <?php
              $jenis = strtolower($surat['jenis_penandatangan'] ?? '');
              $badgeMap = [
                'ketua' => ['label' => 'Ketua', 'class' => 'primary'],
                'plt_ketua' => ['label' => 'Plt Ketua', 'class' => 'info'],
                'plh_ketua' => ['label' => 'Plh Ketua', 'class' => 'secondary'],
                'sekretaris' => ['label' => 'Sekretaris', 'class' => 'success'],
                'plt_sekretaris' => ['label' => 'Plt Sekretaris', 'class' => 'warning'],
                'plh_sekretaris' => ['label' => 'Plh Sekretaris', 'class' => 'dark'],
              ];
              if (isset($badgeMap[$jenis])) {
                $b = $badgeMap[$jenis];
                echo '<span class="badge bg-' . $b['class'] . ' ms-2">' . $b['label'] . '</span>';
              }
              ?>
            </span>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="perjadin-info-card d-flex gap-2 align-items-start">
          <i class="bi bi-geo-alt fs-5 text-danger"></i>
          <div>
            <small>Tempat Tujuan</small><br>
            <ul class="mb-0 list-unstyled">
              <?php foreach ($surat['lokasi'] as $lok): ?>
                <li>
                  <i class="bi bi-geo-alt-fill me-1 text-primary"></i>
                  <?= esc($lok['nama_lokasi']) ?>
                  <?php if (!empty($lok['kota_lokasi'])): ?>
                    <small class="text-muted">(<?= esc($lok['kota_lokasi']) ?>)</small>
                  <?php endif ?>
                </li>
              <?php endforeach ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="card border-0 shadow-sm">

  <div class="card-header bg-body-tertiary">
    <ul class="nav nav-tabs card-header-tabs" role="tablist">
      <li class="nav-item">
        <button class="nav-link active"
                data-bs-toggle="tab"
                data-bs-target="#tabFormulir"
                type="button">
          Formulir SPD / LK
        </button>
      </li>
      <li class="nav-item">
        <button class="nav-link"
                data-bs-toggle="tab"
                data-bs-target="#tabKuitansi"
                type="button">
          Kuitansi
        </button>
      </li>
      <li class="nav-item">
        <button class="nav-link"
                data-bs-toggle="tab"
                data-bs-target="#tabLaporan"
                type="button">
          Laporan
        </button>
      </li>
      <li class="nav-item">
        <button class="nav-link"
                data-bs-toggle="tab"
                data-bs-target="#tabDokumentasi"
                type="button">
          Dokumentasi
        </button>
      </li>
      <li class="nav-item">
        <button class="nav-link"
                data-bs-toggle="tab"
                data-bs-target="#tabBerkas"
                type="button">
          Berkas SPJ
          <?php if (!empty($spjSummary)): ?>
            <span class="badge <?= ((int) $spjSummary['filled'] >= (int) $spjSummary['total']) ? 'bg-success' : 'bg-secondary' ?> ms-1">
              <?= (int) $spjSummary['filled'] ?>/<?= (int) $spjSummary['total'] ?>
            </span>
          <?php endif; ?>
        </button>
      </li>

    </ul>
  </div>

  <div class="card-body p-0">
    <div class="tab-content">

      <!-- ===================== -->
      <!-- TAB 1 : FORMULIR -->
      <!-- ===================== -->
      <div class="tab-pane fade show active" id="tabFormulir">

        <ul class="list-group list-group-flush">
          <?php foreach ($surat['pegawai'] as $p): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2">

              <div>
                <i class="bi bi-person-fill text-body-secondary me-1"></i>
                <?= esc($p['nama']) ?>
              </div>

              <?php if (!empty($spdList[$p['id']])): ?>
                <?php $spd = $spdList[$p['id']]; ?>
                <?php $pengeluaran = $pengeluaranList[$spd['id']] ?? null; ?>

                <div class="d-flex gap-1 flex-wrap">

                  <?php $jenisForm = strtoupper($spd['jenis_formulir'] ?? 'SPD'); ?>

                  <?php if ($canCetakFormulir): ?>
                    <?php if ($jenisForm === 'SPD'): ?>
                      <button type="button"
                              class="btn btn-sm btn-outline-secondary btn-cetak-ttd"
                              data-url="<?= site_url("spd/cetak/{$surat['id']}/{$p['id']}") ?>"
                              data-title="Cetak SPD - <?= esc($p['nama']) ?>">
                        <i class="bi bi-printer"></i> <?= esc($jenisForm) ?>
                      </button>
                    <?php else: ?>
                      <a class="btn btn-sm btn-outline-secondary"
                         href="<?= site_url("spd/cetak/{$surat['id']}/{$p['id']}") ?>"
                         target="_blank">
                        <i class="bi bi-printer"></i> <?= esc($jenisForm) ?>
                      </a>
                    <?php endif; ?>
                  <?php endif; ?>

                  <?php if ($canManagePerjadin): ?>
                    <button class="btn btn-sm btn-outline-warning btn-edit-spd"
                            data-mode="edit"
                            data-pegawai="<?= $p['id'] ?>"
                            data-nama="<?= esc($p['nama']) ?>"
                            data-json='<?= json_encode($spd) ?>'>
                      <i class="bi bi-pencil"></i>
                    </button>

                    <button class="btn btn-sm btn-outline-danger btn-delete-spd"
                            data-id="<?= $spd['id'] ?>"
                            data-nama="<?= esc($p['nama']) ?>">
                      <i class="bi bi-trash"></i>
                    </button>
                  <?php endif; ?>

                </div>

              <?php else: ?>
                <?php if ($canManagePerjadin): ?>
                  <button class="btn btn-sm btn-outline-primary btn-spd"
                          data-mode="tambah"
                          data-pegawai="<?= $p['id'] ?>"
                          data-nama="<?= esc($p['nama']) ?>">
                    <i class="bi bi-file-earmark-text"></i> Buat Form
                  </button>
                <?php else: ?>
                  <span class="text-muted small">Belum ada formulir</span>
                <?php endif; ?>
              <?php endif; ?>

            </li>
          <?php endforeach ?>
        </ul>

      </div>

      <!-- ===================== -->
      <!-- TAB 2 : KUITANSI -->
      <!-- ===================== -->
      <div class="tab-pane fade" id="tabKuitansi">

        <ul class="list-group list-group-flush">
          <?php foreach ($surat['pegawai'] as $p): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">

              <div>
                <i class="bi bi-person-fill text-body-secondary me-1"></i>
                <?= esc($p['nama']) ?>
              </div>

              <?php if (!empty($spdList[$p['id']])): ?>
                <?php $spd = $spdList[$p['id']]; ?>
                <?php $pengeluaran = $pengeluaranList[$spd['id']] ?? null; ?>

                <div class="d-flex gap-1 flex-wrap">

                  <!-- Kelola -->
                  <?php if ($canManageKuitansi): ?>
                    <button class="btn btn-sm btn-outline-success btn-pengeluaran-spd"
                            data-spd-id="<?= $spd['id'] ?>"
                            data-spd-no="<?= esc($spd['nomor_spd']) ?>"
                            data-keperluan="<?= esc($surat['keperluan']) ?>"
                            data-nama="<?= esc($p['nama']) ?>">
                      <i class="bi bi-cash-stack"></i> Kelola
                    </button>
                  <?php endif; ?>

                  <!-- Cetak UM -->
                  <?php if (!empty($pengeluaran['uang_muka'])): ?>
                    <button type="button"
                            class="btn btn-sm btn-outline-primary btn-cetak-kuitansi"
                            data-spd-id="<?= $spd['id'] ?>"
                            data-type="um">
                      <i class="bi bi-printer"></i> UM
                    </button>
                  <?php endif; ?>

                  <!-- Cetak Rampung -->
                  <?php if ($canManageKuitansi && !empty($pengeluaran)): ?>
                    <button type="button"
                            class="btn btn-sm btn-outline-dark btn-cetak-kuitansi"
                            data-spd-id="<?= $spd['id'] ?>"
                            data-type="rampung">
                      <i class="bi bi-printer"></i> Rampung
                    </button>
                  <?php endif; ?>


                </div>


              <?php else: ?>
                <span class="text-muted small">Belum ada SPD</span>
              <?php endif; ?>

            </li>
          <?php endforeach ?>
        </ul>

      </div>
        <!-- ===================== -->
        <!-- TAB 3 : LAPORAN -->
        <!-- ===================== -->
        <div class="tab-pane fade" id="tabLaporan">              

            <?php $laporan = $laporan ?? null; ?>

            <div class="p-3">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">Hasil Laporan Perjalanan Dinas</h6>

                      <button type="button"
                            id="btnCetakLaporan"
                            class="btn btn-sm btn-outline-dark"
                            data-bs-toggle="modal"
                            data-bs-target="#modalCetakLaporan"
                            <?= empty($laporan) ? 'disabled' : '' ?>>
                        <i class="bi bi-printer"></i> Cetak Laporan
                    </button>


                </div>

                <?php if ($canEditLaporan): ?>
                    <form method="post" action="<?= site_url('perjadin/simpan-laporan') ?>" id="formLaporan">
                        <?= csrf_field() ?>
                        <input type="hidden" name="surat_tugas_id" value="<?= $surat['id'] ?>">
                        <textarea
                            id="isi_laporan"
                            name="isi_laporan"
                            class="form-control laporan-editor"
                            rows="8"
                            placeholder="Tulis laporan perjalanan dinas di sini..."><?= htmlspecialchars_decode($laporan['isi_laporan'] ?? '') ?></textarea>

                        <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="d-flex gap-2">
                              <button type="submit" class="btn btn-primary">
                                  <i class="bi bi-save"></i> Simpan Laporan
                              </button>
                              <?php if (!empty($laporan)): ?>
                                <button type="submit"
                                        name="action"
                                        value="delete"
                                        class="btn btn-outline-danger"
                                        onclick="return confirm('Hapus laporan perjalanan dinas ini?')">
                                  <i class="bi bi-trash"></i> Hapus Laporan
                                </button>
                              <?php endif; ?>
                            </div>
                            <span id="laporanAutosaveStatus" class="small text-muted">Mode edit aktif</span>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="laporan-viewer">
                      <?= !empty($laporan['isi_laporan']) ? $laporan['isi_laporan'] : '<span class="text-muted">Belum ada laporan.</span>' ?>
                    </div>
                    <div class="mt-3 text-muted small">
                        Mode baca saja. Member tidak dapat mengubah laporan.
                    </div>
                <?php endif; ?>

            </div>
        </div>

        <!-- ===================== -->
        <!-- TAB 4 : DOKUMENTASI -->
        <!-- ===================== -->
        <div class="tab-pane fade" id="tabDokumentasi">

          <?php if ($canUploadDokumentasi): ?>
              <form action="<?= site_url('perjadin/upload-dokumentasi/'.$surat['id']) ?>"
                    class="dropzone border rounded p-3 mb-3"
                    id="dropzoneDokumentasi">
                  <?= csrf_field() ?>
              </form>
          <?php endif; ?>

          <div class="row">
              <?php if (empty($dokumentasi)): ?>
                  <div class="col-12">
                      <div class="alert alert-secondary mb-0">
                          Belum ada dokumentasi perjalanan dinas.
                      </div>
                  </div>
              <?php endif; ?>

              <?php foreach ($dokumentasi as $img): ?>
                  <div class="col-md-3 mb-3">
                      <div class="card">
                          <a href="<?= base_url('uploads/perjadin/'.$img['nama_file']) ?>" target="_blank">
                              <img src="<?= base_url('uploads/perjadin/'.$img['nama_file']) ?>"
                                  class="card-img-top img-thumbnail"
                                  style="height:200px; object-fit:cover;">
                          </a>

                          <?php if (in_array(session('level'), ['admin','operator'])): ?>
                          <div class="card-body text-center p-2">
                              <form action="<?= site_url('perjadin/hapus-dokumentasi/'.$img['id']) ?>" method="post">
                                  <?= csrf_field() ?>
                                  <button class="btn btn-sm btn-danger">
                                      <i class="bi bi-trash"></i> Hapus
                                  </button>
                              </form>
                          </div>
                          <?php endif; ?>
                      </div>
                  </div>
              <?php endforeach; ?>
          </div>
        </div>

        <!-- ===================== -->
        <!-- TAB 5 : BERKAS SPJ -->
        <!-- ===================== -->
        <div class="tab-pane fade p-3" id="tabBerkas">
          <?php
            $berkasGrouped = $berkasGrouped ?? [];
            $kategoriLabels = \Modules\Perjadin\Models\SuratTugasBerkasModel::KATEGORI_LABELS;
            $checklistLabels = \Modules\Perjadin\Models\SuratTugasBerkasModel::CHECKLIST_LABELS;
            $hasSpd = !empty($spjSummary['has_spd']) || !empty($spdList);
            $requiredKeys = $spjSummary['required_keys'] ?? ($hasSpd ? array_keys($checklistLabels) : ['st_ttd']);
            $countsMap = $spjSummary['counts'] ?? [
              'st_ttd'            => count($berkasGrouped['st_ttd'] ?? []),
              'spd_ttd'           => count($berkasGrouped['spd_ttd'] ?? []),
              'laporan_ttd'       => count($berkasGrouped['laporan_ttd'] ?? []),
              'dokumentasi'       => count($dokumentasi ?? []),
              'bukti_pengeluaran' => count($berkasGrouped['bukti_pengeluaran'] ?? []),
            ];
          ?>

          <?php if (!$hasSpd): ?>
            <div class="alert alert-info py-2 px-3 small mb-3">
              <i class="bi bi-info-circle-fill me-1"></i>
              Surat Tugas ini belum/tidak menerbitkan <strong>SPD / Lembar Konfirmasi</strong> (tanpa implikasi anggaran), sehingga berkas wajib hanya <strong>Surat Tugas (TTD)</strong>. Kategori lainnya bersifat opsional.
            </div>
          <?php else: ?>
            <div class="alert alert-warning py-2 px-3 small mb-3">
              <i class="bi bi-exclamation-circle-fill me-1"></i>
              Surat Tugas ini menerbitkan <strong>SPD / Lembar Konfirmasi</strong>, sehingga kelima kategori berkas pertanggungjawaban <strong>wajib dilengkapi</strong>.
            </div>
          <?php endif; ?>

          <!-- Ringkasan Checklist 5 Kategori -->
          <div class="row g-2 mb-3">
            <?php foreach ($checklistLabels as $key => $label): ?>
              <?php
                $cnt = (int) ($countsMap[$key] ?? 0);
                $isRequired = in_array($key, $requiredKeys, true);
                if ($cnt > 0) {
                  $cardClass = 'border-success-subtle bg-success-subtle text-success-emphasis';
                  $iconClass = 'bi-check-circle-fill text-success';
                  $statusText = $cnt . ' file';
                } elseif (!$isRequired) {
                  $cardClass = 'bg-body-tertiary text-body-secondary opacity-75';
                  $iconClass = 'bi-dash-circle text-secondary';
                  $statusText = 'Opsional';
                } else {
                  $cardClass = 'border-danger-subtle bg-body-tertiary text-body-secondary';
                  $iconClass = 'bi-circle text-danger';
                  $statusText = 'Wajib diisi';
                }
              ?>
              <div class="col-6 col-md">
                <div class="border rounded-3 p-2 h-100 d-flex align-items-center gap-2 <?= $cardClass ?>">
                  <i class="bi <?= $iconClass ?>"></i>
                  <div class="small lh-sm">
                    <div class="fw-semibold"><?= esc($label) ?></div>
                    <div><?= esc($statusText) ?></div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <?php if (!empty($canUploadBerkas)): ?>
            <form method="post"
                  action="<?= site_url('perjadin/upload-berkas/' . (int) $surat['id']) ?>"
                  enctype="multipart/form-data"
                  class="border rounded-3 p-3 mb-4 bg-body-tertiary">
              <?= csrf_field() ?>
              <div class="fw-semibold mb-2">
                <i class="bi bi-cloud-arrow-up me-1 text-primary"></i> Upload Berkas Pertanggungjawaban
              </div>
              <div class="row g-2 align-items-end">
                <div class="col-md-3">
                  <label class="form-label small mb-1">Kategori Berkas <span class="text-danger">*</span></label>
                  <select name="kategori" class="form-select form-select-sm" required>
                    <?php foreach ($kategoriLabels as $kVal => $kLabel): ?>
                      <option value="<?= esc($kVal) ?>"><?= esc($kLabel) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label small mb-1">Keterangan (Opsional)</label>
                  <input type="text" name="keterangan" class="form-control form-control-sm" maxlength="255"
                         placeholder="Mis. Struk Tol / Bill Hotel / Scan TTD">
                </div>
                <div class="col-md-3">
                  <label class="form-label small mb-1">File (PDF/JPG/PNG, maks 10 MB)</label>
                  <input type="file" name="berkas[]" class="form-control form-control-sm"
                         accept=".pdf,.jpg,.jpeg,.png" multiple required>
                </div>
                <div class="col-md-2">
                  <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-upload me-1"></i> Upload
                  </button>
                </div>
              </div>
            </form>
          <?php endif; ?>

          <!-- Daftar Berkas per Kategori -->
          <div class="row g-3">
            <?php foreach ($kategoriLabels as $katKey => $katLabel): ?>
              <?php $files = $berkasGrouped[$katKey] ?? []; ?>
              <div class="col-md-6">
                <div class="border rounded-3 p-3 h-100">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-semibold"><?= esc($katLabel) ?></span>
                    <span class="badge <?= !empty($files) ? 'bg-success' : 'bg-secondary' ?>">
                      <?= count($files) ?> file
                    </span>
                  </div>

                  <?php if (empty($files)): ?>
                    <div class="text-muted small fst-italic">Belum ada berkas diunggah.</div>
                  <?php else: ?>
                    <div class="list-group list-group-flush">
                      <?php foreach ($files as $f): ?>
                        <?php
                          $fileUrl = base_url('uploads/perjadin_berkas/' . $f['nama_file']);
                          $displayName = $f['nama_asli'] ?: $f['nama_file'];
                          $sizeKb = !empty($f['ukuran_file']) ? number_format(((int) $f['ukuran_file']) / 1024, 1) . ' KB' : '';
                        ?>
                        <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-start gap-2">
                          <div class="small text-break">
                            <div class="fw-semibold">
                              <i class="bi bi-file-earmark-text text-primary me-1"></i><?= esc($displayName) ?>
                            </div>
                            <?php if (!empty($f['keterangan'])): ?>
                              <div class="text-muted"><?= esc($f['keterangan']) ?></div>
                            <?php endif; ?>
                            <div class="text-muted" style="font-size: .75rem;">
                              <?= esc($sizeKb) ?><?= $sizeKb !== '' ? ' • ' : '' ?><?= !empty($f['created_at']) ? date('d M Y H:i', strtotime((string) $f['created_at'])) : '' ?>
                            </div>
                          </div>
                          <div class="btn-group btn-group-sm flex-shrink-0">
                            <a href="<?= esc($fileUrl) ?>" target="_blank" class="btn btn-outline-primary" title="Lihat / Preview">
                              <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?= esc($fileUrl) ?>" download="<?= esc($displayName) ?>" class="btn btn-outline-secondary" title="Unduh">
                              <i class="bi bi-download"></i>
                            </a>
                            <?php if (!empty($canUploadBerkas)): ?>
                              <form action="<?= site_url('perjadin/hapus-berkas/' . (int) $f['id']) ?>" method="post" class="d-inline"
                                    onsubmit="return confirm('Hapus berkas ini?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                  <i class="bi bi-trash"></i>
                                </button>
                              </form>
                            <?php endif; ?>
                          </div>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

    </div>
  </div>
</div>



</div>


<?= $this->include('Modules\Perjadin\Views\st_detil_modal') ?>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<?= $this->include('Modules\Perjadin\Views\st_detil_script') ?>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const storageKey = 'perjadin_active_tab_<?= (int) ($surat['id'] ?? 0) ?>';
    const tabButtons = document.querySelectorAll('.card-header-tabs [data-bs-toggle="tab"]');

    tabButtons.forEach(function (btn) {
      btn.addEventListener('shown.bs.tab', function (e) {
        const target = e.target.getAttribute('data-bs-target');
        if (!target) return;
        try {
          sessionStorage.setItem(storageKey, target);
        } catch (err) {}
        if (history.replaceState) {
          history.replaceState(null, '', target);
        }
      });
    });

    let desiredTarget = window.location.hash || '';
    if (!desiredTarget) {
      try {
        desiredTarget = sessionStorage.getItem(storageKey) || '';
      } catch (err) {}
    }

    if (desiredTarget) {
      const tabBtn = document.querySelector('.card-header-tabs [data-bs-target="' + desiredTarget + '"]');
      if (tabBtn && window.bootstrap && bootstrap.Tab) {
        bootstrap.Tab.getOrCreateInstance(tabBtn).show();
      }
    }
  });
</script>
<?= $this->endSection() ?>
