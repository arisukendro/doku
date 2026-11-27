<?= $this->extend('Modules\\InformasiPublik\\Views\\layout_publik') ?>

<?= $this->section('pageStyles') ?>
  <style>
    body { background: #f5f8fa; color: #0f2a38; }
    .top-hero {
      background: linear-gradient(130deg, #2a040b 0%, #4a0b16 56%, #6f1124 100%);
      color: #fff;
      border-radius: 0 0 24px 24px;
      box-shadow: 0 16px 28px rgba(42, 4, 11, .24);
    }
    .top-hero .title { font-size: clamp(1.1rem, 2.2vw, 1.5rem); font-weight: 800; }
    .top-hero .sub { color: rgba(255, 232, 238, .9); font-size: .9rem; }
    .search-wrap {
      border: 0;
      border-radius: 0;
      background: transparent;
      padding: 0 0 .8rem;
      margin: 0 auto 1rem;
      box-shadow: none;
      max-width: 980px;
    }
    .search-wrap .form-control,
    .search-wrap .btn {
      min-height: 54px;
      border-radius: 12px;
      font-size: 1.05rem;
    }
    .result-flat {
      border-top: 0;
      border-bottom: 0;
      padding: .8rem 0 1rem;
      background: transparent;
      margin-bottom: 1rem;
    }
    .result-flat-title {
      margin: 0 0 .7rem;
      font-size: .98rem;
      font-weight: 700;
      color: #8a1730;
    }
    .result-list {
      border: 1px solid #d8e9e5;
      border-radius: 12px;
      background: #fff;
      overflow: hidden;
    }
    .result-row {
      padding: .85rem .95rem;
      border-bottom: 1px solid #e8f2ef;
    }
    .result-row:last-child { border-bottom: 0; }
    .doc-link {
      color: #0f2a38;
      text-decoration: none;
      font-weight: 700;
    }
    .doc-link:hover { color: #0e8a86; }
    .meta-muted {
      color: #67818d;
      font-size: .82rem;
      margin-top: .2rem;
    }
    .meta-inline {
      margin-top: .42rem;
      display: flex;
      flex-wrap: wrap;
      gap: .4rem;
    }
    .meta-chip {
      display: inline-flex;
      align-items: center;
      gap: .32rem;
      border: 1px solid #d8e9e5;
      border-radius: 999px;
      padding: .16rem .54rem;
      background: #f8fcfb;
      color: #536e7a;
      font-size: .78rem;
      font-weight: 600;
      line-height: 1.25;
    }
    .row-no {
      color: #6a8290;
      font-size: .8rem;
      font-weight: 700;
      margin-bottom: .2rem;
    }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
  <section class="top-hero mb-4">
    <div class="container py-4">
      <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
        <div>
          <div class="title">Informasi <?= esc($jenisInformasiLabel ?? '-') ?></div>
          <div class="sub">Jelajahi dokumen publik berdasarkan klasifikasi jenis informasi.</div>
        </div>
      </div>
    </div>
  </section>

  <main class="container pb-4">
    <section class="search-wrap">
      <form method="get" action="<?= site_url('informasi-publik/jenis-informasi/' . ($jenisInformasiKey ?? 'setiap_saat')) ?>" class="row g-2 align-items-center justify-content-center">
        <div class="col-lg-8">
          <input type="text" name="q" class="form-control" value="<?= esc($q ?? '') ?>" placeholder="Cari pada informasi <?= esc(strtolower((string) ($jenisInformasiLabel ?? ''))) ?>">
        </div>
        <div class="col-lg-2 d-grid">
          <button class="btn btn-primary" type="submit"><i class="bi bi-search me-1"></i>Cari</button>
        </div>
      </form>
    </section>

    <section class="result-flat">
      <?php
        $currentPage = method_exists($pager, 'getCurrentPage') ? (int) $pager->getCurrentPage('publicJenisInformasi') : 1;
        $perPage = 20;
        $rowNo = (($currentPage > 0 ? $currentPage : 1) - 1) * $perPage + 1;
      ?>
      <?php if (!empty($items)): ?>
        <h6 class="result-flat-title">Data Informasi <?= esc($jenisInformasiLabel ?? '-') ?></h6>
        <div class="result-list">
          <?php foreach ($items as $it): ?>
            <?php
              $jenisPemiluLabel = trim((string) ($it['jenis_pemilu_nama'] ?? ''));
              if ($jenisPemiluLabel === '') {
                  $jenisPemiluLabel = (($it['kategori_pemilu'] ?? ($it['kategori'] ?? 'non_pemilu')) === 'pemilu') ? 'Pemilu' : 'Non-Pemilu';
              }
            ?>
            <div class="result-row">
              <div class="row-no">#<?= $rowNo++ ?></div>
              <a href="<?= site_url('informasi-publik/detil/' . (int) ($it['id'] ?? 0)) ?>" class="doc-link"><?= esc($it['nama_dokumen'] ?? '-') ?></a>
              <?php if (!empty($it['ringkasan'])): ?>
                <?php $ringkasanText = html_entity_decode((string) $it['ringkasan'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                <div class="meta-muted"><?= esc(character_limiter($ringkasanText, 160)) ?></div>
              <?php endif; ?>
              <div class="meta-inline">
                <span class="meta-chip"><i class="bi bi-bookmark-check"></i> <?= esc($jenisPemiluLabel) ?></span>
                <span class="meta-chip"><i class="bi bi-eye"></i> <?= number_format((int) ($it['view_count'] ?? 0), 0, ',', '.') ?></span>
                <span class="meta-chip"><i class="bi bi-download"></i> <?= number_format((int) ($it['download_count'] ?? 0), 0, ',', '.') ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="text-center text-muted py-4">Belum ada data pada jenis informasi ini.</div>
      <?php endif; ?>

      <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div><?= $pager->links('publicJenisInformasi', 'bootstrap') ?></div>
        <small class="text-muted">Total: <?= (int) $pager->getTotal('publicJenisInformasi') ?></small>
      </div>
    </section>
  </main>
<?= $this->endSection() ?>
