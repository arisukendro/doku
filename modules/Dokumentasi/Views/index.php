<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<?php
  $inventories = is_array($inventories ?? null) ? $inventories : [];
  $moduleGuides = is_array($moduleGuides ?? null) ? $moduleGuides : [];
  $featureGuides = is_array($featureGuides ?? null) ? $featureGuides : [];
  $operationalManuals = is_array($operationalManuals ?? null) ? $operationalManuals : [];
  $summary = is_array($summary ?? null) ? $summary : [];
  $lastUpdateDokumentasi = (string) ($lastUpdateDokumentasi ?? '-');
?>

<style>
  .doc-hero {
    background: linear-gradient(135deg, #08315f 0%, #0d5ca8 48%, #1f8ce0 100%);
    color: #fff;
    border-radius: 14px;
    padding: 1rem 1.1rem;
  }
  .doc-muted { color: rgba(255, 255, 255, 0.86); }
  .doc-card {
    border: 1px solid #dbe7f5;
    border-radius: 12px;
    background: #fff;
    height: auto;
  }
  .doc-chip {
    display: inline-block;
    padding: .2rem .55rem;
    border-radius: 999px;
    border: 1px solid #d0d9e7;
    background: #f8fbff;
    font-size: .74rem;
    color: #35526f;
    margin: 0 .3rem .3rem 0;
  }
  .doc-license {
    max-height: 280px;
    overflow: auto;
    white-space: pre-wrap;
    background: #f8fafc;
    border: 1px solid #d9e2ef;
    border-radius: 10px;
    padding: .9rem;
    font-size: .88rem;
  }
  .doc-sticky-nav {
    position: sticky;
    top: 84px;
  }
  .doc-nav-link {
    display: block;
    border: 1px solid #dbe7f5;
    border-radius: 10px;
    padding: .5rem .65rem;
    margin-bottom: .45rem;
    text-decoration: none;
    color: #1f3a56;
    background: #f8fbff;
    font-size: .86rem;
    line-height: 1.3;
  }
  .doc-nav-link:hover {
    background: #eef6ff;
    color: #0d5ca8;
  }
</style>

<div class="doc-hero mb-3">
  <h5 class="mb-1">Dokumentasi Aplikasi</h5>
  <div class="small doc-muted">Panduan ringkas untuk pengguna awam: lisensi, daftar modul, aturan utama, dan cara pakai.</div>
  <div class="small mt-2">
    Terbaca: <strong><?= (int) ($summary['modules'] ?? 0) ?></strong> modul,
    <strong><?= (int) ($summary['endpoints'] ?? 0) ?></strong> endpoint,
    <strong><?= (int) ($summary['controllers'] ?? 0) ?></strong> controller,
    <strong><?= (int) ($summary['views'] ?? 0) ?></strong> view.
  </div>
  <div class="small mt-1">
    Last Update Dokumentasi: <strong><?= esc($lastUpdateDokumentasi) ?></strong>
  </div>
</div>

<div class="row g-3">
  <div class="col-12 col-xl-9">
    <div class="doc-card p-3 mb-3" id="section-lisensi">
      <h6 class="mb-2">Lisensi & Tanggung Jawab</h6>
      <div class="doc-license"><?= esc($lisensiAplikasi ?? '-') ?></div>
      <div class="small text-muted mt-2">
        Catatan teknis: `composer.json` menyatakan lisensi paket aplikasi `MIT`.
      </div>
    </div>

    <div class="doc-card p-3 mb-3" id="section-fitur-utama">
      <h6 class="mb-3">Panduan Fitur Utama (Langkah Operasional)</h6>
      <div class="row g-3">
        <?php foreach ($featureGuides as $i => $fg): ?>
          <div class="col-12 col-xl-6">
            <div class="doc-card p-3" id="fitur-<?= (int) $i + 1 ?>">
              <h6 class="mb-2"><?= esc($fg['fitur'] ?? '-') ?></h6>
              <div class="small mb-2">
                <strong>Lokasi Menu:</strong>
                <ul class="mb-1">
                  <?php foreach (($fg['menu'] ?? []) as $row): ?>
                    <li><?= esc($row) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
              <div class="small mb-2">
                <strong>Syarat:</strong>
                <ul class="mb-1">
                  <?php foreach (($fg['syarat'] ?? []) as $row): ?>
                    <li><?= esc($row) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
              <div class="small mb-2">
                <strong>Langkah Pakai:</strong>
                <ol class="mb-1">
                  <?php foreach (($fg['langkah'] ?? []) as $row): ?>
                    <li><?= esc($row) ?></li>
                  <?php endforeach; ?>
                </ol>
              </div>
              <div class="small">
                <strong>Jika Gagal:</strong>
                <ul class="mb-0">
                  <?php foreach (($fg['jika_gagal'] ?? []) as $row): ?>
                    <li><?= esc($row) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="doc-card p-3" id="section-modul">
      <h6 class="mb-3">Panduan Per Modul</h6>
      <div class="row g-3">
        <?php foreach ($operationalManuals as $mx => $manual): ?>
          <div class="col-12">
            <div class="doc-card p-3" id="modul-<?= (int) $mx + 1 ?>">
              <h6 class="mb-2"><?= esc($manual['module'] ?? '-') ?></h6>
              <div class="small mb-2"><strong>Ringkasan:</strong> <?= esc($manual['ringkasan'] ?? '-') ?></div>
              <div class="small mb-2"><strong>Role Pengguna:</strong> <?= esc($manual['role'] ?? '-') ?></div>
              <div class="small mb-2">
                <strong>Lokasi Menu:</strong>
                <ul class="mb-1">
                  <?php foreach (($manual['menu'] ?? []) as $row): ?>
                    <li><code><?= esc($row) ?></code></li>
                  <?php endforeach; ?>
                </ul>
              </div>
              <div class="small mb-2">
                <strong>Syarat Data/Akses:</strong>
                <ul class="mb-1">
                  <?php foreach (($manual['syarat'] ?? []) as $row): ?>
                    <li><?= esc($row) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
              <div class="small mb-2">
                <strong>Alur Penggunaan:</strong>
                <ol class="mb-1">
                  <?php foreach (($manual['alur'] ?? []) as $row): ?>
                    <li><?= esc($row) ?></li>
                  <?php endforeach; ?>
                </ol>
              </div>
              <div class="small mb-2">
                <strong>Output Dokumen/Hasil:</strong>
                <ul class="mb-1">
                  <?php foreach (($manual['output'] ?? []) as $row): ?>
                    <li><?= esc($row) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
              <div class="small mb-2">
                <strong>Rule Khusus:</strong>
                <ul class="mb-1">
                  <?php foreach (($manual['rule'] ?? []) as $row): ?>
                    <li><?= esc($row) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
              <div class="small mb-0">
                <strong>Troubleshooting Singkat:</strong>
                <ul class="mb-0">
                  <?php foreach (($manual['troubleshoot'] ?? []) as $row): ?>
                    <li><?= esc($row) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-3">
    <div class="doc-card p-3 doc-sticky-nav">
      <h6 class="mb-2">Navigasi</h6>
      <a class="doc-nav-link" href="#section-lisensi">Lisensi & Tanggung Jawab</a>
      <a class="doc-nav-link" href="#section-fitur-utama">Panduan Fitur Utama</a>
      <a class="doc-nav-link" href="#section-modul">Panduan Per Modul</a>

      <hr class="my-2">
      <div class="small text-muted mb-1">Daftar Modul</div>
      <?php foreach ($operationalManuals as $mx => $manual): ?>
        <a class="doc-nav-link" href="#modul-<?= (int) $mx + 1 ?>">
          <?= esc($manual['module'] ?? '-') ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
