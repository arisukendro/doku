<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<?php
$activeTab = $activeTab ?? 'daftar';
$strukturData = $strukturData ?? [
  'trees' => [],
  'komisioner' => [],
  'unmapped' => [],
  'stats' => [
    'total_jabatan' => 0,
    'total_posisi' => 0,
    'total_pegawai_aktif' => 0,
    'posisi_kosong' => 0,
  ],
];
$stats = $strukturData['stats'];
?>

<style>
  .sk-head {
    background: linear-gradient(135deg, #0f6a45 0%, #1c9363 58%, #62c995 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(15, 106, 69, 0.2);
  }
  .sk-head h5 { margin: 0; font-weight: 700; }
  .sk-head-sub { color: rgba(255,255,255,.9); }

  /* Tabs */
  .jabatan-tabs .nav-link {
    font-weight: 600;
    color: #495057;
    border-radius: .55rem .55rem 0 0;
    padding: .6rem 1.05rem;
    display: inline-flex;
    align-items: center;
    gap: .45rem;
  }
  .jabatan-tabs .nav-link.active {
    color: #0f6a45;
    border-color: #dee2e6 #dee2e6 #fff;
    background-color: #fff;
  }

  /* Summary Cards & Legend */
  .str-stat-card {
    background: #fff;
    border: 1px solid #e5e9f0;
    border-radius: .75rem;
    padding: .75rem 1rem;
    display: flex;
    align-items: center;
    gap: .75rem;
    box-shadow: 0 2px 6px rgba(15, 23, 42, .04);
  }
  .str-stat-icon {
    width: 40px;
    height: 40px;
    border-radius: .6rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    flex-shrink: 0;
  }

  .str-toolbar {
    background: #fff;
    border: 1px solid #e5e9f0;
    border-radius: .75rem;
    padding: .75rem 1rem;
  }

  .str-canvas-wrap {
    background:
      radial-gradient(circle, rgba(15, 106, 69, 0.08) 1px, transparent 1px);
    background-size: 20px 20px;
    background-color: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: .85rem;
    padding: 1.5rem 1rem;
    overflow: auto;
    min-height: 420px;
    max-height: 75vh;
  }

  .str-zoom-stage {
    width: max-content;
    min-width: 100%;
    margin: 0 auto;
    transition: zoom .15s ease;
  }

  /* Komisioner Banner */
  .komisioner-band {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 1rem;
    margin-bottom: 1.75rem;
    padding-bottom: 1.25rem;
    border-bottom: 2px dashed rgba(15, 106, 69, .22);
  }

  /* CSS Org Chart Tree */
  .org-tree, .org-tree ul {
    padding-top: 22px;
    position: relative;
    display: flex;
    justify-content: center;
    margin: 0;
    padding-left: 0;
    list-style: none;
  }
  .org-tree {
    padding-top: 0;
  }
  .org-tree li {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    padding: 22px 8px 0 8px;
  }
  .org-tree > li {
    padding-top: 0;
  }

  /* Connector lines */
  .org-tree li::before,
  .org-tree li::after {
    content: '';
    position: absolute;
    top: 0;
    right: 50%;
    border-top: 2px solid #cbd5e1;
    width: 50%;
    height: 22px;
  }
  .org-tree li::after {
    right: auto;
    left: 50%;
    border-left: 2px solid #cbd5e1;
  }
  .org-tree > li::before,
  .org-tree > li::after {
    display: none;
  }
  .org-tree li:only-child::after,
  .org-tree li:only-child::before {
    display: none;
  }
  .org-tree li:only-child {
    padding-top: 0;
  }
  .org-tree > li:not(:only-child) {
    padding-top: 22px;
  }
  .org-tree li:first-child::before,
  .org-tree li:last-child::after {
    border: 0 none;
  }
  .org-tree li:last-child::before {
    border-right: 2px solid #cbd5e1;
    border-radius: 0 6px 0 0;
  }
  .org-tree li:first-child::after {
    border-radius: 6px 0 0 0;
  }
  .org-tree ul::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    border-left: 2px solid #cbd5e1;
    width: 0;
    height: 22px;
    transform: translateX(-1px);
  }
  .org-tree li.is-collapsed > ul {
    display: none;
  }

  /* Node Card */
  .org-node-card {
    width: 235px;
    background: #fff;
    border: 1px solid #dbe2ea;
    border-top: 4px solid #6c757d;
    border-radius: .7rem;
    padding: .65rem .75rem;
    box-shadow: 0 4px 12px rgba(15, 23, 42, .06);
    text-align: left;
    cursor: pointer;
    position: relative;
    transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
  }
  .org-node-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(15, 23, 42, .11);
    border-color: #1c9363;
  }
  .org-node-card.level-pimpinan { border-top-color: #0d6efd; }
  .org-node-card.level-pejabat_struktural { border-top-color: #f59e0b; }
  .org-node-card.level-fungsional { border-top-color: #0dcaf0; }
  .org-node-card.level-pelaksana { border-top-color: #6c757d; }
  .org-node-card.is-kosong {
    border-color: #f59e0b;
    background: #fffbeb;
  }
  .org-node-card.is-match {
    outline: 3px solid #198754;
    outline-offset: 2px;
    box-shadow: 0 0 0 6px rgba(25, 135, 84, .18);
  }
  .org-node-card.is-dimmed {
    opacity: .35;
  }

  .org-node-title {
    font-weight: 700;
    font-size: .875rem;
    line-height: 1.25;
    color: #1e293b;
  }
  .org-node-unit {
    font-size: .76rem;
    color: #0f6a45;
    font-weight: 600;
    margin-top: .2rem;
  }
  .org-node-people {
    margin-top: .45rem;
    padding-top: .4rem;
    border-top: 1px dashed #e2e8f0;
    font-size: .75rem;
  }
  .org-person-item {
    display: flex;
    align-items: center;
    gap: .3rem;
    color: #334155;
    line-height: 1.3;
    margin-bottom: .18rem;
  }
  .org-person-item:last-child { margin-bottom: 0; }

  .org-collapse-btn {
    position: absolute;
    bottom: -11px;
    left: 50%;
    transform: translateX(-50%);
    width: 22px;
    height: 22px;
    border-radius: 50%;
    border: 1px solid #cbd5e1;
    background: #fff;
    color: #334155;
    font-size: .7rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    z-index: 2;
    box-shadow: 0 2px 4px rgba(0,0,0,.08);
  }
  .org-collapse-btn:hover {
    background: #0f6a45;
    color: #fff;
    border-color: #0f6a45;
  }

  /* List Tree Mode */
  .hier-list, .hier-list ul {
    list-style: none;
    padding-left: 1.35rem;
    margin: 0;
  }
  .hier-list { padding-left: 0; }
  .hier-list ul {
    border-left: 2px dashed #cbd5e1;
    margin-left: .65rem;
    padding-left: 1rem;
  }
  .hier-row {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-left: 4px solid #6c757d;
    border-radius: .6rem;
    padding: .55rem .8rem;
    margin-bottom: .45rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .75rem;
    flex-wrap: wrap;
    cursor: pointer;
    transition: border-color .15s ease, box-shadow .15s ease;
  }
  .hier-row:hover {
    border-color: #1c9363;
    box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
  }
  .hier-row.level-pimpinan { border-left-color: #0d6efd; }
  .hier-row.level-pejabat_struktural { border-left-color: #f59e0b; }
  .hier-row.level-fungsional { border-left-color: #0dcaf0; }
  .hier-row.level-pelaksana { border-left-color: #6c757d; }
  .hier-row.is-match { outline: 2px solid #198754; }
  .hier-row.is-dimmed { opacity: .35; }

  /* Dark Mode */
  [data-bs-theme="dark"] .jabatan-tabs .nav-link { color: #cbd5e1; }
  [data-bs-theme="dark"] .jabatan-tabs .nav-link.active {
    color: #62c995;
    background-color: #1e293b;
    border-color: #334155 #334155 #1e293b;
  }
  [data-bs-theme="dark"] .str-stat-card,
  [data-bs-theme="dark"] .str-toolbar,
  [data-bs-theme="dark"] .org-node-card,
  [data-bs-theme="dark"] .hier-row {
    background: #1e293b;
    border-color: #334155;
    color: #e2e8f0;
  }
  [data-bs-theme="dark"] .org-node-card.is-kosong {
    background: rgba(245, 158, 11, .12);
    border-color: #f59e0b;
  }
  [data-bs-theme="dark"] .org-node-title { color: #f1f5f9; }
  [data-bs-theme="dark"] .org-node-unit { color: #62c995; }
  [data-bs-theme="dark"] .org-node-people { border-top-color: #334155; }
  [data-bs-theme="dark"] .org-person-item { color: #cbd5e1; }
  [data-bs-theme="dark"] .str-canvas-wrap {
    background-color: #0f172a;
    border-color: #334155;
    background-image: radial-gradient(circle, rgba(98, 201, 149, 0.14) 1px, transparent 1px);
  }
  [data-bs-theme="dark"] .org-tree li::before,
  [data-bs-theme="dark"] .org-tree li::after,
  [data-bs-theme="dark"] .org-tree ul::before,
  [data-bs-theme="dark"] .hier-list ul {
    border-color: #475569;
  }
  [data-bs-theme="dark"] .org-collapse-btn {
    background: #1e293b;
    border-color: #475569;
    color: #e2e8f0;
  }
</style>

<div class="sk-head d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
  <div>
    <h5 class="mb-1 d-inline-flex align-items-center gap-2">
      <i class="bi bi-diagram-3"></i>
      <span>Daftar &amp; Struktur Jabatan</span>
    </h5>
    <small class="sk-head-sub">Master jabatan dan visualisasi hierarki struktur organisasi pegawai</small>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= site_url('admin/pengaturan-struktur') ?>" class="btn btn-light">
      <i class="bi bi-sliders"></i> Pengaturan Struktur
    </a>

    <button class="btn btn-light"
            data-bs-toggle="modal"
            data-bs-target="#modalForm">
      <i class="bi bi-plus-circle"></i> Baru
    </button>
  </div>
</div>

<!-- Nav Tabs -->
<ul class="nav nav-tabs jabatan-tabs mb-3" id="jabatanTabs" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link <?= $activeTab === 'daftar' ? 'active' : '' ?>"
            id="tab-daftar-btn"
            data-bs-toggle="tab"
            data-bs-target="#tab-daftar"
            data-tab-name="daftar"
            type="button"
            role="tab"
            aria-controls="tab-daftar"
            aria-selected="<?= $activeTab === 'daftar' ? 'true' : 'false' ?>">
      <i class="bi bi-table"></i>
      <span>Daftar Jabatan</span>
    </button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link <?= $activeTab === 'struktur' ? 'active' : '' ?>"
            id="tab-struktur-btn"
            data-bs-toggle="tab"
            data-bs-target="#tab-struktur"
            data-tab-name="struktur"
            type="button"
            role="tab"
            aria-controls="tab-struktur"
            aria-selected="<?= $activeTab === 'struktur' ? 'true' : 'false' ?>">
      <i class="bi bi-diagram-3-fill"></i>
      <span>Visualisasi Struktur</span>
      <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
        <?= (int) ($stats['total_posisi'] ?? 0) ?>
      </span>
    </button>
  </li>
</ul>

<div class="tab-content" id="jabatanTabsContent">
  <!-- TAB 1: DAFTAR JABATAN -->
  <div class="tab-pane fade <?= $activeTab === 'daftar' ? 'show active' : '' ?>"
       id="tab-daftar"
       role="tabpanel"
       aria-labelledby="tab-daftar-btn">

    <button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
      <i class="bi bi-funnel"></i> Filter Pencarian
    </button>

    <div class="filter-content">
      <form method="get" action="<?= site_url('admin/jabatan') ?>" class="bg-light border rounded p-3 mb-4 shadow-sm">
        <div class="row g-2 align-items-end">
          <div class="col-12 col-md-5">
            <label class="form-label small text-muted mb-1">Kelompok</label>
            <select name="kelompok" class="form-select">
              <option value="">Semua Kelompok</option>
              <option value="komisioner" <?= ($kelompok ?? '') === 'komisioner' ? 'selected' : '' ?>>Komisioner</option>
              <option value="sekretariat" <?= ($kelompok ?? '') === 'sekretariat' ? 'selected' : '' ?>>Sekretariat</option>
            </select>
          </div>
          <div class="col-12 col-md-4 d-flex gap-2">
            <button class="btn btn-secondary w-100" type="submit">
              <i class="bi bi-search"></i> Terapkan
            </button>
            <a href="<?= site_url('admin/jabatan') ?>" class="btn btn-outline-secondary w-100">Reset</a>
          </div>
        </div>
      </form>
    </div>

    <!-- Tabel Data Jabatan -->
    <div class="table-responsive bg-light rounded p-3 shadow-sm">
      <table class="table table-striped table-hover align-middle mb-0">
        <thead class="bg-light fw-semibold text-secondary">
          <tr>
            <th class="px-3 py-2">#</th>
            <th class="px-3 py-2">Nama Jabatan</th>
            <th class="px-3 py-2">Kelompok</th>
            <th class="px-3 py-2">Level</th>
            <th class="px-3 py-2">Urutan</th>
            <th class="px-3 py-2 text-center" style="width:120px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1 + ($pager->getCurrentPage('jabatan') - 1) * $pager->getPerPage('jabatan'); ?>
          <?php if (!empty($jabatan)): ?>
            <?php foreach ($jabatan as $j): ?>
              <tr>
                <td class="px-3"><?= $no++ ?></td>
                <td class="px-3"><?= esc($j['nama']) ?></td>
                <td class="px-3">
                  <span class="badge bg-<?= $j['kelompok'] === 'komisioner' ? 'danger' : 'success' ?>">
                    <?= ucfirst($j['kelompok']) ?>
                  </span>
                </td>
                <td class="px-3">
                  <?php
                    $label = [
                      'pimpinan' => 'primary',
                      'pejabat_struktural' => 'warning',
                      'fungsional' => 'info',
                      'pelaksana' => 'secondary'
                    ];
                  ?>
                  <span class="badge bg-<?= $label[$j['level']] ?? 'light' ?>">
                    <?= ucwords(str_replace('_', ' ', $j['level'])) ?>
                  </span>
                </td>
                <td class="px-3"><?= esc($j['urutan']) ?></td>
                <td class="px-3 text-center text-nowrap">
                  <button class="btn btn-sm btn-outline-warning"
                          data-bs-toggle="modal"
                          data-bs-target="#modalForm"
                          data-id="<?= $j['id'] ?>"
                          data-nama="<?= esc($j['nama']) ?>"
                          data-kelompok="<?= esc($j['kelompok']) ?>"
                          data-level="<?= esc($j['level']) ?>"
                          data-urutan="<?= esc($j['urutan']) ?>">
                    <i class="bi bi-pencil"></i>
                  </button>

                  <button class="btn btn-sm btn-outline-danger"
                          data-bs-toggle="modal"
                          data-bs-target="#modalDelete"
                          data-id="<?= $j['id'] ?>"
                          data-nama="<?= esc($j['nama']) ?>">
                    <i class="bi bi-trash"></i>
                  </button>
                </td>
              </tr>
            <?php endforeach ?>
          <?php else: ?>
            <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada data jabatan</td></tr>
          <?php endif ?>
        </tbody>
      </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
      <div><?= $pager->links('admin/jabatan', 'bootstrap') ?></div>
      <div class="small text-muted">Total Data: <?= $pager->getTotal('jabatan') ?></div>
    </div>
  </div>

  <!-- TAB 2: VISUALISASI STRUKTUR -->
  <div class="tab-pane fade <?= $activeTab === 'struktur' ? 'show active' : '' ?>"
       id="tab-struktur"
       role="tabpanel"
       aria-labelledby="tab-struktur-btn">

    <!-- Ringkasan -->
    <div class="row g-2 mb-3">
      <div class="col-6 col-lg-3">
        <div class="str-stat-card">
          <div class="str-stat-icon bg-primary-subtle text-primary"><i class="bi bi-briefcase"></i></div>
          <div>
            <div class="small text-muted">Master Jabatan</div>
            <div class="fw-bold fs-5"><?= (int) ($stats['total_jabatan'] ?? 0) ?></div>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="str-stat-card">
          <div class="str-stat-icon bg-success-subtle text-success"><i class="bi bi-diagram-3"></i></div>
          <div>
            <div class="small text-muted">Posisi Terstruktur</div>
            <div class="fw-bold fs-5"><?= (int) ($stats['total_posisi'] ?? 0) ?></div>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="str-stat-card">
          <div class="str-stat-icon bg-info-subtle text-info"><i class="bi bi-people"></i></div>
          <div>
            <div class="small text-muted">Pegawai Aktif</div>
            <div class="fw-bold fs-5"><?= (int) ($stats['total_pegawai_aktif'] ?? 0) ?></div>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="str-stat-card">
          <div class="str-stat-icon <?= ($stats['posisi_kosong'] ?? 0) > 0 ? 'bg-warning-subtle text-warning' : 'bg-secondary-subtle text-secondary' ?>">
            <i class="bi bi-exclamation-triangle"></i>
          </div>
          <div>
            <div class="small text-muted">Struktural Kosong</div>
            <div class="fw-bold fs-5"><?= (int) ($stats['posisi_kosong'] ?? 0) ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Toolbar Kontrol Visualisasi -->
    <div class="str-toolbar mb-3">
      <div class="row g-2 align-items-center">
        <div class="col-12 col-md-4 col-lg-3">
          <div class="input-group input-group-sm">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" id="strSearchInput" class="form-control" placeholder="Cari jabatan, unit, atau pegawai...">
            <button class="btn btn-outline-secondary" type="button" id="strSearchClear" title="Bersihkan">
              <i class="bi bi-x-lg"></i>
            </button>
          </div>
        </div>
        <div class="col-6 col-md-3 col-lg-2">
          <select id="strKelompokFilter" class="form-select form-select-sm">
            <option value="all">Semua Kelompok</option>
            <option value="komisioner">Komisioner</option>
            <option value="sekretariat">Sekretariat</option>
          </select>
        </div>
        <div class="col-6 col-md-5 col-lg-3">
          <div class="btn-group btn-group-sm w-100" role="group" aria-label="Mode Tampilan">
            <button type="button" class="btn btn-success active" id="btnModeChart">
              <i class="bi bi-diagram-3"></i> Bagan Pohon
            </button>
            <button type="button" class="btn btn-outline-success" id="btnModeList">
              <i class="bi bi-list-nested"></i> Daftar Hierarki
            </button>
          </div>
        </div>
        <div class="col-12 col-lg-4 d-flex justify-content-lg-end gap-2 flex-wrap">
          <div class="btn-group btn-group-sm" id="strZoomGroup" role="group" aria-label="Zoom">
            <button type="button" class="btn btn-outline-secondary" id="btnZoomOut" title="Perkecil">
              <i class="bi bi-zoom-out"></i>
            </button>
            <button type="button" class="btn btn-outline-secondary" id="btnZoomReset" title="Reset Zoom">
              <span id="zoomLabel">100%</span>
            </button>
            <button type="button" class="btn btn-outline-secondary" id="btnZoomIn" title="Perbesar">
              <i class="bi bi-zoom-in"></i>
            </button>
          </div>
          <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn btn-outline-secondary" id="btnExpandAll" title="Buka Semua Cabang">
              <i class="bi bi-arrows-expand"></i> Buka
            </button>
            <button type="button" class="btn btn-outline-secondary" id="btnCollapseAll" title="Tutup Cabang">
              <i class="bi bi-arrows-collapse"></i> Tutup
            </button>
          </div>
        </div>
      </div>

      <!-- Legenda -->
      <div class="d-flex flex-wrap align-items-center gap-3 mt-2 pt-2 border-top small text-muted">
        <span class="fw-semibold">Legenda:</span>
        <span class="d-inline-flex align-items-center gap-1"><span class="badge bg-primary">&nbsp;</span> Pimpinan</span>
        <span class="d-inline-flex align-items-center gap-1"><span class="badge bg-warning">&nbsp;</span> Pejabat Struktural</span>
        <span class="d-inline-flex align-items-center gap-1"><span class="badge bg-info">&nbsp;</span> Fungsional</span>
        <span class="d-inline-flex align-items-center gap-1"><span class="badge bg-secondary">&nbsp;</span> Pelaksana</span>
        <span class="d-inline-flex align-items-center gap-1"><span class="badge bg-warning text-dark">Plt/Plh</span> Pelaksana Tugas</span>
        <span class="ms-auto fst-italic d-none d-md-inline">Klik kartu jabatan untuk melihat detail pejabat &amp; pegawai</span>
      </div>
    </div>

    <!-- Canvas Visualisasi -->
    <div class="str-canvas-wrap" id="strCanvasWrap">
      <div class="str-zoom-stage" id="strZoomStage">
        <!-- Komisioner / Pimpinan -->
        <div id="komisionerSection" class="komisioner-band" style="<?= empty($strukturData['komisioner']) ? 'display:none;' : '' ?>"></div>

        <!-- Tree Bagan Pohon -->
        <div id="orgChartContainer"></div>

        <!-- Mode Daftar Hierarki -->
        <div id="orgListContainer" class="d-none"></div>
      </div>
    </div>

    <!-- Jabatan belum masuk pengaturan_struktur -->
    <?php if (!empty($strukturData['unmapped'])): ?>
      <div class="alert alert-light border mt-3 mb-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="small">
          <strong><i class="bi bi-info-circle text-primary"></i> Jabatan Belum Terpetakan di Pengaturan Struktur:</strong>
          <?php foreach ($strukturData['unmapped'] as $u): ?>
            <span class="badge bg-secondary-subtle text-secondary border ms-1">
              <?= esc($u['nama']) ?> (<?= (int) $u['pegawai_count'] ?> pegawai)
            </span>
          <?php endforeach; ?>
        </div>
        <a href="<?= site_url('admin/pengaturan-struktur') ?>" class="btn btn-sm btn-outline-primary">
          <i class="bi bi-sliders"></i> Atur Relasi
        </a>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Modal Detail Node Struktur -->
<div class="modal fade" id="modalStrukturDetail" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title mb-0" id="detail-jabatan-nama">-</h5>
          <small class="text-muted" id="detail-unit-nama">-</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="d-flex flex-wrap gap-2 mb-3" id="detail-badges"></div>

        <div class="mb-3 small">
          <div class="text-muted">Atasan Langsung:</div>
          <div class="fw-semibold" id="detail-atasan">-</div>
        </div>

        <div class="mb-3">
          <div class="fw-semibold small text-muted mb-1">Pegawai Definitif Aktif</div>
          <div id="detail-pegawai-list" class="list-group list-group-flush border rounded"></div>
        </div>

        <div id="detail-plt-wrap" class="d-none">
          <div class="fw-semibold small text-muted mb-1">Pelaksana Tugas (Plt. / Plh.) Aktif</div>
          <div id="detail-plt-list" class="list-group list-group-flush border rounded"></div>
        </div>
      </div>
      <div class="modal-footer justify-content-between">
        <a href="<?= site_url('admin/pengaturan-struktur') ?>" class="btn btn-sm btn-outline-success">
          <i class="bi bi-sliders"></i> Kelola di Pengaturan Struktur
        </a>
        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah/Edit Jabatan -->
<div class="modal fade" id="modalForm" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('admin/jabatan/store') ?>" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="jabatan-id">

      <div class="modal-header">
        <h5 class="modal-title">Form Jabatan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Kelompok</label>
          <select name="kelompok" id="jabatan-kelompok" class="form-select" required>
            <option value="">- Pilih Kelompok -</option>
            <option value="komisioner">Komisioner</option>
            <option value="sekretariat">Sekretariat</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Nama Jabatan</label>
          <input type="text" name="nama" id="jabatan-nama" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Level Jabatan</label>
          <select name="level" id="jabatan-level" class="form-select" required>
            <option value="pimpinan">Pimpinan</option>
            <option value="pejabat_struktural">Pejabat Struktural</option>
            <option value="fungsional">Fungsional</option>
            <option value="pelaksana" selected>Pelaksana</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Urutan Tampil</label>
          <input type="number" name="urutan" id="jabatan-urutan" class="form-control" value="0" min="0">
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">💾 Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="modalDelete" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" id="formDelete" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Konfirmasi Hapus</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Apakah Anda yakin ingin menghapus jabatan berikut?</p>
        <div class="alert alert-light border text-center">
          <strong id="delete-nama">-</strong>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger">Hapus</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  // Modal Tambah/Edit
  const modal = document.getElementById('modalForm');
  modal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const nama = button.getAttribute('data-nama');
    const kelompok = button.getAttribute('data-kelompok');
    const level = button.getAttribute('data-level');
    const urutan = button.getAttribute('data-urutan');

    modal.querySelector('#jabatan-id').value = id || '';
    modal.querySelector('#jabatan-nama').value = nama || '';
    modal.querySelector('#jabatan-kelompok').value = kelompok || '';
    modal.querySelector('#jabatan-level').value = level || 'pelaksana';
    modal.querySelector('#jabatan-urutan').value = urutan || 0;
    modal.querySelector('.modal-title').textContent = id ? '✏️ Edit Jabatan' : '➕ Tambah Jabatan';
  });

  // Modal Delete
  const modalDelete = document.getElementById('modalDelete');
  modalDelete.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const nama = button.getAttribute('data-nama');

    modalDelete.querySelector('#delete-nama').textContent = nama;
    const form = modalDelete.querySelector('#formDelete');
    form.action = "<?= site_url('admin/jabatan/delete') ?>/" + id;
  });

  // Sinkronkan URL ?tab=... saat berpindah tab
  document.querySelectorAll('#jabatanTabs button[data-bs-toggle="tab"]').forEach(function (tabBtn) {
    tabBtn.addEventListener('shown.bs.tab', function (e) {
      const tabName = e.target.getAttribute('data-tab-name');
      const url = new URL(window.location.href);
      if (tabName === 'struktur') {
        url.searchParams.set('tab', 'struktur');
      } else {
        url.searchParams.delete('tab');
      }
      window.history.replaceState({}, '', url.toString());
    });
  });

  // ============================================================================
  // VISUALISASI STRUKTUR JABATAN
  // ============================================================================
  (function () {
    const strukturData = <?= json_encode($strukturData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    const komisionerEl = document.getElementById('komisionerSection');
    const chartEl = document.getElementById('orgChartContainer');
    const listEl = document.getElementById('orgListContainer');
    const zoomStage = document.getElementById('strZoomStage');
    const zoomLabel = document.getElementById('zoomLabel');

    const levelBadgeMap = {
      pimpinan: { label: 'Pimpinan', cls: 'bg-primary' },
      pejabat_struktural: { label: 'Pejabat Struktural', cls: 'bg-warning text-dark' },
      fungsional: { label: 'Fungsional', cls: 'bg-info text-dark' },
      pelaksana: { label: 'Pelaksana', cls: 'bg-secondary' }
    };

    const nodeRegistry = {};
    let currentZoom = 1;
    let currentMode = 'chart';
    let currentSearch = '';
    let currentKelompok = 'all';

    function escHtml(str) {
      const div = document.createElement('div');
      div.textContent = str == null ? '' : String(str);
      return div.innerHTML;
    }

    function nodeMatchesSearch(node, query) {
      if (!query) return true;
      const q = query.toLowerCase();
      if ((node.nama_jabatan || '').toLowerCase().includes(q)) return true;
      if ((node.nama_unit || '').toLowerCase().includes(q)) return true;
      if ((node.singkatan_unit || '').toLowerCase().includes(q)) return true;
      if ((node.pegawai || []).some(p => (p.nama || '').toLowerCase().includes(q))) return true;
      if ((node.plt || []).some(p => (p.nama || '').toLowerCase().includes(q))) return true;
      return false;
    }

    function buildPeoplePreview(node) {
      const def = node.pegawai || [];
      const plt = node.plt || [];
      let html = '';

      if (def.length === 0 && plt.length === 0) {
        if (node.level === 'pejabat_struktural' || node.level === 'pimpinan') {
          html += `<div class="org-person-item text-warning fw-semibold"><i class="bi bi-exclamation-circle"></i><span>Posisi Kosong</span></div>`;
        } else {
          html += `<div class="org-person-item text-muted fst-italic"><i class="bi bi-person-dash"></i><span>Belum ada pegawai</span></div>`;
        }
        return html;
      }

      const maxShow = 2;
      def.slice(0, maxShow).forEach(p => {
        html += `<div class="org-person-item" title="${escHtml(p.nama)}"><i class="bi bi-person-fill text-success flex-shrink-0"></i><span class="text-truncate">${escHtml(p.nama)}</span></div>`;
      });
      if (def.length > maxShow) {
        html += `<div class="org-person-item text-primary fw-semibold"><i class="bi bi-plus-circle"></i><span>+${def.length - maxShow} pegawai lainnya</span></div>`;
      }

      plt.forEach(p => {
        html += `<div class="org-person-item text-warning-emphasis fw-semibold" title="${escHtml(p.jenis + '. ' + p.nama)}"><i class="bi bi-person-badge flex-shrink-0"></i><span class="text-truncate">${escHtml(p.jenis)}. ${escHtml(p.nama)}</span></div>`;
      });

      return html;
    }

    function createNodeCard(node) {
      nodeRegistry[node.key] = node;
      const lvl = levelBadgeMap[node.level] || { label: node.level, cls: 'bg-secondary' };
      const hasChildren = Array.isArray(node.children) && node.children.length > 0;
      const totalPegawai = (node.pegawai || []).length;

      const card = document.createElement('div');
      card.className = `org-node-card level-${node.level || 'pelaksana'}${node.is_kosong ? ' is-kosong' : ''}`;
      card.dataset.nodeKey = node.key;
      card.dataset.kelompok = node.kelompok || 'sekretariat';

      card.innerHTML = `
        <div class="d-flex justify-content-between align-items-start gap-1 mb-1">
          <span class="badge ${lvl.cls}" style="font-size:.66rem;">${escHtml(lvl.label)}</span>
          <span class="badge bg-light text-dark border" style="font-size:.66rem;">
            <i class="bi bi-people-fill"></i> ${totalPegawai}
          </span>
        </div>
        <div class="org-node-title">${escHtml(node.nama_jabatan)}</div>
        <div class="org-node-unit text-truncate" title="${escHtml(node.nama_unit)}">
          <i class="bi bi-building"></i> ${escHtml(node.singkatan_unit || node.nama_unit)}
        </div>
        <div class="org-node-people">${buildPeoplePreview(node)}</div>
      `;

      card.addEventListener('click', function (e) {
        if (e.target.closest('.org-collapse-btn')) return;
        openDetailModal(node.key);
      });

      if (hasChildren) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'org-collapse-btn';
        btn.title = 'Tutup / Buka cabang';
        btn.innerHTML = '<i class="bi bi-dash"></i>';
        btn.addEventListener('click', function (e) {
          e.stopPropagation();
          const li = card.closest('li');
          if (!li) return;
          li.classList.toggle('is-collapsed');
          const collapsed = li.classList.contains('is-collapsed');
          btn.innerHTML = collapsed ? '<i class="bi bi-plus"></i>' : '<i class="bi bi-dash"></i>';
        });
        card.appendChild(btn);
      }

      return card;
    }

    function renderTreeBranch(node) {
      const li = document.createElement('li');
      li.appendChild(createNodeCard(node));

      if (node.children && node.children.length > 0) {
        const ul = document.createElement('ul');
        node.children.forEach(child => {
          ul.appendChild(renderTreeBranch(child));
        });
        li.appendChild(ul);
      }
      return li;
    }

    function renderListBranch(node) {
      nodeRegistry[node.key] = node;
      const li = document.createElement('li');
      const lvl = levelBadgeMap[node.level] || { label: node.level, cls: 'bg-secondary' };
      const totalPegawai = (node.pegawai || []).length;
      const hasPlt = (node.plt || []).length > 0;

      const row = document.createElement('div');
      row.className = `hier-row level-${node.level || 'pelaksana'}`;
      row.dataset.nodeKey = node.key;
      row.dataset.kelompok = node.kelompok || 'sekretariat';

      const namesPreview = (node.pegawai || []).slice(0, 3).map(p => p.nama).join(', ');
      const extraCount = Math.max(0, totalPegawai - 3);

      row.innerHTML = `
        <div>
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="fw-bold">${escHtml(node.nama_jabatan)}</span>
            <span class="badge ${lvl.cls}" style="font-size:.68rem;">${escHtml(lvl.label)}</span>
            <span class="small text-success fw-semibold"><i class="bi bi-building"></i> ${escHtml(node.singkatan_unit || node.nama_unit)}</span>
            ${hasPlt ? '<span class="badge bg-warning text-dark" style="font-size:.68rem;">Plt/Plh Aktif</span>' : ''}
            ${node.is_kosong ? '<span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size:.68rem;">Kosong</span>' : ''}
          </div>
          ${namesPreview ? `<div class="small text-muted mt-1"><i class="bi bi-person"></i> ${escHtml(namesPreview)}${extraCount > 0 ? ` (+${extraCount} lainnya)` : ''}</div>` : ''}
        </div>
        <div class="d-flex align-items-center gap-2">
          <span class="badge bg-light text-dark border"><i class="bi bi-people"></i> ${totalPegawai}</span>
          <i class="bi bi-chevron-right text-muted"></i>
        </div>
      `;

      row.addEventListener('click', function () {
        openDetailModal(node.key);
      });

      li.appendChild(row);

      if (node.children && node.children.length > 0) {
        const ul = document.createElement('ul');
        node.children.forEach(child => ul.appendChild(renderListBranch(child)));
        li.appendChild(ul);
      }

      return li;
    }

    function renderAll() {
      // 1. Komisioner
      komisionerEl.innerHTML = '';
      const komList = strukturData.komisioner || [];
      if (komList.length > 0 && (currentKelompok === 'all' || currentKelompok === 'komisioner')) {
        komisionerEl.style.display = 'flex';
        komList.forEach(node => {
          komisionerEl.appendChild(createNodeCard(node));
        });
      } else {
        komisionerEl.style.display = 'none';
      }

      // 2. Secretariat Trees (Chart & List)
      chartEl.innerHTML = '';
      listEl.innerHTML = '';
      const trees = strukturData.trees || [];

      if (currentKelompok === 'komisioner') {
        chartEl.innerHTML = '';
        listEl.innerHTML = '';
      } else if (trees.length === 0) {
        const emptyHtml = `
          <div class="text-center text-muted py-5">
            <i class="bi bi-diagram-3 fs-1 d-block mb-2"></i>
            <div class="fw-semibold">Belum ada relasi struktur jabatan</div>
            <div class="small mb-3">Silakan atur relasi jabatan &amp; atasan di menu Pengaturan Struktur.</div>
            <a href="<?= site_url('admin/pengaturan-struktur') ?>" class="btn btn-sm btn-success">
              <i class="bi bi-sliders"></i> Buka Pengaturan Struktur
            </a>
          </div>
        `;
        chartEl.innerHTML = emptyHtml;
        listEl.innerHTML = emptyHtml;
      } else {
        const rootUl = document.createElement('ul');
        rootUl.className = 'org-tree';
        trees.forEach(tree => rootUl.appendChild(renderTreeBranch(tree)));
        chartEl.appendChild(rootUl);

        const listUl = document.createElement('ul');
        listUl.className = 'hier-list';
        trees.forEach(tree => listUl.appendChild(renderListBranch(tree)));
        listEl.appendChild(listUl);
      }

      applySearchHighlight();
    }

    function applySearchHighlight() {
      const q = currentSearch.trim();
      document.querySelectorAll('.org-node-card, .hier-row').forEach(el => {
        const key = el.dataset.nodeKey;
        const node = nodeRegistry[key];
        if (!node) return;
        if (!q) {
          el.classList.remove('is-match', 'is-dimmed');
        } else if (nodeMatchesSearch(node, q)) {
          el.classList.add('is-match');
          el.classList.remove('is-dimmed');
        } else {
          el.classList.remove('is-match');
          el.classList.add('is-dimmed');
        }
      });
    }

    function openDetailModal(key) {
      const node = nodeRegistry[key];
      if (!node) return;

      const lvl = levelBadgeMap[node.level] || { label: node.level, cls: 'bg-secondary' };
      document.getElementById('detail-jabatan-nama').textContent = node.nama_jabatan || '-';
      document.getElementById('detail-unit-nama').textContent = node.nama_unit || '-';
      document.getElementById('detail-atasan').textContent = node.atasan_label || '-';

      document.getElementById('detail-badges').innerHTML = `
        <span class="badge ${lvl.cls}">${escHtml(lvl.label)}</span>
        <span class="badge bg-${node.kelompok === 'komisioner' ? 'danger' : 'success'}">${escHtml((node.kelompok || '').toUpperCase())}</span>
        ${node.is_kosong ? '<span class="badge bg-warning text-dark">Posisi Kosong</span>' : ''}
      `;

      const pegList = document.getElementById('detail-pegawai-list');
      const pegawai = node.pegawai || [];
      if (pegawai.length === 0) {
        pegList.innerHTML = '<div class="list-group-item text-muted small fst-italic">Belum ada pegawai definitif aktif pada posisi ini.</div>';
      } else {
        pegList.innerHTML = pegawai.map(p => `
          <div class="list-group-item d-flex justify-content-between align-items-center py-2">
            <div>
              <div class="fw-semibold small">${escHtml(p.nama)}</div>
              ${p.nip ? `<div class="text-muted" style="font-size:.75rem;">NIP. ${escHtml(p.nip)}</div>` : ''}
              ${p.fungsional ? `<div class="text-info-emphasis" style="font-size:.75rem;">${escHtml(p.fungsional)}</div>` : ''}
            </div>
            <span class="badge bg-success-subtle text-success border border-success-subtle">Definitif</span>
          </div>
        `).join('');
      }

      const pltWrap = document.getElementById('detail-plt-wrap');
      const pltList = document.getElementById('detail-plt-list');
      const plt = node.plt || [];
      if (plt.length > 0) {
        pltWrap.classList.remove('d-none');
        pltList.innerHTML = plt.map(p => `
          <div class="list-group-item d-flex justify-content-between align-items-center py-2">
            <div>
              <div class="fw-semibold small">${escHtml(p.nama)}</div>
              ${p.no_sk ? `<div class="text-muted" style="font-size:.75rem;">SK: ${escHtml(p.no_sk)}</div>` : ''}
            </div>
            <span class="badge bg-warning text-dark">${escHtml(p.jenis)}</span>
          </div>
        `).join('');
      } else {
        pltWrap.classList.add('d-none');
        pltList.innerHTML = '';
      }

      const detailModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalStrukturDetail'));
      detailModal.show();
    }

    function setZoom(val) {
      currentZoom = Math.min(1.5, Math.max(0.5, val));
      zoomStage.style.zoom = currentZoom.toFixed(2);
      zoomLabel.textContent = Math.round(currentZoom * 100) + '%';
    }

    // Event bindings
    document.getElementById('btnZoomIn').addEventListener('click', () => setZoom(currentZoom + 0.1));
    document.getElementById('btnZoomOut').addEventListener('click', () => setZoom(currentZoom - 0.1));
    document.getElementById('btnZoomReset').addEventListener('click', () => setZoom(1));

    document.getElementById('btnExpandAll').addEventListener('click', () => {
      chartEl.querySelectorAll('li.is-collapsed').forEach(li => {
        li.classList.remove('is-collapsed');
        const btn = li.querySelector(':scope > .org-node-card > .org-collapse-btn');
        if (btn) btn.innerHTML = '<i class="bi bi-dash"></i>';
      });
    });

    document.getElementById('btnCollapseAll').addEventListener('click', () => {
      chartEl.querySelectorAll('ul.org-tree > li ul li').forEach(li => {
        if (li.querySelector(':scope > ul')) {
          li.classList.add('is-collapsed');
          const btn = li.querySelector(':scope > .org-node-card > .org-collapse-btn');
          if (btn) btn.innerHTML = '<i class="bi bi-plus"></i>';
        }
      });
    });

    document.getElementById('btnModeChart').addEventListener('click', function () {
      currentMode = 'chart';
      this.classList.add('btn-success', 'active');
      this.classList.remove('btn-outline-success');
      const btnList = document.getElementById('btnModeList');
      btnList.classList.remove('btn-success', 'active');
      btnList.classList.add('btn-outline-success');
      chartEl.classList.remove('d-none');
      listEl.classList.add('d-none');
      document.getElementById('strZoomGroup').classList.remove('d-none');
    });

    document.getElementById('btnModeList').addEventListener('click', function () {
      currentMode = 'list';
      this.classList.add('btn-success', 'active');
      this.classList.remove('btn-outline-success');
      const btnChart = document.getElementById('btnModeChart');
      btnChart.classList.remove('btn-success', 'active');
      btnChart.classList.add('btn-outline-success');
      chartEl.classList.add('d-none');
      listEl.classList.remove('d-none');
      document.getElementById('strZoomGroup').classList.add('d-none');
    });

    document.getElementById('strSearchInput').addEventListener('input', function () {
      currentSearch = this.value;
      applySearchHighlight();
    });

    document.getElementById('strSearchClear').addEventListener('click', function () {
      const inp = document.getElementById('strSearchInput');
      inp.value = '';
      currentSearch = '';
      applySearchHighlight();
    });

    document.getElementById('strKelompokFilter').addEventListener('change', function () {
      currentKelompok = this.value;
      renderAll();
    });

    renderAll();
  })();
</script>
<?= $this->endSection() ?>
