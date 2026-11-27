<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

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
  .sm-stat {
    background: #fff;
    border: 1px solid #e7edf7;
    border-radius: .75rem;
    padding: .75rem .9rem;
    height: 100%;
  }
  .sm-stat .label {
    font-size: .8rem;
    color: #607089;
  }
  .sm-stat .value {
    font-size: 1.2rem;
    font-weight: 700;
    color: #173b69;
    line-height: 1.2;
  }
</style>

<div class="perjadin-head mb-3">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <h5 class="me-auto mb-1">📝 Perjalanan Dinas</h5>
      <small class="perjadin-head-sub">Pengelolaan surat tugas, monitoring, dan dokumen perjalanan dinas</small>
    </div>
  
    <?php if ((string) session('level') === 'admin' || ((string) session('level') === 'operator' && has_app_role('operator_perjalanan_dinas'))): ?>
    <div class="d-flex gap-2 flex-wrap">
      <a href="<?= site_url('perjadin/create') ?>" class="btn btn-light">
        <i class="bi bi-plus-circle"></i> Baru
      </a>
      <a href="<?= site_url('pengaturan-surattugas') ?>" class="btn btn-outline-light">
        <i class="bi bi-gear"></i> Pengaturan
      </a>
      <a href="<?= site_url('menimbang') ?>" class="btn btn-outline-light">
        <i class="bi bi-card-list"></i> Klausul Menimbang
      </a>
      <a href="<?= site_url('perjadin/monitoring-filter') ?>"
        class="btn btn-outline-light">
        <i class="bi bi-calendar3"></i> Monitoring
      </a>
    </div>
     <?php endif ?>
  </div>
</div>

<div class="row g-2 mb-3">
  <?php
    $namaBulanIndo = [
      1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
      5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
      9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $bulanIniLabel = ($namaBulanIndo[(int) date('n')] ?? date('F')) . ' ' . date('Y');
  ?>
  <div class="col-md-3 col-6">
    <div class="sm-stat">
      <div class="label"><?= esc($bulanIniLabel) ?></div>
      <div class="value fs-6 fw-semibold text-dark">
        ST Sekretaris: <?= number_format((int) ($stats['bulan_ini_sekretaris'] ?? 0), 0, ',', '.') ?><br>
        ST Ketua: <?= number_format((int) ($stats['bulan_ini_ketua'] ?? 0), 0, ',', '.') ?>
      </div>
    </div>
  </div>
  <?php $tahunFilterLabel = (string) ($filters['tahun'] ?? date('Y')); ?>
  <div class="col-md-3 col-6">
    <div class="sm-stat">
      <div class="label">APBN</div>
      <div class="value"><?= number_format((int) ($stats['apbn'] ?? 0), 0, ',', '.') ?></div>
      <div class="text-muted mt-1" style="font-size:.75rem;">Tahun: <?= esc($tahunFilterLabel) ?></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="sm-stat">
      <div class="label">Pilgub</div>
      <div class="value"><?= number_format((int) ($stats['pilgub'] ?? 0), 0, ',', '.') ?></div>
      <div class="text-muted mt-1" style="font-size:.75rem;">Tahun: <?= esc($tahunFilterLabel) ?></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="sm-stat">
      <div class="label">Pilbup</div>
      <div class="value"><?= number_format((int) ($stats['pilbup'] ?? 0), 0, ',', '.') ?></div>
      <div class="text-muted mt-1" style="font-size:.75rem;">Tahun: <?= esc($tahunFilterLabel) ?></div>
    </div>
  </div>
</div>


<!-- FILTER -->
<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
  <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<div class="filter-content">
<?= view('Modules\Perjadin\Views\index_st_filter', ['filters' => $filters, 'tahunList' => $tahunList, 'tahunByJenis' => $tahunByJenis ?? [], 'request' => $request]) ?>
</div>

<!-- TABS -->
<?php
  $buildTabUrl = static function (string $targetTab): string {
    $q = $_GET;
    $q['tab'] = $targetTab;
    unset($q['tahun'], $q['page_apbn'], $q['page_pilgub'], $q['page_pilbup']);
    return '?' . http_build_query($q);
  };
?>
<ul class="nav nav-tabs mb-3">
  <li class="nav-item"><a class="nav-link <?= $activeTab == 'apbn' ? 'active' : '' ?>" href="<?= $buildTabUrl('apbn') ?>">APBN</a></li>
  <li class="nav-item"><a class="nav-link <?= $activeTab == 'pilgub' ? 'active' : '' ?>" href="<?= $buildTabUrl('pilgub') ?>">Pilgub</a></li>
  <li class="nav-item"><a class="nav-link <?= $activeTab == 'pilbup' ? 'active' : '' ?>" href="<?= $buildTabUrl('pilbup') ?>">Pilbup</a></li>
</ul>

<!-- TABS CONTENT -->
<div class="tab-content bg-light p-4 rounded border">
  <div class="tab-pane fade <?= $activeTab == 'apbn' ? 'show active' : '' ?>" id="tab-apbn">
    <?= view('Modules\Perjadin\Views\index_st_tabel', [
      'data' => $apbn,
      'filters' => $filters,
      'total' => $apbnTotal,
      'page' => $apbnPage,
      'totalPages' => $apbnTotalPages,
      'perPage' => $perPage,
      'pageKey' => 'page_apbn',
      'tab' => 'apbn',
      'request' => $request,
    ]) ?>
  </div>
  <div class="tab-pane fade <?= $activeTab == 'pilgub' ? 'show active' : '' ?>" id="tab-pilgub">
    <?= view('Modules\Perjadin\Views\index_st_tabel', [
      'data' => $pilgub,
      'filters' => $filters,
      'total' => $pilgubTotal,
      'page' => $pilgubPage,
      'totalPages' => $pilgubTotalPages,
      'perPage' => $perPage,
      'pageKey' => 'page_pilgub',
      'tab' => 'pilgub',
      'request' => $request,
    ]) ?>
  </div>
  <div class="tab-pane fade <?= $activeTab == 'pilbup' ? 'show active' : '' ?>" id="tab-pilbup">
    <?= view('Modules\Perjadin\Views\index_st_tabel', [
      'data' => $pilbup,
      'filters' => $filters,
      'total' => $pilbupTotal,
      'page' => $pilbupPage,
      'totalPages' => $pilbupTotalPages,
      'perPage' => $perPage,
      'pageKey' => 'page_pilbup',
      'tab' => 'pilbup',
      'request' => $request,
    ]) ?>
  </div>
</div>


<?= view('Modules\Perjadin\Views\index_modal') ?>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.bootstrap && bootstrap.Popover) {
        document.querySelectorAll('.js-spj-popover').forEach(function (el) {
            new bootstrap.Popover(el);
        });
    }

    var deleteModal = document.getElementById('deleteModal');
    if (!deleteModal) return;
    deleteModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var stId = button.getAttribute('data-id');
        var stNomor = button.getAttribute('data-nomor');

        // Isi teks nomor surat
        document.getElementById('stNomor').textContent = stNomor;

        // Set action form
        var form = document.getElementById('deleteForm');
        form.action = '<?= site_url("perjadin/delete") ?>/' + stId;

        // Kosongkan warning
        document.getElementById('deleteWarning').textContent = '';
    });
});
</script>
<?= $this->endSection() ?>
