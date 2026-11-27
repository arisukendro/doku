<?= $this->extend('\\Modules\\Core\\Views\\layout\\master') ?>
<?= $this->section('content') ?>

<?= view('Modules\\DaftarInformasi\\Views\\permohonan\\_top_nav') ?>

<div class="row g-3 mb-3">
  <div class="col-12 col-xl-6">
    <div class="card h-100">
      <div class="card-body py-3">
        <div class="fw-semibold mb-2">Permohonan Informasi</div>
        <div class="d-flex flex-wrap gap-2">
          <span class="badge bg-danger">Diajukan: <?= (int) ($permohonanStatusCounts['diajukan'] ?? 0) ?></span>
          <span class="badge bg-warning text-dark">Diproses: <?= (int) ($permohonanStatusCounts['diproses'] ?? 0) ?></span>
          <span class="badge bg-success">Selesai: <?= (int) ($permohonanStatusCounts['selesai'] ?? 0) ?></span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-xl-6">
    <div class="card h-100">
      <div class="card-body py-3">
        <div class="fw-semibold mb-2">Broken Link</div>
        <div class="d-flex flex-wrap gap-2">
          <span class="badge bg-danger">Diajukan: <?= (int) ($linkStatusCounts['baru'] ?? 0) ?></span>
          <span class="badge bg-warning text-dark">Diproses: <?= (int) ($linkStatusCounts['ditinjau'] ?? 0) ?></span>
          <span class="badge bg-success">Selesai: <?= (int) ($linkStatusCounts['selesai'] ?? 0) ?></span>
        </div>
      </div>
    </div>
  </div>
</div>

<form method="get" class="bg-light border rounded p-3 mb-3">
  <div class="row g-2 align-items-end">
    <div class="col-md-10">
      <label class="form-label small text-muted mb-1">Pencarian</label>
      <input type="text" name="q" class="form-control" value="<?= esc($q ?? '') ?>" placeholder="No tiket / nama / email pemohon">
    </div>
    <div class="col-md-2 d-flex gap-2">
      <button class="btn btn-secondary w-100" type="submit"><i class="bi bi-search"></i></button>
      <a href="<?= site_url('permohonan-informasi') ?>" class="btn btn-outline-secondary w-100">Reset</a>
    </div>
  </div>
</form>

<ul class="nav nav-tabs mb-3" id="permohonanTab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="tab-permohonan" data-bs-toggle="tab" data-bs-target="#pane-permohonan" type="button" role="tab" aria-controls="pane-permohonan" aria-selected="true">
      Permohonan Informasi
    </button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="tab-link-report" data-bs-toggle="tab" data-bs-target="#pane-link-report" type="button" role="tab" aria-controls="pane-link-report" aria-selected="false">
      Laporan Broken Link
    </button>
  </li>
</ul>

