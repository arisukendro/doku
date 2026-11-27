<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
  .ld-head {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.18);
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.25);
  }
  .ld-head h5 { margin: 0; font-weight: 700; }
  .ld-head-sub { color: rgba(255,255,255,.85); }
  .ld-card {
    border: 1px solid #e7edf7;
    border-radius: .85rem;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.06);
  }
  .ld-preview {
    width: 100%;
    height: 160px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #0b1220;
    border-radius: .6rem;
    overflow: hidden;
  }
  .ld-preview img,
  .ld-preview video {
    width: 100%;
    height: 100%;
    object-fit: contain;
    background: #0b1220;
  }
</style>

<div class="ld-head mb-3">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <h5 class="mb-1">Layar Display</h5>
      <small class="ld-head-sub d-block">Upload gambar/video sosialisasi dan tampilkan di layar publik.</small>
    </div>
    <div class="d-flex gap-2">
      <a href="<?= site_url('layar_display') ?>" target="_blank" class="btn btn-light btn-sm">
        <i class="bi bi-box-arrow-up-right"></i> Buka Layar Publik
      </a>
    </div>
  </div>
</div>

<?php $canManage = (bool) ($canManage ?? false); ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<?php if (!$canManage): ?>
  <div class="alert alert-warning">
    Halaman ini bisa diakses publik untuk melihat daftar media. Untuk upload/ubah/hapus, silakan login sebagai admin/operator/super.
  </div>
<?php endif; ?>

<?php if ($canManage): ?>
<div class="card ld-card mb-3">
  <div class="card-header fw-bold">Upload Media</div>
  <div class="card-body">
    <form method="post" action="<?= site_url('admin/layar_display/upload') ?>" enctype="multipart/form-data" class="row g-3">
      <?= csrf_field() ?>
      <div class="col-md-6">
        <label class="form-label">File (Gambar/Video)</label>
        <input type="file" name="media" class="form-control" accept="image/*,video/*" required>
        <small class="text-muted d-block mt-1">Didukung: jpg/png/webp/gif dan mp4/webm/ogg (maks 50MB).</small>
      </div>
      <div class="col-md-3">
        <label class="form-label">Rotasi</label>
        <select class="form-select" name="rotation">
          <option value="0">0°</option>
          <option value="90">90°</option>
          <option value="-90">-90°</option>
          <option value="180">180°</option>
        </select>
        <small class="text-muted d-block mt-1">Rotasi diterapkan saat tampil di layar publik.</small>
      </div>
      <div class="col-md-3 d-flex align-items-end">
        <button class="btn btn-primary w-100" type="submit">
          <i class="bi bi-upload"></i> Upload
        </button>
      </div>
    </form>
  </div>
</div>

<?php $setting = $setting ?? ['slide_interval' => 8, 'slide_effect' => 'crossfade']; ?>
<div class="card ld-card mb-3">
  <div class="card-header fw-bold">Pengaturan Slider</div>
  <div class="card-body">
    <form method="post" action="<?= site_url('admin/layar_display/setting') ?>" class="row g-3">
      <?= csrf_field() ?>
      <div class="col-md-4">
        <label class="form-label">Durasi per slide (detik)</label>
        <input
          type="number"
          min="3"
          max="120"
          name="slide_interval"
          class="form-control"
          value="<?= (int) ($setting['slide_interval'] ?? 8) ?>"
          required>
        <small class="text-muted d-block mt-1">Dipakai untuk gambar. Video akan lanjut setelah selesai.</small>
      </div>
      <div class="col-md-4">
        <label class="form-label">Efek Transisi</label>
        <?php $effect = (string) ($setting['slide_effect'] ?? 'crossfade'); ?>
        <select class="form-select" name="slide_effect">
          <option value="crossfade" <?= $effect === 'crossfade' ? 'selected' : '' ?>>Crossfade</option>
          <option value="slide_left" <?= $effect === 'slide_left' ? 'selected' : '' ?>>Slide Left</option>
          <option value="zoom_fade" <?= $effect === 'zoom_fade' ? 'selected' : '' ?>>Zoom + Fade</option>
        </select>
      </div>
      <div class="col-md-4 d-flex align-items-end">
        <button class="btn btn-outline-primary w-100" type="submit">
          <i class="bi bi-save"></i> Simpan Pengaturan
        </button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<div class="card ld-card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span class="fw-bold">Daftar Media</span>
    <small class="text-muted">Tampilkan di publik: `<?= site_url('layar_display') ?>`</small>
  </div>
  <div class="card-body">
    <?php if (empty($items)): ?>
      <div class="alert alert-secondary mb-0">Belum ada media. Silakan upload terlebih dahulu.</div>
    <?php else: ?>
      <div class="row g-3">
        <?php foreach ($items as $it): ?>
          <?php
            $url = base_url('uploads/layar_display/' . $it['filename']);
            $rotation = (int) ($it['rotation'] ?? 0);
          ?>
          <div class="col-md-4">
            <div class="card h-100">
              <div class="card-body">
                <div class="ld-preview mb-2">
                  <?php if (($it['media_type'] ?? '') === 'video'): ?>
                    <video src="<?= esc($url) ?>" muted playsinline></video>
                  <?php else: ?>
                    <img src="<?= esc($url) ?>" alt="preview">
                  <?php endif; ?>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <span class="badge bg-<?= !empty($it['is_active']) ? 'success' : 'secondary' ?>">
                      <?= !empty($it['is_active']) ? 'Aktif' : 'Nonaktif' ?>
                    </span>
                    <span class="badge bg-dark"><?= esc($it['media_type']) ?></span>
                    <span class="badge bg-info text-dark"><?= $rotation ?>°</span>
                  </div>
                  <small class="text-muted">#<?= (int) $it['id'] ?></small>
                </div>

                <div class="mt-3 d-flex flex-wrap gap-2">
                  <?php if ($canManage): ?>
                  <form method="post" action="<?= site_url('admin/layar_display/toggle/' . $it['id']) ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-<?= !empty($it['is_active']) ? 'secondary' : 'success' ?>" type="submit">
                      <?= !empty($it['is_active']) ? 'Nonaktifkan' : 'Aktifkan' ?>
                    </button>
                  </form>

                  <form method="post" action="<?= site_url('admin/layar_display/rotate/' . $it['id']) ?>" class="d-flex gap-2">
                    <?= csrf_field() ?>
                    <select class="form-select form-select-sm" name="rotation" style="width:auto">
                      <?php foreach ([0, 90, -90, 180] as $deg): ?>
                        <option value="<?= $deg ?>" <?= $deg === $rotation ? 'selected' : '' ?>><?= $deg ?>°</option>
                      <?php endforeach; ?>
                    </select>
                    <button class="btn btn-sm btn-outline-primary" type="submit">Simpan</button>
                  </form>

                  <form method="post" action="<?= site_url('admin/layar_display/delete/' . $it['id']) ?>" onsubmit="return confirm('Hapus media ini?')">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger" type="submit">
                      <i class="bi bi-trash"></i> Hapus
                    </button>
                  </form>
                  <?php else: ?>
                    <span class="text-muted small">Login untuk mengelola media.</span>
                  <?php endif; ?>
                </div>

              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
