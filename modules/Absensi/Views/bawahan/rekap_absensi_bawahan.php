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
      <i class="bi bi-check2-square"></i>
      <span>Absen Bawahan</span>
    </h5>
    <small class="sm-head-sub">Rekap absensi pegawai bawahan berdasarkan periode</small>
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

<div class="bg-white rounded shadow-sm p-3 mb-3">
  <form method="get" class="row g-2">
    <div class="col-md-3">
      <label class="form-label">Pegawai</label>
      <select name="pegawai_id" class="form-select select2" onchange="this.form.submit()">
        <option value="">Semua Pegawai Bawahan</option>
        <?php foreach (($pegawaiList ?? []) as $p): ?>
          <option value="<?= $p['id'] ?>" <?= ((string)($filterPegawai ?? '') === (string)$p['id']) ? 'selected' : '' ?>>
            <?= esc($p['nama']) ?> <?= isset($p['nama_jabatan']) ? '(' . esc($p['nama_jabatan']) . ')' : '' ?>
          </option>
        <?php endforeach ?>
      </select>
    </div>

    <div class="col-md-3">
      <label class="form-label">Dari Tanggal</label>
      <input type="date" name="tanggal_from" class="form-control" value="<?= esc($tanggal_from) ?>" onchange="this.form.submit()">
    </div>

    <div class="col-md-3">
      <label class="form-label">Sampai Tanggal</label>
      <input type="date" name="tanggal_to" class="form-control" value="<?= esc($tanggal_to) ?>" onchange="this.form.submit()">
    </div>

    <div class="col-md-3 d-flex align-items-end">
      <a href="<?= current_url() ?>" class="btn btn-link">Reset</a>
    </div>
  </form>
</div>

