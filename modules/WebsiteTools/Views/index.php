<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<?php
  $items = is_array($items ?? null) ? $items : [];
  $q = (string) ($q ?? '');
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h5 class="mb-0">Website Tools - Artikel</h5>
    <small class="text-muted">Kelola artikel website dengan editor rich text dan galeri gambar.</small>
  </div>
  <a href="<?= site_url('website-tools/form') ?>" class="btn btn-primary">
    <i class="bi bi-plus-circle me-1"></i> Tambah Artikel
  </a>
</div>

<div class="card mb-3">
  <div class="card-body">
    <form method="get" action="<?= site_url('website-tools') ?>" class="row g-2">
      <div class="col-md-10">
        <input type="text" name="q" class="form-control" placeholder="Cari judul artikel..." value="<?= esc($q) ?>">
      </div>
      <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-outline-secondary">Cari</button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-striped align-middle mb-0">
      <thead>
        <tr>
          <th style="width:72px;">ID</th>
          <th>Judul</th>
          <th style="width:180px;">Pembuat</th>
          <th style="width:170px;">Dibuat</th>
          <th style="width:170px;">Diupdate</th>
          <th style="width:160px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($items)): ?>
          <?php foreach ($items as $it): ?>
            <tr>
              <td><?= (int) ($it['id'] ?? 0) ?></td>
              <td><?= esc($it['judul'] ?? '-') ?></td>
              <td><?= esc($it['created_by_nama'] ?? '-') ?></td>
              <td><?= esc(!empty($it['created_at']) ? date('d M Y H:i', strtotime((string) $it['created_at'])) : '-') ?></td>
              <td><?= esc(!empty($it['updated_at']) ? date('d M Y H:i', strtotime((string) $it['updated_at'])) : '-') ?></td>
              <td class="text-nowrap">
                <a href="<?= site_url('website-tools/form/' . (int) $it['id']) ?>" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-pencil-square"></i> Edit
                </a>
                <form method="post" action="<?= site_url('website-tools/delete/' . (int) $it['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus artikel ini?');">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-trash"></i> Hapus
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center text-muted">Belum ada artikel.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
