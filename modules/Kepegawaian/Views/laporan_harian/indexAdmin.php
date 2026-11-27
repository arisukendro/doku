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

<div class="sm-head d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
  <div>
    <h5 class="me-auto mb-1 d-inline-flex align-items-center gap-2">
      <i class="bi bi-journal-check"></i>
      <span>Laporan Harian Pegawai</span>
    </h5>
    <small class="sm-head-sub">Monitoring kepatuhan dan isi laporan harian pegawai</small>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= site_url('admin/laporan-harian/cetak') ?>" class="btn btn-outline-light ">
      <i class="bi bi-printer"></i> Cetak
    </a>

  </div>
</div>


<?php if (!empty($notif)): ?>
  <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <div><?= $notif ?></div>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>



<?php if (!empty($pegawaiBelumIsi)): ?>
<div class="alert alert-warning d-flex justify-content-between align-items-center">
    <div>
        <strong><?= count($pegawaiBelumIsi) ?> pegawai sekretariat</strong> belum mengisi laporan hari ini.
    </div>
    <button 
        class="btn btn-sm btn-outline-dark" 
        data-bs-toggle="modal" 
        data-bs-target="#modalBelumIsi">
        Lihat Daftar
    </button>
</div>
<?php else: ?>
<div class="alert alert-success">
    Semua pegawai sekretariat sudah mengisi laporan hari ini 👍
</div>
<?php endif; ?>


<form method="get" class="row g-2 mb-3 bg-light border rounded p-3 shadow-sm">
  <div class="col-md-3 col-6">
    <label class="form-label mb-1">Pegawai</label>
    <select name="pegawai_id" class="form-select select2" onchange="this.form.submit()">
      <option value="">Semua Pegawai Sekretariat</option>
      <?php foreach ($pegawaiList as $p): ?>
        <option value="<?= $p['id'] ?>" <?= ($filterPegawai == $p['id']) ? 'selected' : '' ?>>
          <?= $p['nama'] ?> (<?= $p['nama_jabatan'] ?? '-' ?>)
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
        <option value="<?= $num ?>" <?= ($bulan == $num) ? 'selected' : '' ?>>
          <?= $nama ?>
        </option>
      <?php endforeach ?>
    </select>
  </div>

  <div class="col-md-3 col-6">
    <label class="form-label mb-1">Tahun</label>
    <select name="tahun" class="form-select" onchange="this.form.submit()">
      <?php foreach ($tahunList as $y): ?>
        <option value="<?= $y ?>" <?= ($tahun == $y) ? 'selected' : '' ?>><?= $y ?></option>
      <?php endforeach; ?>
    </select>
  </div>
</form>

