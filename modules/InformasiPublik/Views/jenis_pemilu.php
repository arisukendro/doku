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
    .jenis-nav-box {
      border: 1px solid #d8e8e4;
      border-radius: 12px;
      background: #fff;
      padding: .8rem;
      margin-bottom: .8rem;
    }
    .jenis-nav-title {
      margin: 0 0 .5rem;
      font-size: .94rem;
      font-weight: 700;
      color: #0b615c;
    }
    .jenis-nav-list {
      max-height: 360px;
      overflow: auto;
      display: grid;
      gap: .45rem;
      padding-right: .2rem;
    }
    .jenis-nav-item {
      border: 1px solid #dcebe8;
      border-radius: 10px;
      background: #fbfdfc;
      padding: .48rem .55rem;
      text-decoration: none;
      color: #0f2a38;
      display: block;
    }
    .jenis-nav-item:hover {
      border-color: #92cec3;
      color: #0e8a86;
      background: #f4fbf9;
    }
    .jenis-nav-item.active {
      border-color: #6fb9ab;
      background: linear-gradient(120deg, #f2faf8, #e9f6f3);
      box-shadow: inset 0 0 0 1px rgba(111, 185, 171, .18);
      color: #0f2a38;
    }
    .jenis-nav-item .name {
      font-weight: 700;
      line-height: 1.28;
      white-space: normal;
      word-break: break-word;
    }
    .jenis-nav-item .meta {
      color: #5f7a86;
      font-size: .8rem;
      margin-top: .16rem;
    }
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
    .search-wrap .form-select {
      min-height: 54px;
      border-radius: 12px;
      font-size: 1.08rem;
    }
    .search-wrap .btn {
      min-height: 54px;
      border-radius: 12px;
      font-weight: 600;
      font-size: 1.02rem;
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
      color: #0b615c;
    }
    .result-list {
      border: 1px solid #d8e9e5;
      border-radius: 12px;
      background: #fff;
      overflow: hidden;
    }
    .result-row {
      display: grid;
      grid-template-columns: minmax(0,1fr) 180px;
      gap: .8rem;
      align-items: start;
      padding: .85rem .95rem;
      border-bottom: 1px solid #e8f2ef;
    }
    .result-row:last-child { border-bottom: 0; }
    @media (max-width: 991.98px) {
      .result-row { grid-template-columns: 1fr; }
    }
    .result-title {
      text-decoration: none;
      color: #0f2a38;
      font-weight: 700;
    }
    .result-title:hover { color: #0e8a86; }
    .result-summary { margin-top: .3rem; color: #4d6571; font-size: .9rem; }
    .meta-pills { margin-top: .35rem; display: flex; flex-wrap: wrap; gap: .4rem; }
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
    .preview {
      border: 1px solid #dbeae6;
      border-radius: 10px;
      min-height: 112px;
      background: #f8fcfb;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: .35rem;
    }
    .preview img {
      width: 100%;
      height: 100%;
      max-height: 140px;
      object-fit: cover;
      border-radius: 8px;
    }
    .preview-empty { color: #6f8792; font-size: .82rem; text-align: center; }
    .top-view-box {
      border: 1px solid #d8e8e4;
      border-radius: 12px;
      background: #fff;
      padding: .8rem;
      height: auto;
    }
    .top-view-title {
      margin: 0 0 .5rem;
      font-size: .94rem;
      font-weight: 700;
      color: #0b615c;
    }
    .fire-icon {
      color: #ff7a00;
      display: inline-flex;
      margin-right: .3rem;
      filter: drop-shadow(0 0 5px rgba(255, 122, 0, .55));
      animation: fireGlow 1.25s ease-in-out infinite;
    }
    @keyframes fireGlow {
      0%, 100% {
        transform: scale(1);
        filter: drop-shadow(0 0 4px rgba(255, 122, 0, .45));
      }
      50% {
        transform: scale(1.08);
        filter: drop-shadow(0 0 9px rgba(255, 122, 0, .82));
      }
    }
    .top-view-list {
      list-style: none;
      margin: 0;
      padding: 0;
      display: grid;
      gap: .5rem;
    }
    .top-view-item {
      border: 1px solid #e3efec;
      border-radius: 10px;
      background: #fafdfc;
      padding: .5rem .6rem;
    }
    .top-view-item a {
      color: #0f2a38;
      text-decoration: none;
      font-weight: 600;
      line-height: 1.28;
      display: inline-block;
    }
    .top-view-item a:hover {
      color: #0e8a86;
    }
    .top-view-meta {
      margin-top: .22rem;
      color: #6a8290;
      font-size: .8rem;
    }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

  <section class="top-hero mb-4">
    <div class="container py-4">
      <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
        <div>
          <div class="title">Jelajahi Data Pemilu Kami</div>
          <div class="sub">Pilih jenis pemilu untuk menampilkan dokumen terkait secara lebih terfokus.</div>
        </div>
        
      </div>
    </div>
  </section>

  <main class="container pb-4">
    <?php
      $placeholderJenis = 'jenis pemilu terpilih';
      if (!empty($selectedJenis['nama_singkat'])) {
          $placeholderJenis = (string) $selectedJenis['nama_singkat'];
      } elseif (!empty($selectedJenis['nama'])) {
          $placeholderJenis = (string) $selectedJenis['nama'];
      }
    ?>
    <section class="search-wrap">
      <form method="get" class="row g-2 align-items-center justify-content-center">
        <div class="col-lg-5">
          <input type="text" name="q" class="form-control" value="<?= esc($q ?? '') ?>" placeholder="Cari di <?= esc($placeholderJenis) ?>">
        </div>
        <div class="col-lg-4">
          <select name="jenis_pemilu_id" class="form-select">
            <option value="">-- Semua --</option>
            <?php foreach (($jenisPemilu ?? []) as $jp): ?>
              <option value="<?= (int) ($jp['id'] ?? 0) ?>" <?= ((int) ($selectedJenisPemiluId ?? 0) === (int) ($jp['id'] ?? 0)) ? 'selected' : '' ?>>
                <?= esc($jp['nama'] ?? '-') ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-lg-2 d-grid">
          <button class="btn btn-primary" type="submit"><i class="bi bi-search me-1"></i>Cari</button>
        </div>
      </form>
    </section>

    <section class="result-flat">
      <div class="row g-3">
        <div class="col-lg-8">
          <div class="result-flat-head">
            <h6 class="result-flat-title">
              <?php if (!empty($selectedJenis['nama'])): ?>
                Hasil untuk: <?= esc($selectedJenis['nama']) ?>
              <?php else: ?>
                Pilih jenis pemilu untuk melihat dokumen.
              <?php endif; ?>
            </h6>
          </div>
          <div class="result-list">
            <?php if (!empty($items)): ?>
              <?php foreach ($items as $it): ?>
                <div class="result-row">
                  <div>
                    <a href="<?= site_url('informasi-publik/detil/' . (int) $it['id']) ?>" class="result-title"><?= esc($it['nama_dokumen']) ?></a>
                    <?php if (!empty($it['ringkasan'])): ?>
                      <?php $ringkasanText = html_entity_decode((string) $it['ringkasan'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                      <div class="result-summary"><?= esc(character_limiter($ringkasanText, 160)) ?></div>
                    <?php endif; ?>
                    <div class="meta-pills">
                      <span class="meta-pill"><i class="bi bi-diagram-3"></i> <?= esc($jenisInformasiMap[$it['jenis_informasi'] ?? ''] ?? '-') ?></span>
                      <span class="meta-pill"><i class="bi bi-eye"></i> <?= number_format((int) ($it['view_count'] ?? 0), 0, ',', '.') ?></span>
                    </div>
                  </div>
                  <div class="preview">
                    <?php if (!empty($it['cover'])): ?>
                      <img src="<?= base_url($it['cover']) ?>" alt="Preview <?= esc($it['nama_dokumen']) ?>">
                    <?php else: ?>
                      <div class="preview-empty"><i class="bi bi-file-earmark-text fs-5 d-block mb-1"></i>Preview belum tersedia</div>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="text-center text-muted py-4">Belum ada dokumen pada filter ini.</div>
            <?php endif; ?>
          </div>
          <?php if ($pager): ?>
            <div class="pt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
              <div><?= $pager->links('publicJenisPemilu', 'bootstrap') ?></div>
              <small class="text-muted">Total data: <?= (int) $pager->getTotal('publicJenisPemilu') ?></small>
            </div>
          <?php endif; ?>
        </div>

        <div class="col-lg-4">
          <aside class="jenis-nav-box">
            <div class="jenis-nav-list">
              <?php foreach (($jenisPemilu ?? []) as $jp): ?>
                <?php $isActive = (int) ($jp['id'] ?? 0) === (int) ($selectedJenisPemiluId ?? 0); ?>
                <a href="<?= site_url('informasi-publik/jenis-pemilu?jenis_pemilu_id=' . (int) $jp['id']) ?>" class="jenis-nav-item <?= $isActive ? 'active' : '' ?>">
                  <div class="name"><?= esc($jp['nama'] ?? '-') ?></div>
                  <div class="meta"><?= number_format((int) ($jp['total_item'] ?? 0), 0, ',', '.') ?> dokumen</div>
                </a>
              <?php endforeach; ?>
            </div>
          </aside>

          <aside class="top-view-box">
            <h6 class="top-view-title"><span class="fire-icon"><i class="bi bi-fire"></i></span>Populer</h6>
            <?php if (!empty($topViewed)): ?>
              <ul class="top-view-list">
                <?php foreach ($topViewed as $row): ?>
                  <li class="top-view-item">
                    <a href="<?= site_url('informasi-publik/detil/' . (int) ($row['id'] ?? 0)) ?>"><?= esc($row['nama_dokumen'] ?? '-') ?></a>
                    <div class="top-view-meta">
                      <i class="bi bi-eye"></i>
                      <?= number_format((int) ($row['view_count'] ?? $row['metric_total'] ?? 0), 0, ',', '.') ?>
                    </div>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php else: ?>
              <div class="text-muted small">Belum ada data top view.</div>
            <?php endif; ?>
          </aside>
        </div>
      </div>
    </section>
  </main>

<?= $this->endSection() ?>
