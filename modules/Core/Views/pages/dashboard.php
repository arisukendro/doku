<?= $this->extend('\Modules\Core\Views\layout\master') ?>

<?= $this->section('head') ?>
<style>
  .ux-flat-card,
  .ux-menu-card {
    transform-style: preserve-3d;
    will-change: transform, box-shadow;
    transition: transform .24s cubic-bezier(.22,.61,.36,1), box-shadow .24s ease, border-color .2s ease;
  }
  .ux-flat-card {
    cursor: pointer;
    border: 1px solid transparent;
  }
  .ux-flat-card:hover {
    transform: perspective(900px) translateY(-6px) rotateX(3deg) scale(1.01);
    box-shadow: 0 14px 24px rgba(15, 23, 42, .14) !important;
    border-color: #d7e3f8;
  }
  .ux-menu-card { 
    cursor: pointer; 
    position: relative; 
    border-radius: 18px;
    border: 1px solid transparent;
  }
  .ux-menu-card:hover {
    transform: perspective(900px) translateY(-6px) rotateX(3deg) scale(1.01);
    box-shadow: 0 14px 24px rgba(15, 23, 42, .14);
  }
  .ux-menu-shell.is-open .ux-menu-card {
    border-color: #cfe2ff;
    background: linear-gradient(180deg, #ffffff 0%, #f7fbff 100%) !important;
    border-radius: 18px 18px 0 0;
    box-shadow: none;
  }

  .ux-arrow {
    position: absolute;
    right: 16px;
    top: 16px;
    font-size: 1.2rem;
    transition: transform .25s ease;
  }
  .ux-arrow.rotate { transform: rotate(180deg); }
  .ux-toggle-btn .ux-arrow {
    position: static;
    top: auto;
    right: auto;
    font-size: 1rem;
  }
  .ux-toggle-btn {
    border-radius: 14px;
    background: #fff;
    border: 1px solid #d8e4ff;
    font-weight: 600;
  }

  .ux-submenu {
    background: #f8f9fa;
    border-radius: 0 0 16px 16px;
    padding: 8px 12px 12px 12px;
    border: 1px solid #cfe2ff;
    border-top: none;
  }

  .ux-submenu a {
    display: block;
    padding: 11px 14px;
    color: #333;
    font-size: 0.98rem;
    font-weight: 600;
    border-radius: 10px;
    text-decoration: none;
    transition: all .2s ease;
  }
  @media (max-width: 768px) {
    .ux-submenu { padding: 10px 12px 14px 12px; }
    .ux-submenu a { padding: 12px 14px; font-size: 1.02rem; }
  }

  .ux-submenu a:hover {
    background: #e9f2ff;
    color: #0d6efd;
    transform: translateX(2px);
  }

  .ux-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    min-width: 36px;
    height: 22px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.68rem;
    letter-spacing: .03em;
    font-weight: 700;
    color: #fff;
    background: #dc3545;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    padding: 0 8px;
  }

  .ux-panel {
    background: linear-gradient(180deg, #f8fbff 0%, #eef4ff 100%);
    border: 1px solid #d8e4ff;
  }

  .ux-panel-divider {
    border-top: 1px dashed #cfdcff;
    margin-top: 1rem;
    padding-top: 1rem;
  }

  .ux-panel .nav-tabs {
    border-bottom-color: #cfdcff;
  }

  .ux-panel .nav-tabs .nav-link {
    color: #3b4a6b;
    font-weight: 600;
    border: none;
    border-bottom: 2px solid transparent;
    background: transparent;
  }

  .ux-panel .nav-tabs .nav-link.active {
    color: #0d6efd;
    border-bottom-color: #0d6efd;
    background: transparent;
  }

  .agenda-date-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 84px;
  }
  .piket-reminder {
    border: 1px solid #ffe08a;
    background: linear-gradient(135deg, #fff9db 0%, #fff4c2 100%);
    box-shadow: 0 10px 20px rgba(202, 138, 4, .08);
  }
  .piket-reminder-item {
    background: rgba(255, 255, 255, .6);
    border: 1px solid rgba(202, 138, 4, .16);
    border-radius: 14px;
    padding: .75rem .9rem;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container-fluid px-0">
  <div class="row g-4">
    <div class="col-12 col-lg-8 order-2 order-lg-1">
      <!-- ===== HEADER SUMMARY CARDS ===== -->
      <?php
        $hadirSekretariat = (int) ($hadirHariIniKelompok['sekretariat']['hadir'] ?? 0);
        $totalSekretariat = (int) ($hadirHariIniKelompok['sekretariat']['total_pegawai'] ?? 0);
        $hadirKomisioner = (int) ($hadirHariIniKelompok['komisioner']['hadir'] ?? 0);
        $totalKomisioner = (int) ($hadirHariIniKelompok['komisioner']['total_pegawai'] ?? 0);
        $hadirTotal = (int) ($hadirHariIniKelompok['total']['hadir'] ?? 0);
        $totalPegawaiHadir = (int) ($hadirHariIniKelompok['total']['total_pegawai'] ?? 0);
        $agendaItems = $agendaTerdekatList ?? [];
        $agendaGroupedByDate = [];
        foreach ($agendaItems as $agendaRow) {
          if (empty($agendaRow['tanggal'])) {
            continue;
          }
          $agendaDateKey = date('Y-m-d', strtotime((string) $agendaRow['tanggal']));
          if (!isset($agendaGroupedByDate[$agendaDateKey])) {
            $agendaGroupedByDate[$agendaDateKey] = [];
          }
          $agendaGroupedByDate[$agendaDateKey][] = $agendaRow;
        }
        $agendaDisplayed = array_slice($agendaGroupedByDate, 0, 2, true);
        $agendaShownCount = 0;
        foreach ($agendaDisplayed as $agendaRows) {
          $agendaShownCount += count($agendaRows);
        }
        $agendaSisa = max(((int) ($agendaTerdekatTotal ?? count($agendaItems))) - $agendaShownCount, 0);
        $todayDate = date('Y-m-d');
        $tomorrowDate = date('Y-m-d', strtotime('+1 day'));
        $piketAktifData = $piketAktif ?? ['available' => false, 'shift_label' => 'Shift 1', 'items' => []];
        $piketAktifItems = $piketAktifData['items'] ?? [];
        $frontOfficeCurrent = $piketAktifData['front_office_current'] ?? null;
        $frontOfficeNext = $piketAktifData['front_office_next'] ?? null;
        $ppidItems = $piketAktifData['ppid_items'] ?? [];
        $piketReminderItems = $piketPersonalReminder ?? [];
        $nunggakLaporanItems = $nunggakLaporanList ?? [];
        $nunggakLaporanTotal = (int) ($nunggakLaporanTotal ?? 0);
        $nunggakLaporanPegawaiCount = (int) ($nunggakLaporanPegawaiCount ?? 0);
        $truncateAgendaTitle = static function ($text): string {
          $text = trim((string) $text);
          if ($text === '') {
            return '-';
          }

          if (function_exists('mb_strimwidth')) {
            return mb_strimwidth($text, 0, 160, '...', 'UTF-8');
          }

          return strlen($text) > 160 ? substr($text, 0, 157) . '...' : $text;
        };
      ?>
      <?php if (!empty($piketReminderItems)): ?>
        <div class="alert piket-reminder rounded-4 mb-4" role="alert">
          <div class="d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-bell-fill text-warning fs-5"></i>
            <div class="fw-semibold text-dark">Pengingat jadwal piket Anda</div>
          </div>
          <div class="row g-3">
            <?php foreach ($piketReminderItems as $reminder): ?>
              <?php
                $tanggalReminder = (string) ($reminder['tanggal'] ?? '');
                $labelReminder = hari_tanggal($tanggalReminder);
                if ($tanggalReminder === $todayDate) {
                  $labelReminder = 'Hari ini';
                } elseif ($tanggalReminder === $tomorrowDate) {
                  $labelReminder = 'Besok';
                }
              ?>
              <div class="col-12 col-md-6">
                <div class="piket-reminder-item h-100">
                  <div class="small text-uppercase text-warning-emphasis fw-semibold mb-1"><?= esc($labelReminder) ?></div>
                  <div class="fw-semibold text-dark"><?= esc($reminder['nama_piket'] ?? '-') ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
      <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
          <a href="<?= site_url('suratmasuk') ?>" class="text-decoration-none text-reset">
            <div class="card shadow-sm border-0 position-relative">
              <?php if ((int) ($suratMasukNewCount ?? 0) > 0): ?>
                <span class="ux-badge"><?= (int) $suratMasukNewCount ?></span>
              <?php endif; ?>
              <div class="card-body text-center">
                <i class="bi bi-inbox fs-3 text-primary"></i>
                <h6 class="mt-2 mb-0 fw-semibold">Surat Masuk</h6>
                <small class="text-muted"><?= (int) ($totalSuratMasuk ?? 0) ?> dokumen</small>
              </div>
            </div>
          </a>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
          <a href="<?= site_url('suratkeluar') ?>" class="text-decoration-none text-reset">
            <div class="card shadow-sm border-0 position-relative">
              <?php if ((int) ($suratKeluarNewCount ?? 0) > 0): ?>
                <span class="ux-badge"><?= (int) $suratKeluarNewCount ?></span>
              <?php endif; ?>
              <div class="card-body text-center">
                <i class="bi bi-send fs-3 text-info"></i>
                <h6 class="mt-2 mb-0 fw-semibold">Surat Keluar</h6>
                <small class="text-muted"><?= (int) ($totalSuratKeluar ?? 0) ?> dokumen</small>
              </div>
            </div>
          </a>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
          <a href="<?= site_url('arsipgudang') ?>" class="text-decoration-none text-reset">
            <div class="card shadow-sm border-0 position-relative">
              <?php if ((int) ($arsipNewCount ?? 0) > 0): ?>
                <span class="ux-badge"><?= (int) $arsipNewCount ?></span>
              <?php endif; ?>
              <div class="card-body text-center">
                <i class="bi bi-archive fs-3 text-success"></i>
                <h6 class="mt-2 mb-0 fw-semibold">Arsip Gudang</h6>
                <small class="text-muted"><?= (int) ($totalArsip ?? 0) ?> berkas</small>
              </div>
            </div>
          </a>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
          <a href="<?= site_url('produkhukum') ?>" class="text-decoration-none text-reset">
            <div class="card shadow-sm border-0 position-relative">
              <?php if ((int) ($produkHukumNewCount ?? 0) > 0): ?>
                <span class="ux-badge"><?= (int) $produkHukumNewCount ?></span>
              <?php endif; ?>
              <div class="card-body text-center">
                <i class="bi bi-file-earmark-text fs-3 text-danger"></i>
                <h6 class="mt-2 mb-0 fw-semibold">Produk Hukum</h6>
                <small class="text-muted"><?= (int) ($totalProdukHukum ?? 0) ?> dokumen</small>
              </div>
            </div>
          </a>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
          <a href="<?= site_url('perjadin') ?>" class="text-decoration-none text-reset">
            <div class="card shadow-sm border-0 position-relative">
              <?php if ((int) ($perjadinNewCount ?? 0) > 0): ?>
                <span class="ux-badge"><?= (int) $perjadinNewCount ?></span>
              <?php endif; ?>
              <div class="card-body text-center">
                <i class="bi bi-briefcase fs-3 text-info"></i>
                <h6 class="mt-2 mb-0 fw-semibold">Perjadin</h6>
                <small class="text-muted"><?= (int) ($totalPerjadin ?? 0) ?> surat tugas</small>
              </div>
            </div>
          </a>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
          <a href="<?= site_url('agenda-kegiatan') ?>" class="text-decoration-none text-reset">
            <div class="card shadow-sm border-0 position-relative">
              <?php if ((int) ($kegiatanNewCount ?? 0) > 0): ?>
                <span class="ux-badge"><?= (int) $kegiatanNewCount ?></span>
              <?php endif; ?>
              <div class="card-body text-center">
                <i class="bi bi-calendar-event fs-3 text-secondary"></i>
                <h6 class="mt-2 mb-0 fw-semibold">Agenda Kegiatan</h6>
                <small class="text-muted"><?= (int) ($totalKegiatan ?? 0) ?> agenda</small>
              </div>
            </div>
          </a>
        </div>

        <div class="col-6 col-md-4 col-xl-3">
          <div class="card shadow-sm border-0">
            <div class="card-body text-center">
              <i class="bi bi-person-check fs-3 text-success"></i>
              <h6 class="mt-2 mb-0 fw-semibold">Hadir Hari Ini</h6>
              <small class="text-muted d-block">
                Komisioner: <?= $hadirKomisioner ?> dari <?= $totalKomisioner ?>
              </small>
              <small class="text-muted d-block">
                Sekretariat: <?= $hadirSekretariat ?> dari <?= $totalSekretariat ?>
              </small>
              <small class="text-muted d-block">
                Total: <?= $hadirTotal ?> dari <?= $totalPegawaiHadir ?>
              </small>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-4 col-xl-3">
          <a href="<?= site_url('agenda-kegiatan') ?>" class="text-decoration-none text-reset">
            <div class="card shadow-sm border-0">
              <div class="card-body text-center">
                <i class="bi bi-calendar2-week fs-3 text-primary d-block text-center"></i>
                <h6 class="mt-2 mb-0 fw-semibold">Agenda Terdekat</h6>
                <?php if (empty($agendaDisplayed)): ?>
                  <small class="text-muted d-block mt-2">Belum ada agenda berikutnya</small>
                <?php else: ?>
                  <div class="small text-muted mb-0 mt-2">
                    <?php foreach ($agendaDisplayed as $agendaDate => $agendaRows): ?>
                      <?php
                        $labelTanggal = hari_tanggal($agendaDate);
                        $badgeClass = 'bg-secondary';
                        if ($agendaDate === $todayDate) {
                          $labelTanggal = 'Hari ini';
                          $badgeClass = 'bg-danger';
                        } elseif ($agendaDate === $tomorrowDate) {
                          $labelTanggal = 'Besok';
                          $badgeClass = 'bg-warning text-dark';
                        }
                        $agendaCountPerDate = count($agendaRows);
                      ?>
                      <div class="mb-2">
                        <div class="text-center mb-1">
                          <span class="badge rounded-pill agenda-date-badge <?= esc($badgeClass) ?>"><?= esc($labelTanggal) ?></span>
                        </div>
                        <div class="text-center"><?= esc($truncateAgendaTitle($agendaRows[0]['judul'] ?? '')) ?></div>
                        <?php if ($agendaCountPerDate > 1): ?>
                          <div class="text-center small mt-1">Dan <?= $agendaCountPerDate - 1 ?> lainnya..</div>
                        <?php endif; ?>
                      </div>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </a>
        </div>

        <div class="col-6 col-md-4 col-xl-3">
          <div class="card shadow-sm border-0">
            <div class="card-body text-center">
              <i class="bi bi-journal-x fs-3 text-danger d-block text-center"></i>
              <h6 class="mt-2 mb-0 fw-semibold">Nunggak Laporan</h6>
              <small class="text-muted d-block mt-1 text-center">
                <?= $nunggakLaporanPegawaiCount ?> pegawai
              </small>
              <?php if (empty($nunggakLaporanItems)): ?>
                <small class="text-muted d-block mt-2 text-center">Tidak ada tunggakan &gt; 1 hari</small>
              <?php else: ?>
                <ul class="small text-muted mb-0 mt-2 list-unstyled text-center">
                  <?php foreach ($nunggakLaporanItems as $row): ?>
                    <li class="mb-1">
                      <?= esc($row['nama'] ?? '-') ?> (<?= (int) ($row['hari_belum_isi'] ?? 0) ?> hari)
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-4 col-xl-3">
          <div class="card shadow-sm border-0">
            <div class="card-body text-center">
              <i class="bi bi-calendar2-x fs-3 text-danger"></i>
              <h6 class="mt-2 mb-0 fw-semibold">Hari Libur Terdekat</h6>
              <div class="mt-1">
                <?php if (!empty($hariLiburTerdekat['tanggal'])): ?>
                  <span class="badge rounded-pill bg-danger">
                    <?= esc(hari_tanggal($hariLiburTerdekat['tanggal'])) ?>
                  </span>
                <?php else: ?>
                  <span class="badge rounded-pill bg-secondary">-</span>
                <?php endif; ?>
              </div>
              <small class="text-muted d-block">
                <?= !empty($hariLiburTerdekat['keterangan']) ? esc($hariLiburTerdekat['keterangan']) : 'Belum ada hari libur berikutnya' ?>
              </small>
            </div>
          </div>
        </div>
      </div>


      <div class="card border-0 shadow-sm">
        <?php
          $hadirRows = $ringkasanAbsensiHadirRows ?? [];
          $belumHadirRows = $ringkasanAbsensiBelumHadirRows ?? [];
          $pagHadir = $ringkasanPaginationHadir ?? ['page' => 1, 'total_pages' => 1, 'per_page' => 10];
          $pagBelumHadir = $ringkasanPaginationBelumHadir ?? ['page' => 1, 'total_pages' => 1, 'per_page' => 10];
          $noStartHadir = ((int)($pagHadir['page'] ?? 1) - 1) * (int)($pagHadir['per_page'] ?? 10);
          $noStartBelumHadir = ((int)($pagBelumHadir['page'] ?? 1) - 1) * (int)($pagBelumHadir['per_page'] ?? 10);
          $dashUrl = site_url('dashboard');
          $queryParams = (array) service('request')->getGet();
          $buildPageUrl = static function (array $overrides) use ($dashUrl, $queryParams): string {
            $merged = array_merge($queryParams, $overrides);
            foreach ($merged as $k => $v) {
              if ($v === null || $v === '') {
                unset($merged[$k]);
              }
            }
            return $dashUrl . (empty($merged) ? '' : ('?' . http_build_query($merged)));
          };
          $activeTab = (string) ($ringkasanAbsensiActiveTab ?? 'hadir');
          if (!in_array($activeTab, ['hadir', 'belum', 'piket'], true)) {
            $activeTab = 'hadir';
          }
          $hadirTotal = (int) ($ringkasanAbsensiHadirTotal ?? 0);
          $belumHadirTotal = (int) ($ringkasanAbsensiBelumHadirTotal ?? 0);
          $piketCount = count($piketAktifItems);

          $renderAbsensiRows = static function (array $items, int $startNo): string {
            if (empty($items)) {
              return '<tr><td colspan="5" class="text-muted small">Belum ada data.</td></tr>';
            }

            ob_start();
            foreach ($items as $idx => $row):
        ?>
              <tr>
                <td><?= $startNo + (int)$idx + 1 ?></td>
                <td>
                  <div class="fw-semibold"><?= esc($row['nama'] ?? '-') ?></div>
                  <div class="small text-muted"><?= esc($row['jabatan_nama'] ?? '-') ?> • <?= esc($row['unit_nama'] ?? '-') ?></div>
                </td>
                <td class="text-end">
                  <?= (int)($row['laporan_terisi'] ?? 0) ?> hari
                  <span class="text-muted">(<?= (int)($row['persen_kepatuhan'] ?? 0) ?>%)</span>
                </td>
                <td class="text-end"><?= (int)($row['hari_hadir'] ?? 0) ?></td>
                <td class="text-end">
                  <?php if (!empty($row['hari_ini_status'])): ?>
                    <span class="badge text-bg-warning"><?= esc((string) $row['hari_ini_status']) ?></span>
                  <?php else: ?>
                    <?= esc(!empty($row['masuk']) ? substr((string)$row['masuk'], 0, 5) : '-') ?>
                    |
                    <?= esc(!empty($row['pulang']) ? substr((string)$row['pulang'], 0, 5) : '-') ?>
                  <?php endif; ?>
                </td>
              </tr>
            <?php
            endforeach;
            return (string) ob_get_clean();
          };
        ?>
        <div class="card-body p-0">
          <ul class="nav nav-tabs px-3 pt-2" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link <?= $activeTab === 'hadir' ? 'active' : '' ?>" id="tab-hadir-btn" data-bs-toggle="tab" data-bs-target="#tab-hadir" type="button" role="tab" aria-controls="tab-hadir" aria-selected="<?= $activeTab === 'hadir' ? 'true' : 'false' ?>">
                Hadir <span class="badge text-bg-success ms-1"><?= $hadirTotal ?></span>
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link <?= $activeTab === 'belum' ? 'active' : '' ?>" id="tab-belum-hadir-btn" data-bs-toggle="tab" data-bs-target="#tab-belum-hadir" type="button" role="tab" aria-controls="tab-belum-hadir" aria-selected="<?= $activeTab === 'belum' ? 'true' : 'false' ?>">
                Belum hadir <span class="badge text-bg-secondary ms-1"><?= $belumHadirTotal ?></span>
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link <?= $activeTab === 'piket' ? 'active' : '' ?>" id="tab-piket-aktif-btn" data-bs-toggle="tab" data-bs-target="#tab-piket-aktif" type="button" role="tab" aria-controls="tab-piket-aktif" aria-selected="<?= $activeTab === 'piket' ? 'true' : 'false' ?>">
                Piket Aktif <span class="badge text-bg-success ms-1"><?= $piketCount ?></span>
              </button>
            </li>
          </ul>
          <div class="tab-content">
            <div class="tab-pane fade p-3 <?= $activeTab === 'hadir' ? 'show active' : '' ?>" id="tab-hadir" role="tabpanel" aria-labelledby="tab-hadir-btn" tabindex="0">
              <div class="table-responsive">
                <table class="table table-sm table-hover mb-0 align-middle">
                  <thead class="table-light">
                    <tr>
                      <th style="width: 56px;">No</th>
                      <th>Nama</th>
                      <th class="text-end">Laporan</th>
                      <th class="text-end">Hari Hadir</th>
                      <th class="text-end">Hari Ini (Masuk | Pulang)</th>
                    </tr>
                  </thead>
                  <tbody><?= $renderAbsensiRows($hadirRows, $noStartHadir) ?></tbody>
                </table>
              </div>
              <?php if (($pagHadir['total_pages'] ?? 1) > 1): ?>
                <div class="d-flex justify-content-between align-items-center pt-3 mt-2 border-top">
                  <div class="small text-muted">Halaman <?= (int)($pagHadir['page'] ?? 1) ?> dari <?= (int)($pagHadir['total_pages'] ?? 1) ?></div>
                  <div class="btn-group btn-group-sm">
                    <?php $prevHadir = max(1, (int)$pagHadir['page'] - 1); ?>
                    <?php $nextHadir = min((int)$pagHadir['total_pages'], (int)$pagHadir['page'] + 1); ?>
                    <a class="btn btn-outline-secondary <?= (int)$pagHadir['page'] <= 1 ? 'disabled' : '' ?>" href="<?= $buildPageUrl(['page_hadir' => $prevHadir, 'tab_absensi' => 'hadir']) ?>">Sebelumnya</a>
                    <a class="btn btn-outline-secondary <?= (int)$pagHadir['page'] >= (int)$pagHadir['total_pages'] ? 'disabled' : '' ?>" href="<?= $buildPageUrl(['page_hadir' => $nextHadir, 'tab_absensi' => 'hadir']) ?>">Berikutnya</a>
                  </div>
                </div>
              <?php endif; ?>
            </div>
            <div class="tab-pane fade p-3 <?= $activeTab === 'belum' ? 'show active' : '' ?>" id="tab-belum-hadir" role="tabpanel" aria-labelledby="tab-belum-hadir-btn" tabindex="0">
              <div class="table-responsive">
                <table class="table table-sm table-hover mb-0 align-middle">
                  <thead class="table-light">
                    <tr>
                      <th style="width: 56px;">No</th>
                      <th>Nama</th>
                      <th class="text-end">Laporan</th>
                      <th class="text-end">Hari Hadir</th>
                      <th class="text-end">Hari Ini (Masuk | Pulang)</th>
                    </tr>
                  </thead>
                  <tbody><?= $renderAbsensiRows($belumHadirRows, $noStartBelumHadir) ?></tbody>
                </table>
              </div>
              <?php if (($pagBelumHadir['total_pages'] ?? 1) > 1): ?>
                <div class="d-flex justify-content-between align-items-center pt-3 mt-2 border-top">
                  <div class="small text-muted">Halaman <?= (int)($pagBelumHadir['page'] ?? 1) ?> dari <?= (int)($pagBelumHadir['total_pages'] ?? 1) ?></div>
                  <div class="btn-group btn-group-sm">
                    <?php $prevBelum = max(1, (int)$pagBelumHadir['page'] - 1); ?>
                    <?php $nextBelum = min((int)$pagBelumHadir['total_pages'], (int)$pagBelumHadir['page'] + 1); ?>
                    <a class="btn btn-outline-secondary <?= (int)$pagBelumHadir['page'] <= 1 ? 'disabled' : '' ?>" href="<?= $buildPageUrl(['page_belum_hadir' => $prevBelum, 'tab_absensi' => 'belum']) ?>">Sebelumnya</a>
                    <a class="btn btn-outline-secondary <?= (int)$pagBelumHadir['page'] >= (int)$pagBelumHadir['total_pages'] ? 'disabled' : '' ?>" href="<?= $buildPageUrl(['page_belum_hadir' => $nextBelum, 'tab_absensi' => 'belum']) ?>">Berikutnya</a>
                  </div>
                </div>
              <?php endif; ?>
            </div>
            <div class="tab-pane fade <?= $activeTab === 'piket' ? 'show active' : '' ?>" id="tab-piket-aktif" role="tabpanel" aria-labelledby="tab-piket-aktif-btn" tabindex="0">
              <div class="p-3 border-bottom small text-muted">
                Front Office • <?= esc(hari_tanggal(date('Y-m-d'))) ?>
              </div>
              <div class="p-3">
                <?php if (empty($piketAktifData['available'])): ?>
                  <div class="text-muted small">Modul/tabel jadwal piket belum tersedia di database.</div>
                <?php else: ?>
                  <div class="row g-3">
                    <?php
                      $renderSlot = static function (array $slot, bool $isCurrent): string {
                        ob_start();
                    ?>
                      <div class="col-12 col-md-6">
                        <div class="border rounded-4 p-3 h-100 bg-light">
                          <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="fw-semibold">
                              <?= $isCurrent ? 'Front Office' : 'Front Office' ?>
                            </div>
                            <?php if ($isCurrent): ?>
                              <span class="badge text-bg-success">Saat Ini</span>
                            <?php else: ?>
                              <span class="badge text-bg-secondary">Berikutnya</span>
                            <?php endif; ?>
                          </div>
                          <div class="small text-muted mb-2">
                            <?= esc($slot['nama_shift'] ?? '-') ?> • <?= esc($slot['label_tanggal'] ?? '-') ?>
                          </div>

                          <?php if (empty($slot['items'])): ?>
                            <div class="small text-muted">Belum ada petugas dijadwalkan.</div>
                          <?php else: ?>
                            <?php foreach (($slot['items'] ?? []) as $item): ?>
                              <div class="mb-2 pb-2 border-bottom">
                                <div class="fw-semibold"><?= esc($item['nama'] ?? '-') ?></div>
                                <div class="small text-muted"><?= esc($item['nama_jabatan'] ?? 'Tanpa jabatan') ?></div>
                                <?php if (!empty($item['keterangan'])): ?>
                                  <div class="small text-muted mt-1"><?= esc($item['keterangan']) ?></div>
                                <?php endif; ?>
                              </div>
                            <?php endforeach; ?>
                          <?php endif; ?>
                        </div>
                      </div>
                    <?php
                        return (string) ob_get_clean();
                      };
                    ?>

                    <?php if (!empty($frontOfficeCurrent)): ?>
                      <?= $renderSlot($frontOfficeCurrent, true) ?>
                    <?php endif; ?>
                    <?php if (!empty($frontOfficeNext)): ?>
                      <?= $renderSlot($frontOfficeNext, false) ?>
                    <?php endif; ?>

                    <div class="col-12 col-md-6">
                      <div class="border rounded-4 p-3 h-100 bg-light">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                          <div class="fw-semibold">PPID</div>
                          <span class="badge text-bg-info">Hari Ini</span>
                        </div>
                        <div class="small text-muted mb-2"><?= esc(hari_tanggal(date('Y-m-d'))) ?></div>

                        <?php if (empty($ppidItems)): ?>
                          <div class="small text-muted">Belum ada petugas PPID dijadwalkan.</div>
                        <?php else: ?>
                          <?php foreach ($ppidItems as $item): ?>
                            <div class="mb-2 pb-2 border-bottom">
                              <div class="fw-semibold"><?= esc($item['nama'] ?? '-') ?></div>
                              <div class="small text-muted"><?= esc($item['nama_jabatan'] ?? 'Tanpa jabatan') ?></div>
                              <?php if (!empty($item['keterangan'])): ?>
                                <div class="small text-muted mt-1"><?= esc($item['keterangan']) ?></div>
                              <?php endif; ?>
                            </div>
                          <?php endforeach; ?>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-lg-4 order-1 order-lg-2">
      <div class="ux-panel rounded-4 shadow-sm p-3">
        <?php
          $jabatanLevelEfektif = pegawai_jabatan_level_efektif();
          $hasMenuKhusus = in_array($jabatanLevelEfektif, ['pejabat_struktural', 'pimpinan'], true);
        ?>
        <?php if ($hasMenuKhusus): ?>
          <div class="ux-menu-shell">
            <button class="btn ux-toggle-btn w-100 d-lg-none mb-3 d-flex align-items-center justify-content-between"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#uxTools"
                    aria-expanded="false"
                    aria-controls="uxTools">
              <span>Layanan Pribadi / Menu Khusus</span>
              <i class="bi bi-chevron-down ux-arrow"></i>
            </button>
            <div class="collapse d-lg-block" id="uxTools">
              <ul class="nav nav-tabs mb-3" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="tab-layanan-btn" data-bs-toggle="tab" data-bs-target="#tab-layanan" type="button" role="tab" aria-controls="tab-layanan" aria-selected="true">
                    Layanan Pribadi
                  </button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="tab-khusus-btn" data-bs-toggle="tab" data-bs-target="#tab-khusus" type="button" role="tab" aria-controls="tab-khusus" aria-selected="false">
                    Menu Khusus
                  </button>
                </li>
              </ul>
              <div class="tab-content">
                <div class="tab-pane fade show active" id="tab-layanan" role="tabpanel" aria-labelledby="tab-layanan-btn" tabindex="0">
                  <div class="row text-center g-3">
                    <div class="col-6">
                      <a href="/absensi" class="text-decoration-none">
                        <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                          <i class="bi bi-clipboard-check fs-2 text-info"></i>
                          <div class="mt-2 small fw-semibold text-dark">Absensi</div>
                        </div>
                      </a>
                    </div>

                    <div class="col-6">
                      <a href="/laporan-harian" class="text-decoration-none">
                        <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                          <i class="bi bi-journal-text fs-2 text-warning"></i>
                          <div class="mt-2 small fw-semibold text-dark">Laporan Harian</div>
                        </div>
                      </a>
                    </div>

                    <div class="col-6">
                      <a href="/disposisi" class="text-decoration-none">
                        <div class="p-3 shadow-sm rounded-4 bg-white position-relative ux-flat-card">
                          <?php if ((int) ($disposisiBaruCount ?? 0) > 0): ?>
                            <span class="ux-badge"><?= (int) $disposisiBaruCount ?></span>
                          <?php endif; ?>
                          <i class="bi bi-share fs-2 text-primary"></i>
                          <div class="mt-2 small fw-semibold text-dark">Disposisi</div>
                        </div>
                      </a>
                    </div>
                    
                    <div class="col-6">
                      <a href="/cuti" class="text-decoration-none">
                        <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                          <i class="bi bi-calendar2-check fs-2 text-success"></i>
                          <div class="mt-2 small fw-semibold text-dark">Cuti</div>
                        </div>
                      </a>
                    </div>

                    <div class="col-6">
                      <a href="/perangkat-hp" class="text-decoration-none">
                        <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                          <i class="bi bi-phone fs-2 text-danger"></i>
                          <div class="mt-2 small fw-semibold text-dark">Perangkat HP</div>
                        </div>
                      </a>
                    </div>

                    <div class="col-6">
                      <a class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#modalPassword">
                        <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                          <i class="bi bi-shield-lock fs-2 text-secondary"></i>
                          <div class="mt-2 small fw-semibold text-dark">Password</div>
                        </div>
                      </a>
                    </div>

                    <div class="col-6">
                      <a href="/profil" class="text-decoration-none">
                        <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                          <i class="bi bi-person-circle fs-2 text-primary"></i>
                          <div class="mt-2 small fw-semibold text-dark">Profil</div>
                        </div>
                      </a>
                    </div>
                  </div>
                </div>
                <div class="tab-pane fade" id="tab-khusus" role="tabpanel" aria-labelledby="tab-khusus-btn" tabindex="0">
                  <div class="row text-center g-3">
                    <?php if ($jabatanLevelEfektif === "pejabat_struktural"): ?>
                    <div class="col-6">
                      <a href="/laporan-bawahan" class="text-decoration-none">
                        <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                          <i class="bi bi-journal-text fs-2 text-warning"></i>
                          <div class="mt-2 small fw-semibold text-dark">Laporan Bawahan</div>
                        </div>
                      </a>
                    </div>

                    <div class="col-6">
                      <a href="/absen-bawahan" class="text-decoration-none">
                        <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                          <i class="bi bi-clipboard-data fs-2 text-info"></i>
                          <div class="mt-2 small fw-semibold text-dark">Absen Bawahan</div>
                        </div>
                      </a>
                    </div>
                    <?php endif; ?>

                    <?php if ($jabatanLevelEfektif === "pejabat_struktural"): ?>
                    <div class="col-6">
                      <a href="/cuti/persetujuan" class="text-decoration-none">
                        <div class="p-3 shadow-sm rounded-4 bg-white position-relative ux-flat-card">
                          <?php if ((int) ($pendingCutiCount ?? 0) > 0): ?>
                            <span class="ux-badge"><?= (int) $pendingCutiCount ?></span>
                          <?php endif; ?>
                          <i class="bi bi-shield-lock fs-2 text-secondary"></i>
                          <div class="mt-2 small fw-semibold text-dark">Pertimbangan Cuti</div>
                        </div>
                      </a>
                    </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        <?php else: ?>
          <div class="ux-menu-shell">
            <button class="btn ux-toggle-btn w-100 d-lg-none mb-3 d-flex align-items-center justify-content-between"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#uxPersonalTools"
                    aria-expanded="false"
                    aria-controls="uxPersonalTools">
              <span>Layanan Pribadi</span>
              <i class="bi bi-chevron-down ux-arrow"></i>
            </button>
            <div class="mb-2 fw-bold d-none d-lg-block">Layanan Pribadi</div>
            <div class="collapse d-lg-block" id="uxPersonalTools">
              <div class="row text-center g-3">
                <div class="col-6">
                  <a href="/absensi" class="text-decoration-none">
                    <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                      <i class="bi bi-clipboard-check fs-2 text-info"></i>
                      <div class="mt-2 small fw-semibold text-dark">Absensi</div>
                    </div>
                  </a>
                </div>

                <div class="col-6">
                  <a href="/laporan-harian" class="text-decoration-none">
                    <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                      <i class="bi bi-journal-text fs-2 text-warning"></i>
                      <div class="mt-2 small fw-semibold text-dark">Laporan Harian</div>
                    </div>
                  </a>
                </div>

                <div class="col-6">
                  <a href="/disposisi" class="text-decoration-none">
                    <div class="p-3 shadow-sm rounded-4 bg-white position-relative ux-flat-card">
                      <?php if ((int) ($disposisiBaruCount ?? 0) > 0): ?>
                        <span class="ux-badge"><?= (int) $disposisiBaruCount ?></span>
                      <?php endif; ?>
                      <i class="bi bi-share fs-2 text-primary"></i>
                      <div class="mt-2 small fw-semibold text-dark">Disposisi</div>
                    </div>
                  </a>
                </div>
                
                <div class="col-6">
                  <a href="/cuti" class="text-decoration-none">
                    <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                      <i class="bi bi-calendar2-check fs-2 text-success"></i>
                      <div class="mt-2 small fw-semibold text-dark">Cuti</div>
                    </div>
                  </a>
                </div>

                <div class="col-6">
                  <a href="/perangkat-hp" class="text-decoration-none">
                    <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                      <i class="bi bi-phone fs-2 text-danger"></i>
                      <div class="mt-2 small fw-semibold text-dark">Perangkat HP</div>
                    </div>
                  </a>
                </div>

                <div class="col-6">
                  <a class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#modalPassword">
                    <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                      <i class="bi bi-shield-lock fs-2 text-secondary"></i>
                      <div class="mt-2 small fw-semibold text-dark">Password</div>
                    </div>
                  </a>
                </div>

                <div class="col-6">
                  <a href="/profil" class="text-decoration-none">
                    <div class="p-3 shadow-sm rounded-4 bg-white ux-flat-card">
                      <i class="bi bi-person-circle fs-2 text-primary"></i>
                      <div class="mt-2 small fw-semibold text-dark">Profil</div>
                    </div>
                  </a>
                </div>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
(() => {
  const trenSurat = <?= json_encode($chartTrenSurat ?? ['labels' => [], 'surat_masuk' => [], 'surat_keluar' => []], JSON_UNESCAPED_UNICODE) ?>;
  const pegawaiPerUnit = <?= json_encode($chartPegawaiPerUnit ?? ['labels' => [], 'values' => []], JSON_UNESCAPED_UNICODE) ?>;

  const elTren = document.getElementById('chartTrenSurat');
  if (elTren) {
    new Chart(elTren, {
      type: 'line',
      data: {
        labels: trenSurat.labels || [],
        datasets: [
          {
            label: 'Surat Masuk',
            data: trenSurat.surat_masuk || [],
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37,99,235,.18)',
            fill: true,
            tension: .35,
            pointRadius: 2
          },
          {
            label: 'Surat Keluar',
            data: trenSurat.surat_keluar || [],
            borderColor: '#dc2626',
            backgroundColor: 'rgba(220,38,38,.08)',
            fill: false,
            tension: .35,
            pointRadius: 2
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
      }
    });
  }

  const elUnit = document.getElementById('chartPegawaiPerUnit');
  if (elUnit) {
    new Chart(elUnit, {
      type: 'bar',
      data: {
        labels: pegawaiPerUnit.labels || [],
        datasets: [{
          label: 'Pegawai Aktif',
          data: pegawaiPerUnit.values || [],
          backgroundColor: '#0d6efd',
          borderRadius: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        indexAxis: 'y',
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
      }
    });
  }
})();

document.addEventListener('DOMContentLoaded', function () {
  const collapseIds = ['uxTools', 'uxPersonalTools'];

  collapseIds.forEach(function (id) {
    const target = document.getElementById(id);
    if (!target) return;

    const shell = target.closest('.ux-menu-shell');
    const arrow = shell ? shell.querySelector('.ux-arrow') : null;

    target.addEventListener('show.bs.collapse', function () {
      collapseIds.forEach(function (otherId) {
        if (otherId === id) return;
        const otherEl = document.getElementById(otherId);
        if (otherEl && otherEl.classList.contains('show')) {
          bootstrap.Collapse.getOrCreateInstance(otherEl).hide();
        }
      });
      if (shell) shell.classList.add('is-open');
      if (arrow) arrow.classList.add('rotate');
    });

    target.addEventListener('hide.bs.collapse', function () {
      if (shell) shell.classList.remove('is-open');
      if (arrow) arrow.classList.remove('rotate');
    });
  });
});
</script>
<?= $this->endSection() ?>
