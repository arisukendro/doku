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
      margin: .75rem auto 1rem;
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
    .result-flat-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: .5rem;
      margin-bottom: .6rem;
    }
    .result-flat-title {
      margin: 0;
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
      display: grid;
      grid-template-columns: 1fr;
      gap: .3rem;
      padding: .85rem .95rem;
      border-bottom: 1px solid #e8f2ef;
    }
    .result-row:last-child { border-bottom: 0; }
    .result-title {
      text-decoration: none;
      color: #0f2a38;
      font-weight: 700;
    }
    .result-title:hover { color: #0e8a86; }
    .result-summary { color: #4d6571; font-size: .9rem; }
    .meta-pills { margin-top: .2rem; display: flex; flex-wrap: wrap; gap: .4rem; }
    .meta-pill {
      border: 1px solid #d4e7e2;
      background: #f7fcfb;
      border-radius: 999px;
      padding: .16rem .56rem;
      font-size: .78rem;
      color: #52707d;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: .28rem;
    }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
  <section class="top-hero mb-4">
    <div class="container py-4">
      <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
        <div>
          <div class="title">Pencarian Informasi Publik</div>
          <div class="sub">Urutan hasil diprioritaskan berdasarkan kesesuaian kata kunci.</div>
        </div>
      </div>
    </div>
  </section>

  <main class="container pb-4">
    <section class="search-wrap">
      <form method="get" action="<?= site_url('informasi-publik/pencarian') ?>" class="row g-2 align-items-center justify-content-center">
        <div class="col-lg-8">
          <input type="text" name="q" class="form-control" value="<?= esc($q ?? '') ?>" placeholder="Cari judul, kata kunci, atau ringkasan">
        </div>
        <div class="col-lg-2 d-grid">
          <button class="btn btn-primary" type="submit"><i class="bi bi-search me-1"></i>Cari</button>
        </div>
      </form>
    </section>

    <section class="result-flat">
      <?php if (!empty(trim((string) ($q ?? '')))): ?>
        <div class="result-flat-head">
          <h6 class="result-flat-title">Hasil untuk: <?= esc($q) ?></h6>
          <small class="text-muted">Total: <?= (int) ($total ?? 0) ?></small>
        </div>
        <?php if (!empty($items)): ?>
          <div class="result-list">
            <?php foreach ($items as $it): ?>
              <?php
                $jenisPemiluLabel = trim((string) ($it['jenis_pemilu_nama'] ?? ''));
                if ($jenisPemiluLabel === '') {
                    $jenisPemiluLabel = (($it['kategori_pemilu'] ?? ($it['kategori'] ?? 'non_pemilu')) === 'pemilu') ? 'Pemilu' : 'Non-Pemilu';
                }
              ?>
              <div class="result-row">
                <a href="<?= site_url('informasi-publik/detil/' . (int) ($it['id'] ?? 0)) ?>" class="result-title"><?= esc($it['nama_dokumen'] ?? '-') ?></a>
                <?php if (!empty($it['ringkasan'])): ?>
                  <div class="result-summary"><?= esc(character_limiter((string) $it['ringkasan'], 180)) ?></div>
                <?php endif; ?>
                <div class="meta-pills">
                  <span class="meta-pill"><i class="bi bi-bookmark-check"></i> <?= esc($jenisPemiluLabel) ?></span>
                  <span class="meta-pill"><i class="bi bi-key"></i> <?= esc($jenisInformasiMap[$it['jenis_informasi'] ?? ''] ?? '-') ?></span>
                  <span class="meta-pill"><i class="bi bi-eye"></i> <?= number_format((int) ($it['view_count'] ?? 0), 0, ',', '.') ?></span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <?php if ($pager): ?>
            <div class="mt-3"><?= $pager->links('publicSearch', 'bootstrap') ?></div>
          <?php endif; ?>
        <?php else: ?>
          <div class="text-center text-muted py-4">Tidak ada hasil yang cocok.</div>
        <?php endif; ?>
      <?php else: ?>
        <div class="text-center text-muted py-4">Masukkan kata kunci untuk mulai mencari informasi.</div>
      <?php endif; ?>
    </section>
  </main>
<?= $this->endSection() ?>
