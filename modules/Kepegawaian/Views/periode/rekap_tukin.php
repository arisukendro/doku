<?= $this->extend('Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>
<?php $canManagePayroll = in_array(session('level'), ['admin', 'super'], true); ?>
<?php
$activeTab = (string) ($request->getGet('tab') ?? 'diterima');
if (!in_array($activeTab, ['diterima', 'dasar'], true)) {
    $activeTab = 'diterima';
}

$buildTabUrl = static function (string $tab) use ($request): string {
    $params = $request->getGet();
    $params['tab'] = $tab;
    return current_url() . '?' . http_build_query($params);
};
?>

<div class="card border-0 shadow-sm mb-3" style="background: linear-gradient(120deg, #f7fff7 0%, #edfff1 100%);">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="text-uppercase small fw-semibold text-success mb-1">Monitoring Tunjangan Kinerja</div>
                <h4 class="mb-1">
                    <i class="bi bi-graph-up-arrow"></i> Rekap Tunjangan Kinerja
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
                   class="btn btn-outline-success">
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

<div class="alert alert-info d-flex align-items-center justify-content-between flex-wrap gap-2 py-2 px-3 mb-3 small shadow-sm" role="alert">
    <div class="d-flex align-items-center gap-2">
        <i class="bi bi-info-circle-fill flex-shrink-0"></i>
        <span>
            <strong>Informasi Penting:</strong> Perhitungan TUKIN mengacu pada <strong>Master Data Tunjangan Pegawai</strong> (kelas jabatan, TUKIN pokok, komponen). Jika ada perubahan, lakukan <strong>generate ulang</strong>.
        </span>
    </div>
    <a href="<?= site_url('admin/data-tunjangan') ?>" class="alert-link text-nowrap" target="_blank">
        Master Data Tunjangan <i class="bi bi-box-arrow-up-right ms-1"></i>
    </a>
</div>

<!-- =====================
     FILTER
===================== -->
<div class="card border-0 shadow-sm mb-3">
<div class="card-body">
<form method="get" class="row g-2">
    <div class="col-md-4">
        <input type="text"
               name="nama"
               value="<?= esc($request->getGet('nama')) ?>"
               class="form-control"
               placeholder="Cari nama pegawai">
    </div>

    <div class="col-md-2">
        <button class="btn btn-outline-primary w-100">Filter</button>
    </div>

    <div class="col-md-2">
        <a href="<?= current_url() ?>" class="btn btn-outline-secondary w-100">
            Reset
        </a>
    </div>

    <input type="hidden" name="tab" value="<?= esc($activeTab) ?>">
</form>
</div>
</div>

<!-- =====================
     TABS
===================== -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white pb-0">
        <ul class="nav nav-tabs card-header-tabs">
            <li class="nav-item">
                <a class="nav-link <?= $activeTab === 'diterima' ? 'active' : '' ?>"
                   href="<?= esc($buildTabUrl('diterima')) ?>">
                    Tunjangan Diterima
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $activeTab === 'dasar' ? 'active' : '' ?>"
                   href="<?= esc($buildTabUrl('dasar')) ?>">
                    Dasar Perhitungan
                </a>
            </li>
        </ul>
    </div>

    <div class="card-body p-3">
        <div class="table-responsive bg-light rounded p-3 shadow-sm">
            <?php
            $perPage = (int) ($pager->getPerPage('rekap_tukin') ?? 15);
            $currentPage = (int) ($pager->getCurrentPage('rekap_tukin') ?? 1);
            $no = 1 + (($currentPage - 1) * $perPage);
            ?>

            <?php if ($activeTab === 'diterima'): ?>
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light fw-semibold text-secondary">
                    <tr>
                        <th width="45">No</th>
                        <th>Nama Pegawai</th>
                        <th>Kelas</th>
                        <th class="text-end">Tunj. Kehadiran</th>
                        <th class="text-end">Tunj. Prestasi</th>
                        <th class="text-end">Pot. Kehadiran</th>
                        <th class="text-end">Pot. Prestasi</th>
                        <th class="text-end">Tot. Potongan</th>
                        <th class="text-end">Rapel</th>
                        <th class="text-end">Diterima</th>
                        <th>Status</th>
                        <?php if ($canManagePayroll): ?>
                        <th class="text-center" width="85">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rekap)): ?>
                        <tr>
                            <td colspan="<?= $canManagePayroll ? '12' : '11' ?>" class="text-center text-muted">Data tidak ditemukan</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($rekap as $r): ?>
                    <?php
                    $persenKehadiran = 0;
                    if ((int) ($r['tukin_kehadiran'] ?? 0) > 0) {
                        $persenKehadiran = round(
                            (((int) $r['potongan_kehadiran']) / ((int) $r['tukin_kehadiran'])) * 100,
                            2
                        );
                    }

                    $hariTl = (int) ($r['hari_tl'] ?? 0);
                    $hariPsw = (int) ($r['hari_psw'] ?? 0);
                    $hariTlPsw = (int) ($r['hari_tl_psw'] ?? 0);
                    $hariTidakLengkap = (int) ($r['hari_absen_tidak_lengkap'] ?? 0);
                    $hariAlpa = (int) ($r['alpa'] ?? 0);
                    $bobotKehadiran = min(
                        100,
                        ($hariAlpa * 5) +
                        ($hariTl * 2.5) +
                        ($hariPsw * 2.5) +
                        ($hariTlPsw * 5) +
                        ($hariTidakLengkap * 2.5)
                    );
                    $tooltipBobotKehadiran = sprintf(
                        "Bobot potongan TKH: %s%%\nALPA: %d | TL: %d | PSW: %d | TL+PSW: %d | Tdk Lengkap: %d",
                        rtrim(rtrim(number_format((float) $bobotKehadiran, 2, '.', ''), '0'), '.'),
                        $hariAlpa,
                        $hariTl,
                        $hariPsw,
                        $hariTlPsw,
                        $hariTidakLengkap
                    );

                    $persenPrestasi = 0;
                    if ((int) ($r['tukin_prestasi'] ?? 0) > 0) {
                        $persenPrestasi = round(
                            (((int) $r['potongan_prestasi']) / ((int) $r['tukin_prestasi'])) * 100,
                            2
                        );
                    }
                    $tooltipBobotPrestasi = sprintf(
                        "Bobot potongan TPK: %s%%\nLaporan: %d/%d (%.1f%%)",
                        rtrim(rtrim(number_format((float) $persenPrestasi, 2, '.', ''), '0'), '.'),
                        (int) ($r['laporan_harian_terisi'] ?? 0),
                        (int) ($r['laporan_target_hari'] ?? 0),
                        (float) ($r['laporan_harian_persen'] ?? 0.0)
                    );

                    $hakBersih = max(
                        0,
                        ((int) $r['tukin_kehadiran'] - (int) $r['potongan_kehadiran']) +
                        ((int) $r['tukin_prestasi'] - (int) $r['potongan_prestasi']) -
                        (int) ($r['potongan_lain'] ?? 0)
                    );
                    $rapel = (int) ($r['rapel'] ?? 0);
                    $tukinDiterima = max(0, $hakBersih + $rapel);
                    $totalPotongan = (int) $r['potongan_kehadiran'] + (int) $r['potongan_prestasi'];
                    $isLocked = ($periode['status'] ?? '') === 'dikunci';
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <div class="fw-semibold"><?= esc($r['nama']) ?></div>
                            <small class="text-muted"><?= esc(($r['jabatan'] ?? '-') . ' - ' . ($r['unit'] ?? '-')) ?></small>
                            <?php if (!empty($r['catatan'])): ?>
                                <div class="mt-1">
                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle" style="font-size: 0.75rem;">
                                        <i class="bi bi-clock-history"></i> <?= esc($r['catatan']) ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($r['kelas_jabatan']) ?></td>
                        <td class="text-end"><?= number_format((int) $r['tukin_kehadiran'], 0, ',', '.') ?></td>
                        <td class="text-end"><?= number_format((int) $r['tukin_prestasi'], 0, ',', '.') ?></td>
                        <td class="text-end">
                            <?= number_format((int) $r['potongan_kehadiran'], 0, ',', '.') ?>
                            <div class="text-muted small">
                                <span data-bs-toggle="tooltip" data-bs-html="false" title="<?= esc($tooltipBobotKehadiran) ?>" style="cursor:pointer; text-decoration: underline dotted;">
                                    (<?= $persenKehadiran ?>%)
                                </span>
                            </div>
                        </td>
                        <td class="text-end">
                            <?= number_format((int) $r['potongan_prestasi'], 0, ',', '.') ?>
                            <div class="text-muted small">
                                <span data-bs-toggle="tooltip" data-bs-html="false" title="<?= esc($tooltipBobotPrestasi) ?>" style="cursor:pointer; text-decoration: underline dotted;">
                                    (<?= $persenPrestasi ?>%)
                                </span>
                            </div>
                        </td>
                        <td class="text-end fw-semibold"><?= number_format($totalPotongan, 0, ',', '.') ?></td>
                        <td class="text-end">
                            <?php if ($rapel > 0): ?>
                                <span class="text-success fw-bold" title="Rapel Penambahan">+<?= number_format($rapel, 0, ',', '.') ?></span>
                            <?php elseif ($rapel < 0): ?>
                                <span class="text-danger fw-bold" title="Pengembalian Kelebihan">-<?= number_format(abs($rapel), 0, ',', '.') ?></span>
                            <?php else: ?>
                                <span class="text-muted">0</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end fw-bold"><?= number_format($tukinDiterima, 0, ',', '.') ?></td>
                        <td>
                            <?php if ($r['status_snapshot'] === 'draft'): ?>
                                <span class="badge bg-secondary">Draft</span>
                            <?php elseif ($r['status_snapshot'] === 'dikoreksi'): ?>
                                <span class="badge bg-warning text-dark">Dikoreksi</span>
                            <?php else: ?>
                                <span class="badge bg-success">Final</span>
                            <?php endif; ?>
                        </td>
                        <?php if ($canManagePayroll): ?>
                        <td class="text-center">
                            <?php if (!$isLocked && $r['status_snapshot'] !== 'final'): ?>
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary btn-input-rapel"
                                        title="Input Rapel / Penyesuaian"
                                        data-id="<?= (int) $r['id'] ?>"
                                        data-nama="<?= esc($r['nama']) ?>"
                                        data-jabatan="<?= esc(($r['jabatan'] ?? '-') . ' - ' . ($r['unit'] ?? '-')) ?>"
                                        data-kelas="<?= esc($r['kelas_jabatan']) ?>"
                                        data-hakbersih="<?= $hakBersih ?>"
                                        data-rapel="<?= $rapel ?>"
                                        data-catatan="<?= esc($r['catatan'] ?? '') ?>"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalInputRapel">
                                    <i class="bi bi-pencil-square"></i> Rapel
                                </button>
                            <?php else: ?>
                                <span class="badge bg-light text-muted border" title="Periode sudah dikunci / final">
                                    <i class="bi bi-lock-fill"></i> Terkunci
                                </span>
                            <?php endif; ?>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light fw-semibold text-secondary">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama</th>
                        <th>Hari Kerja</th>
                        <th>Hadir</th>
                        <th>Cuti</th>
                        <th>Alpa</th>
                        <th>SPD Dalam</th>
                        <th>SPD Luar</th>
                        <th>Tdk Lengkap</th>
                        <th>TL</th>
                        <th>PSW</th>
                        <th>TL+PSW</th>
                        <th>Kekurangan LH</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rekap)): ?>
                        <tr>
                            <td colspan="13" class="text-center text-muted">Data tidak ditemukan</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($rekap as $r): ?>
                    <?php
                    $cutiDates = !empty($r['detail_cuti'] ?? null)
                        ? implode('<br>', json_decode((string) $r['detail_cuti'], true))
                        : '-';
                    $alpaDates = !empty($r['detail_alpa'] ?? null)
                        ? implode('<br>', json_decode((string) $r['detail_alpa'], true))
                        : '-';
                    $spdDalamDates = !empty($r['detail_spd_dalam'] ?? null)
                        ? implode('<br>', json_decode((string) $r['detail_spd_dalam'], true))
                        : '-';
                    $spdLuarDates = !empty($r['detail_spd_luar'] ?? null)
                        ? implode('<br>', json_decode((string) $r['detail_spd_luar'], true))
                        : '-';
                    $absenTidakLengkapDates = !empty($r['detail_absen_tidak_lengkap'] ?? null)
                        ? implode('<br>', json_decode((string) $r['detail_absen_tidak_lengkap'], true))
                        : '-';
                    $tlDates = !empty($r['detail_tl'] ?? null)
                        ? implode('<br>', json_decode((string) $r['detail_tl'], true))
                        : '-';
                    $pswDates = !empty($r['detail_psw'] ?? null)
                        ? implode('<br>', json_decode((string) $r['detail_psw'], true))
                        : '-';
                    $tlPswDates = !empty($r['detail_tl_psw'] ?? null)
                        ? implode('<br>', json_decode((string) $r['detail_tl_psw'], true))
                        : '-';
                    $kekuranganLhDates = !empty($r['detail_kekurangan_lh'] ?? null)
                        ? implode('<br>', (array) $r['detail_kekurangan_lh'])
                        : '-';
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <div class="fw-semibold"><?= esc($r['nama']) ?></div>
                            <small class="text-muted"><?= esc(($r['jabatan'] ?? '-') . ' - ' . ($r['unit'] ?? '-')) ?></small>
                            <?php if (!empty($r['catatan'])): ?>
                                <div class="mt-1">
                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle" style="font-size: 0.75rem;">
                                        <i class="bi bi-clock-history"></i> <?= esc($r['catatan']) ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?= (int) ($r['hari_kerja'] ?? 0) ?></td>
                        <td><?= (int) ($r['hadir_kantor'] ?? 0) ?></td>
                        <td>
                            <span data-bs-toggle="tooltip" data-bs-html="true" title="<?= esc($cutiDates) ?>" style="cursor:pointer; text-decoration: underline dotted;">
                                <?= (int) ($r['cuti'] ?? 0) ?>
                            </span>
                        </td>
                        <td>
                            <span data-bs-toggle="tooltip" data-bs-html="true" title="<?= esc($alpaDates) ?>" style="cursor:pointer; text-decoration: underline dotted;">
                                <?= (int) ($r['alpa'] ?? 0) ?>
                            </span>
                        </td>
                        <td>
                            <span data-bs-toggle="tooltip" data-bs-html="true" title="<?= esc($spdDalamDates) ?>" style="cursor:pointer; text-decoration: underline dotted;">
                                <?= (int) ($r['spd_dalam'] ?? 0) ?>
                            </span>
                        </td>
                        <td>
                            <span data-bs-toggle="tooltip" data-bs-html="true" title="<?= esc($spdLuarDates) ?>" style="cursor:pointer; text-decoration: underline dotted;">
                                <?= (int) ($r['spd_luar'] ?? 0) ?>
                            </span>
                        </td>
                        <td>
                            <span data-bs-toggle="tooltip" data-bs-html="true" title="<?= esc($absenTidakLengkapDates) ?>" style="cursor:pointer; text-decoration: underline dotted;">
                                <?= (int) ($r['hari_absen_tidak_lengkap'] ?? 0) ?>
                            </span>
                        </td>
                        <td>
                            <span data-bs-toggle="tooltip" data-bs-html="true" title="<?= esc($tlDates) ?>" style="cursor:pointer; text-decoration: underline dotted;">
                                <?= (int) ($r['hari_tl'] ?? 0) ?>
                            </span>
                        </td>
                        <td>
                            <span data-bs-toggle="tooltip" data-bs-html="true" title="<?= esc($pswDates) ?>" style="cursor:pointer; text-decoration: underline dotted;">
                                <?= (int) ($r['hari_psw'] ?? 0) ?>
                            </span>
                        </td>
                        <td>
                            <span data-bs-toggle="tooltip" data-bs-html="true" title="<?= esc($tlPswDates) ?>" style="cursor:pointer; text-decoration: underline dotted;">
                                <?= (int) ($r['hari_tl_psw'] ?? 0) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <?php $kekuranganLh = (int) ($r['kekurangan_lh'] ?? 0); ?>
                            <span data-bs-toggle="tooltip" data-bs-html="true" title="<?= esc($kekuranganLhDates) ?>" style="<?= $kekuranganLh > 0 ? 'cursor:pointer; text-decoration: underline dotted;' : '' ?>">
                                <?= $kekuranganLh ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- =====================
     PAGINATION
