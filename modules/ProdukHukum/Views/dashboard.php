<?= $this->extend('\Modules\ProdukHukum\Views\layout') ?>
<?= $this->section('content_produkhukum') ?>

<style>
  .ph-stat-card {
    border: 1px solid #e7edf7;
    border-radius: .8rem;
    background: #fff;
    padding: .85rem 1rem;
    height: 100%;
  }
  .ph-stat-label { color: #5a6782; font-size: .82rem; }
  .ph-stat-value { font-size: 1.4rem; font-weight: 700; color: #14345d; line-height: 1.1; }
  .ph-list-card { border: 1px solid #e7edf7; border-radius: .8rem; }
  .ph-list-head { border-bottom: 1px solid #e7edf7; padding: .8rem 1rem; background: #f8fbff; border-radius: .8rem .8rem 0 0; }
  tr.row-clickable { cursor: pointer; }
</style>

<div class="row g-3 mb-3">
  <div class="col-md-4 col-6">
    <div class="ph-stat-card">
      <div class="ph-stat-label">Total Produk</div>
      <div class="ph-stat-value"><?= number_format((int) ($stats['total_produk'] ?? 0), 0, ',', '.') ?></div>
    </div>
  </div>
  <div class="col-md-4 col-6 order-3 order-md-3">
    <div class="ph-stat-card">
      <div class="ph-stat-label">Bulan Ini</div>
      <div class="ph-stat-value"><?= number_format((int) ($stats['bulan_ini'] ?? 0), 0, ',', '.') ?></div>
    </div>
  </div>
  <div class="col-md-4 col-6 order-2 order-md-2">
    <div class="ph-stat-card">
      <div class="ph-stat-label">Tahun <?= esc($stats['label_tahun_ini'] ?? date('Y')) ?></div>
      <div class="ph-stat-value"><?= number_format((int) ($stats['tahun_ini'] ?? 0), 0, ',', '.') ?></div>
    </div>
  </div>
</div>

<div class="ph-list-card">
  <div class="ph-list-head d-flex justify-content-between align-items-center">
    <div class="fw-semibold">Ringkasan Kategori</div>
    <small class="text-muted">Basis pengelolaan arsip per kategori</small>
  </div>
  <div class="table-responsive bg-light rounded p-3 shadow-sm">
    <table class="table table-striped table-hover align-middle mb-0">
      <thead class="bg-light fw-semibold text-secondary">
        <tr>
          <th class="px-3 py-2" style="width: 56px;">No</th>
          <th class="px-3 py-2">Kategori</th>
          <th class="px-3 py-2 text-center" style="width: 130px;">Total Dokumen</th>
          <th class="px-3 py-2 text-center" style="width: 140px;">Tanpa Lampiran</th>
          <th class="px-3 py-2 text-center" style="width: 130px;">Tahun Ini</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($rekapKategori)): ?>
          <?php foreach ($rekapKategori as $i => $r): ?>
            <tr class="row-clickable"
                data-href="<?= site_url('produkhukum?kategori=' . $r['id']) ?>"
                role="link"
                tabindex="0">
              <td class="px-3"><?= $i + 1 ?></td>
              <td class="px-3">
                <?= esc($r['nama']) ?>
                <?php if ((int) ($r['baru'] ?? 0) > 0): ?>
                  <span class="badge text-bg-success ms-2"><?= (int) $r['baru'] ?></span>
                <?php endif; ?>
              </td>
              <td class="px-3 text-center"><span class="badge text-bg-primary"><?= (int) ($r['total_produk'] ?? 0) ?></span></td>
              <td class="px-3 text-center"><span class="badge text-bg-warning"><?= (int) ($r['tanpa_file'] ?? 0) ?></span></td>
              <td class="px-3 text-center"><span class="badge text-bg-info"><?= (int) ($r['tahun_ini'] ?? 0) ?></span></td>
            </tr>
          <?php endforeach ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-center text-muted py-4">Belum ada data kategori atau dokumen.</td>
          </tr>
        <?php endif ?>
      </tbody>
    </table>
  </div>
</div>

<?= view('Modules\ProdukHukum\Views\_modal') ?>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  document.addEventListener('click', function (e) {
    const actionControl = e.target.closest('a, button, input, select, textarea, label');
    if (actionControl) return;

    const row = e.target.closest('tr.row-clickable');
    if (row?.dataset?.href) window.location.href = row.dataset.href;
  });

  document.addEventListener('keydown', function (e) {
    const row = e.target.closest('tr.row-clickable');
    if (!row) return;
    if (e.key !== 'Enter' && e.key !== ' ') return;

    e.preventDefault();
    if (row.dataset.href) window.location.href = row.dataset.href;
  });
</script>
<?= view('Modules\ProdukHukum\Views\_script') ?>
<?= $this->endSection() ?>
