<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<div>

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

  <?php
    $detectOs = static function (array $device): string {
      $ua = strtolower((string) ($device['user_agent'] ?? ''));
      $platform = strtolower((string) ($device['platform'] ?? ''));

      if (str_contains($ua, 'android')) return 'Android';
      if (str_contains($ua, 'iphone') || str_contains($ua, 'ipad') || str_contains($ua, 'ipod')) return 'iOS';
      if (str_contains($ua, 'cros')) return 'Chrome OS';
      if (str_contains($ua, 'windows nt') || str_contains($platform, 'win')) return 'Windows';
      if (str_contains($ua, 'mac os x') || str_contains($platform, 'mac')) return 'Mac OS';
      if (str_contains($ua, 'linux') || str_contains($platform, 'linux')) return 'Linux';

      if ($platform !== '') return strtoupper((string) ($device['platform'] ?? '-'));
      return '-';
    };

    $hariMap = [
      1 => 'Senin',
      2 => 'Selasa',
      3 => 'Rabu',
      4 => 'Kamis',
      5 => 'Jumat',
      6 => 'Sabtu',
      7 => 'Minggu',
    ];
    $bulanMap = [
      1 => 'Jan',
      2 => 'Feb',
      3 => 'Mar',
      4 => 'Apr',
      5 => 'Mei',
      6 => 'Jun',
      7 => 'Jul',
      8 => 'Agu',
      9 => 'Sep',
      10 => 'Okt',
      11 => 'Nov',
      12 => 'Des',
    ];

    $formatDidaftarkan = static function (?string $value) use ($hariMap, $bulanMap): array {
      if (empty($value)) {
        return ['-', '-', '-'];
      }

      try {
        $dt = new DateTime($value);
      } catch (Throwable $e) {
        return [(string) $value, '-', '-'];
      }

      $hari = $hariMap[(int) $dt->format('N')] ?? $dt->format('l');
      $tanggal = (int) $dt->format('j') . ' ' . ($bulanMap[(int) $dt->format('n')] ?? $dt->format('M')) . ' ' . $dt->format('Y');
      $waktu = $dt->format('H:i');

      return [$hari, $tanggal, $waktu];
    };

    $currentPage = max(1, (int) ($pager->getCurrentPage('default') ?? 1));
    $perPage = max(1, (int) ($pager->getPerPage('default') ?? 10));
    $startNo = (($currentPage - 1) * $perPage) + 1;
  ?>

  <div class="sm-head mb-3">
      <div>
        <h5 class="mb-1 d-inline-flex align-items-center gap-2">
          <i class="bi bi-phone"></i>
          <span>Manajemen Perangkat Pegawai</span>
        </h5>
        <small class="sm-head-sub">Monitoring dan persetujuan perangkat login absensi</small>
      </div>
  </div>

  <!-- Filter Mobile Toggle -->
  <button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
    <i class="bi bi-funnel"></i> Filter Pencarian
  </button>

  <!-- Filter Form -->
  <div class="filter-content">
    <form method="get" class="bg-light border rounded p-3 mb-4 shadow-sm">
      <div class="row g-2 align-items-end">

        <div class="col-md-4 col-sm-12">
          <label class="form-label small text-muted mb-1">Kata kunci</label>
          <input type="text" name="q" class="form-control" placeholder="Cari nama atau device ID..."
                 value="<?= esc($q ?? '') ?>">
        </div>

        <div class="col-md-2 col-sm-6">
          <label class="form-label small text-muted mb-1">Status</label>
          <select name="status" class="form-select">
            <option value="">Semua Status</option>
            <option value="pending"  <?= ($status ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
            <option value="approved" <?= ($status ?? '') === 'approved' ? 'selected' : '' ?>>Approved</option>
            <option value="disabled" <?= ($status ?? '') === 'disabled' ? 'selected' : '' ?>>Disabled</option>
            <option value="rejected" <?= ($status ?? '') === 'rejected' ? 'selected' : '' ?>>Rejected</option>
          </select>
        </div>

        <div class="col-md-2 col-sm-6">
          <label class="form-label small text-muted mb-1">OS</label>
          <select name="os" class="form-select">
            <option value="">Semua OS</option>
            <option value="android" <?= ($os ?? '') === 'android' ? 'selected' : '' ?>>Android</option>
            <option value="ios" <?= ($os ?? '') === 'ios' ? 'selected' : '' ?>>iOS</option>
            <option value="windows" <?= ($os ?? '') === 'windows' ? 'selected' : '' ?>>Windows</option>
            <option value="macos" <?= ($os ?? '') === 'macos' ? 'selected' : '' ?>>Mac OS</option>
            <option value="linux" <?= ($os ?? '') === 'linux' ? 'selected' : '' ?>>Linux</option>
            <option value="chromeos" <?= ($os ?? '') === 'chromeos' ? 'selected' : '' ?>>Chrome OS</option>
          </select>
        </div>

        <div class="col-md-4 col-sm-12 d-flex gap-2">
          <button class="btn btn-secondary w-100">
            <i class="bi bi-search"></i> Terapkan
          </button>
          <a href="<?= site_url('admin/perangkat-pegawai') ?>" class="btn btn-outline-secondary w-100">Reset</a>
        </div>

      </div>
    </form>
  </div>


  <!-- TABLE -->
  <div class="table-responsive bg-light rounded p-3 shadow-sm">
    <table class="table table-striped table-hover align-middle mb-0">
      <thead class="table-light fw-semibold text-secondary">
        <tr>
            <th style="width: 56px;">No</th>
            <th>Pegawai</th>
            <th>OS</th>
            <th>Device ID</th>
            <th>User Agent</th>
            <th>Status</th>
            <th>Didaftarkan</th>
            <th class="text-nowrap" style="width:1%;">Aksi</th>
        </tr>
      </thead>

      <tbody>
        <?php if (!empty($devices)): ?>
          <?php foreach ($devices as $i => $d): ?>
          <tr>
            <td><?= $startNo + $i ?></td>
            <td>
              <div class="fw-semibold"><?= esc($d['nama_pegawai']) ?></div>
              <div class="small text-muted">
                <?= esc($d['nama_jabatan'] ?? '-') ?><?= !empty($d['singkatan_unit']) ? ' - ' . esc($d['singkatan_unit']) : '' ?>
              </div>
            </td>
            <td>
              <?php $osName = $detectOs($d); ?>
              <?php if (strtolower($osName) === 'android'): ?>
                <span class="badge bg-success-subtle text-success border border-success-subtle"><?= esc($osName) ?></span>
              <?php else: ?>
                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle"><?= esc($osName) ?></span>
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Non-Android</span>
              <?php endif; ?>
            </td>
            <td class="text-break"><?= esc($d['device_id']) ?></td>
            <td class="small text-muted text-break"><?= esc($d['user_agent']) ?></td>

            <td>
              <?php if ($d['status'] === 'pending'): ?>
                <span class="badge bg-warning text-dark">Pending</span>
              <?php elseif ($d['status'] === 'approved'): ?>
                <span class="badge bg-success">Approved</span>
              <?php elseif ($d['status'] === 'rejected'): ?>
                <span class="badge bg-danger">Rejected</span>
              <?php else: ?>
                <span class="badge bg-secondary">Disabled</span>
              <?php endif; ?>
            </td>

            <td>
              <?php [$hariDaftar, $tanggalDaftar, $waktuDaftar] = $formatDidaftarkan($d['created_at'] ?? null); ?>
              <div class="small fw-semibold"><?= esc($hariDaftar) ?></div>
              <div class="small"><?= esc($tanggalDaftar) ?></div>
              <div class="small text-muted"><?= esc($waktuDaftar) ?></div>
            </td>

            <td class="text-nowrap">
              <div class="d-flex gap-1 flex-wrap">

                <?php if ($d['status'] == 'pending'): ?>

                    <a href="<?= site_url('admin/device/approve/'.$d['id']) ?>"
                       class="btn btn-sm btn-outline-success">
                       <i class="bi bi-check-circle"></i>
                    </a>

                    <a href="<?= site_url('admin/device/reject/'.$d['id']) ?>"
                       onclick="return confirm('Tolak perangkat ini?')"
                       class="btn btn-sm btn-outline-danger">
                       <i class="bi bi-x-circle"></i>
                    </a>

                <?php elseif ($d['status'] == 'approved'): ?>

                    <a href="<?= site_url('admin/device/disable/'.$d['id']) ?>"
                       onclick="return confirm('Nonaktifkan perangkat ini?')"
                       class="btn btn-sm btn-outline-warning">
                       <i class="bi bi-lock-fill"></i>
                    </a>

                <?php elseif ($d['status'] == 'disabled'): ?>

                    <a href="<?= site_url('admin/device/approve/'.$d['id']) ?>"
                       onclick="return confirm('Aktifkan kembali perangkat ini?')"
                       class="btn btn-sm btn-outline-primary">
                       <i class="bi bi-unlock-fill"></i>
                    </a>

                <?php else: ?>
                    <span class="text-muted small">Tidak ada aksi</span>
                <?php endif; ?>

              </div>
            </td>

          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="8" class="text-center text-muted">Tidak ada data perangkat.</td>
          </tr>
        <?php endif; ?>
      </tbody>

    </table>
  </div>



  <!-- === PAGINATION === -->
  <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
    <div>
      <?= $pager->links('default', 'bootstrap') ?>
    </div>

    <div class="small text-muted">
      Total Data: <?= $pager->getTotal() ?>
    </div>
  </div>


</div>

<?= $this->endSection() ?>