<div class="bg-white rounded shadow-sm p-3">
  <ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabStatistik" type="button" role="tab">
        Statistik
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabRiwayat" type="button" role="tab">
        Riwayat Absen
      </button>
    </li>
  </ul>

  <div class="tab-content">
    <div class="tab-pane fade show active" id="tabStatistik" role="tabpanel">
      <?php if (!empty($statistikBawahan)): ?>
        <div class="table-responsive bg-light rounded p-3 shadow-sm">
          <table class="table table-striped table-hover align-middle">
            <thead class="table-light text-center">
              <tr>
                <th width="60">No</th>
                <th>Pegawai</th>
                <th>Hari Kerja</th>
                <th>Hari Hadir</th>
                <th>Tidak Absen</th>
                <th>Cuti</th>
                <th>Terlambat</th>
                <th>Pulang Cepat</th>
                <th>Kepatuhan Laporan</th>
              </tr>
            </thead>
            <tbody>
              <?php $noStat = 1; ?>
              <?php foreach ($statistikBawahan as $row): ?>
                <?php $s = $row['stats'] ?? []; ?>
                <tr>
                  <td class="text-center"><?= $noStat++ ?></td>
                  <td>
                    <div><?= esc($row['nama'] ?? '-') ?></div>
                    <small class="text-muted"><?= esc(($row['nama_jabatan'] ?? '-') . ' - ' . ($row['singkatan_unit'] ?? '-')) ?></small>
                  </td>
                  <td class="text-center"><?= (int) ($s['hari_kerja'] ?? 0) ?></td>
                  <td class="text-center"><?= (int) ($s['hari_hadir'] ?? 0) ?></td>
                  <td class="text-center text-secondary"><?= (int) ($s['hari_tidak_absen'] ?? 0) ?></td>
                  <td class="text-center text-info"><?= (int) ($s['hari_cuti'] ?? 0) ?></td>
                  <td class="text-center text-danger"><?= (int) ($s['total_telat'] ?? 0) ?></td>
                  <td class="text-center text-warning"><?= (int) ($s['total_pulang_cepat'] ?? 0) ?></td>
                  <td class="text-center text-success">
                    <?= (int) ($s['persen_laporan'] ?? 0) ?>%
                    <span class="small text-muted">(<?= (int) ($s['laporan_terisi'] ?? 0) ?>)</span>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="alert alert-secondary mb-0">Belum ada data statistik pada periode ini.</div>
      <?php endif; ?>
    </div>

    <div class="tab-pane fade" id="tabRiwayat" role="tabpanel">
      <div class="table-responsive bg-light rounded p-3 shadow-sm">
        <table class="table table-striped table-hover align-middle">
          <thead class="table-light text-center">
              <tr>
                <th width="60" rowspan="2">No</th>
                <th rowspan="2">Nama Pegawai</th>
                <th rowspan="2">Hari / Tanggal</th>
                <th colspan="3">Masuk</th>
                <th colspan="4">Pulang</th>
              </tr>
              <tr>
                <th>Waktu</th>
                <th>Jarak</th>
                <th>Foto</th>
                <th>Waktu</th>
                <th>Pulang Awal</th>
                <th>Jarak</th>
                <th>Foto</th>
              </tr>
          </thead>
          <tbody>
            <?php if (!empty($rekap)): ?>
              <?php $no = 1 + (15 * (($pager->getCurrentPage('rekapbawahan') ?? 1) - 1)); ?>
              <?php foreach ($rekap as $r): ?>
                <tr>
                  <td class="text-center"><?= $no++ ?></td>
                  <td>
                    <div><?= esc($r['nama_pegawai'] ?? '-') ?></div>
                    <small class="text-muted"><?= esc(($r['nama_jabatan'] ?? '-') . ' - ' . ($r['singkatan_unit'] ?? '-')) ?></small>
                  </td>
                  <td class="text-center">
                    <?php [$hariTgl, $tglSingkat] = $formatHariTanggal($r['tanggal'] ?? null); ?>
                    <div><?= esc($hariTgl) ?></div>
                    <div class="small text-muted"><?= esc($tglSingkat) ?></div>
                  </td>
                  <td class="text-center"><?= !empty($r['jam_masuk']) ? esc(substr((string) $r['jam_masuk'], 0, 5)) : '-' ?></td>
                  <td class="text-center"><?= isset($r['jarak_masuk']) && $r['jarak_masuk'] !== null ? esc((string) $r['jarak_masuk']) . ' m' : '-' ?></td>
                  <td class="text-center">
                    <?php if (!empty($r['foto_masuk'])): ?>
                      <a href="<?= base_url((string) $r['foto_masuk']) ?>" target="_blank">
                        <img src="<?= base_url((string) $r['foto_masuk']) ?>" height="40" class="rounded border">
                      </a>
                    <?php else: ?>
                      <span class="text-muted">-</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center"><?= !empty($r['jam_pulang']) ? esc(substr((string) $r['jam_pulang'], 0, 5)) : '-' ?></td>
                  <td class="text-center"><?= isset($r['menit_pulang_cepat']) && $r['menit_pulang_cepat'] !== null ? esc((string) $r['menit_pulang_cepat']) . ' menit' : '-' ?></td>
                  <td class="text-center"><?= isset($r['jarak_pulang']) && $r['jarak_pulang'] !== null ? esc((string) $r['jarak_pulang']) . ' m' : '-' ?></td>
                  <td class="text-center">
                    <?php if (!empty($r['foto_pulang'])): ?>
                      <a href="<?= base_url((string) $r['foto_pulang']) ?>" target="_blank">
                        <img src="<?= base_url((string) $r['foto_pulang']) ?>" height="40" class="rounded border">
                      </a>
                    <?php else: ?>
                      <span class="text-muted">-</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="10" class="text-center text-muted py-3">Belum ada data pada periode ini</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-between align-items-center mt-3">
        <?= $pager->links('rekapbawahan', 'bootstrap') ?>
        <small class="text-muted">Total: <?= $pager->getTotal('rekapbawahan') ?> baris</small>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
