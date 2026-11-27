<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
  .sm-head {
    background: linear-gradient(135deg, #0d5ca8 0%, #1783d1 58%, #56b9ff 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(13, 92, 168, 0.2);
  }
  .sm-head h5 { margin: 0; font-weight: 700; }
  .sm-head-sub { color: rgba(255,255,255,.9); }
</style>

<div class="sm-head d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <div>
    <h5 class="me-auto mb-1 d-inline-flex align-items-center gap-2">
      <i class="bi bi-journal-text"></i>
      <span>Laporan Harian Bawahan</span>
    </h5>
    <small class="sm-head-sub">Rekap laporan harian pegawai bawahan</small>
  </div>
  <small class="sm-head-sub">Total bawahan: <?= (int) ($totalBawahan ?? 0) ?> pegawai</small>
</div>

<?php
  $hariMap = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
  $bulanMap = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
  $formatHariTanggal = static function (?string $value) use ($hariMap, $bulanMap): array {
    if (empty($value)) {
      return ['-', '-'];
    }
    try {
      $dt = new DateTime($value);
    } catch (Throwable $e) {
      return [(string) $value, '-'];
    }
    $hari = $hariMap[(int) $dt->format('N')] ?? $dt->format('l');
    $tanggal = (int) $dt->format('j') . ' ' . ($bulanMap[(int) $dt->format('n')] ?? $dt->format('M')) . ' ' . $dt->format('Y');
    return [$hari, $tanggal];
  };
?>

<form method="get" class="row g-2 mb-3">
  <div class="col-md-3 col-6">
    <label class="form-label mb-1">Pegawai</label>
    <select name="pegawai_id" class="form-select select2" onchange="this.form.submit()">
      <option value="">Semua Pegawai Bawahan</option>
      <?php foreach (($pegawaiList ?? []) as $p): ?>
        <option value="<?= $p['id'] ?>" <?= ((string)($filterPegawai ?? '') === (string)$p['id']) ? 'selected' : '' ?>>
          <?= esc($p['nama']) ?> (<?= esc($p['nama_jabatan'] ?? '-') ?>)
        </option>
      <?php endforeach ?>
    </select>
  </div>

  <div class="col-md-3 col-6">
    <label class="form-label mb-1">Bulan</label>
    <select name="bulan" class="form-select" onchange="this.form.submit()">
      <?php
      $bulanList = [
          1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
          7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
      ];
      foreach ($bulanList as $num => $nama): ?>
        <option value="<?= $num ?>" <?= ((int)($bulan ?? date('m')) === $num) ? 'selected' : '' ?>>
          <?= $nama ?>
        </option>
      <?php endforeach ?>
    </select>
  </div>

  <div class="col-md-3 col-6">
    <label class="form-label mb-1">Tahun</label>
    <select name="tahun" class="form-select" onchange="this.form.submit()">
      <?php foreach (($tahunList ?? [date('Y')]) as $y): ?>
        <option value="<?= $y ?>" <?= ((int)($tahun ?? date('Y')) === (int)$y) ? 'selected' : '' ?>><?= $y ?></option>
      <?php endforeach; ?>
    </select>
  </div>
</form>

<div class="bg-white rounded shadow-sm p-3">
  <?php
    $queryParams = $_GET ?? [];
    $tabParam = (string) ($queryParams['tab'] ?? '');
    if ($tabParam === 'isi-laporan' || array_key_exists('page_laporanbawahan', $queryParams)) {
      $activeTab = 'isi-laporan';
    } elseif ($tabParam === 'statistik' || array_key_exists('page_statistik', $queryParams)) {
      $activeTab = 'statistik';
    } else {
      $activeTab = 'statistik';
    }
    $isStatistikActive = $activeTab === 'statistik';
    $isIsiActive = $activeTab === 'isi-laporan';
  ?>

  <ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link <?= $isStatistikActive ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#tabStatistik" type="button" role="tab" aria-selected="<?= $isStatistikActive ? 'true' : 'false' ?>">
        Statistik
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link <?= $isIsiActive ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#tabIsiLaporan" type="button" role="tab" aria-selected="<?= $isIsiActive ? 'true' : 'false' ?>">
        Isi Laporan
      </button>
    </li>
  </ul>

  <?php
    $statPag = $statistikPagination ?? ['page' => 1, 'per_page' => 10, 'total' => 0, 'total_pages' => 1];
    $statNo = ((int) ($statPag['page'] ?? 1) - 1) * (int) ($statPag['per_page'] ?? 10);
    $laporanPagerHtml = $pager->links('laporanbawahan', 'bootstrap');
    $laporanPagerHtml = preg_replace_callback(
      '/href="([^"]+)"/',
      static function (array $m): string {
        $href = html_entity_decode($m[1], ENT_QUOTES, 'UTF-8');
        $parts = parse_url($href);
        $path = $parts['path'] ?? '';
        $query = [];
        if (!empty($parts['query'])) {
          parse_str($parts['query'], $query);
        }
        $query['tab'] = 'isi-laporan';
        unset($query['page_statistik']);
        $newHref = $path . (empty($query) ? '' : ('?' . http_build_query($query)));
        return 'href="' . esc($newHref, 'attr') . '"';
      },
      $laporanPagerHtml
    );
  ?>

  <div class="tab-content">
    <div class="tab-pane fade <?= $isStatistikActive ? 'show active' : '' ?>" id="tabStatistik" role="tabpanel">
      <?php if (!empty($statistikBawahan)): ?>

        <div class="table-responsive bg-light rounded p-3 shadow-sm">
          <table class="table table-striped table-hover align-middle">
            <thead class="table-light text-center">
              <tr>
                <th width="60">No</th>
                <th>Pegawai</th>
                <th>Kepatuhan</th>
                <th>Hari Kerja</th>
                <th>Sudah Diisi</th>
                <th>Belum Diisi</th>
                <th>Tanggal Belum Diisi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($statistikBawahan as $s): ?>
                <?php
                  $badgeClass = 'bg-success';
                  if (($s['persen_terisi'] ?? 0) < 100 && ($s['persen_terisi'] ?? 0) >= 75) {
                    $badgeClass = 'bg-warning text-dark';
                  } elseif (($s['persen_terisi'] ?? 0) < 75) {
                    $badgeClass = 'bg-danger';
                  }
                ?>
                <tr>
                  <td class="text-center"><?= ++$statNo ?></td>
                  <td>
                    <div><?= esc($s['nama']) ?></div>
                    <small class="text-muted"><?= esc(($s['nama_jabatan'] ?? '-') . ' - ' . ($s['singkatan_unit'] ?? '-')) ?></small>
                  </td>
                  <td class="text-center"><span class="badge <?= $badgeClass ?>"><?= number_format((float) ($s['persen_terisi'] ?? 0), 1) ?>%</span></td>
                  <td class="text-center"><?= (int) ($s['target_hari_kerja'] ?? 0) ?></td>
                  <td class="text-center text-success"><?= (int) ($s['hari_terisi'] ?? 0) ?></td>
                  <td class="text-center text-danger"><?= (int) ($s['hari_belum_isi'] ?? 0) ?></td>
                  <td>
                    <?php if (!empty($s['tanggal_belum_isi'])): ?>
                      <div class="d-flex flex-wrap gap-1">
                        <?php foreach ($s['tanggal_belum_isi'] as $tgl): ?>
                          <span class="badge text-bg-light border"><?= esc($tgl['label']) ?></span>
                        <?php endforeach; ?>
                      </div>
                    <?php else: ?>
                      <span class="text-success small">Lengkap</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <?php if ((int) ($statPag['total_pages'] ?? 1) > 1): ?>
          <div class="d-flex justify-content-between align-items-center mt-3">
            <nav aria-label="Pagination Statistik Bawahan">
              <ul class="pagination pagination-sm mb-0">
                <?php
                  $statCurrent = (int) ($statPag['page'] ?? 1);
                  $statTotalPages = (int) ($statPag['total_pages'] ?? 1);
                  $prevPage = max(1, $statCurrent - 1);
                  $nextPage = min($statTotalPages, $statCurrent + 1);

                  $paramsPrev = array_merge($queryParams, ['page_statistik' => $prevPage, 'tab' => 'statistik']);
                  $paramsNext = array_merge($queryParams, ['page_statistik' => $nextPage, 'tab' => 'statistik']);
                  unset($paramsPrev['page_laporanbawahan'], $paramsNext['page_laporanbawahan']);
                ?>
                <li class="page-item <?= $statCurrent <= 1 ? 'disabled' : '' ?>">
                  <a class="page-link" href="<?= current_url() . '?' . http_build_query($paramsPrev) ?>">Previous</a>
                </li>
                <?php for ($i = 1; $i <= $statTotalPages; $i++): ?>
                  <?php
                    $paramsPage = array_merge($queryParams, ['page_statistik' => $i, 'tab' => 'statistik']);
                    unset($paramsPage['page_laporanbawahan']);
                  ?>
                  <li class="page-item <?= $i === $statCurrent ? 'active' : '' ?>">
                    <a class="page-link" href="<?= current_url() . '?' . http_build_query($paramsPage) ?>"><?= $i ?></a>
                  </li>
                <?php endfor; ?>
                <li class="page-item <?= $statCurrent >= $statTotalPages ? 'disabled' : '' ?>">
                  <a class="page-link" href="<?= current_url() . '?' . http_build_query($paramsNext) ?>">Next</a>
                </li>
              </ul>
            </nav>
            <small class="text-muted">Total: <?= (int) ($statPag['total'] ?? 0) ?> pegawai</small>
          </div>
        <?php endif; ?>
      <?php else: ?>
        <div class="alert alert-secondary mb-0">Belum ada data statistik untuk periode ini.</div>
      <?php endif; ?>
    </div>

    <div class="tab-pane fade <?= $isIsiActive ? 'show active' : '' ?>" id="tabIsiLaporan" role="tabpanel">
      <div class="table-responsive bg-light rounded p-3 shadow-sm">
        <table class="table table-striped table-hover align-middle text-center">
          <thead class="table-light">
            <tr>
              <th width="60">No</th>
              <th>Nama Pegawai</th>
              <th>Tanggal</th>
              <th>Catatan</th>
              <th>Output</th>
            </tr>
          </thead>

          <tbody>
          <?php if (!empty($laporan)): ?>
            <?php $no = 1 + (10 * (($pager->getCurrentPage('laporanbawahan') ?? 1) - 1)); ?>
            <?php foreach ($laporan as $row): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td class="text-start">
                  <div><?= esc($row['nama_pegawai'] ?? '-') ?></div>
                  <small class="text-muted"><?= esc(($row['nama_jabatan'] ?? '-') . ' - ' . ($row['singkatan_unit'] ?? '-')) ?></small>
                </td>
                <td>
                  <?php [$hariTgl, $tglSingkat] = $formatHariTanggal($row['tanggal'] ?? null); ?>
                  <div><?= esc($hariTgl) ?></div>
                  <div class="small text-muted"><?= esc($tglSingkat) ?></div>
                </td>
                <td class="text-start"><?= esc($row['catatan']) ?></td>
                <td class="text-start"><?= esc($row['output']) ?></td>
              </tr>
            <?php endforeach ?>
          <?php else: ?>
            <tr><td colspan="5" class="text-center text-muted py-3">Belum ada laporan bawahan pada periode ini</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-between align-items-center mt-3" id="laporanPagerWrap">
        <?= $laporanPagerHtml ?>
        <small class="text-muted">Total: <?= $pager->getTotal('laporanbawahan') ?> laporan</small>
      </div>
    </div>
  </div>
</div>

<script>
  (function () {
    document.querySelectorAll('[data-bs-toggle="tab"]').forEach((btn) => {
      btn.addEventListener('shown.bs.tab', function (event) {
        const target = event.target.getAttribute('data-bs-target');
        const tabValue = target === '#tabIsiLaporan' ? 'isi-laporan' : 'statistik';
        const next = new URL(window.location.href);
        next.searchParams.set('tab', tabValue);
        if (tabValue === 'statistik') {
          next.searchParams.delete('page_laporanbawahan');
        } else {
          next.searchParams.delete('page_statistik');
        }
        window.history.replaceState({}, '', next.toString());
      });
    });
  })();
</script>

<?= $this->endSection() ?>
