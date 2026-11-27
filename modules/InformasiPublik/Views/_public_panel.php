<?php
  $active = (string) ($publicNavActive ?? '');
  $jenisInformasiActive = trim((string) service('request')->getGet('jenis_informasi'));
  if (strpos($active, 'jenis_informasi_') === 0) {
    $jenisInformasiActive = substr($active, strlen('jenis_informasi_'));
  }
  $websiteUrl = trim((string) (app_setting('website') ?? ''));
  if ($websiteUrl !== '' && !preg_match('~^https?://~i', $websiteUrl)) {
    $websiteUrl = 'https://' . $websiteUrl;
  }
?>
<style>
  .gcp-panel-wrap {
    background:
      radial-gradient(circle, rgba(255, 166, 166, .14) 1px, transparent 1.6px) 0 0/18px 18px,
      linear-gradient(130deg, #2f060d 0%, #4f0c18 58%, #6c1023 100%);
    border-bottom: 1px solid rgba(255, 255, 255, .14);
    box-shadow: 0 8px 16px rgba(38, 6, 12, .28);
    position: sticky;
    top: 0;
    z-index: 1050;
    overflow: visible;
    padding-top: 6px;
  }
  .gcp-panel-wrap .container {
    position: relative;
  }
  .gcp-panel-wrap .navbar {
    --bs-navbar-padding-y: .55rem;
  }
  .gcp-floating-logo {
    position: absolute;
    left: 10px;
    top: 2px;
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: rgba(255, 255, 255, .98);
    box-shadow:
      0 8px 20px rgba(45, 8, 17, .38),
      0 0 0 1px rgba(255, 255, 255, .9);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    z-index: 2;
    overflow: hidden;
    animation: gcpLogoHang 3.4s ease-in-out infinite;
  }
  .gcp-floating-logo::before {
    content: "";
    position: absolute;
    top: -7px;
    left: 50%;
    transform: translateX(-50%);
    width: 2px;
    height: 10px;
    background: rgba(255, 255, 255, .6);
    border-radius: 999px;
  }
  .gcp-floating-logo img {
    width: 86%;
    height: 86%;
    object-fit: contain;
    filter: drop-shadow(0 1px 2px rgba(0, 0, 0, .2));
  }
  @keyframes gcpLogoHang {
    0%, 100% { transform: rotate(-2deg); }
    50% { transform: rotate(2deg); }
  }
  .gcp-panel-brand {
    font-size: 1.45rem;
    font-weight: 800;
    letter-spacing: .01em;
    color: #fff;
    text-decoration: none;
    line-height: 1;
    margin-left: 76px;
    display: inline-block;
    align-items: center;
    perspective: 200px;
    transition: transform .22s ease-out;
    transform-origin: center center;
  }
  .gcp-panel-brand:hover,
  .gcp-panel-brand:focus-visible {
    transform: translateY(-2px) rotate(-1deg);
  }
  @media (max-width: 767.98px) {
    .gcp-floating-logo {
      width: 50px;
      height: 50px;
      top: 4px;
      left: 8px;
    }
    .gcp-panel-brand {
      margin-left: 60px;
      font-size: 1.1rem;
    }
  }
  .gcp-panel-link {
    color: rgba(230, 239, 255, .9);
    font-weight: 500;
    border-radius: 8px;
    padding: .32rem .56rem;
  }
  .gcp-panel-link:hover,
  .gcp-panel-link:focus {
    color: #fff;
    background: rgba(255, 255, 255, .08);
  }
  .gcp-panel-link.active {
    color: #ffffff !important;
    background: rgba(255, 255, 255, .22);
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .3);
    font-weight: 700;
    text-shadow: 0 1px 2px rgba(0, 0, 0, .18);
  }
  .gcp-panel-wrap .navbar-toggler {
    border-color: rgba(255,255,255,.3);
  }
  .gcp-panel-wrap .navbar-toggler-icon {
    filter: brightness(0) invert(1);
  }
  .gcp-panel-btn-request {
    background: linear-gradient(135deg, #f05a73, #d1334c);
    border-color: #d1334c;
    color: #fff;
    box-shadow: 0 6px 14px rgba(145, 18, 40, .34);
  }
  .gcp-panel-btn-request:hover,
  .gcp-panel-btn-request:focus {
    background: linear-gradient(135deg, #f46f86, #c62a43);
    border-color: #c62a43;
    color: #fff;
  }
</style>

<div class="gcp-panel-wrap">
  <div class="container">
    <a href="<?= site_url('informasi-publik') ?>" class="gcp-floating-logo" aria-label="Graha Cerdas Pemilu">
      <img src="<?= base_url('uploads/logo/logo_portal.png') ?>" alt="Logo GCP">
    </a>
    <nav class="navbar navbar-expand-lg">
      <a class="gcp-panel-brand" href="<?= site_url('informasi-publik') ?>">Graha Cerdas Pemilu</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#gcpGlobalNav" aria-controls="gcpGlobalNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="gcpGlobalNav">
        <ul class="navbar-nav ms-auto me-2">
          <li class="nav-item">
            <a class="nav-link gcp-panel-link <?= $active === 'pencarian' ? 'active' : '' ?>" href="<?= site_url('informasi-publik/pencarian') ?>">Pencarian</a>
          </li>
          <li class="nav-item">
            <a class="nav-link gcp-panel-link <?= $active === 'jenis_pemilu' ? 'active' : '' ?>" href="<?= site_url('informasi-publik/jenis-pemilu') ?>">Data Pemilu</a>
          </li>
          <li class="nav-item">
            <a class="nav-link gcp-panel-link <?= $jenisInformasiActive === 'setiap_saat' ? 'active' : '' ?>" href="<?= site_url('informasi-publik/jenis-informasi/setiap_saat') ?>">Setiap Saat</a>
          </li>
          <li class="nav-item">
            <a class="nav-link gcp-panel-link <?= $jenisInformasiActive === 'berkala' ? 'active' : '' ?>" href="<?= site_url('informasi-publik/jenis-informasi/berkala') ?>">Berkala</a>
          </li>
          <li class="nav-item">
            <a class="nav-link gcp-panel-link <?= $jenisInformasiActive === 'serta_merta' ? 'active' : '' ?>" href="<?= site_url('informasi-publik/jenis-informasi/serta_merta') ?>">Serta Merta</a>
          </li>
          <li class="nav-item">
            <a class="nav-link gcp-panel-link <?= $jenisInformasiActive === 'dikecualikan' ? 'active' : '' ?>" href="<?= site_url('informasi-publik/jenis-informasi/dikecualikan') ?>">Dikecualikan</a>
          </li>
          <?php if ($websiteUrl !== ''): ?>
          <li class="nav-item">
            <a class="nav-link gcp-panel-link" href="<?= esc($websiteUrl) ?>" target="_blank" rel="noopener noreferrer">Situs Resmi</a>
          </li>
          <?php endif; ?>
        </ul>
        <div class="d-flex gap-2">
          <a href="<?= site_url('informasi-publik/permohonan/lacak') ?>" class="btn btn-outline-light btn-sm">Lacak Tiket</a>
          <a href="<?= site_url('informasi-publik/permohonan') ?>" class="btn gcp-panel-btn-request btn-sm">Permohonan Informasi</a>
        </div>
      </div>
    </nav>
  </div>
</div>