<div class="tab-content">
  <div class="tab-pane fade show active" id="pane-permohonan" role="tabpanel" aria-labelledby="tab-permohonan" tabindex="0">
    <div class="card">
      <div class="card-header fw-bold">Permohonan Informasi Publik</div>
      <div class="table-responsive">
        <table class="table table-striped table-hover mb-0">
          <thead>
            <tr>
              <th>No Tiket</th>
              <th>Pemohon</th>
              <th>Tgl Permohonan</th>
              <th>Status</th>
              <th>Riwayat Proses Terakhir</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $today = date('Y-m-d'); ?>
            <?php if (!empty($permohonan)): ?>
              <?php foreach ($permohonan as $p): ?>
                <?php $rv = $riwayatTerbaru[(int) ($p['id'] ?? 0)] ?? null; ?>
                <?php
                  $tanggalInput = $p['created_at'] ?? null;
                  $isBaru = !empty($tanggalInput) && substr((string) $tanggalInput, 0, 10) === $today;
                ?>
                <tr>
                  <td>
                    <?= esc($p['nomor_permohonan'] ?? '-') ?>
                    <?php if ($isBaru): ?>
                      <span class="badge bg-danger ms-1">Baru</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div><?= esc($p['nama_pemohon'] ?? '-') ?></div>
                    <small class="text-muted"><?= esc($p['email'] ?? '-') ?></small>
                  </td>
                  <td><?= esc(!empty($p['created_at']) ? date('d M Y H:i', strtotime((string) $p['created_at'])) : '-') ?></td>
                  <?php
                    $statusPermohonan = strtolower(trim((string) ($p['status'] ?? '')));
                    $statusBadgeClass = match ($statusPermohonan) {
                      'selesai' => 'bg-success',
                      'diajukan' => 'bg-danger',
                      'diproses', 'proses' => 'bg-warning text-dark',
                      default => 'bg-secondary',
                    };
                    $statusLabel = $statusPermohonan === 'diproses' ? 'Proses' : ($p['status'] ?? '-');
                  ?>
                  <td><span class="badge <?= $statusBadgeClass ?>"><?= esc($statusLabel) ?></span></td>
                  <td>
                    <?php if ($rv): ?>
                      <div class="small">
                        <div><strong><?= esc($rv['processed_nama'] ?? '-') ?></strong></div>
                        <div class="text-muted"><?= esc($rv['status'] ?? '-') ?> - <?= esc(!empty($rv['created_at']) ? date('d M Y H:i', strtotime((string) $rv['created_at'])) : '-') ?></div>
                      </div>
                    <?php else: ?>
                      <span class="text-muted small">Belum ada riwayat proses</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center">
                    <a href="<?= site_url('permohonan-informasi/detil/' . (int) $p['id']) ?>" class="btn btn-sm btn-outline-primary">
                      <i class="bi bi-eye"></i>
                    </a>
                    <a href="<?= site_url('permohonan-informasi/edit/' . (int) $p['id']) ?>" class="btn btn-sm btn-outline-warning">
                      <i class="bi bi-pencil"></i>
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="6" class="text-center text-muted">Belum ada permohonan.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3">
        <?php if ($permohonanPager): ?>
          <div class="text-muted small">Total: <?= (int) $permohonanPager->getTotal('permohonan') ?></div>
          <?= $permohonanPager->links('permohonan', 'bootstrap') ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="tab-pane fade" id="pane-link-report" role="tabpanel" aria-labelledby="tab-link-report" tabindex="0">
    <div class="card">
      <div class="card-header fw-bold">Laporan Broken Link</div>
      <div class="table-responsive">
        <table class="table table-striped table-hover mb-0">
          <thead>
            <tr>
              <th>Dokumen</th>
              <th>Masalah</th>
              <th>Status</th>
              <th>Tindak Lanjut</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($laporanLink)): ?>
              <?php foreach ($laporanLink as $r): ?>
                <?php
                  $tanggalInput = $r['created_at'] ?? null;
                  $isBaru = !empty($tanggalInput) && substr((string) $tanggalInput, 0, 10) === $today;
                ?>
                <tr>
                  <td>
                    <div><?= esc($r['nama_dokumen'] ?? '-') ?></div>
                    <small class="text-muted"><?= esc($r['pelapor_nama'] ?? 'Anonim') ?></small>
                  </td>
                  <td><?= esc($r['jenis_masalah'] ?? '-') ?></td>
                  <td>
                    <span class="badge bg-secondary"><?= esc($r['status'] ?? '-') ?></span>
                    <?php if ($isBaru): ?>
                      <span class="badge bg-danger ms-1">Baru</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <form method="post" action="<?= site_url('daftar-informasi/laporan-link/update-status/' . (int) $r['id']) ?>" class="d-grid gap-1">
                      <?= csrf_field() ?>
                      <select name="status" class="form-select form-select-sm">
                        <?php foreach (['baru' => 'baru', 'ditinjau' => 'ditinjau', 'selesai' => 'selesai'] as $k => $v): ?>
                          <option value="<?= esc($k) ?>" <?= (string) ($r['status'] ?? '') === (string) $k ? 'selected' : '' ?>><?= esc(ucfirst($v)) ?></option>
                        <?php endforeach; ?>
                      </select>
                      <input type="text" name="catatan_admin" class="form-control form-control-sm" placeholder="Catatan" value="<?= esc($r['catatan_admin'] ?? '') ?>">
                      <button type="submit" class="btn btn-sm btn-outline-primary">Simpan</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="4" class="text-center text-muted">Belum ada laporan link.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3">
        <?php if ($laporanLinkPager): ?>
          <div class="text-muted small">Total: <?= (int) $laporanLinkPager->getTotal('broken_link') ?></div>
          <?= $laporanLinkPager->links('broken_link', 'bootstrap') ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const params = new URLSearchParams(window.location.search);
  const activeTab = params.get('tab');
  if (activeTab === 'broken_link') {
    const tab = document.querySelector('#tab-link-report');
    if (tab && window.bootstrap) bootstrap.Tab.getOrCreateInstance(tab).show();
  }

  document.querySelectorAll('.pagination a').forEach(function (link) {
    const url = new URL(link.href, window.location.origin);
    const group = url.searchParams.has('broken_link') ? 'broken_link' : 'permohonan';
    url.searchParams.set('tab', group);
    link.href = url.toString();
  });

  document.querySelectorAll('#permohonanTab button[data-bs-toggle="tab"]').forEach(function (tab) {
    tab.addEventListener('shown.bs.tab', function (event) {
      const group = event.target.id === 'tab-link-report' ? 'broken_link' : 'permohonan';
      const url = new URL(window.location.href);
      url.searchParams.set('tab', group);
      url.searchParams.delete(group === 'broken_link' ? 'permohonan' : 'broken_link');
      history.replaceState(null, '', url.toString());
    });
  });
});
</script>

<?= $this->endSection() ?>