===================== -->
<div class="mt-3">
    <?= $pager->links('rekap_tukin', 'bootstrap') ?>
</div>


<!-- MODAL CETAK  -->
<div class="modal fade" id="modalCetak">
  <div class="modal-dialog">
    <form method="post"
          action="<?= site_url('admin/periode-penggajian/monitoring/'.$periodeId.'/tukin/cetak') ?>">
      <?= csrf_field() ?>

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Cetak Rekap Tunjangan Kinerja</h5>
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
                    <input class="form-check-input" type="checkbox" name="jenis_kepegawaian[]" value="PNS" id="tukinJenisPns" checked>
                    <label class="form-check-label" for="tukinJenisPns">PNS</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="jenis_kepegawaian[]" value="PPPK" id="tukinJenisPppk" checked>
                    <label class="form-check-label" for="tukinJenisPppk">PPPK</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="jenis_kepegawaian[]" value="Tenaga Pendukung" id="tukinJenisTendik" checked>
                    <label class="form-check-label" for="tukinJenisTendik">Tenaga Pendukung</label>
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

<?php if ($canManagePayroll): ?>
<!-- MODAL INPUT RAPEL -->
<div class="modal fade" id="modalInputRapel" tabindex="-1" aria-labelledby="modalInputRapelLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post"
          action="<?= site_url('admin/periode-penggajian/monitoring/'.$periodeId.'/tukin/rapel') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="rekap_id" id="rapel_rekap_id" value="">

      <div class="modal-content shadow border-0">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="modalInputRapelLabel">
            <i class="bi bi-cash-coin me-1"></i> Input Komponen Rapel / Penyesuaian TUKIN
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="card bg-light border-0 mb-3 p-2">
            <div class="fw-bold" id="rapel_pegawai_nama">-</div>
            <div class="text-muted small" id="rapel_pegawai_info">-</div>
          </div>

          <div class="mb-3">
            <label class="form-label text-muted small mb-1">Hak Bersih Bulan Berjalan (Tanpa Rapel)</label>
            <div class="input-group">
                <span class="input-group-text bg-light">Rp</span>
                <input type="text" class="form-control bg-light fw-semibold" id="rapel_hak_bersih_display" readonly value="0">
            </div>
            <input type="hidden" id="rapel_hak_bersih_val" value="0">
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold mb-1">
                Nominal Rapel / Selisih Penyesuaian
                <span class="text-danger">*</span>
            </label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="text"
                       name="rapel"
                       id="rapel_nominal_input"
                       class="form-control fw-bold text-success"
                       placeholder="Contoh: 248.819 atau -50.000"
                       required>
            </div>
            <div class="form-text small">
                • Masukkan nominal selisih positif jika hak TUKIN bertambah (rapel kekurangan bayar).<br>
                • Berikan tanda minus (-) jika rapel bersifat pengembalian kelebihan bayar.
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold mb-1">Total TUKIN Diterima (Setelah Rapel)</label>
            <div class="input-group">
                <span class="input-group-text bg-success-subtle text-success-emphasis fw-bold">Rp</span>
                <input type="text"
                       class="form-control bg-success-subtle text-success-emphasis fw-bold fs-5"
                       id="rapel_total_diterima_display"
                       readonly
                       value="0">
            </div>
          </div>

          <div class="mb-2">
            <label class="form-label fw-semibold mb-1">Dasar SK / Keterangan Rapel</label>
            <textarea name="catatan"
                      id="rapel_catatan_input"
                      class="form-control"
                      rows="2"
                      placeholder="Contoh: Rapel selisih TMT 1 Feb (SK Kenaikan Pangkat No. ...)"></textarea>
            <div class="form-text small">Keterangan ini akan tercatat dan ditampilkan di cetak rekap PDF dan Excel.</div>
          </div>
        </div>

        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1"></i> Simpan Rapel
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var activeTab = <?= json_encode($activeTab) ?>;

    document.querySelectorAll('.pagination a.page-link').forEach(function (link) {
        try {
            var url = new URL(link.getAttribute('href'), window.location.origin);
            if (!url.searchParams.get('tab')) {
                url.searchParams.set('tab', activeTab);
                link.setAttribute('href', url.pathname + url.search + url.hash);
            }
        } catch (e) {}
    });

    var tooltipTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="tooltip"]')
    );
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Handle Modal Input Rapel
    function formatRupiahNum(val) {
        return Math.abs(val).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function formatRupiahSigned(val) {
        var prefix = val < 0 ? '-' : '';
        return prefix + formatRupiahNum(val);
    }

    function parseSignedNumber(str) {
        if (!str) return 0;
        var isNeg = str.trim().startsWith('-');
        var clean = str.replace(/[^0-9]/g, '');
        var num = parseInt(clean) || 0;
        return isNeg ? -num : num;
    }

    function updateRapelTotalPreview() {
        var hakBersih = parseInt(document.getElementById('rapel_hak_bersih_val').value) || 0;
        var rapelVal = parseSignedNumber(document.getElementById('rapel_nominal_input').value);
        var total = Math.max(0, hakBersih + rapelVal);
        document.getElementById('rapel_total_diterima_display').value = formatRupiahNum(total);
    }

    document.querySelectorAll('.btn-input-rapel').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id = this.getAttribute('data-id');
            var nama = this.getAttribute('data-nama');
            var jabatan = this.getAttribute('data-jabatan');
            var kelas = this.getAttribute('data-kelas');
            var hakBersih = parseInt(this.getAttribute('data-hakbersih')) || 0;
            var rapel = parseInt(this.getAttribute('data-rapel')) || 0;
            var catatan = this.getAttribute('data-catatan') || '';

            document.getElementById('rapel_rekap_id').value = id;
            document.getElementById('rapel_pegawai_nama').textContent = nama;
            document.getElementById('rapel_pegawai_info').textContent = 'Kelas ' + kelas + ' • ' + jabatan;
            document.getElementById('rapel_hak_bersih_val').value = hakBersih;
            document.getElementById('rapel_hak_bersih_display').value = formatRupiahNum(hakBersih);

            var rapelInput = document.getElementById('rapel_nominal_input');
            rapelInput.value = rapel !== 0 ? formatRupiahSigned(rapel) : '0';
            document.getElementById('rapel_catatan_input').value = catatan;

            updateRapelTotalPreview();
        });
    });

    var rapelInputEl = document.getElementById('rapel_nominal_input');
    if (rapelInputEl) {
        rapelInputEl.addEventListener('input', function() {
            var raw = this.value;
            var isNeg = raw.trim().startsWith('-');
            var digitsOnly = raw.replace(/[^0-9]/g, '');
            if (digitsOnly === '') {
                this.value = isNeg ? '-' : '';
            } else {
                var formatted = digitsOnly.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                this.value = (isNeg ? '-' : '') + formatted;
            }
            updateRapelTotalPreview();
        });
    }
});
</script>

<?= $this->endSection() ?>
