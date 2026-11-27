<?= $this->extend('\Modules\ProdukHukum\Views\layout') ?>
<?= $this->section('content_produkhukum') ?>

<style>
  .ph-stat-sm {
    border: 1px solid #e7edf7;
    border-radius: .7rem;
    padding: .65rem .8rem;
    background: #fff;
    height: 100%;
  }
  .ph-stat-sm .label { color: #607089; font-size: .8rem; }
  .ph-stat-sm .value { color: #153864; font-weight: 700; font-size: 1.08rem; line-height: 1.1; }
  tr.row-clickable { cursor: pointer; }
</style>

<div class="row g-2 mb-3">
  <div class="col-md-3 col-6">
    <div class="ph-stat-sm">
      <div class="label">Total Produk</div>
      <div class="value"><?= number_format((int) ($stats['total_produk'] ?? 0), 0, ',', '.') ?></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="ph-stat-sm">
      <div class="label">Tahun <?= esc($stats['label_tahun_ini'] ?? date('Y')) ?></div>
      <div class="value"><?= number_format((int) ($stats['tahun_ini'] ?? 0), 0, ',', '.') ?></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="ph-stat-sm">
      <div class="label">Bulan Ini</div>
      <div class="value"><?= number_format((int) ($stats['bulan_ini'] ?? 0), 0, ',', '.') ?></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="ph-stat-sm">
      <div class="label">Status Dipesan</div>
      <div class="value text-warning-emphasis"><?= number_format((int) ($stats['tanpa_file'] ?? 0), 0, ',', '.') ?></div>
      <a href="javascript:void(0)"
         class="small text-decoration-none d-inline-block mt-1 js-open-dipesan-ph"
         data-bs-toggle="modal"
         data-bs-target="#modalDipesanProduk">
        <i class="bi bi-list-ul me-1"></i>Lihat daftar
      </a>
    </div>
  </div>
</div>

<div class="d-flex justify-content-end align-items-center mb-3 flex-wrap gap-2">
  <?php if ((string) session('level') === 'admin' || ((string) session('level') === 'operator' && has_app_role('operator_produk_hukum'))): ?>
    <div class="d-flex gap-2">
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-circle"></i> Baru
      </button>
      <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalPrint">
        <i class="bi bi-printer"></i> Katalog
      </button>
    </div>
  <?php endif ?>
</div>

<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
  <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<div class="filter-content">
<form method="get" action="<?= site_url('produkhukum') ?>" class="bg-light border rounded p-3 mb-3 shadow-sm">
  <input type="hidden" name="kategori" value="<?= esc($kategoriId) ?>">
  <div class="row g-2 align-items-end">
    <div class="col-12 col-md-6 col-lg-7">
      <label class="form-label small text-muted mb-1">Kata kunci</label>
      <input type="text" name="q" class="form-control" placeholder="Cari nomor, judul, atau kata kunci" value="<?= esc($keyword) ?>">
    </div>
    <div class="col-6 col-md-3 col-lg-2">
      <label class="form-label small text-muted mb-1">Tahun</label>
      <select name="tahun" class="form-select">
        <option value="">Semua Tahun</option>
        <?php foreach (($tahunList ?? []) as $t): ?>
          <option value="<?= esc($t) ?>" <?= (string) ($tahun ?? '') === (string) $t ? 'selected' : '' ?>>
            <?= esc($t) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-6 col-md-3 col-lg-3 d-flex gap-2">
      <button class="btn btn-secondary w-100" type="submit">
        <i class="bi bi-search"></i> Terapkan
      </button>
      <a href="<?= site_url('produkhukum?kategori=' . $kategoriId) ?>" class="btn btn-outline-secondary w-100">Reset</a>
    </div>
  </div>
</form>
</div>

<div class="table-responsive bg-light rounded p-3 shadow-sm">
    <?php $showNoColumn = ((string) ($kategoriId ?? 'all') === 'all'); ?>
    <?php
      $currentLevel = (string) (session('level') ?? '');
      $canManageProduk = $currentLevel === 'admin' || ($currentLevel === 'operator' && has_app_role('operator_produk_hukum'));
      $canShowAction = $canManageProduk;
    ?>
    <table class="table table-striped table-hover align-middle mb-0">
      <thead class="bg-light fw-semibold text-secondary">
        <tr>
          <?php if ($showNoColumn): ?>
            <th class="px-3 py-2" style="width: 56px;">No</th>
          <?php endif; ?>
          <th class="px-3 py-2">Reg</th>
          <th class="px-3 py-2">Nomor</th>
          <th class="px-3 py-2">Judul</th>
          <th class="px-3 py-2">Tanggal</th>
          <th class="px-3 py-2 text-center" style="width: 70px;">File</th>
          <th class="px-3 py-2 text-center" style="width: 130px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $today = date('Y-m-d'); ?>
        <?php if (!empty($produk)): ?>
          <?php
            $request = service('request');
            $page = (int) ($request->getGet('page') ?? $request->getGet('page_default') ?? 1);
            $page = max(1, $page);
            $startNo = (($page - 1) * 10) + 1;
          ?>
          <?php foreach ($produk as $idx => $p): ?>
            <?php
              $tanggalInput = $p['created_at'] ?? $p['tanggal'] ?? null;
              $isBaru = !empty($tanggalInput) && substr((string) $tanggalInput, 0, 10) === $today;
            ?>
            <tr>
              <?php if ($showNoColumn): ?>
                <td class="px-3"><?= $startNo + $idx ?></td>
              <?php endif; ?>
              <td class="px-3">
                <?= esc($p['no_register'] ?: '-') ?>
                <?php if ($isBaru): ?>
                  <span class="badge bg-danger ms-1">Baru</span>
                <?php endif; ?>
              </td>
              <td class="px-3">
                <div><?= esc($p['nomor'] ?: '-') ?></div>
                <?php if ((int) ($p['jml_file'] ?? 0) === 0): ?>
                  <small class="badge text-bg-warning">dipesan</small>
                <?php endif ?>
              </td>
              <td class="px-3"><?= esc($p['judul']) ?></td>
              <td class="px-3"><?= date('j M Y', strtotime($p['tanggal'])) ?></td>
              <td class="px-3 text-center">
                <span class="badge <?= ((int) ($p['jml_file'] ?? 0) > 0) ? 'text-bg-success' : 'text-bg-warning' ?>">
                  <?= (int) ($p['jml_file'] ?? 0) ?>
                </span>
              </td>
              <td class="px-3 text-center text-nowrap">
                <div class="btn-group btn-group-sm">
                  <a href="<?= site_url('produkhukum/detil/' . $p['id']) ?>" class="btn btn-outline-primary">
                    <i class="bi bi-eye me-1"></i>Detil
                  </a>
                  <?php if ($canManageProduk): ?>
                    <button type="button"
                            class="btn btn-outline-primary dropdown-toggle dropdown-toggle-split"
                            data-bs-toggle="dropdown"
                            data-bs-popper-config='{"strategy":"fixed"}'
                            aria-expanded="false">
                      <span class="visually-hidden">Aksi lainnya</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                      <li>
                        <a href="<?= site_url('produkhukum/edit/' . $p['id']) ?>" class="dropdown-item">
                          <i class="bi bi-pencil me-2 text-warning"></i>Edit
                        </a>
                      </li>
                      <li>
                        <button type="button"
                                class="dropdown-item text-danger btnDelete"
                                data-bs-toggle="modal"
                                data-bs-target="#modalDelete"
                                data-id="<?= $p['id'] ?>"
                                data-judul="<?= esc($p['judul']) ?>">
                          <i class="bi bi-trash me-2"></i>Hapus
                        </button>
                      </li>
                    </ul>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach ?>
        <?php else: ?>
          <tr>
            <td colspan="<?= $showNoColumn ? 7 : 6 ?>" class="text-center text-muted py-4">Tidak ada data produk hukum pada kategori ini.</td>
          </tr>
        <?php endif ?>
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
    <div><?= $pager->links('default', 'bootstrap') ?></div>
    <div class="small text-muted">Total Data: <?= $pager->getTotal() ?></div>
  </div>
</div>

<?= view('Modules\ProdukHukum\Views\_modal') ?>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<?= view('Modules\ProdukHukum\Views\_script') ?>
<?= $this->endSection() ?>