<div class="bg-white rounded shadow-sm p-3">
  <ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabStatistik" type="button" role="tab">
        Statistik Laporan
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabIsiLaporan" type="button" role="tab">
        Isi Laporan
      </button>
    </li>
  </ul>

  <div class="tab-content">
    <div class="tab-pane fade show active" id="tabStatistik" role="tabpanel">
      <?php if (!empty($statistikLaporanPegawai)): ?>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="mb-0 fw-bold text-dark">Statistik Laporan</h6>
          <small class="text-muted">
            Periode: <?= tanggal_indonesia($periodeAwalStatistik) ?> s.d. <?= tanggal_indonesia($periodeAkhirStatistik) ?>
          </small>
        </div>

        <div class="table-responsive bg-light rounded p-3 shadow-sm">
          <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="px-3 py-2 text-center" width="60">No</th>
                <th class="px-3 py-2">Pegawai</th>
                <th class="px-3 py-2 text-center">Kepatuhan</th>
                <th class="px-3 py-2 text-center">Hari Kerja</th>
                <th class="px-3 py-2 text-center">Sudah Diisi</th>
                <th class="px-3 py-2 text-center">Belum Diisi</th>
                <th class="px-3 py-2">Tanggal Belum Diisi</th>
              </tr>
            </thead>
            <tbody>
              <?php $statNo = 1 + (((int) ($statistikPagination['page'] ?? 1) - 1) * 10); ?>
              <?php foreach ($statistikLaporanPegawai as $s): ?>
                <?php
                  $badgeClass = 'bg-success';
                  if (($s['persen_terisi'] ?? 0) < 100 && ($s['persen_terisi'] ?? 0) >= 75) {
                    $badgeClass = 'bg-warning text-dark';
                  } elseif (($s['persen_terisi'] ?? 0) < 75) {
                    $badgeClass = 'bg-danger';
                  }
                ?>
                <tr>
                  <td class="text-center px-3"><?= $statNo++ ?></td>
                  <td class="px-3">
                    <div><?= esc($s['nama']) ?></div>
                    <small class="text-muted"><?= esc($s['nama_jabatan'] ?? '-') ?> - <?= esc($s['singkatan_unit'] ?? '-') ?></small>
                  </td>
                  <td class="text-center px-3"><span class="badge <?= $badgeClass ?>"><?= number_format((float) ($s['persen_terisi'] ?? 0), 1) ?>%</span></td>
                  <td class="text-center px-3"><?= (int) ($s['target_hari_kerja'] ?? 0) ?></td>
                  <td class="text-center text-success px-3"><?= (int) ($s['hari_terisi'] ?? 0) ?></td>
                  <td class="text-center text-danger px-3"><?= (int) ($s['hari_belum_isi'] ?? 0) ?></td>
                  <td class="px-3">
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
        <?php
          $sp = $statistikPagination ?? ['page' => 1, 'total_pages' => 1, 'total' => 0];
          $statPage = (int) ($sp['page'] ?? 1);
          $statTotalPages = (int) ($sp['total_pages'] ?? 1);
          $params = request()->getGet();
          unset($params['stat_page']);
          $baseQs = http_build_query($params);
          $baseUrl = current_url() . ($baseQs ? ('?' . $baseQs . '&') : '?');
        ?>
        <?php if ($statTotalPages > 1): ?>
          <div class="d-flex justify-content-between align-items-center mt-2">
            <small class="text-muted">Halaman <?= $statPage ?> dari <?= $statTotalPages ?> · Total <?= (int) ($sp['total'] ?? 0) ?> pegawai</small>
            <div class="btn-group btn-group-sm">
              <?php $prevStat = max(1, $statPage - 1); ?>
              <?php $nextStat = min($statTotalPages, $statPage + 1); ?>
              <a class="btn btn-outline-secondary <?= $statPage <= 1 ? 'disabled' : '' ?>" href="<?= $baseUrl ?>stat_page=<?= $prevStat ?>#tabStatistik">Sebelumnya</a>
              <a class="btn btn-outline-secondary <?= $statPage >= $statTotalPages ? 'disabled' : '' ?>" href="<?= $baseUrl ?>stat_page=<?= $nextStat ?>#tabStatistik">Berikutnya</a>
            </div>
          </div>
        <?php endif; ?>
      <?php else: ?>
        <div class="alert alert-secondary mb-0">Belum ada data statistik pada periode ini.</div>
      <?php endif; ?>
    </div>

    <div class="tab-pane fade" id="tabIsiLaporan" role="tabpanel">
      <div class="table-responsive bg-light rounded p-3 shadow-sm">
        <table class="table table-striped table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th width="60" class="text-center px-3 py-2">No</th>
              <th class="px-3 py-2">Nama Pegawai</th>
              <th class="px-3 py-2">Tanggal</th>
              <th class="px-3 py-2">Catatan</th>
              <th class="px-3 py-2">Output</th>
            </tr>
          </thead>

          <tbody>
          <?php if (!empty($laporan)): ?>
            <?php $no = 1 + (10 * (($pager->getCurrentPage('laporanharian') ?? 1) - 1)); ?>
            <?php foreach ($laporan as $row): ?>
              <tr>
                <td class="text-center px-3"><?= $no++ ?></td>
                <td class="px-3">
                  <div><?= esc($row['nama_pegawai'] ?? '-') ?></div>
                  <small class="text-muted"><?= esc($row['nama_jabatan'] ?? '-') ?> - <?= esc($row['singkatan_unit'] ?? '-') ?></small>
                </td>
                <td class="px-3">
                  <?= esc(nama_hari_indonesia($row['tanggal'])) ?>, <?= esc(tanggal_indonesia_mid($row['tanggal'])) ?>
                </td>
                <td class="px-3"><?= esc($row['catatan']) ?></td>
                <td class="px-3"><?= esc($row['output']) ?></td>
              </tr>
            <?php endforeach ?>
          <?php else: ?>
            <tr><td colspan="5" class="text-center text-muted py-3">Belum ada laporan bulan ini</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-between align-items-center mt-3">
        <?= $pager->links('laporanharian', 'bootstrap') ?>
        <small class="text-muted">Total: <?= $pager->getTotal('laporanharian') ?> laporan</small>
      </div>
    </div>
  </div>
