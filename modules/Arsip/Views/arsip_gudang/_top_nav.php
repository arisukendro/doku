<style>
  .arsip-head {
    background: linear-gradient(135deg, #334155 0%, #475569 58%, #64748b 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(51, 65, 85, 0.2);
  }
  .arsip-head-sub {
    color: rgba(255,255,255,.88);
  }
</style>

<div class="arsip-head mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="<?= site_url('arsipgudang') ?>" class="text-decoration-none text-white">
            <h5 class="mb-1">📦 Arsip Gudang</h5>
            <small class="arsip-head-sub d-block">Manajemen arsip fisik dan lokasi penyimpanan</small>
        </a>

        <?php
        $uri = service('uri');
        $isIndex =$uri->getSegment(1) === 'arsipgudang'  && empty($uri->getSegment(2));
        if (((string) session('level') === 'admin' || ((string) session('level') === 'operator' && has_app_role('operator_gudang_arsip'))) && $isIndex): ?>
            <div class="d-flex gap-2 flex-wrap">
                <a href="<?= site_url('arsipgudang/create') ?>" class="btn btn-light">
                    <i class="bi bi-plus-circle"></i>
                    <span class="d-none d-md-inline">Baru</span>
                </a>

                <button type="button"
                        class="btn btn-outline-light"
                        data-bs-toggle="modal"
                        data-bs-target="#modalSearch">
                    <i class="bi bi-search"></i>
                    <span class="d-none d-md-inline">Cari</span>
                </button>

                <a href="<?= site_url('arsip-boks') ?>" class="btn btn-outline-light">
                    <i class="bi bi-box-seam"></i> Boks
                </a>

                <button class="btn btn-outline-light"
                        data-bs-toggle="modal"
                        data-bs-target="#modalCetak">
                    <i class="bi bi-printer"></i> Katalog
                </button>

                <button class="btn btn-outline-light"
                        data-bs-toggle="modal"
                        data-bs-target="#modalLabelSampulBanyak">
                    <i class="bi bi-tags"></i> Label Sampul
                </button>
            </div>
        <?php endif ?>
    </div>
</div>
