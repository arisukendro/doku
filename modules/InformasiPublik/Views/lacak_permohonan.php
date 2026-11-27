<?= $this->extend('Modules\\InformasiPublik\\Views\\layout_publik') ?>

<?= $this->section('pageStyles') ?>
  <style>
    body { background: #f3f8f6; }
    .head { background: linear-gradient(120deg,#5a0f1b,#8b1f2f); color:#fff; border-radius:14px; padding:1rem 1.1rem; }
    .head h4 { font-size: 1.28rem; }
    .head small { font-size: .84rem; }
    .panel { border:1px solid #dce8e5; border-radius:12px; background:#fff; }
    .panel-title { font-weight: 700; color: #5a0f1b; }
    .search-box { border: 1px solid #e7edeb; border-radius: 12px; padding: .9rem; background: #fcfdfd; height: 100%; }
    .captcha-box {
      border: 1px dashed #8b1f2f;
      border-radius: 10px;
      background: #fff4f5;
      padding: .75rem;
    }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

  <div class="container py-4">
    <div class="head mb-3 d-flex justify-content-between align-items-start gap-2 flex-wrap">
      <div>
        <h4 class="mb-1">Lacak Permohonan Informasi</h4>
        <small class="opacity-75">Masukkan ID tiket untuk melihat status permohonan.</small>
      </div>

    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('nomor_tiket')): ?>
      <div class="alert alert-warning border-warning-subtle">
        <div class="fw-semibold mb-1">Simpan ID tiket Anda</div>
        <div>ID tiket: <code><?= esc((string) session()->getFlashdata('nomor_tiket')) ?></code></div>
      </div>
    <?php endif; ?>
    <?php if (!empty($captchaError)): ?>
      <div class="alert alert-danger"><?= esc((string) $captchaError) ?></div>
    <?php endif; ?>

    <div class="panel p-3 mb-3">
      <div class="panel-title mb-2"><i class="bi bi-ticket-perforated me-1"></i> Cari Status Tiket</div>
      <form method="get" action="<?= site_url('informasi-publik/permohonan/lacak') ?>">
        <div class="row g-3 align-items-stretch">
          <div class="col-lg-8">
            <div class="search-box">
              <label class="form-label">ID Tiket</label>
              <input type="text" name="tiket" class="form-control" value="<?= esc($tiket ?? '') ?>" placeholder="Contoh: DIP-20260228-ABC123" required>
              <small class="text-muted">Gunakan ID tiket yang Anda terima setelah pengiriman formulir.</small>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="search-box">
              <label class="form-label">Validasi Keamanan</label>
              <div class="captcha-box">
                <div class="mb-2">
                  Berapa <strong><?= (int) session('captcha.a') ?></strong> + <strong><?= (int) session('captcha.b') ?></strong> ?
                </div>
                <input type="number" name="captcha" class="form-control form-control-sm" placeholder="Jawaban captcha" required>
              </div>
              <small class="text-muted d-block mt-1">Isi jawaban untuk melanjutkan pelacakan.</small>
            </div>
          </div>
          <div class="col-12 d-flex justify-content-end gap-2">
            <button type="submit" class="btn btn-success"><i class="bi bi-search"></i> Lacak Tiket</button>
            <a href="<?= site_url('informasi-publik/permohonan/lacak') ?>" class="btn btn-outline-secondary">Reset</a>
          </div>
        </div>
      </form>
    </div>

    <?php if (!empty($searched)): ?>
      <div class="panel p-3">
        <?php if (!empty($item)): ?>
          <div class="panel-title mb-2"><i class="bi bi-clipboard-check me-1"></i> Hasil Pelacakan</div>
          <div class="row g-2">
            <div class="col-md-6"><small class="text-muted">ID Tiket</small><div><strong><?= esc($item['nomor_permohonan'] ?? '-') ?></strong></div></div>
            <div class="col-md-6"><small class="text-muted">Status</small><div><span class="badge bg-secondary"><?= esc($statusMap[$item['status'] ?? ''] ?? ($item['status'] ?? '-')) ?></span></div></div>
            <div class="col-md-6"><small class="text-muted">Nama Pemohon</small><div><?= esc($item['nama_pemohon'] ?? '-') ?></div></div>
            <div class="col-md-6"><small class="text-muted">Tanggal Pengajuan</small><div><?= !empty($item['created_at']) ? esc(date('d M Y H:i', strtotime((string) $item['created_at']))) : '-' ?></div></div>
            <div class="col-12"><small class="text-muted">Catatan Admin</small><div><?= !empty($item['catatan_admin']) ? nl2br(esc($item['catatan_admin'])) : '-' ?></div></div>
          </div>

          <hr>
          <div class="panel-title mb-2"><i class="bi bi-diagram-3 me-1"></i> Timeline Proses</div>
          <?php if (!empty($riwayat)): ?>
            <?php foreach ($riwayat as $rw): ?>
              <div class="border-start border-3 ps-3 mb-3">
                <div class="fw-semibold"><?= esc($statusMap[$rw['status'] ?? ''] ?? ($rw['status'] ?? '-')) ?></div>
                <div class="small text-muted">
                  <?= esc($rw['processed_nama'] ?? 'Sistem') ?>
                  <?php if (!empty($rw['created_at'])): ?>
                    • <?= esc(date('d M Y H:i', strtotime((string) $rw['created_at']))) ?>
                  <?php endif; ?>
                </div>
                <div class="mt-1">
                  <?php if (!empty($rw['catatan'])): ?>
                    <?= nl2br(esc((string) $rw['catatan'])) ?>
                  <?php else: ?>
                    <span class="text-muted">Tanpa catatan</span>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="text-muted">Belum ada riwayat proses.</div>
          <?php endif; ?>
        <?php else: ?>
          <div class="alert alert-warning mb-0">ID tiket tidak ditemukan. Periksa kembali nomor tiket Anda.</div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
<?= $this->endSection() ?>