</div>

<!-- Modal daftar pegawai belum isi -->
<div class="modal fade" id="modalBelumIsi" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header bg-warning">
        <h5 class="modal-title">Pegawai Belum Mengisi Laporan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <?php if (!empty($pegawaiBelumIsi)): ?>
          <ul class="list-group">
            <?php foreach ($pegawaiBelumIsi as $pg): ?>
              <li class="list-group-item">
                <strong><?= $pg['nama'] ?></strong> <br>
                <small><?= $pg['nama_jabatan'] ?? '-' ?></small>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="text-center text-muted">Semua pegawai sudah mengisi laporan.</p>
        <?php endif; ?>
      </div>

    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>


<script>
document.addEventListener('DOMContentLoaded', () => {
  const tabButtons = document.querySelectorAll('button[data-bs-toggle="tab"]');

  // Pertahankan hash sesuai tab aktif.
  tabButtons.forEach((btn) => {
    btn.addEventListener('shown.bs.tab', (event) => {
      const target = event.target.getAttribute('data-bs-target');
      if (target) {
        history.replaceState(null, '', target);
      }
    });
  });

  // Aktifkan tab dari hash URL saat reload.
  const initialHash = window.location.hash;
  if (initialHash) {
    const targetBtn = document.querySelector(`button[data-bs-target="${initialHash}"]`);
    if (targetBtn) {
      if (window.bootstrap && bootstrap.Tab) {
        bootstrap.Tab.getOrCreateInstance(targetBtn).show();
      } else {
        // Fallback tanpa API Bootstrap: paksa class tab aktif.
        document.querySelectorAll('button[data-bs-toggle="tab"]').forEach((btn) => {
          btn.classList.remove('active');
          btn.setAttribute('aria-selected', 'false');
        });
        document.querySelectorAll('.tab-pane').forEach((pane) => {
          pane.classList.remove('show', 'active');
        });
        targetBtn.classList.add('active');
        targetBtn.setAttribute('aria-selected', 'true');
        const targetPane = document.querySelector(initialHash);
        if (targetPane) {
          targetPane.classList.add('show', 'active');
        }
      }
    }
  }

  // Pagination di tab Isi Laporan harus tetap balik ke tab yang sama.
  const isiPagerLinks = document.querySelectorAll('a[href*="page_laporanharian="]');
  isiPagerLinks.forEach((link) => {
    const href = link.getAttribute('href') || '';
    if (!href) return;
    link.setAttribute('href', href.split('#')[0] + '#tabIsiLaporan');
  });

  const modalForm = document.getElementById('modalForm');
  if (modalForm) {
    modalForm.addEventListener('show.bs.modal', event => {
      const btn = event.relatedTarget;
      document.getElementById('form_id').value       = btn?.getAttribute('data-id') || '';
      document.getElementById('form_tanggal').value  = btn?.getAttribute('data-tanggal') || '';
      document.getElementById('form_catatan').value  = btn?.getAttribute('data-catatan') || '';
      document.getElementById('form_output').value   = btn?.getAttribute('data-output') || '';
    });
  }

  const modalDelete = document.getElementById('modalDelete');
  if (modalDelete) {
    modalDelete.addEventListener('show.bs.modal', event => {
      const btn = event.relatedTarget;
      document.getElementById('delete_id').value      = btn.getAttribute('data-id');
      document.getElementById('delete_tanggal').textContent = btn.getAttribute('data-tanggal');
    });
  }
});
</script>

<?= $this->endSection() ?>
