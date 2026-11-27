<?= $this->extend('Modules\\InformasiPublik\\Views\\layout_publik') ?>

<?= $this->section('pageStyles') ?>
  <style>
    body { background: #f3f7f5; }
    .head { background: linear-gradient(130deg,#4a0b16,#6f1124); color:#fff; border-radius:14px; padding:1rem 1.1rem; }
    .head h4 { font-size: 1.28rem; }
    .head small { font-size: .84rem; }
    .card-clean { border:1px solid #dce7e5; border-radius:12px; background:#fff; }
    .card-title-soft { font-weight: 700; color:#0f5d56; margin-bottom:.75rem; }
    .meta-row { display:flex; gap:.7rem; padding:.55rem 0; border-bottom:1px dashed #e7efee; }
    .meta-row:last-child { border-bottom:0; }
    .meta-key { width:170px; color:#64748b; }
    .meta-val { color:#0f172a; }
    .quick-grid {
      display:grid;
      grid-template-columns:repeat(2,minmax(0,1fr));
      gap:.6rem;
    }
    .quick-item {
      border:1px solid #e6efee;
      border-radius:10px;
      background:#fcfefe;
      padding:.65rem .7rem;
    }
    .quick-item .k { font-size:.74rem; color:#6b7280; margin-bottom:.2rem; }
    .quick-item .v { color:#0f172a; }
    .quick-item.wide { grid-column: span 2; }
    .cover-meta-row {
      grid-column: span 2;
      display: grid;
      grid-template-columns: 220px minmax(0,1fr);
      gap: .6rem;
      align-items: stretch;
    }
    .cover-preview {
      border:1px solid #dbe9e7;
      border-radius:12px;
      background:#f9fcfb;
      padding:.65rem;
      text-align:center;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .cover-preview img {
      width:100%;
      max-height:320px;
      object-fit:contain;
      border-radius:10px;
      background:#fff;
      border:1px solid #e4eeec;
    }
    @media (max-width: 768px){ .meta-row{flex-direction:column; gap:.2rem;} .meta-key{width:auto;} }
    @media (max-width: 768px){
      .quick-grid{grid-template-columns:1fr;}
      .quick-item.wide{grid-column:span 1;}
      .cover-meta-row{grid-column:span 1; grid-template-columns:1fr;}
    }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

  <div class="container py-4">
    <div class="head mb-3 d-flex justify-content-between align-items-start gap-2 flex-wrap">
      <div>
        <h4 class="mb-1">Detail Informasi Publik</h4>
        <small class="opacity-75">Data telah tercatat pada statistik kunjungan publik.</small>
      </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="card-clean p-3 mb-3">
      <h5 class="mb-2"><?= esc($item['nama_dokumen'] ?? '-') ?></h5>
      <div class="small text-muted">
        <span class="me-2"><i class="bi bi-eye"></i> Dilihat: <?= number_format((int) ($item['view_count'] ?? 0), 0, ',', '.') ?></span>
        <span class="me-2"><i class="bi bi-download"></i> Diunduh: <?= number_format((int) ($item['download_count'] ?? 0), 0, ',', '.') ?></span>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-lg-8">
        <div class="card-clean p-3">
          <div class="quick-grid">
            <div class="cover-meta-row">
              <div class="cover-preview">
                <?php if (!empty($item['cover'])): ?>
                  <img src="<?= base_url($item['cover']) ?>" alt="cover">
                <?php else: ?>
                  <div class="text-muted">Belum ada cover.</div>
                <?php endif; ?>
              </div>
              <div class="d-grid gap-2">
                <div class="quick-item">
                  <div class="k">Jenis Pemilu</div>
                  <div class="v"><?= esc($item['jenis_pemilu_nama'] ?? '-') ?></div>
                </div>
                <div class="quick-item">
                  <div class="k">Jenis Informasi</div>
                  <div class="v"><?= esc($jenisInformasiMap[$item['jenis_informasi'] ?? ''] ?? '-') ?></div>
                </div>
              </div>
            </div>
            <div class="quick-item wide">
              <div class="k">Ringkasan</div>
              <div class="v"><?= !empty($item['ringkasan']) ? nl2br(esc($item['ringkasan'])) : '-' ?></div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="card-clean p-3 mb-3">
          <h6>Berkas</h6>
          <small class="text-muted d-block mb-2">Klik sumber untuk membuka data.</small>
          <div class="d-grid gap-2">
            <?php if (!empty($item['sumber_file'])): ?>
              <a href="<?= site_url('informasi-publik/unduh/' . (int) $item['id']) ?>" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
              </a>
            <?php else: ?>
              <button class="btn btn-sm btn-outline-secondary" type="button" disabled>
                <i class="bi bi-file-earmark-pdf"></i> Sumber PDF belum tersedia
              </button>
            <?php endif; ?>

            <?php if (!empty($item['sumber_url'])): ?>
              <a href="<?= site_url('informasi-publik/sumber-url/' . (int) $item['id']) ?>" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener noreferrer">
                <i class="bi bi-link-45deg"></i> Kunjungi Situs
              </a>
            <?php else: ?>
              <button class="btn btn-sm btn-outline-secondary" type="button" disabled>
                <i class="bi bi-link-45deg"></i> Sumber URL belum tersedia
              </button>
            <?php endif; ?>
          </div>
        </div>

        <div class="card-clean p-3">
          <h6>Report Broken Link</h6>
          <small class="text-muted d-block mb-2">Laporkan jika link atau berkas sumber tidak bisa diakses.</small>
          <form method="post" action="<?= site_url('informasi-publik/report-link/' . (int) ($item['id'] ?? 0)) ?>">
            <?= csrf_field() ?>
            <div class="mb-2">
              <label class="form-label">Jenis Masalah</label>
              <select name="jenis_masalah" class="form-select form-select-sm" required>
                <option value="broken">Link rusak</option>
                <option value="tidak_sesuai">Konten tidak sesuai</option>
                <option value="tidak_bisa_diakses">Tidak bisa diakses</option>
                <option value="lainnya">Lainnya</option>
              </select>
            </div>
            <div class="mb-2">
              <label class="form-label">Deskripsi</label>
              <textarea name="deskripsi" class="form-control form-control-sm" rows="2" required></textarea>
            </div>
            <div class="mb-2">
              <label class="form-label">Nama (opsional)</label>
              <input type="text" name="pelapor_nama" class="form-control form-control-sm">
            </div>
            <div class="mb-2">
              <label class="form-label">Kontak (opsional)</label>
              <input type="text" name="pelapor_kontak" class="form-control form-control-sm" placeholder="Email / No HP">
            </div>
            <div class="mb-2">
              <label class="form-label">Captcha: Berapa <?= (int) session('captcha.a') ?> + <?= (int) session('captcha.b') ?> ?</label>
              <input type="number" name="captcha" class="form-control form-control-sm" required>
            </div>
            <button class="btn btn-sm btn-danger" type="submit"><i class="bi bi-exclamation-triangle"></i> Kirim Laporan</button>
          </form>
        </div>
      </div>
    </div>
  </div>
<?= $this->endSection() ?>
