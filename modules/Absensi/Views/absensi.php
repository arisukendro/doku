<?= $this->extend('\Modules\Core\Views\layout\master') ?>


<?= $this->section('head') ?>
<style>
    .ux-menu-card { 
        cursor: pointer; 
        position: relative; 
        border-radius: 18px;
    }

    .ux-arrow {
        position: absolute;
        right: 16px;
        top: 16px;
        font-size: 1.2rem;
        transition: transform .25s ease;
    }
    .ux-arrow.rotate { transform: rotate(180deg); }

    .ux-submenu {
        background: #f8f9fa;
        border-radius: 0 0 16px 16px;
        padding: 4px 10px 10px 10px;
    }

    .ux-submenu a {
        display: block;
        padding: 6px 6px;
        color: #333;
        font-size: 0.85rem;
        border-radius: 6px;
        text-decoration: none;
    }

    .ux-submenu a:hover {
        background: rgba(0, 0, 0, 0.05);
    }

    .absen-hero {
        border-radius: 18px;
        background: linear-gradient(150deg, #ffffff 0%, #eef5ff 100%);
        border: 1px solid #d9e7ff;
        box-shadow: 0 10px 24px rgba(13, 110, 253, 0.12);
    }
    .absen-main-title {
        font-weight: 700;
        color: #1d4f91;
        letter-spacing: .2px;
    }
    .absen-clock-pill {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        border-radius: 999px;
        padding: .25rem .8rem;
        font-weight: 600;
        font-size: .85rem;
        background: #f3f8ff;
        border: 1px solid #d7e6ff;
        color: #2c4f78;
    }
    .absen-time {
        font-size: 1.35rem;
        font-weight: 700;
        line-height: 1.1;
        color: #163c70;
    }
    .absen-notice-card {
        border-radius: 12px;
        border: 1px solid #dbe6f6;
        padding: .75rem .9rem;
        background: #f8fbff;
    }
    .absen-notice--danger {
        border-color: #f1bcc4;
        background: #fff0f3;
        color: #7a1f2c;
    }
    .absen-notice--warning {
        border-color: #f3deaa;
        background: #fff9e8;
        color: #7d5a08;
    }
    .absen-notice--info {
        border-color: #b9dcff;
        background: #ecf6ff;
        color: #114a7a;
    }
    .absen-notice--success {
        border-color: #b9e4c7;
        background: #eefcf2;
        color: #1f6a36;
    }
    .piket-reminder {
        border: 1px solid #ffe08a !important;
        background: linear-gradient(135deg, #fffdf2 0%, #fff8d6 100%) !important;
        box-shadow: 0 4px 12px rgba(202, 138, 4, .08) !important;
    }
    .piket-reminder-item {
        background: rgba(255, 255, 255, .8);
        border: 1px solid rgba(202, 138, 4, .2);
        border-radius: 10px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
// Data dari controller
$jamMasuk = '-';
$jamPulang = '-';

if (!empty($absenHariIni)) {
    foreach ($absenHariIni as $r) {
        if ($r['tipe'] === 'masuk') $jamMasuk = $r['jam'];
        if ($r['tipe'] === 'pulang') $jamPulang = $r['jam'];
    }
}

$jamPulangSeharusnya = $jamPulangSeharusnya ?? '-';
$stats = $statistikPegawai ?? [];
$filterBulan = $filterBulan ?? date('Y-m');
$riwayatWaktu = $riwayatWaktuAbsensi ?? [];
$riwayatPag = $riwayatWaktuPagination ?? ['page' => 1, 'total_pages' => 1, 'per_page' => 10];
$baseUrl = site_url('absensi');

?>

<div class=" py-3"> 

    <?php
        $tombol = "";
        $tipeBtn = "";

        if ($shiftToday) {
            if (!$adaMasuk) {
                $tombol = "Absen Masuk";
                $tipeBtn = "masuk";
            } elseif (!$adaPulang) {
                $tombol = "Absen Pulang";
                $tipeBtn = "pulang";
            }
        }
    ?>

    <!-- CARD UTAMA KOMPAK: Presensi + Warning -->
    <div class="row g-3 align-items-stretch">
        <div class="col-12 col-xl-8">
            <div class="card absen-hero border-0 h-100">
                <div class="card-body p-4">
                    <div class="text-center">
                        <div class="absen-clock-pill mb-2">
                            <i class="bi bi-calendar3"></i> <?= esc($hariIni) ?>
                        </div>
                        <div class="absen-main-title">Presensi Hari Ini</div>
                        <div id="wfa-user-info" class="small mt-2"></div>

                        <?php if ($shiftToday): ?>
                            <div class="d-flex justify-content-center gap-3 mt-2 align-items-center">
                                <div class="text-center">
                                    <i class="bi bi-clock text-primary fs-3"></i>
                                    <div class="absen-time mt-1">
                                        <?= $adaMasuk ? esc($jamMasuk) : '-' ?>
                                    </div>
                                    <div class="small text-muted mt-1">
                                        <?= $adaMasuk ? esc($statusTelat) : '(Jadwal '. substr(esc($shiftToday['jam_masuk']), 0, 5) . ')' ?>
                                    </div>
                                </div>

                                <div class="fs-3 text-secondary">–</div>

                                <div class="text-center">
                                    <i class="bi bi-clock text-danger fs-3"></i>
                                    <div class="absen-time mt-1">
                                        <?= $adaPulang ? esc($jamPulang) : '-' ?>
                                    </div>
                                    <div class="small text-muted mt-1">
                                        <?php if ($adaPulang): ?>
                                            <?= esc($statusPulangCepat) ?>
                                        <?php else: ?>
                                            (Seharusnya <?= substr(esc($jamPulangSeharusnya), 0, 5) ?>)
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <?php if ($adaMasuk && !$laporanHariIni): ?>
                                <div class="mt-3">
                                    <a href="<?= site_url('laporan-harian') ?>" class="small text-decoration-underline">
                                        Isi laporan harian
                                    </a>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <p class="mb-0 small text-muted">Tidak ada shift hari ini.</p>
                        <?php endif; ?>
                    </div>

                    <hr class="my-3">

                    <div id="absen-notice-card" class="absen-notice-card absen-notice--info mb-3">
                        <div class="small">Memuat informasi absensi...</div>
                    </div>

                    <?php if ($tombol): ?>
                        <div class="d-flex justify-content-center">
                            <button id="btn-absen"
                                    class="btn btn-success btn-lg rounded-pill px-5 fw-bold"
                                    style="display:none;"
                                    onclick="absen('<?= $tipeBtn ?>')">
                                <?= $tombol ?>
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4 d-flex flex-column gap-3">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">
                    Statistik Kehadiran Bulan Ini
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="p-2 rounded bg-light h-100">
                                <div class="small text-muted">Hari Hadir</div>
                                <div class="fw-bold"><?= (int)($stats['hari_hadir'] ?? 0) ?> / <?= (int)($stats['hari_kerja'] ?? 0) ?></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded bg-light h-100">
                                <div class="small text-muted">Tidak Absen</div>
                                <div class="fw-bold text-secondary"><?= (int)($stats['hari_tidak_absen'] ?? 0) ?> hari</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded bg-light h-100">
                                <div class="small text-muted">Cuti</div>
                                <div class="fw-bold text-info"><?= (int)($stats['hari_cuti'] ?? 0) ?> hari</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded bg-light h-100">
                                <div class="small text-muted">Total Terlambat</div>
                                <div class="fw-bold text-danger"><?= (int)($stats['total_telat'] ?? 0) ?> kali</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded bg-light h-100">
                                <div class="small text-muted">Pulang Cepat</div>
                                <div class="fw-bold text-warning"><?= (int)($stats['total_pulang_cepat'] ?? 0) ?> kali</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded bg-light h-100">
                                <div class="small text-muted">Kepatuhan Laporan</div>
                                <div class="fw-bold text-success"><?= (int)($stats['persen_laporan'] ?? 0) ?>% <span class="small fw-normal text-muted">(<?= (int)($stats['laporan_terisi'] ?? 0) ?>)</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PENGINGAT JADWAL PIKET -->
            <?php
                $todayDate = date('Y-m-d');
                $tomorrowDate = date('Y-m-d', strtotime('+1 day'));
                $piketReminderItems = $piketPersonalReminder ?? [];
            ?>
            <?php if (!empty($piketReminderItems)): ?>
                <div class="card border-0 shadow-sm piket-reminder rounded-3">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-bell-fill text-warning fs-6"></i>
                                <span class="fw-bold small text-dark">Jadwal Piket Anda</span>
                            </div>
                            <a href="<?= site_url('jadwal-piket') ?>" class="text-decoration-none small text-muted" style="font-size: 0.78rem;">
                                Selengkapnya <i class="bi bi-chevron-right"></i>
                            </a>
                        </div>
                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($piketReminderItems as $reminder): ?>
                                <?php
                                    $tanggalReminder = (string) ($reminder['tanggal'] ?? '');
                                    $labelReminder = hari_tanggal($tanggalReminder);
                                    $badgeClass = 'bg-secondary';
                                    if ($tanggalReminder === $todayDate) {
                                        $labelReminder = 'Hari ini';
                                        $badgeClass = 'bg-warning text-dark';
                                    } elseif ($tanggalReminder === $tomorrowDate) {
                                        $labelReminder = 'Besok';
                                        $badgeClass = 'bg-light text-dark border';
                                    }
                                ?>
                                <div class="piket-reminder-item d-flex align-items-center justify-content-between py-2 px-3">
                                    <div>
                                        <div class="fw-semibold text-dark small"><?= esc($reminder['nama_piket'] ?? '-') ?></div>
                                        <div class="text-muted" style="font-size: 0.75rem;"><?= esc(hari_tanggal($tanggalReminder)) ?></div>
                                    </div>
                                    <span class="badge <?= $badgeClass ?> small fw-semibold"><?= esc($labelReminder) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>


<div class=" py-3"> 
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">
            Riwayat Absen
        </div>
        <div class="card-body">
            <form method="get" action="<?= site_url('absensi') ?>" class="row g-2 align-items-end mb-3">
                <div class="col-12 col-md-4">
                    <label for="bulan" class="form-label small text-muted mb-1">Pilih Bulan</label>
                    <input type="month" id="bulan" name="bulan" class="form-control" value="<?= esc($filterBulan) ?>">
                </div>
                <div class="col-12 col-md-auto">
                    <button type="submit" class="btn btn-outline-primary">Tampilkan</button>
                </div>
            </form>

            <?php if (!empty($riwayatWaktu)): ?>
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th rowspan="2">Hari / Tanggal</th>
                                <th colspan="3" class="text-center">Masuk</th>
                                <th colspan="3" class="text-center">Pulang</th>
                                <th rowspan="2">Keterangan</th>
                            </tr>
                            <tr>
                                <th class="text-end">Waktu</th>
                                <th>Jarak</th>
                                <th>Foto</th>
                                <th class="text-end">Waktu</th>
                                <th>Jarak</th>
                                <th>Foto</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($riwayatWaktu as $item): ?>
                                <?php $isRedDay = (bool) ($item['is_red_day_no_shift'] ?? false); ?>
                                <tr>
                                    <td>
                                        <div class="<?= $isRedDay ? 'text-danger fw-semibold' : '' ?>">
                                            <?= esc($item['hari'] ?? '-') ?>
                                        </div>
                                        <small class="text-muted"><?= esc($item['label'] ?? '-') ?></small>
                                    </td>
                                    <td class="text-end"><?= esc(!empty($item['masuk']) ? substr((string) $item['masuk'], 0, 5) : '-') ?></td>
                                    <td class=""><?= isset($item['jarak_masuk']) ? esc((string) $item['jarak_masuk']) . ' m' : '-' ?></td>
                                    <td>
                                        <?php if (!empty($item['foto_masuk'])): ?>
                                            <a href="<?= base_url((string) $item['foto_masuk']) ?>" target="_blank" title="Foto masuk">
                                                <img src="<?= base_url((string) $item['foto_masuk']) ?>" alt="Masuk" class="rounded border" style="height:30px;width:30px;object-fit:cover;">
                                            </a>
                                        <?php else: ?>
                                            <span class="small text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end"><?= esc(!empty($item['pulang']) ? substr((string) $item['pulang'], 0, 5) : '-') ?></td>
                                    <td class=""><?= isset($item['jarak_pulang']) ? esc((string) $item['jarak_pulang']) . ' m' : '-' ?></td>
                                    <td>
                                        <?php if (!empty($item['foto_pulang'])): ?>
                                            <a href="<?= base_url((string) $item['foto_pulang']) ?>" target="_blank" title="Foto pulang">
                                                <img src="<?= base_url((string) $item['foto_pulang']) ?>" alt="Pulang" class="rounded border" style="height:30px;width:30px;object-fit:cover;">
                                            </a>
                                        <?php else: ?>
                                            <span class="small text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="<?= $isRedDay ? 'text-danger fw-semibold' : '' ?>"><?= esc($item['keterangan'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if (($riwayatPag['total_pages'] ?? 1) > 1): ?>
                    <div class="d-flex justify-content-between align-items-center pt-3">
                        <div class="small text-muted">
                            Halaman <?= (int)($riwayatPag['page'] ?? 1) ?> dari <?= (int)($riwayatPag['total_pages'] ?? 1) ?>
                        </div>
                        <div class="btn-group btn-group-sm">
                            <?php $prev = max(1, (int)$riwayatPag['page'] - 1); ?>
                            <?php $next = min((int)$riwayatPag['total_pages'], (int)$riwayatPag['page'] + 1); ?>
                            <a class="btn btn-outline-secondary <?= (int)$riwayatPag['page'] <= 1 ? 'disabled' : '' ?>" href="<?= $baseUrl . '?bulan=' . esc($filterBulan) . '&page=' . $prev ?>">Sebelumnya</a>
                            <a class="btn btn-outline-secondary <?= (int)$riwayatPag['page'] >= (int)$riwayatPag['total_pages'] ? 'disabled' : '' ?>" href="<?= $baseUrl . '?bulan=' . esc($filterBulan) . '&page=' . $next ?>">Berikutnya</a>
                        </div>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="text-muted small">Belum ada data absensi pada bulan ini.</div>
            <?php endif; ?>
        </div>
    </div>
</div>


<!-- Modal Selfie -->
<div class="modal fade" id="modalSelfie" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">

          <div class="modal-header">
              <h5 class="modal-title">Ambil Selfie</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body text-center">

              <!-- Video kamera -->
              <video id="videoSelfie" autoplay playsinline style="
                    width:100%;
                    max-width:300px;
                    border-radius:12px;
                "></video>

              <!-- Canvas preview -->
              <canvas id="canvasSelfie" style="
                    display:none;
                    width:100%;
                    max-width:300px;
                    border-radius:12px;
                "></canvas>

          </div>

          <div class="modal-footer d-flex justify-content-between">
              <button type="button" id="btnAmbilFoto" class="btn btn-primary">
                    Ambil Foto
              </button>

              <button id="btnKirimFoto" class="btn btn-success">
                    Kirim Absen
              </button>
          </div>

      </div>
  </div>
</div>

<style>
    .card { border-radius: 14px; }
</style>

<?= $this->endSection() ?>


<?= $this->section('script') ?>
<script>
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".ux-menu-card[data-bs-toggle='collapse']").forEach(card => {
        const target = document.querySelector(card.getAttribute("data-bs-target"));
        const arrow = card.querySelector(".ux-arrow");

        if (!target || !arrow) return;

        target.addEventListener("show.bs.collapse", () => arrow.classList.add("rotate"));
        target.addEventListener("hide.bs.collapse", () => arrow.classList.remove("rotate"));
    });
});

</script>

<?= view('Modules\Absensi\Views\absensi_js', [
    'tombol' => $tombol ?? '',
    'tipeBtn' => $tipeBtn ?? '',
    'laporanHariIni' => $laporanHariIni ?? null,
    'modeAbsensiLokasi' => $modeAbsensiLokasi ?? 'jaringan_internet',
    'isBebasRadius' => $isBebasRadius ?? false,
    'effectiveRadius' => $effectiveRadius ?? 0,
]) ?>

<?= $this->endSection() ?>
