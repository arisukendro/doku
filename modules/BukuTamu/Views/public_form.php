<?php
$instansi = $instansi ?? [];
$kabkota  = trim((string) ($instansi['kabkota'] ?? 'Kabupaten Cilacap'));
$alamat   = trim((string) ($instansi['alamat'] ?? 'Jln MT Haryono No 75 Cilacap'));
$email    = trim((string) ($instansi['email'] ?? 'kab_cilacap@kpu.go.id'));
$website  = trim((string) ($instansi['website'] ?? 'https://kab-cilacap.kpu.go.id'));
$telepon  = trim((string) ($instansi['telepon'] ?? ''));
$whatsapp = trim((string) ($instansi['whatsapp'] ?? ''));

$mapsQuery = urlencode('KPU ' . $kabkota . ', ' . $alamat);
$mapsUrl   = 'https://www.google.com/maps/search/?api=1&query=' . $mapsQuery;

$nowWib = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
$hariId = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$bulanId = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
];
$tanggalSekarang = $hariId[(int) $nowWib->format('w')]
    . ', ' . (int) $nowWib->format('j')
    . ' ' . $bulanId[(int) $nowWib->format('n')]
    . ' ' . $nowWib->format('Y')
    . ' • ' . $nowWib->format('H:i:s') . ' WIB';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= esc($title ?? 'Buku Tamu — KPU Kabupaten Cilacap') ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    :root {
      --kpu-red: #991b1b;
      --kpu-red-dark: #6b0f1a;
      --kpu-red-bright: #dc2626;
      --kpu-gold: #f59e0b;
      --kpu-ink: #0f172a;
      --kpu-muted: #64748b;
      --kpu-surface: #ffffff;
      --kpu-bg: #f1f5f9;
    }

    html, body {
      min-height: 100%;
      font-family: 'Plus Jakarta Sans', system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
      background:
        radial-gradient(circle at 90% 8%, rgba(153, 27, 27, 0.08), transparent 38%),
        radial-gradient(circle at 12% 92%, rgba(245, 158, 11, 0.08), transparent 36%),
        var(--kpu-bg);
      color: var(--kpu-ink);
    }

    .bt-shell {
      min-height: 100vh;
      display: flex;
      align-items: stretch;
    }

    /* Sidebar Info Instansi (Desktop) */
    .bt-left {
      width: 410px;
      flex-shrink: 0;
      position: relative;
      overflow: hidden;
      background: linear-gradient(155deg, #1e1b2e 0%, var(--kpu-red-dark) 48%, var(--kpu-red) 100%);
      color: #fff;
      padding: 2rem 1.75rem;
    }

    .bt-left::before {
      content: "";
      position: absolute;
      inset: 0;
      background: url('<?= base_url('assets/images/logo_kpu_watermark_CLP.png') ?>') no-repeat right -40px bottom -40px / 280px auto;
      opacity: 0.08;
      pointer-events: none;
    }

    .bt-left::after {
      content: "";
      position: absolute;
      top: 0;
      right: 0;
      width: 4px;
      height: 100%;
      background: linear-gradient(180deg, var(--kpu-gold), rgba(245, 158, 11, 0.15));
    }

    .bt-brand-badge {
      display: inline-flex;
      align-items: center;
      gap: .45rem;
      font-size: .75rem;
      font-weight: 700;
      letter-spacing: .04em;
      text-transform: uppercase;
      padding: .35rem .75rem;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.14);
      border: 1px solid rgba(255, 255, 255, 0.22);
      color: #fde68a;
    }

    .bt-logo-wrap {
      width: 60px;
      height: 60px;
      border-radius: 1rem;
      background: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: .4rem;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.22);
      flex-shrink: 0;
    }

    .bt-logo-wrap img {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
    }

    .bt-glass {
      position: relative;
      z-index: 1;
      background: rgba(255, 255, 255, 0.10);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.18);
      border-radius: 1rem;
      padding: 1.1rem;
    }

    .bt-info-item {
      display: flex;
      gap: .75rem;
      align-items: flex-start;
    }

    .bt-info-icon {
      width: 34px;
      height: 34px;
      border-radius: .65rem;
      background: rgba(255, 255, 255, 0.14);
      color: #fde68a;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      font-size: 1rem;
    }

    .bt-info-label {
      font-size: .72rem;
      text-transform: uppercase;
      letter-spacing: .05em;
      color: rgba(255, 255, 255, 0.68);
      font-weight: 700;
      margin-bottom: .1rem;
    }

    .bt-info-val {
      font-size: .88rem;
      line-height: 1.45;
      color: #fff;
    }

    .bt-info-val a {
      color: #fff;
      text-decoration: none;
      border-bottom: 1px dashed rgba(255, 255, 255, 0.45);
    }

    .bt-info-val a:hover {
      color: #fde68a;
      border-bottom-color: #fde68a;
    }

    .bt-step-pill {
      display: flex;
      align-items: center;
      gap: .65rem;
      font-size: .84rem;
      color: rgba(255, 255, 255, 0.9);
    }

    .bt-step-num {
      width: 24px;
      height: 24px;
      border-radius: 999px;
      background: var(--kpu-gold);
      color: #1e1b2e;
      font-weight: 800;
      font-size: .75rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    /* Mobile Hero Banner */
    .bt-mobile-hero {
      background: linear-gradient(135deg, #1e1b2e 0%, var(--kpu-red-dark) 50%, var(--kpu-red) 100%);
      color: #fff;
      border-radius: 1.15rem;
      padding: 1.25rem;
      position: relative;
      overflow: hidden;
      box-shadow: 0 12px 28px rgba(107, 15, 26, 0.22);
    }

    /* Main Form Card */
    .bt-main {
      flex: 1 1 auto;
      padding: 1.5rem 1rem;
    }

    @media (min-width: 768px) {
      .bt-main { padding: 2.25rem 2rem; }
    }

    .bt-card {
      border-radius: 1.25rem;
      border: 1px solid #e2e8f0;
      box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
      background: var(--kpu-surface);
      overflow: hidden;
    }

    .bt-card-header {
      padding: 1.35rem 1.75rem;
      background: linear-gradient(90deg, #fff 0%, #fef2f2 100%);
      border-bottom: 1px solid #f1f5f9;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 1rem;
      flex-wrap: wrap;
    }

    .bt-section-title {
      display: flex;
      align-items: center;
      gap: .55rem;
      font-size: .92rem;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .04em;
      color: var(--kpu-red);
      margin-bottom: 1rem;
    }

    .bt-section-title i {
      width: 28px;
      height: 28px;
      border-radius: .55rem;
      background: #fef2f2;
      color: var(--kpu-red);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: .95rem;
    }

    .form-label {
      font-weight: 600;
      font-size: .86rem;
      color: #334155;
      margin-bottom: .35rem;
    }

    .form-control {
      border-radius: .7rem;
      border-color: #cbd5e1;
      padding: .6rem .85rem;
      font-size: .93rem;
      transition: border-color .15s ease, box-shadow .15s ease;
    }

    .form-control:focus {
      border-color: var(--kpu-red);
      box-shadow: 0 0 0 .2rem rgba(153, 27, 27, 0.14);
    }

    /* Tanda tangan */
    .ttd-box {
      border: 1px solid #e2e8f0;
      border-radius: 1rem;
      padding: 1rem;
      background: #f8fafc;
    }

    .ttd-canvas-wrap {
      position: relative;
      border-radius: .8rem;
      overflow: hidden;
      background: #fff;
      border: 1.5px dashed #94a3b8;
    }

    .ttd-guide-line {
      position: absolute;
      left: 1.5rem;
      right: 1.5rem;
      bottom: 42px;
      border-bottom: 1px dashed #cbd5e1;
      pointer-events: none;
    }

    .ttd-canvas,
    canvas#sigCanvas {
      width: 100%;
      height: 230px;
      display: block;
      touch-action: none;
      background: transparent;
      position: relative;
      z-index: 1;
      cursor: crosshair;
    }

    /* Captcha Box */
    .bt-captcha-box {
      border: 1px solid #e2e8f0;
      border-radius: 1rem;
      padding: 1rem 1.15rem;
      background: linear-gradient(135deg, #f8fafc 0%, #fffbeb 100%);
    }

    .bt-captcha-pill {
      display: inline-flex;
      align-items: center;
      gap: .45rem;
      background: #fff;
      border: 1px solid #fde68a;
      color: #92400e;
      font-weight: 800;
      font-size: 1.05rem;
      padding: .4rem .9rem;
      border-radius: .75rem;
      box-shadow: 0 2px 6px rgba(245, 158, 11, 0.12);
    }

    .bt-submit-btn {
      background: linear-gradient(135deg, var(--kpu-red) 0%, var(--kpu-red-bright) 100%);
      border: none;
      border-radius: .85rem;
      padding: .8rem 1.65rem;
      font-weight: 700;
      font-size: .96rem;
      color: #fff;
      box-shadow: 0 10px 24px rgba(153, 27, 27, 0.28);
      transition: transform .15s ease, box-shadow .15s ease, opacity .15s ease;
    }

    .bt-submit-btn:hover:not(:disabled) {
      transform: translateY(-1px);
      box-shadow: 0 14px 28px rgba(153, 27, 27, 0.34);
      color: #fff;
    }

    .bt-submit-btn:disabled {
      opacity: .75;
    }
  </style>
</head>
<body>
  <div class="bt-shell">
    <!-- Sidebar Instansi Desktop -->
    <aside class="d-none d-lg-flex flex-column justify-content-between bt-left">
      <div class="position-relative" style="z-index: 1;">
        <div class="bt-brand-badge mb-3">
          <i class="bi bi-journal-check"></i> DOKU • Buku Tamu Digital
        </div>

        <div class="d-flex align-items-center gap-3 mb-3">
          <div class="bt-logo-wrap">
            <img src="<?= base_url('assets/images/logo.png') ?>" alt="Logo KPU <?= esc($kabkota) ?>">
          </div>
          <div>
            <h1 class="h4 fw-bold mb-1">KPU <?= esc($kabkota) ?></h1>
            <div class="small text-white-50">Komisi Pemilihan Umum <?= esc($kabkota) ?></div>
          </div>
        </div>

        <p class="small text-white-50 mb-4" style="line-height: 1.6;">
          Selamat datang di layanan buku tamu elektronik KPU <?= esc($kabkota) ?>.
          Silakan lengkapi data kunjungan Anda untuk mempermudah pelayanan tamu kami.
        </p>

        <!-- Kartu Info Resmi Instansi -->
        <div class="bt-glass d-grid gap-3 mb-4">
          <div class="bt-info-item">
            <div class="bt-info-icon"><i class="bi bi-geo-alt-fill"></i></div>
            <div>
              <div class="bt-info-label">Alamat Kantor</div>
              <div class="bt-info-val">
                <?= esc($alamat) ?>
                <div class="mt-1">
                  <a href="<?= esc($mapsUrl) ?>" target="_blank" rel="noopener noreferrer" class="small">
                    <i class="bi bi-map me-1"></i>Buka di Google Maps
                  </a>
                </div>
              </div>
            </div>
          </div>

          <div class="bt-info-item">
            <div class="bt-info-icon"><i class="bi bi-clock-fill"></i></div>
            <div>
              <div class="bt-info-label">Jam Pelayanan</div>
              <div class="bt-info-val">
                <div>Senin – Kamis: <strong>08.00 – 16.00 WIB</strong></div>
                <div>Jumat: <strong>08.00 – 16.30 WIB</strong></div>
                <div class="small mt-1" style="color: #fde68a; line-height: 1.35;">
                  Catatan: Waktu Pelayanan dapat berubah mengikuti aturan dari KPU RI.
                </div>
              </div>
            </div>
          </div>

          <div class="bt-info-item">
            <div class="bt-info-icon"><i class="bi bi-envelope-fill"></i></div>
            <div>
              <div class="bt-info-label">Kontak Resmi</div>
              <div class="bt-info-val d-grid gap-1">
                <?php if ($email !== ''): ?>
                  <div>
                    <a href="mailto:<?= esc($email) ?>"><?= esc($email) ?></a>
                  </div>
                <?php endif; ?>
                <?php if ($website !== ''): ?>
                  <div>
                    <a href="<?= esc($website) ?>" target="_blank" rel="noopener noreferrer">
                      <?= esc(preg_replace('#^https?://#', '', $website)) ?> <i class="bi bi-box-arrow-up-right small"></i>
                    </a>
                  </div>
                <?php endif; ?>
                <?php if ($telepon !== ''): ?>
                  <div><i class="bi bi-telephone me-1"></i><?= esc($telepon) ?></div>
                <?php endif; ?>
                <?php if ($whatsapp !== ''): ?>
                  <div><i class="bi bi-whatsapp me-1"></i><?= esc($whatsapp) ?></div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>

        <!-- Langkah Singkat -->
        <div class="d-grid gap-2">
          <div class="bt-info-label mb-1">Alur Pengisian</div>
          <div class="bt-step-pill"><span class="bt-step-num">1</span> Isi identitas diri &amp; asal instansi</div>
          <div class="bt-step-pill"><span class="bt-step-num">2</span> Tuliskan tujuan bertemu &amp; keperluan</div>
          <div class="bt-step-pill"><span class="bt-step-num">3</span> Tanda tangan digital &amp; kirim</div>
        </div>
      </div>

      <div class="position-relative pt-4 mt-4 border-top border-white border-opacity-10 small text-white-50" style="z-index: 1;">
        &copy; <?= date('Y') ?> KPU <?= esc($kabkota) ?> • Sistem DOKU
      </div>
    </aside>

    <!-- Area Utama Form -->
    <main class="bt-main">
      <div class="container" style="max-width: 880px;">

        <!-- Header Instansi untuk Mobile/Tablet (< lg) -->
        <div class="d-lg-none mb-3">
          <div class="bt-mobile-hero mb-2">
            <div class="bt-brand-badge mb-2">
              <i class="bi bi-journal-check"></i> DOKU • Buku Tamu Digital
            </div>
            <div class="d-flex align-items-center gap-3">
              <div class="bt-logo-wrap" style="width: 50px; height: 50px;">
                <img src="<?= base_url('assets/images/logo.png') ?>" alt="Logo KPU <?= esc($kabkota) ?>">
              </div>
              <div>
                <h1 class="h5 fw-bold mb-0">KPU <?= esc($kabkota) ?></h1>
                <div class="small text-white-50">Komisi Pemilihan Umum <?= esc($kabkota) ?></div>
              </div>
            </div>
          </div>

          <!-- Ringkasan Info Instansi Mobile (dapat di-toggle) -->
          <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body py-2 px-3">
              <button class="btn btn-link text-decoration-none text-dark fw-semibold w-100 d-flex justify-content-between align-items-center p-1"
                      type="button" data-bs-toggle="collapse" data-bs-target="#mobileInstansiInfo" aria-expanded="false">
                <span><i class="bi bi-building text-danger me-2"></i>Informasi Kantor &amp; Jam Pelayanan</span>
                <i class="bi bi-chevron-down small"></i>
              </button>
              <div class="collapse pt-2 pb-1 small text-secondary" id="mobileInstansiInfo">
                <div class="mb-2">
                  <strong class="text-dark">Alamat:</strong> <?= esc($alamat) ?>
                  (<a href="<?= esc($mapsUrl) ?>" target="_blank" rel="noopener noreferrer">Google Maps</a>)
                </div>
                <div class="mb-2">
                  <strong class="text-dark">Jam Pelayanan:</strong> Senin–Kamis 08.00–16.00 WIB, Jumat 08.00–16.30 WIB.<br>
                  <span class="text-danger">Catatan: Waktu Pelayanan dapat berubah mengikuti aturan dari KPU RI.</span>
                </div>
                <div>
                  <strong class="text-dark">Kontak:</strong>
                  <a href="mailto:<?= esc($email) ?>"><?= esc($email) ?></a>
                  <?php if ($website !== ''): ?>
                    • <a href="<?= esc($website) ?>" target="_blank" rel="noopener noreferrer"><?= esc(preg_replace('#^https?://#', '', $website)) ?></a>
                  <?php endif; ?>
                  <?php if ($telepon !== ''): ?> • Telp: <?= esc($telepon) ?><?php endif; ?>
                  <?php if ($whatsapp !== ''): ?> • WA: <?= esc($whatsapp) ?><?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert alert-danger d-flex align-items-center gap-2 rounded-4 border-0 shadow-sm mb-3">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div><?= esc(session()->getFlashdata('error')) ?></div>
          </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-success d-flex align-items-center gap-2 rounded-4 border-0 shadow-sm mb-3">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <div><?= esc(session()->getFlashdata('success')) ?></div>
          </div>
        <?php endif; ?>

        <form method="post" action="<?= site_url('bukutamu/store') ?>" id="bukuTamuForm" class="card bt-card" novalidate>
          <div class="bt-card-header">
            <div>
              <h2 class="h5 fw-bold mb-1">Formulir Buku Tamu</h2>
              <div class="text-muted small">Silakan lengkapi data diri, tujuan kunjungan, serta tanda tangan digital.</div>
            </div>
            <span class="badge rounded-pill text-bg-light border px-3 py-2 text-secondary">
              <i class="bi bi-calendar3 me-1 text-danger"></i><span id="liveDateTimeText"><?= esc($tanggalSekarang) ?></span>
            </span>
          </div>

          <div class="card-body p-3 p-md-4">
            <?= csrf_field() ?>
            <input type="hidden" name="ttd_data_url" id="ttdDataUrl" value="<?= esc(old('ttd_data_url')) ?>">

            <!-- Bagian 1: Identitas Tamu -->
            <div class="bt-section-title">
              <i class="bi bi-person-vcard"></i>
              <span>Identitas Tamu</span>
            </div>

            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama_lengkap" class="form-control" value="<?= esc(old('nama_lengkap')) ?>" placeholder="Masukkan nama lengkap" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Instansi / Alamat <span class="text-danger">*</span></label>
                <input type="text" name="instansi_alamat" class="form-control" value="<?= esc(old('instansi_alamat')) ?>" placeholder="Nama instansi atau alamat asal" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Nomor HP / WhatsApp</label>
                <input type="text" name="no_hp" class="form-control" value="<?= esc(old('no_hp')) ?>" placeholder="Contoh: 08xxxxxxxxxx">
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" placeholder="nama@email.com">
              </div>
            </div>

            <!-- Bagian 2: Tujuan Kunjungan -->
            <div class="bt-section-title">
              <i class="bi bi-briefcase"></i>
              <span>Tujuan Kunjungan</span>
            </div>

            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label class="form-label">Tujuan Bertemu <span class="text-danger">*</span></label>
                <input type="text" name="tujuan_bertemu" class="form-control" value="<?= esc(old('tujuan_bertemu')) ?>" placeholder="Contoh: Ketua / Sekretaris / Kasubbag" required>
              </div>
              <div class="col-12">
                <label class="form-label">Keperluan <span class="text-danger">*</span></label>
                <textarea name="keperluan" class="form-control" rows="3" placeholder="Jelaskan secara singkat maksud dan keperluan kunjungan Anda" required><?= esc(old('keperluan')) ?></textarea>
              </div>
            </div>

            <!-- Bagian 3: Tanda Tangan & Verifikasi -->
            <div class="bt-section-title">
              <i class="bi bi-pen"></i>
              <span>Tanda Tangan &amp; Verifikasi</span>
            </div>

            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                <label class="form-label mb-0">Tanda Tangan Digital <span class="text-danger">*</span></label>
                <span class="badge rounded-pill text-bg-secondary" id="sigStatus">Belum ada tanda tangan.</span>
              </div>

              <div class="ttd-box">
                <div class="ttd-canvas-wrap">
                  <canvas id="sigCanvas" class="ttd-canvas" aria-label="Canvas tanda tangan"></canvas>
                  <div class="ttd-guide-line"></div>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2 flex-wrap gap-2">
                  <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>Gunakan mouse, stylus, atau sentuh layar di area kotak di atas.
                  </small>
                  <button class="btn btn-sm btn-outline-danger rounded-pill px-3" id="btnClearSig" type="button">
                    <i class="bi bi-eraser me-1"></i> Hapus Tanda Tangan
                  </button>
                </div>
              </div>
            </div>

            <div class="bt-captcha-box mb-4">
              <div class="fw-bold small text-uppercase text-secondary mb-2">
                <i class="bi bi-shield-check text-warning me-1"></i> Validasi Keamanan
              </div>
              <div class="d-flex align-items-center flex-wrap gap-3">
                <div class="bt-captcha-pill">
                  <span><?= (int) session('captcha.a') ?></span>
                  <span>+</span>
                  <span><?= (int) session('captcha.b') ?></span>
                  <span>=</span>
                  <span>?</span>
                </div>
                <div class="flex-grow-1" style="max-width: 220px;">
                  <input type="number" name="captcha" class="form-control" placeholder="Masukkan hasil" required>
                </div>
                <a class="btn btn-outline-secondary rounded-3" href="<?= site_url('bukutamu') ?>" title="Muat ulang soal captcha">
                  <i class="bi bi-arrow-clockwise me-1"></i> Muat Ulang
                </a>
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 pt-2 border-top">
              <small class="text-muted">
                Kolom bertanda <span class="text-danger fw-bold">*</span> wajib diisi.
              </small>
              <button type="submit" id="btnSubmitBukuTamu" class="btn bt-submit-btn">
                <i class="bi bi-send-check me-2"></i> Simpan Buku Tamu
              </button>
            </div>
          </div>
        </form>

        <div class="text-center text-muted small mt-3">
          &copy; <?= date('Y') ?> Komisi Pemilihan Umum <?= esc($kabkota) ?> • <?= esc($alamat) ?>
        </div>
      </div>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (function () {
      const el = document.getElementById('liveDateTimeText');
      if (!el || typeof Intl === 'undefined') return;
      const dateFmt = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
      });
      const timeFmt = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false
      });
      function tick() {
        const now = new Date();
        const t = timeFmt.format(now).replace(/\./g, ':');
        el.textContent = `${dateFmt.format(now)} • ${t} WIB`;
      }
      tick();
      setInterval(tick, 1000);
    })();

    const canvas = document.getElementById('sigCanvas');
    const statusEl = document.getElementById('sigStatus');
    const clearBtn = document.getElementById('btnClearSig');
    const ttdInput = document.getElementById('ttdDataUrl');
    const form = document.getElementById('bukuTamuForm');
    const submitBtn = document.getElementById('btnSubmitBukuTamu');

    function setSigBadge(signed) {
      if (!statusEl) return;
      if (signed) {
        statusEl.textContent = 'Tanda tangan sudah diisi.';
        statusEl.className = 'badge rounded-pill text-bg-success';
      } else {
        statusEl.textContent = 'Belum ada tanda tangan.';
        statusEl.className = 'badge rounded-pill text-bg-secondary';
      }
    }

    if (canvas) {
      const ctx = canvas.getContext('2d');
      let drawing = false;
      let hasInk = false;
      let activePointerId = null;
      let lastPixelW = 0;
      let lastPixelH = 0;

      function applyStrokeStyle() {
        ctx.lineWidth = 2.2;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        // Samakan dengan warna tinta tanda tangan di form cuti
        ctx.strokeStyle = '#2f6fbd';
        ctx.fillStyle = '#2f6fbd';
      }

      function canvasHasVisibleInk() {
        if (!canvas.width || !canvas.height) return false;
        const data = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
        // Periksa channel alpha setiap 4 piksel untuk kecepatan
        for (let i = 3; i < data.length; i += 16) {
          if (data[i] > 0) return true;
        }
        return false;
      }

      function drawDataUrlToCanvas(dataUrl) {
        if (!dataUrl || !dataUrl.startsWith('data:image/')) return;
        const img = new Image();
        img.onload = () => {
          const rect = canvas.getBoundingClientRect();
          if (rect.width > 0 && rect.height > 0) {
            ctx.drawImage(img, 0, 0, rect.width, rect.height);
            hasInk = canvasHasVisibleInk();
            setSigBadge(hasInk);
          }
        };
        img.src = dataUrl;
      }

      function resizeCanvas() {
        const ratio = Math.max(1, window.devicePixelRatio || 1);
        const rect = canvas.getBoundingClientRect();
        const targetW = Math.floor(rect.width * ratio);
        const targetH = Math.floor(rect.height * ratio);

        if (targetW <= 0 || targetH <= 0) return;
        // Jangan reset canvas jika ukuran piksel tidak berubah (mis. keyboard HP muncul)
        if (targetW === lastPixelW && targetH === lastPixelH) return;

        // Simpan goresan yang sudah ada sebelum ukuran canvas diubah
        let snapshotUrl = '';
        if (hasInk && lastPixelW > 0 && lastPixelH > 0) {
          snapshotUrl = canvas.toDataURL('image/png');
        }

        lastPixelW = targetW;
        lastPixelH = targetH;
        canvas.width = targetW;
        canvas.height = targetH;
        ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
        applyStrokeStyle();

        if (snapshotUrl) {
          drawDataUrlToCanvas(snapshotUrl);
        }
      }

      function posFromEvent(e) {
        const rect = canvas.getBoundingClientRect();
        const clientX = (e.touches && e.touches[0]) ? e.touches[0].clientX : e.clientX;
        const clientY = (e.touches && e.touches[0]) ? e.touches[0].clientY : e.clientY;
        return { x: clientX - rect.left, y: clientY - rect.top };
      }

      function start(e) {
        if (e.button !== undefined && e.button !== 0) return;
        drawing = true;
        activePointerId = e.pointerId ?? null;
        if (activePointerId !== null && canvas.setPointerCapture) {
          try { canvas.setPointerCapture(activePointerId); } catch (err) {}
        }
        const p = posFromEvent(e);
        applyStrokeStyle();
        ctx.beginPath();
        ctx.moveTo(p.x, p.y);
        // Gambar titik awal agar ketukan singkat tetap terekam
        ctx.lineTo(p.x + 0.01, p.y + 0.01);
        ctx.stroke();
        hasInk = true;
        setSigBadge(true);
        e.preventDefault();
      }

      function move(e) {
        if (!drawing) return;
        if (activePointerId !== null && e.pointerId !== undefined && e.pointerId !== activePointerId) return;
        const p = posFromEvent(e);
        ctx.lineTo(p.x, p.y);
        ctx.stroke();
        hasInk = true;
        setSigBadge(true);
        e.preventDefault();
      }

      function end(e) {
        if (!drawing) return;
        if (activePointerId !== null && e && e.pointerId !== undefined && e.pointerId !== activePointerId) return;
        drawing = false;
        activePointerId = null;
        try { ctx.closePath(); } catch (err) {}
      }

      window.addEventListener('resize', resizeCanvas);
      resizeCanvas();

      // Pulihkan tanda tangan sebelumnya jika form kembali karena error validasi (mis. captcha salah)
      if (ttdInput && ttdInput.value && ttdInput.value.startsWith('data:image/')) {
        drawDataUrlToCanvas(ttdInput.value);
      }

      if (window.PointerEvent) {
        canvas.addEventListener('pointerdown', start);
        canvas.addEventListener('pointermove', move);
        window.addEventListener('pointerup', end);
        window.addEventListener('pointercancel', end);
      } else {
        canvas.addEventListener('mousedown', start);
        canvas.addEventListener('mousemove', move);
        window.addEventListener('mouseup', end);

        canvas.addEventListener('touchstart', start, { passive: false });
        canvas.addEventListener('touchmove', move, { passive: false });
        window.addEventListener('touchend', end);
        window.addEventListener('touchcancel', end);
      }

      clearBtn?.addEventListener('click', () => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        hasInk = false;
        if (ttdInput) ttdInput.value = '';
        setSigBadge(false);
      });

      form?.addEventListener('submit', (e) => {
        if (!hasInk || !canvasHasVisibleInk()) {
          e.preventDefault();
          hasInk = false;
          setSigBadge(false);
          alert('Tanda tangan wajib diisi.');
          return;
        }
        ttdInput.value = canvas.toDataURL('image/png');
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyimpan...';
        }
      });
    }
  </script>
</body>
</html>
