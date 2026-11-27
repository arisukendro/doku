<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('head') ?>
<style>
  .ph-wrap { display: flex; flex-direction: column; gap: 1rem; }
  .ph-head {
    background: linear-gradient(135deg, #0f4aa6 0%, #1d6fe9 55%, #49a2ff 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(13, 71, 161, 0.18);
  }
  .ph-head h5 { margin: 0; font-weight: 700; }
  .ph-head small { color: rgba(255,255,255,.9); }

  .ph-nav {
    background: #fff;
    border: 1px solid #e8edf5;
    border-radius: .85rem;
    padding: .75rem;
  }
  .ph-nav-title {
    font-size: .78rem;
    letter-spacing: .04em;
    text-transform: uppercase;
    color: #607089;
    margin-bottom: .45rem;
    font-weight: 700;
  }
  .ph-nav-scroll {
    display: flex;
    gap: .5rem;
    overflow-x: auto;
    padding-top: .2rem;
    padding-bottom: .85rem;
    margin-bottom: .25rem;
    scrollbar-width: thin;
  }
  .ph-chip {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    border: 1px solid #dce6f5;
    background: #f8fbff;
    color: #224167;
    border-radius: 999px;
    padding: .38rem .75rem;
    font-size: .86rem;
    white-space: nowrap;
    transition: all .15s ease;
  }
  .ph-chip:hover {
    border-color: #9ec0ef;
    color: #10396f;
    background: #eef5ff;
  }
  .ph-chip.active {
    background: #0d6efd;
    border-color: #0d6efd;
    color: #fff;
    box-shadow: 0 4px 12px rgba(13,110,253,.28);
  }

  @media (max-width: 768px) {
    .ph-head { padding: .9rem; }
    .ph-chip { font-size: .82rem; }
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="ph-wrap">
  <div class="ph-head d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <h5><?= (string) $kategoriId === 'all' ? 'Dashboard Produk Hukum' : esc($kategoriAktifNama ?? 'Produk Hukum') ?></h5>
      <small><?= (string) $kategoriId === 'all' ? 'Manajemen arsip regulasi dan dokumen hukum internal' : 'Dokumen kategori yang sedang dipilih' ?></small>
    </div>
    <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
      <a href="<?= site_url('produkhukumkategori') ?>" class="btn btn-light btn-sm">
        <i class="bi bi-collection"></i> Kelola Kategori
      </a>
    <?php endif ?>
  </div>

  <div class="ph-nav">
    <?php
      $tahunParam = trim((string) service('request')->getGet('tahun'));
      $tahunQuery = $tahunParam !== '' ? '&tahun=' . urlencode($tahunParam) : '';
    ?>
    <div class="ph-nav-title">Filter Kategori Dokumen</div>
    <div class="ph-nav-scroll">
      <a href="<?= site_url('produkhukum?kategori=all' . $tahunQuery) ?>"
         class="ph-chip <?= service('uri')->getSegment(1) === 'produkhukum' && $kategoriId === 'all' ? 'active' : '' ?>">
        <i class="bi bi-grid-3x3-gap"></i> Dashboard
      </a>
      <?php foreach ($kategoriList as $k): ?>
        <a href="<?= site_url('produkhukum?kategori=' . $k['id'] . $tahunQuery) ?>"
           class="ph-chip <?= (string) $kategoriId === (string) $k['id'] ? 'active' : '' ?>">
          <i class="bi bi-folder2-open"></i> <?= esc($k['nama']) ?>
        </a>
      <?php endforeach ?>
    </div>
  </div>

  <?= $this->renderSection('content_produkhukum') ?>
</div>
<?= $this->endSection() ?>
