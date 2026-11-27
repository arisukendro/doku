<?= $this->extend('Modules\\InformasiPublik\\Views\\layout_publik') ?>

<?= $this->section('pageStyles') ?>
  <style>
    :root {
      --gcp-ink: #0f2a38;
      --gcp-muted: #57707c;
      --gcp-brand: #0e8a86;
      --gcp-brand-dark: #0a6360;
      --gcp-surface: #f5fbfa;
      --gcp-line: #d9e8e5;
    }
    body { background: #f5f8fa; color: var(--gcp-ink); }
    .landing-hero {
      position: relative;
      border-radius: 0 0 28px 28px;
      background:
        radial-gradient(circle, rgba(255, 166, 166, .16) 1px, transparent 1.7px) 0 0/18px 18px,
        linear-gradient(130deg, #2a040b 0%, #4a0b16 56%, #6f1124 100%);
      box-shadow: 0 18px 34px rgba(42, 4, 11, .34);
      padding-bottom: 1rem;
      overflow: hidden;
    }
    .landing-hero .container {
      position: relative;
      z-index: 2;
    }
    .landing-hero::after {
      content: none;
    }
    .galaxy-bg {
      position: absolute;
      inset: 0;
      pointer-events: none;
      z-index: 1;
      overflow: hidden;
    }
    .galaxy-bg::before {
      content: "";
      position: absolute;
      inset: 0;
      background:
        radial-gradient(
          circle farthest-side at 95% 12%,
          rgba(255, 222, 232, .42) 0%,
          rgba(255, 204, 220, .26) 22%,
          rgba(255, 190, 212, .14) 44%,
          rgba(255, 182, 208, .08) 60%,
          rgba(255, 182, 208, .035) 75%,
          rgba(255, 182, 208, 0) 100%
        );
      z-index: 0;
    }
    .galaxy-canvas {
      width: 100%;
      height: 100%;
      display: block;
      position: relative;
      z-index: 1;
    }
    .galaxy-center {
      position: absolute;
      top: 10px;
      right: 22px;
      width: clamp(86px, 9.4vw, 156px);
      height: clamp(86px, 9.4vw, 156px);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: radial-gradient(circle, rgba(255, 214, 226, .15), rgba(255, 214, 226, 0) 72%);
      box-shadow:
        0 0 38px rgba(255, 170, 190, .34),
        0 0 80px rgba(255, 170, 190, .24),
        0 0 160px rgba(255, 170, 190, .14);
      isolation: isolate;
    }
    .galaxy-center::before,
    .galaxy-center::after {
      content: "";
      position: absolute;
      border-radius: 50%;
      pointer-events: none;
    }
    .galaxy-center::before {
      inset: -58%;
      background:
        radial-gradient(circle, rgba(255, 206, 220, .2) 0%, rgba(255, 206, 220, .08) 28%, rgba(255, 206, 220, 0) 68%);
      filter: blur(10px);
      animation: galaxyAuraPulse 5.8s ease-in-out infinite;
      z-index: 2;
    }
    .galaxy-center::after {
      inset: -94%;
      background:
        conic-gradient(
          from 0deg,
          rgba(255, 224, 232, 0) 0deg 45deg,
          rgba(255, 224, 232, .38) 62deg 92deg,
          rgba(255, 224, 232, 0) 110deg 190deg,
          rgba(255, 224, 232, .24) 212deg 246deg,
          rgba(255, 224, 232, 0) 262deg 360deg
        );
      filter: blur(14px);
      opacity: .55;
      animation: galaxyRingSpin 18s linear infinite;
      z-index: 1;
    }
    .galaxy-logo {
      position: relative;
      z-index: 3;
      width: 82%;
      height: 82%;
      object-fit: contain;
      filter:
        drop-shadow(0 0 5px rgba(255, 245, 248, .5))
        drop-shadow(0 0 14px rgba(255, 218, 227, .6))
        drop-shadow(0 0 28px rgba(255, 166, 188, .58))
        drop-shadow(0 0 60px rgba(255, 166, 188, .28));
      animation: logoGlowPulse 4.8s ease-in-out infinite;
    }
    @keyframes logoGlowPulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.035); }
    }
    @keyframes galaxyAuraPulse {
      0%, 100% { transform: scale(.95); opacity: .46; }
      50% { transform: scale(1.06); opacity: .78; }
    }
    @keyframes galaxyRingSpin {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }
    @media (max-width: 767.98px) {
      .galaxy-center {
        top: 6px;
        right: 10px;
      }
    }
    .hero {
      border-radius: 18px;
      background: transparent;
      padding: clamp(1rem, 2vw, 1.4rem) 0;
      box-shadow: none;
    }
    .hero-kicker {
      display: inline-flex;
      align-items: center;
      gap: .45rem;
      font-size: .8rem;
      font-weight: 700;
      color: #ffd4dc;
      background: rgba(255, 179, 192, .12);
      border: 1px solid rgba(255, 179, 192, .36);
      border-radius: 999px;
      padding: .34rem .65rem;
      margin-bottom: .8rem;
    }
    .hero h1 {
      font-size: clamp(1.55rem, 4vw, 2.85rem);
      line-height: 1.12;
      letter-spacing: .01em;
      margin-bottom: .7rem;
      color: #fff;
    }
    .hero h2 {
      font-size: clamp(1rem, 2.2vw, 1.62rem);
      line-height: 1.14;
      letter-spacing: .01em;
      margin-bottom: .7rem;
      color: #fff;
      font-weight: 800;
    }
    .hero p {
      color: rgba(255, 230, 236, .9);
      max-width: 760px;
      margin-bottom: 1rem;
      font-size: .95rem;
    }
    .search-shell {
      border: 1px solid rgba(255,255,255,.2);
      border-radius: 16px;
      background: rgba(255,255,255,.1);
      padding: .7rem;
      box-shadow: 0 8px 20px rgba(3, 14, 39, .25);
    }
    .search-main {
      border: 1px solid #cfe5e1;
      border-radius: 14px;
      min-height: 50px;
      font-size: 1.02rem;
      box-shadow: inset 0 1px 0 rgba(255,255,255,.8);
    }
    .search-main:focus {
      border-color: #91cfc4;
      box-shadow: 0 0 0 .2rem rgba(14, 138, 134, .12);
    }
    .search-shell .form-control,
    .search-shell .form-select {
      border-radius: 12px;
      border-color: #d4e5e1;
      min-height: 44px;
    }
    .search-shell .btn {
      min-height: 44px;
      border-radius: 12px;
    }
    .hero-stat {
      border-top: 1px solid rgba(255,255,255,.14);
      margin-top: 1rem;
      padding-top: .9rem;
    }
    .hero-stat-item {
      color: #fff;
      text-align: center;
    }
    .hero-stat-item .n {
      font-size: 2rem;
      font-weight: 800;
      line-height: 1;
    }
    .hero-stat-item .t {
      margin-top: .35rem;
      font-size: .95rem;
      color: rgba(255, 221, 229, .94);
      font-weight: 600;
    }
    .metric {
      border: 1px solid #dceae7;
      border-radius: 14px;
      background: #fff;
      padding: .82rem .9rem;
      height: 100%;
    }
    .metric .n {
      font-size: 1.35rem;
      font-weight: 800;
      line-height: 1.05;
      color: #0f3c4f;
    }
    .metric .t {
      color: #5f7984;
      font-size: .84rem;
    }
    .section-card {
      border: 1px solid var(--gcp-line);
      border-radius: 16px;
      background: #fff;
      overflow: hidden;
      box-shadow: 0 8px 20px rgba(15,42,56,.06);
    }
    .section-head {
      padding: .8rem 1rem;
      border-bottom: 1px solid #e6efed;
      background: #f7fcfb;
      font-weight: 700;
      color: #0d5f5b;
    }
    .section-body { padding: .95rem 1rem; }
    .results-spotlight {
      border-color: #c7ded9;
      box-shadow: 0 12px 22px rgba(8, 30, 73, .08);
    }
    .results-spotlight .section-head {
      background: linear-gradient(120deg, #f1f9f7, #e8f5f2);
      color: #0c5d5a;
      border-bottom-color: #d4e8e3;
    }
    .results-flat {
      border-top: 0;
      border-bottom: 0;
      padding: .8rem 0 1rem;
      margin-bottom: 1rem;
      background: transparent;
      margin-top: .8rem;
    }
    .results-flat-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: .6rem;
      flex-wrap: wrap;
      margin-bottom: .65rem;
    }
    .results-flat-title {
      font-weight: 700;
      color: #0d5f5b;
      margin: 0;
    }
    .search-meta {
      border: 1px solid #dfece8;
      border-radius: 12px;
      background: #f9fdfc;
      padding: .55rem .7rem;
      margin-bottom: .7rem;
    }
    .result-list {
      border: 1px solid #deece8;
      border-radius: 12px;
      background: #fff;
      overflow: hidden;
    }
    .result-row {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 220px;
      gap: .8rem;
      align-items: start;
      padding: .85rem .9rem;
      border-bottom: 1px solid #e8f2ef;
    }
    @media (max-width: 991.98px) {
      .result-row {
        grid-template-columns: 1fr;
      }
    }
    .result-row:last-child {
      border-bottom: 0;
    }
    .result-row:hover {
      background: #f8fcfb;
    }
    .result-title {
      color: #0f2a38;
      text-decoration: none;
      font-weight: 700;
    }
    .result-title:hover {
      color: #0e8a86;
    }
    .result-meta {
      color: #67818d;
      font-size: .84rem;
      margin-top: .18rem;
    }
    .result-meta-pills {
      display: flex;
      flex-wrap: wrap;
      gap: .38rem;
      margin-top: .3rem;
    }
    .result-meta-pill {
      display: inline-flex;
      align-items: center;
      gap: .3rem;
      border: 1px solid #d5e7e2;
      border-radius: 999px;
      padding: .16rem .55rem;
      background: #f7fcfb;
      color: #4f6874;
      font-size: .78rem;
      font-weight: 600;
      line-height: 1.2;
    }
    .result-summary {
      color: #49616d;
      font-size: .9rem;
      margin-top: .3rem;
      line-height: 1.4;
    }
    .result-preview {
      border: 1px solid #dbeae6;
      border-radius: 10px;
      background: #f7fbfa;
      min-height: 110px;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      padding: .35rem;
    }
    .result-preview img {
      width: 100%;
      height: 100%;
      max-height: 140px;
      object-fit: cover;
      border-radius: 8px;
    }
    .result-preview-empty {
      color: #6f8792;
      font-size: .83rem;
      text-align: center;
      line-height: 1.35;
      padding: .6rem;
    }
    .related-search {
      border: 1px solid #dbeae6;
      border-radius: 12px;
      background: #fff;
      padding: .75rem;
      height: 100%;
    }
    .related-search h6 {
      margin: 0 0 .55rem;
      font-weight: 700;
      color: #0d5f5b;
      font-size: .93rem;
    }
    .related-search .hint {
      color: #6b8390;
      font-size: .8rem;
      margin-bottom: .65rem;
    }
    .related-search-list {
      display: flex;
      flex-wrap: wrap;
      gap: .45rem;
    }
    .related-search-item {
      border: 1px solid #cfe4df;
      border-radius: 999px;
      padding: .3rem .62rem;
      font-size: .8rem;
      text-decoration: none;
      color: #0f2a38;
      background: #f7fcfb;
      transition: border-color .14s ease, box-shadow .14s ease;
    }
    .related-search-item:hover {
      border-color: #8ecdc2;
      box-shadow: 0 5px 10px rgba(14,138,134,.12);
      color: #0e8a86;
    }
    .feed-item {
      border: 1px solid #e3efec;
      border-radius: 12px;
      background: #fff;
      padding: .72rem;
      transition: transform .14s ease, box-shadow .14s ease;
    }
    .feed-item:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 18px rgba(15,42,56,.09);
    }
    .feed-item a.title {
      color: #0f2a38;
      text-decoration: none;
      font-weight: 700;
    }
    .feed-item a.title:hover { color: #0e8a86; }
    .muted-sm { color: #67818d; font-size: .83rem; }
    .mini-list a { color: #0f2a38; text-decoration: none; }
    .mini-list a:hover { color: #0e8a86; }
    .popular-stack {
      display: grid;
      gap: .95rem;
      align-content: start;
    }
    .popular-block {
      border-bottom: 1px solid #dbeae6;
      padding-bottom: .72rem;
    }
    .popular-block:last-child {
      border-bottom: 0;
      padding-bottom: 0;
    }
    .popular-head {
      font-weight: 700;
      color: #0d5f5b;
      margin-bottom: .45rem;
      display: flex;
      align-items: center;
      gap: .4rem;
    }
    .popular-list {
      margin: 0;
      padding-left: 1.1rem;
    }
    .popular-list li {
      margin-bottom: .35rem;
      color: #4a6470;
    }
    .popular-list li:last-child {
      margin-bottom: 0;
    }
    .popular-list a {
      color: #0f2a38;
      text-decoration: none;
    }
    .popular-list a:hover {
      color: #0e8a86;
    }
    .pemilu-showcase {
      border-radius: 16px;
      padding: .95rem 1rem;
      background:
        radial-gradient(circle at 12% 16%, rgba(14,138,134,.14), transparent 35%),
        radial-gradient(circle at 88% 88%, rgba(31,138,153,.14), transparent 30%),
        linear-gradient(120deg, #f4fbfa, #eef8f6);
      border: 1px solid #d8eae6;
      box-shadow: 0 8px 20px rgba(15,42,56,.07);
    }
    .pemilu-track {
      display: flex;
      gap: .6rem;
      flex-wrap: wrap;
      margin-top: .6rem;
    }
    .pemilu-pill {
      border: 1px solid #cde6e1;
      border-radius: 999px;
      background: rgba(255,255,255,.9);
      padding: .48rem .82rem;
      text-decoration: none;
      color: #0f2a38;
      display: inline-flex;
      align-items: center;
      gap: .45rem;
      transition: border-color .14s ease, box-shadow .14s ease;
      font-weight: 600;
    }
    .pemilu-pill:hover {
      border-color: #8ecdc2;
      box-shadow: 0 8px 16px rgba(14,138,134,.14);
      color: #0f2a38;
    }
    .cta-strip {
      border-radius: 16px;
      background: linear-gradient(120deg, #0f4b68, #136d89 55%, #1f8a99);
      color: #fff;
      padding: .95rem 1rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: .8rem;
      flex-wrap: wrap;
    }
    .cta-strip p { margin: 0; opacity: .9; }
    .floating-top {
      position: fixed;
      right: 18px;
      bottom: 18px;
      width: 42px;
      height: 42px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: #1f4fb5;
      color: #fff;
      text-decoration: none;
      box-shadow: 0 10px 20px rgba(14,138,134,.35);
      z-index: 50;
    }
    .floating-top:hover { color: #fff; background: #163a86; }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

  <?php
    $jiStats = $jenisInformasiStats ?? [];
    $kabkota = (string) (app_setting('kabkota') ?? 'Kabupaten Cilacap');
    $cntSetiapSaat = (int) ($jiStats['setiap_saat'] ?? 0);
    $cntBerkala = (int) ($jiStats['berkala'] ?? 0);
    $cntSertaMerta = (int) ($jiStats['serta_merta'] ?? 0);
    $cntDikecualikan = (int) ($jiStats['dikecualikan'] ?? 0);
  ?>
  <section class="landing-hero mb-4" id="top">
    <div class="galaxy-bg" aria-hidden="true">
      <canvas class="galaxy-canvas"></canvas>
      <div class="galaxy-center">
        <img class="galaxy-logo" src="<?= base_url('uploads/logo/kpukab.png') ?>" alt="Logo KPU Kabupaten">
      </div>
    </div>
    <div class="container py-3 py-lg-4">
      <section class="hero mb-1" id="pencarian">
        <div class="row g-4 align-items-center">
          <div class="col-12">
      <span class="hero-kicker"><i class="bi bi-stars"></i> Lumbung Data</span>
      <h2>Portal Informasi Publik KPU <?= esc($kabkota) ?></h2>
      <p>Portal ini untuk memudahkan masyarakat mencari data pemilu dan berbagai informasi resmi yang diterbitkan KPU <?= esc($kabkota) ?> untuk kepentingan publik. <br>Gunakan kata kunci untuk menemukan dokumen secara cepat dan tepat.</p>

      <form method="get" action="<?= site_url('informasi-publik/pencarian') ?>" class="search-shell">
        <div class="row g-2 align-items-center">
          <div class="col-12 col-lg-9">
            <input type="text" name="q" class="form-control search-main" value="<?= esc($q ?? '') ?>" placeholder="Contoh: Perolehan suara Pilkada Serentak 2024 ">
          </div>
          <div class="col-12 col-lg-3 d-flex gap-2">
            <button class="btn btn-primary w-100" type="submit"><i class="bi bi-search me-1"></i>Cari</button>
          </div>
        </div>
      </form>
          </div>
        </div>

        <div class="row g-3 hero-stat" id="statistik">
          <div class="col-6 col-lg-3"><div class="hero-stat-item"><div class="n"><?= number_format($cntSetiapSaat, 0, ',', '.') ?></div><div class="t">Setiap Saat</div></div></div>
          <div class="col-6 col-lg-3"><div class="hero-stat-item"><div class="n"><?= number_format($cntBerkala, 0, ',', '.') ?></div><div class="t">Berkala</div></div></div>
          <div class="col-6 col-lg-3"><div class="hero-stat-item"><div class="n"><?= number_format($cntSertaMerta, 0, ',', '.') ?></div><div class="t">Serta Merta</div></div></div>
          <div class="col-6 col-lg-3"><div class="hero-stat-item"><div class="n"><?= number_format($cntDikecualikan, 0, ',', '.') ?></div><div class="t">Dikecualikan</div></div></div>
        </div>
      </section>
    </div>
  </section>

  <main class="container py-1">
    <?php if (!empty(trim((string) ($q ?? '')))): ?>
    <section class="results-flat">
      <div class="results-flat-head">
        <h6 class="results-flat-title">Hasil Pencarian</h6>
        <?php if (!empty($q)): ?>
          <span class="badge text-bg-light">Kata kunci: <?= esc($q) ?></span>
        <?php endif; ?>
      </div>
        <div class="search-meta d-flex justify-content-between align-items-center flex-wrap gap-1">
          <small class="text-muted">Total hasil: <?= (int) $pager->getTotal('public') ?></small>
        </div>

        <div class="row g-3">
          <div class="col-lg-9">
            <?php if (!empty($items)): ?>
              <div class="result-list">
                <?php foreach ($items as $it): ?>
                  <div class="result-row">
                    <div>
                      <a href="<?= site_url('informasi-publik/detil/' . (int) $it['id']) ?>" class="result-title"><?= esc($it['nama_dokumen']) ?></a>
                      <?php if (!empty($it['ringkasan'])): ?>
                        <div class="result-summary"><?= esc(character_limiter((string) $it['ringkasan'], 160)) ?></div>
                      <?php endif; ?>
                      <?php
                        $jenisPemiluLabel = trim((string) ($it['jenis_pemilu_nama'] ?? ''));
                        if ($jenisPemiluLabel === '') {
                          $jenisPemiluLabel = (($it['kategori_pemilu'] ?? ($it['kategori'] ?? 'non_pemilu')) === 'pemilu')
                            ? 'Pemilu'
                            : 'Non-Pemilu';
                        }
                      ?>
                      <div class="result-meta-pills">
                        <span class="result-meta-pill"><i class="bi bi-bookmark-check"></i> <?= esc($jenisPemiluLabel) ?></span>
                        <span class="result-meta-pill"><i class="bi bi-diagram-3"></i> <?= esc($jenisInformasiMap[$it['jenis_informasi'] ?? ''] ?? '-') ?></span>
                        <span class="result-meta-pill"><i class="bi bi-eye"></i> <?= number_format((int) ($it['view_count'] ?? 0), 0, ',', '.') ?></span>
                      </div>
                    </div>
                    <div class="result-preview">
                      <?php if (!empty($it['cover'])): ?>
                        <img src="<?= base_url($it['cover']) ?>" alt="Preview <?= esc($it['nama_dokumen']) ?>">
                      <?php else: ?>
                        <div class="result-preview-empty">
                          <i class="bi bi-file-earmark-text fs-4 d-block mb-1"></i>
                          Preview belum tersedia
                        </div>
                      <?php endif; ?>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
              <div class="mt-3"><?= $pager->links('public', 'bootstrap') ?></div>
            <?php else: ?>
              <div class="text-center text-muted py-4">Belum ada data sesuai kata kunci yang dicari.</div>
            <?php endif; ?>
          </div>

          <div class="col-lg-3">
            <?php
              $termCounts = [];
              $queryTerms = preg_split('/\s+/', strtolower(trim((string) ($q ?? ''))), -1, PREG_SPLIT_NO_EMPTY) ?: [];
              foreach (($items ?? []) as $it) {
                $raw = (string) ($it['kata_kunci'] ?? '');
                if ($raw === '') {
                  continue;
                }
                $parts = preg_split('/[,\n;]+/', strtolower($raw), -1, PREG_SPLIT_NO_EMPTY) ?: [];
                foreach ($parts as $part) {
                  $term = trim($part);
                  if ($term === '' || mb_strlen($term) < 3) {
                    continue;
                  }
                  if (in_array($term, $queryTerms, true)) {
                    continue;
                  }
                  $termCounts[$term] = ($termCounts[$term] ?? 0) + 1;
                }
              }
              arsort($termCounts);
              $relatedTerms = array_slice(array_keys($termCounts), 0, 12);
            ?>
            <aside class="related-search">
              <h6>Sering Dicari Terkait</h6>
              <div class="hint">Saran kata kunci yang paling sering muncul dari hasil saat ini.</div>
              <?php if (!empty($relatedTerms)): ?>
                <div class="related-search-list">
                  <?php foreach ($relatedTerms as $term): ?>
                    <a class="related-search-item" href="<?= site_url('informasi-publik/pencarian?q=' . urlencode($term)) ?>"><?= esc($term) ?></a>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <div class="text-muted small">Belum ada kata kunci terkait.</div>
              <?php endif; ?>
            </aside>
          </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="pemilu-showcase mb-3">
      <div class="pemilu-track">
        <?php if (!empty($jenisPemilu)): ?>
          <?php foreach ($jenisPemilu as $jp): ?>
            <a class="pemilu-pill" href="<?= site_url('informasi-publik/jenis-pemilu?jenis_pemilu_id=' . (int) $jp['id']) ?>">
              <i class="bi bi-tag"></i>
              <span><?= esc($jp['nama']) ?></span>
              <i class="bi bi-arrow-right-short"></i>
            </a>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="text-muted">Data jenis pemilu belum tersedia.</div>
        <?php endif; ?>
      </div>
    </section>

    <section class="row g-3 mb-3" id="terbaru">
      <div class="col-xl-7">
        <div class="section-card h-100">
          <div class="section-head">Dokumen Terbaru</div>
          <div class="section-body d-grid gap-2">
            <?php if (!empty($latestItems)): ?>
              <?php foreach ($latestItems as $it): ?>
                <div class="feed-item">
                  <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                      <a href="<?= site_url('informasi-publik/detil/' . (int) $it['id']) ?>" class="title"><?= esc($it['nama_dokumen']) ?></a>
                      <?php
                        $metaParts = [];
                        $grupNama = trim((string) ($it['grup_nama'] ?? ''));
                        if ($grupNama !== '') {
                          $metaParts[] = $grupNama;
                        }
                        $isPemilu = (($it['kategori_pemilu'] ?? ($it['kategori'] ?? 'non_pemilu')) === 'pemilu');
                        $jenisPemiluNama = trim((string) ($it['jenis_pemilu_nama'] ?? ''));
                        if ($isPemilu && $jenisPemiluNama !== '') {
                          $metaParts[] = $jenisPemiluNama;
                        }
                      ?>
                      <?php if (!empty($metaParts)): ?>
                        <div class="muted-sm mt-1"><?= esc(implode(' • ', $metaParts)) ?></div>
                      <?php endif; ?>
                    </div>
                    <div class="text-end">
                      <div class="badge text-bg-light"><i class="bi bi-eye"></i> <?= number_format((int) ($it['view_count'] ?? 0), 0, ',', '.') ?></div>
                      <div class="badge text-bg-light"><i class="bi bi-download"></i> <?= number_format((int) ($it['download_count'] ?? 0), 0, ',', '.') ?></div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="text-muted">Belum ada data terbaru.</div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="col-xl-5">
        <div class="popular-stack">
          <div class="popular-block">
            <div class="popular-head"><i class="bi bi-bookmark-heart-fill"></i>Favorit</div>
            <ol class="popular-list">
              <?php foreach (($favoriteItems ?? []) as $row): ?>
                <li><a href="<?= site_url('informasi-publik/detil/' . (int) ($row['id'] ?? 0)) ?>"><?= esc($row['nama_dokumen'] ?? '-') ?></a></li>
              <?php endforeach; ?>
              <?php if (empty($favoriteItems ?? [])): ?>
                <li class="muted-sm">Belum ada dokumen favorit.</li>
              <?php endif; ?>
            </ol>
          </div>
          <div class="popular-block">
            <div class="popular-head"><i class="bi bi-fire"></i>Populer</div>
            <ol class="popular-list">
              <?php foreach (($popularViewed ?? []) as $row): ?>
                <li><a href="<?= site_url('informasi-publik/detil/' . (int) ($row['id'] ?? 0)) ?>"><?= esc($row['nama_dokumen'] ?? '-') ?></a> <span class="muted-sm">(<?= number_format((int) ($row['metric_total'] ?? 0), 0, ',', '.') ?>)</span></li>
              <?php endforeach; ?>
              <?php if (empty($popularViewed ?? [])): ?>
                <li class="muted-sm">Belum ada data populer.</li>
              <?php endif; ?>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="cta-strip mb-4">
      <div>
        <h6 class="mb-1">Butuh layanan PPID?</h6>
        <p>Ajukan permohonan informasi publik atau lacak tiket secara mandiri.</p>
      </div>
      <div class="d-flex gap-2">
        <a href="<?= site_url('informasi-publik/permohonan') ?>" class="btn btn-light btn-sm">Buat Permohonan</a>
        <a href="<?= site_url('informasi-publik/permohonan/lacak') ?>" class="btn btn-outline-light btn-sm">Lacak Tiket</a>
      </div>
    </section>
  </main>

  <a href="#top" class="floating-top" aria-label="Kembali ke atas"><i class="bi bi-arrow-up"></i></a>

<?= $this->endSection() ?>

<?= $this->section('pageScripts') ?>
<script>
(() => {
  const hero = document.querySelector('.landing-hero');
  const root = document.querySelector('.galaxy-bg');
  const canvas = root ? root.querySelector('.galaxy-canvas') : null;
  if (!hero || !root || !canvas) return;

  const ctx = canvas.getContext('2d');
  if (!ctx) return;

  const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  let width = 0;
  let height = 0;
  let dpr = 1;
  let rafId = 0;
  let stars = [];
  let centerX = 0;
  let centerY = 0;
  let maxRadius = 0;

  const desktopStars = 260;
  const mobileStars = 170;

  function rand(min, max) {
    return Math.random() * (max - min) + min;
  }

  function setSize() {
    const rect = hero.getBoundingClientRect();
    width = Math.max(Math.floor(rect.width), 320);
    height = Math.max(Math.floor(rect.height), 220);
    dpr = Math.min(2, window.devicePixelRatio || 1);
    canvas.width = Math.floor(width * dpr);
    canvas.height = Math.floor(height * dpr);
    canvas.style.width = `${width}px`;
    canvas.style.height = `${height}px`;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    centerX = width - Math.max(64, Math.min(120, width * 0.095));
    centerY = Math.max(44, Math.min(96, height * 0.18));
    maxRadius = Math.hypot(centerX + 60, Math.max(centerY, height - centerY) + 60);
  }

  function createStars() {
    const count = window.innerWidth < 768 ? mobileStars : desktopStars;
    stars = [];

    for (let i = 0; i < count; i++) {
      const radius = Math.pow(Math.random(), 0.62) * maxRadius;
      const angle = rand(0, Math.PI * 2);
      stars.push({
        radius,
        angle,
        orbitSpeed: rand(-0.00036, 0.00036),
        radialPulse: rand(0, Math.PI * 2),
        radialPulseSpeed: rand(0.0012, 0.0034),
        radialJitter: rand(1.5, 14),
        twinkle: rand(0, Math.PI * 2),
        twinkleSpeed: rand(0.013, 0.042),
        size: rand(0.35, 1.9),
        alphaBase: rand(0.16, 0.75),
        warm: Math.random() < 0.32
      });
    }
  }

  function drawFrame() {
    ctx.clearRect(0, 0, width, height);

    const halo = ctx.createRadialGradient(centerX, centerY, 0, centerX, centerY, maxRadius * 1.28);
    halo.addColorStop(0, 'rgba(255, 206, 220, 0.14)');
    halo.addColorStop(0.2, 'rgba(255, 188, 206, 0.09)');
    halo.addColorStop(0.46, 'rgba(255, 174, 198, 0.06)');
    halo.addColorStop(0.72, 'rgba(255, 166, 194, 0.028)');
    halo.addColorStop(1, 'rgba(255, 165, 190, 0)');
    ctx.fillStyle = halo;
    ctx.fillRect(0, 0, width, height);

    for (let i = 0; i < stars.length; i++) {
      const s = stars[i];
      s.angle += s.orbitSpeed;
      s.radialPulse += s.radialPulseSpeed;
      s.twinkle += s.twinkleSpeed;

      const orbitRadius = s.radius + Math.sin(s.radialPulse) * s.radialJitter;
      const x = centerX + Math.cos(s.angle) * orbitRadius;
      const y = centerY + Math.sin(s.angle) * orbitRadius;
      const twinkle = (Math.sin(s.twinkle) + 1) * 0.5;
      const alpha = s.alphaBase * (0.52 + twinkle * 0.48);
      const starSize = s.size * (0.82 + twinkle * 0.38);

      if (x < -14 || x > width + 14 || y < -14 || y > height + 14) continue;

      if (starSize > 1.15) {
        const glow = ctx.createRadialGradient(x, y, 0, x, y, starSize * 4.8);
        glow.addColorStop(0, s.warm ? `rgba(255, 232, 210, ${alpha * 0.72})` : `rgba(255, 235, 245, ${alpha * 0.7})`);
        glow.addColorStop(1, 'rgba(255, 235, 245, 0)');
        ctx.fillStyle = glow;
        ctx.fillRect(x - starSize * 5, y - starSize * 5, starSize * 10, starSize * 10);
      }

      ctx.beginPath();
      ctx.arc(x, y, starSize, 0, Math.PI * 2);
      ctx.fillStyle = s.warm ? `rgba(255, 234, 214, ${alpha})` : `rgba(250, 244, 255, ${alpha})`;
      ctx.fill();
    }
  }

  function animate() {
    drawFrame();
    rafId = window.requestAnimationFrame(animate);
  }

  function rebuild() {
    if (rafId) window.cancelAnimationFrame(rafId);
    setSize();
    createStars();
    drawFrame();
    if (!prefersReduced) {
      rafId = window.requestAnimationFrame(animate);
    }
  }

  let resizeTimer = null;
  window.addEventListener('resize', () => {
    window.clearTimeout(resizeTimer);
    resizeTimer = window.setTimeout(rebuild, 180);
  });

  rebuild();
})();
</script>
<?= $this->endSection() ?>
