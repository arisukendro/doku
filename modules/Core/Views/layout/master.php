<?php
$diskPath = defined('WRITEPATH') ? WRITEPATH : __DIR__;
$diskTotal = @disk_total_space($diskPath);
$diskFree = @disk_free_space($diskPath);
$diskUsed = ($diskTotal !== false && $diskFree !== false) ? max(0, $diskTotal - $diskFree) : false;
$diskUsedPct = ($diskTotal !== false && $diskTotal > 0 && $diskUsed !== false)
  ? (float) (($diskUsed / $diskTotal) * 100)
  : 0.0;
$publicPath = defined('FCPATH') ? rtrim(FCPATH, '/\\') : dirname(__DIR__, 4);
$uploadCandidates = [
  $publicPath . DIRECTORY_SEPARATOR . 'uploads',
  $publicPath . DIRECTORY_SEPARATOR . 'storage',
];
$uploadPath = null;
$uploadLabel = 'Dipakai Doku';
$uploadUsed = false;

$formatDiskSize = static function ($bytes): string {
  if (!is_numeric($bytes) || $bytes < 0) {
    return '-';
  }
  $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
  $value = (float) $bytes;
  $unitIndex = 0;
  while ($value >= 1024 && $unitIndex < count($units) - 1) {
    $value /= 1024;
    $unitIndex++;
  }
  return number_format($value, $value >= 100 ? 0 : 1, ',', '.') . ' ' . $units[$unitIndex];
};

foreach ($uploadCandidates as $candidate) {
  if (is_dir($candidate) && is_readable($candidate)) {
    $uploadPath = $candidate;
    $uploadLabel = 'Dipakai Doku';
    break;
  }
}

if ($uploadPath !== null && is_dir($uploadPath) && is_readable($uploadPath)) {
  $uploadUsed = 0;
  try {
    $iterator = new RecursiveIteratorIterator(
      new RecursiveDirectoryIterator($uploadPath, FilesystemIterator::SKIP_DOTS),
      RecursiveIteratorIterator::SELF_FIRST
    );

    foreach ($iterator as $item) {
      if ($item->isFile()) {
        $fileSize = $item->getSize();
        if (is_int($fileSize) || is_float($fileSize)) {
          $uploadUsed += (float) $fileSize;
        }
      }
    }
  } catch (Throwable $e) {
    $uploadUsed = false;
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? '.Doku') ?></title>

  <!-- Early Theme Init (Mencegah FOUC / flash layar putih) -->
  <script>
    (function () {
      const storedTheme = localStorage.getItem('doku_theme');
      const theme = storedTheme || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
      document.documentElement.setAttribute('data-bs-theme', theme);
    })();
  </script>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Optional libs (summernote, dropzone, select2) -->
  <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

  <!-- Custom global -->
  <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
  <style>

  /* ============================================================================
    1. GLOBAL / BASE
    ============================================================================ */
  html, body {
    height: auto;
    min-height: 100%;
  }
  body {
    margin: 0;
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    font-size: 1rem;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    background: #f5f7fa;
    color: #222;
  }
  a { text-decoration: none; }
  .main { overflow: hidden; }


  /* ============================================================================
    2. DESKTOP COLLAPSE (slide-out)
    ============================================================================ */
  @media (min-width: 993px) {
    .sidebar.collapsed {
      position: fixed !important;
      left: -260px !important;
      width: 260px !important;
      transition: left .22s ease;
    }
  }


  /* ============================================================================
    3. SUBMENU ACTIVE STYLE
    ============================================================================ */
  .submenu .nav-link.active {
    background: #0d6efd !important;
    color: #fff !important;
    border-radius: .375rem;
  }
  .submenu .nav-link.active i {
    color: #fff !important;
  }


  /* ============================================================================
    4. SIDEBAR POPUP (DINONAKTIFKAN)
    ============================================================================ */
  .sidebar-popout {
    display: none !important;
  }


  /* ============================================================================
    5. LAYOUT WRAPPER
    ============================================================================ */
  .layout {
    display: flex;
    min-height: 100vh;
  }


  /* ============================================================================
    6. SIDEBAR (DEFAULT DESKTOP)
    ============================================================================ */
  .sidebar {
    width: 260px;
    background: #fff;
    border-right: 1px solid #e6e9ee;
    display: flex;
    flex-direction: column;
    transition: width .22s ease, left .22s ease;
    z-index: 2050;
  }

  /* Sidebar header */
  .sidebar-header {
    height: 60px;
    display: flex;
    align-items: center;
    gap: .6rem;
    padding: 0 1rem;
    border-bottom: 1px solid #eceff3;
    font-weight: 700;
    color: #7a1322;
  }
  .logo-img {
    height: 30px;
    width: auto;
    object-fit: contain;
  }

  /* Sidebar menu */
  .sidebar-menu {
    padding: .5rem;
    flex: 1 1 auto;
    min-height: 0;
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
  }

  /* Items */
  .nav-item { position: relative; }
  .nav-link {
    display: flex;
    align-items: center;
    gap: .65rem;
    padding: .6rem .9rem;
    color: #333;
    border-radius: .375rem;
    font-weight: 500;
  }
  .nav-link i {
    font-size: 1.15rem;
    width: 1.4rem;
    text-align: center;
  }
  .nav-link .label { white-space: nowrap; }
  .nav-link:hover {
    background: #f1f5f9;
    color: #000;
  }
  .nav-link.active {
    background: #0d6efd;
    color: #fff;
  }
  .menu-new-badge {
    margin-left: auto;
    font-size: .63rem;
    font-weight: 700;
    letter-spacing: .02em;
    padding: .18rem .42rem;
    border-radius: 999px;
    color: #fff;
    background: #dc3545;
    line-height: 1;
  }

  /* Arrow */
  .arrow {
    margin-left: auto;
    transition: transform .18s ease;
    font-size: .9rem;
    color: #6c757d;
  }

  /* Submenu */
  .submenu {
    padding-left: .6rem;
    margin-top: .25rem;
    display: block;
  }
  .submenu .nav-link {
    padding: .55rem .9rem;
    font-weight: 500;
    color: #495057;
  }

  /* Sidebar footer */
  .sidebar-footer {
    padding: .65rem .9rem .75rem;
    border-top: 1px solid #f0f2f5;
    font-size: .82rem;
    color: #6c757d;
  }
  .disk-space-widget {
    margin-top: .45rem;
    background: #f8f9fb;
    border: 1px solid #e9edf2;
    border-radius: .5rem;
    padding: .5rem .55rem;
  }
  .disk-space-title {
    font-size: .72rem;
    color: #6c757d;
    margin-bottom: .35rem;
  }
  .disk-space-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: .74rem;
    line-height: 1.35;
    gap: .5rem;
  }
  .disk-space-label {
    color: #6c757d;
  }
  .disk-space-value {
    color: #334155;
    font-weight: 600;
    white-space: nowrap;
  }
  .disk-space-progress {
    height: 6px;
    border-radius: 999px;
    background: #e9edf2;
    margin: .42rem 0 .35rem;
    overflow: hidden;
  }
  .disk-space-progress > span {
    display: block;
    height: 100%;
    background: #0d6efd;
    transition: width .2s ease;
  }


  /* ============================================================================
    7. SIDEBAR (COLLAPSED )
    ============================================================================ */
  .sidebar.collapsed { width: 80px !important; }
  .sidebar.collapsed .nav-link {
    justify-content: center;
    padding: .75rem 0.3rem;
  }
  .sidebar.collapsed .nav-link .label,
  .sidebar.collapsed .arrow {
    display: none !important;
  }
  .sidebar.collapsed .submenu {
    display: none !important;
  }
  .sidebar.collapsed .disk-space-widget {
    display: none !important;
  }




  /* ============================================================================
    9. MAIN PANEL
    ============================================================================ */
  .main {
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }
  .main-header {
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: 0 .75rem;
    background: #fff;
    border-bottom: 1px solid #eceff3;
    z-index: 1000;
  }
  .main-header .title {
    font-weight: 600;
    font-size: 1.05rem;
    color: #1f2937;
  }
  .main-content {
    padding: 1.25rem;
    flex: 1;
    background: transparent;
  }
  .content-inner {
    background: #fff;
    border: 1px solid #e9edf2;
    border-radius: .5rem;
    padding: 1.15rem;
  }
  footer {
    padding: 1rem;
    text-align: center;
    color: #6c757d;
  }


  /* ============================================================================
    10. TABLE & CARD STYLE
    ============================================================================ */
  .card {
    border-radius: .6rem;
    box-shadow: 0 1px 0 rgba(0,0,0,0.02);
  }
  .table thead th {
    background: #fbfcfd;
    font-weight: 600;
    border-bottom: 2px solid #eef2f6;
  }
  .table-hover tbody tr:hover {
    background: #f6f9fc;
  }
  .text-nowrap .btn { margin-left: .25rem; }


  /* ============================================================================
    11. MOBILE SIDEBAR (slide + overlay)
    ============================================================================ */
  @media (max-width: 992px) {

    .sidebar {
      width: 300px !important;
      position: fixed;
      left: -300px;
      top: 0;
      bottom: 0;
      height: 100dvh;
      min-height: 100dvh;
      transition: left .22s ease;
    }
    .sidebar.show { left: 0; }

    #sidebarOverlay {
      display: block;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.46);
      opacity: 0;
      pointer-events: none;
      transition: opacity .18s ease;
      z-index: 2040;
    }
    #sidebarOverlay.show {
      opacity: 1;
      pointer-events: auto;
    }

    .sidebar {
      position: fixed;
      overflow: hidden;
    }

    /* Mobile bigger font */
    body, .main-content, .content-inner, .nav-link, .sidebar .nav-link .label {
      font-size: .96rem !important;
    }
    .main-header .title {
      font-size: 1.12rem;
    }
  }


  /* ============================================================================
    12. VERY SMALL SCREENS
    ============================================================================ */
  @media (max-width: 576px) {
    body { font-size: 1.07rem; }
    .nav-link { font-size: 1rem; }
    .main-header .title { font-size: 1.05rem; }
  }


  /* ============================================================================
    13. TABLET & SMALL LAPTOP FONT
    ============================================================================ */
  @media (min-width: 577px) and (max-width: 992px) {
    body { font-size: .95rem; }
  }


  /* ============================================================================
    14. SMOOTHNESS
    ============================================================================ */
  .nav-link,
  .sidebar-popout {
    transition: all .18s ease;
  }


  /* ============================================================================
    15. FULLSCREEN MODAL (MOBILE ONLY)
    ============================================================================ */
  @media (max-width: 992px) {
    .modal-dialog {
      margin: 0 !important;
      max-width: 100% !important;
      height: 100% !important;
      display: flex !important;
      align-items: center !important;
    }
    .modal-content {
      max-height: 100% !important;
      display: flex !important;
      flex-direction: column !important;
    }
    .modal-body {
      overflow-y: auto !important;
    }
    .modal-footer {
      position: sticky !important;
      bottom: 0 !important;
      background: #fff !important;
      z-index: 5 !important;
    }
  }


  /* ============================================================================
    16. FIX MODAL DESKTOP (AGAR DI ATAS SIDEBAR)
    ============================================================================ */
  @media (min-width: 993px) {
    .modal-backdrop {
      z-index: 4000 !important;
    }
    .modal {
      z-index: 4100 !important;
    }
  }
  
  /* FIX: tinggi Select2 agar sama dengan input bootstrap */
  .select2-container .select2-selection--single {
      height: 38px !important;
      padding: 6px 8px !important;
      border: 1px solid #ced4da !important;
      display: flex !important;
      align-items: center !important;
  }

  /* FIX: teks tidak turun */
  .select2-selection__rendered {
      line-height: 24px !important;
  }

  /* FIX: arrow di kanan tetap rapi */
  .select2-selection__arrow {
      height: 100% !important;
      display: flex !important;
      align-items: center !important;
  }

  /* FIX HOVER DROPDOWN */
  .select2-results__option--highlighted {
      background: #0d6efd !important;
      color: white !important;
  }

  /* Select2 dropdown: tinggi maksimum dan scroll (smooth on mobile) */
  .select2-container .select2-dropdown {
    max-height: 320px;                  /* sesuaikan tinggi */
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;  /* momentum scrolling di iOS */
  }

  /* Pastikan dropdown benar-benar di atas modal/backdrop */
  .select2-container--open .select2-dropdown,
  .select2-dropdown {
    z-index: 99999 !important;
  }

  /* Highlight option saat hover/arrow selection */
  .select2-results__option--highlighted {
    background: #0d6efd !important;
    color: white !important;
  }

  /* MOBILE: sembunyikan filter, tampilkan tombol */
  @media (max-width: 768px) {
    .filter-mobile-toggle {
      display: block !important;
    }
    .filter-content {
      display: none;
    }
  }

  /* desktop: filter selalu terlihat */
  @media (min-width: 769px) {
    .filter-mobile-toggle {
      display: none !important;
    }
    .filter-content {
      display: block !important;
    }
  }

  /* MOBILE: tampilkan logo dan nama di header */
  @media (max-width: 992px) {
    .mobile-app-brand {
      display: flex !important;
      align-items: center;
      gap: .45rem;
    }
    .mobile-app-brand img {
      height: 26px;
      width: auto;
    }
    .mobile-app-brand span {
      font-weight: 600;
      font-size: 1.05rem;
      color: #1f2937;
    }
  }

  /* ============================================================================
     12. DARK MODE STYLES & OVERRIDES
     ============================================================================ */
  #themeToggleBtn {
    transition: background-color .2s ease, transform .15s ease;
    cursor: pointer;
  }
  #themeToggleBtn:hover {
    background-color: rgba(0, 0, 0, .06);
    transform: scale(1.08);
  }

  [data-bs-theme="dark"] #themeToggleBtn:hover {
    background-color: rgba(255, 255, 255, .1);
  }

  [data-bs-theme="dark"] {
    color-scheme: dark;
  }

  [data-bs-theme="dark"] body {
    background: #0f172a !important;
    color: #e2e8f0 !important;
  }

  [data-bs-theme="dark"] .sidebar {
    background: #1e293b !important;
    border-right-color: #334155 !important;
  }

  [data-bs-theme="dark"] .sidebar-header {
    border-bottom-color: #334155 !important;
    color: #f87171 !important;
  }

  [data-bs-theme="dark"] .sidebar-header .text-secondary {
    color: #94a3b8 !important;
  }

  [data-bs-theme="dark"] .nav-link {
    color: #cbd5e1 !important;
  }

  [data-bs-theme="dark"] .nav-link:hover {
    background: #334155 !important;
    color: #fff !important;
  }

  [data-bs-theme="dark"] .nav-link.active {
    background: #0d6efd !important;
    color: #fff !important;
  }

  [data-bs-theme="dark"] .arrow {
    color: #94a3b8 !important;
  }

  [data-bs-theme="dark"] .submenu .nav-link {
    color: #94a3b8 !important;
  }

  [data-bs-theme="dark"] .submenu .nav-link:hover {
    color: #fff !important;
    background: #334155 !important;
  }

  [data-bs-theme="dark"] .sidebar-footer {
    border-top-color: #334155 !important;
    color: #94a3b8 !important;
  }

  [data-bs-theme="dark"] .disk-space-widget {
    background: #1e293b !important;
    border-color: #334155 !important;
  }

  [data-bs-theme="dark"] .main-header {
    background: #1e293b !important;
    border-bottom-color: #334155 !important;
  }

  [data-bs-theme="dark"] .main-header .title {
    color: #f1f5f9 !important;
  }

  [data-bs-theme="dark"] .mobile-app-brand span {
    color: #f1f5f9 !important;
  }

  [data-bs-theme="dark"] .content-inner {
    background: #1e293b !important;
    border-color: #334155 !important;
    color: #e2e8f0 !important;
  }

  [data-bs-theme="dark"] .card {
    background-color: #1e293b !important;
    border-color: #334155 !important;
    color: #e2e8f0 !important;
  }

  [data-bs-theme="dark"] .card-header {
    background-color: #243044 !important;
    border-bottom-color: #334155 !important;
    color: #f1f5f9 !important;
  }

  [data-bs-theme="dark"] .card-footer {
    background-color: #243044 !important;
    border-top-color: #334155 !important;
  }

  [data-bs-theme="dark"] .table {
    --bs-table-bg: #1e293b;
    --bs-table-striped-bg: #243044;
    --bs-table-hover-bg: #2d3b52;
    color: #e2e8f0;
    border-color: #334155;
  }

  [data-bs-theme="dark"] .table thead th {
    background-color: #243044 !important;
    color: #f1f5f9 !important;
    border-bottom-color: #334155 !important;
  }

  [data-bs-theme="dark"] .table-light,
  [data-bs-theme="dark"] .table-light th,
  [data-bs-theme="dark"] .table-light td,
  [data-bs-theme="dark"] .table thead.table-light th {
    --bs-table-bg: #243044 !important;
    --bs-table-color: #f1f5f9 !important;
    --bs-table-border-color: #334155 !important;
    background-color: #243044 !important;
    color: #f1f5f9 !important;
    border-color: #334155 !important;
  }

  [data-bs-theme="dark"] .table-hover tbody tr:hover {
    background-color: #2d3b52 !important;
  }

  [data-bs-theme="dark"] .table-striped>tbody>tr:nth-of-type(odd)>* {
    background-color: rgba(255, 255, 255, 0.03) !important;
    color: #e2e8f0 !important;
  }

  [data-bs-theme="dark"] .dropdown-menu {
    background-color: #1e293b !important;
    border-color: #334155 !important;
    color: #e2e8f0 !important;
  }

  [data-bs-theme="dark"] .dropdown-item {
    color: #cbd5e1 !important;
  }

  [data-bs-theme="dark"] .dropdown-item:hover,
  [data-bs-theme="dark"] .dropdown-item:focus {
    background-color: #334155 !important;
    color: #fff !important;
  }

  [data-bs-theme="dark"] .dropdown-divider {
    border-top-color: #334155 !important;
  }

  [data-bs-theme="dark"] .modal-content {
    background-color: #1e293b !important;
    border-color: #334155 !important;
    color: #e2e8f0 !important;
  }

  [data-bs-theme="dark"] .modal-header {
    border-bottom-color: #334155 !important;
  }

  [data-bs-theme="dark"] .modal-footer {
    background-color: #243044 !important;
    border-top-color: #334155 !important;
  }

  [data-bs-theme="dark"] .form-control,
  [data-bs-theme="dark"] .form-select {
    background-color: #151e2e !important;
    border-color: #334155 !important;
    color: #f1f5f9 !important;
  }

  [data-bs-theme="dark"] .form-control:focus,
  [data-bs-theme="dark"] .form-select:focus {
    background-color: #151e2e !important;
    border-color: #3b82f6 !important;
    color: #f1f5f9 !important;
  }

  [data-bs-theme="dark"] .form-control::placeholder {
    color: #64748b !important;
  }

  [data-bs-theme="dark"] input[type="date"]::-webkit-calendar-picker-indicator,
  [data-bs-theme="dark"] input[type="month"]::-webkit-calendar-picker-indicator,
  [data-bs-theme="dark"] input[type="time"]::-webkit-calendar-picker-indicator {
    filter: invert(0.85);
  }

  [data-bs-theme="dark"] .input-group-text {
    background-color: #243044 !important;
    border-color: #334155 !important;
    color: #cbd5e1 !important;
  }

  [data-bs-theme="dark"] .bg-white {
    background-color: #1e293b !important;
  }

  [data-bs-theme="dark"] .bg-light {
    background-color: #243044 !important;
    color: #e2e8f0 !important;
  }

  [data-bs-theme="dark"] .text-dark {
    color: #f1f5f9 !important;
  }

  [data-bs-theme="dark"] .text-secondary {
    color: #94a3b8 !important;
  }

  [data-bs-theme="dark"] .text-muted {
    color: #94a3b8 !important;
  }

  [data-bs-theme="dark"] .border,
  [data-bs-theme="dark"] .border-bottom,
  [data-bs-theme="dark"] .border-top,
  [data-bs-theme="dark"] .border-start,
  [data-bs-theme="dark"] .border-end {
    border-color: #334155 !important;
  }

  [data-bs-theme="dark"] footer {
    color: #64748b !important;
    background-color: transparent !important;
  }

  [data-bs-theme="dark"] .divider-vertical {
    background: #334155 !important;
  }

  [data-bs-theme="dark"] .user-box .name {
    color: #cbd5e1 !important;
  }

  /* Select2 Dark Mode */
  [data-bs-theme="dark"] .select2-container .select2-selection--single,
  [data-bs-theme="dark"] .select2-container .select2-selection--multiple {
    background-color: #151e2e !important;
    border-color: #334155 !important;
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .select2-selection__rendered {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .select2-selection__arrow b {
    border-color: #94a3b8 transparent transparent transparent !important;
  }
  [data-bs-theme="dark"] .select2-container .select2-selection--multiple .select2-selection__choice {
    background-color: #243044 !important;
    border-color: #3b82f6 !important;
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .select2-container .select2-selection--multiple .select2-selection__choice__remove {
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .select2-container .select2-selection--multiple .select2-selection__choice__remove:hover {
    color: #f87171 !important;
  }
  [data-bs-theme="dark"] .select2-container .select2-selection--multiple .select2-search__field {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .select2-dropdown {
    background-color: #1e293b !important;
    border-color: #334155 !important;
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .select2-search__field {
    background-color: #151e2e !important;
    border-color: #334155 !important;
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .select2-results__option {
    color: #cbd5e1 !important;
  }
  [data-bs-theme="dark"] .select2-results__option[aria-selected="true"],
  [data-bs-theme="dark"] .select2-results__option--selected {
    background-color: #334155 !important;
    color: #f8fafc !important;
  }
  [data-bs-theme="dark"] .select2-results__option--highlighted,
  [data-bs-theme="dark"] .select2-results__option--highlighted[aria-selected="true"] {
    background-color: #0d6efd !important;
    color: #fff !important;
  }

  /* Flatpickr Dark Mode */
  [data-bs-theme="dark"] .flatpickr-calendar {
    background: #1e293b !important;
    border: 1px solid #334155 !important;
    box-shadow: 0 10px 25px rgba(0, 0, 0, .5) !important;
  }
  [data-bs-theme="dark"] .flatpickr-months {
    background: #243044 !important;
    color: #f1f5f9 !important;
    border-bottom: 1px solid #334155 !important;
  }
  [data-bs-theme="dark"] .flatpickr-current-month,
  [data-bs-theme="dark"] .flatpickr-monthDropdown-months {
    color: #f1f5f9 !important;
    fill: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] span.flatpickr-weekday {
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .flatpickr-day {
    color: #e2e8f0 !important;
  }
  [data-bs-theme="dark"] .flatpickr-day:hover {
    background: #334155 !important;
    border-color: #334155 !important;
  }
  [data-bs-theme="dark"] .flatpickr-day.selected {
    background: #0d6efd !important;
    border-color: #0d6efd !important;
    color: #fff !important;
  }
  [data-bs-theme="dark"] .flatpickr-day.prevMonthDay,
  [data-bs-theme="dark"] .flatpickr-day.nextMonthDay {
    color: #475569 !important;
  }
  [data-bs-theme="dark"] .flatpickr-time {
    background: #1e293b !important;
    border-top: 1px solid #334155 !important;
  }
  [data-bs-theme="dark"] .flatpickr-time input {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .flatpickr-time .flatpickr-time-separator {
    color: #94a3b8 !important;
  }

  /* Dashboard Widgets & Absensi in Dark Mode */
  [data-bs-theme="dark"] .piket-reminder {
    border-color: #854d0e !important;
    background: linear-gradient(135deg, #2a2210 0%, #1c1809 100%) !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, .3) !important;
  }
  [data-bs-theme="dark"] .piket-reminder-item {
    background: rgba(45, 36, 17, 0.75) !important;
    border-color: rgba(202, 138, 4, .3) !important;
  }
  [data-bs-theme="dark"] .absen-hero {
    background: linear-gradient(150deg, #1e293b 0%, #172033 100%) !important;
    border-color: #2b3952 !important;
  }
  [data-bs-theme="dark"] .absen-main-title {
    color: #60a5fa !important;
  }
  [data-bs-theme="dark"] .absen-time {
    color: #93c5fd !important;
  }
  [data-bs-theme="dark"] .absen-clock-pill {
    background: #243044 !important;
    border-color: #334155 !important;
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .absen-notice-card {
    background: #243044 !important;
    border-color: #334155 !important;
    color: #e2e8f0 !important;
  }
  [data-bs-theme="dark"] .absen-notice--danger {
    background: rgba(153, 27, 27, 0.25) !important;
    border-color: #ef4444 !important;
    color: #fca5a5 !important;
  }
  [data-bs-theme="dark"] .absen-notice--danger .bi {
    color: #f87171 !important;
  }
  [data-bs-theme="dark"] .absen-notice--warning {
    background: rgba(180, 83, 9, 0.25) !important;
    border-color: #f59e0b !important;
    color: #fde68a !important;
  }
  [data-bs-theme="dark"] .absen-notice--warning .bi {
    color: #fbbf24 !important;
  }
  [data-bs-theme="dark"] .absen-notice--info {
    background: rgba(30, 58, 138, 0.3) !important;
    border-color: #3b82f6 !important;
    color: #bfdbfe !important;
  }
  [data-bs-theme="dark"] .absen-notice--info .bi {
    color: #60a5fa !important;
  }
  [data-bs-theme="dark"] .absen-notice--success {
    background: rgba(20, 83, 45, 0.25) !important;
    border-color: #22c55e !important;
    color: #bbf7d0 !important;
  }
  [data-bs-theme="dark"] .absen-notice--success .bi {
    color: #4ade80 !important;
  }

  /* ============================================================
     DARK MODE: PENYESUAIAN WARNA REFERENSI DAFTAR INFORMASI
     ============================================================ */

  /* 1. Dashboard: Card Layanan Pribadi */
  [data-bs-theme="dark"] .ux-panel {
    background: #172030 !important;
    border: 1px solid #283548 !important;
    color: #f1f5f9 !important;
    box-shadow: 0 4px 14px rgba(0, 0, 0, .25) !important;
  }
  [data-bs-theme="dark"] .ux-panel-divider {
    border-top: 1px dashed #2a374d !important;
  }
  [data-bs-theme="dark"] .ux-panel .nav-tabs {
    border-bottom: 1px solid #2a374d !important;
  }
  [data-bs-theme="dark"] .ux-panel .nav-tabs .nav-link {
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .ux-panel .nav-tabs .nav-link:hover {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .ux-panel .nav-tabs .nav-link.active {
    color: #60a5fa !important;
    border-bottom-color: #3b82f6 !important;
    background: transparent !important;
  }
  [data-bs-theme="dark"] .ux-toggle-btn {
    background: #1e293b !important;
    border: 1px solid #334155 !important;
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .ux-panel .fw-bold {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .ux-flat-card {
    background-color: #1e293b !important;
    border: 1px solid #334155 !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, .25) !important;
  }
  [data-bs-theme="dark"] .ux-flat-card:hover {
    background-color: #243044 !important;
    border-color: #3b82f6 !important;
    box-shadow: 0 12px 24px rgba(0, 0, 0, .45) !important;
  }
  [data-bs-theme="dark"] .ux-flat-card .text-dark {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .ux-menu-card {
    background-color: #1e293b !important;
    border-color: #334155 !important;
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .ux-menu-card:hover {
    box-shadow: 0 14px 24px rgba(0, 0, 0, .4) !important;
  }
  [data-bs-theme="dark"] .ux-menu-shell.is-open .ux-menu-card {
    border-color: #3b82f6 !important;
    background: linear-gradient(180deg, #1e293b 0%, #243044 100%) !important;
  }
  [data-bs-theme="dark"] .ux-submenu {
    background-color: #1e293b !important;
    border-top: 1px solid #334155 !important;
  }
  [data-bs-theme="dark"] .ux-submenu a {
    color: #cbd5e1 !important;
  }
  [data-bs-theme="dark"] .ux-submenu a:hover {
    background: rgba(255, 255, 255, 0.08) !important;
    color: #fff !important;
  }
  [data-bs-theme="dark"] .ux-badge {
    border-color: #1e293b !important;
  }

  /* 2. Agenda Kegiatan (Referensi Daftar Informasi) */
  [data-bs-theme="dark"] .kegiatan-stat-card {
    background-color: #1e293b !important;
    border: 1px solid #334155 !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, .2) !important;
  }
  [data-bs-theme="dark"] .kegiatan-stat-label {
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .kegiatan-stat-value {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .kegiatan-stat-value.text-primary {
    color: #60a5fa !important;
  }
  [data-bs-theme="dark"] .kegiatan-stat-value.text-info {
    color: #38bdf8 !important;
  }
  [data-bs-theme="dark"] .kegiatan-stat-value.text-success {
    color: #4ade80 !important;
  }
  [data-bs-theme="dark"] .kegiatan-stat-value.text-secondary {
    color: #cbd5e1 !important;
  }
  [data-bs-theme="dark"] .kegiatan-filter-panel,
  [data-bs-theme="dark"] .kegiatan-table-wrap {
    background-color: #1e293b !important;
    border: 1px solid #334155 !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, .2) !important;
  }
  [data-bs-theme="dark"] .kegiatan-judul {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .kegiatan-judul:hover {
    color: #60a5fa !important;
  }

  /* 3. Card Info di Surat Masuk & Surat Keluar (Referensi Daftar Informasi) */
  [data-bs-theme="dark"] .sm-stat,
  [data-bs-theme="dark"] .sk-stat {
    background-color: #1e293b !important;
    border: 1px solid #334155 !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, .2) !important;
  }
  [data-bs-theme="dark"] .sm-stat .label,
  [data-bs-theme="dark"] .sk-stat .label {
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .sm-stat .value,
  [data-bs-theme="dark"] .sk-stat .value {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .sm-subject {
    background-color: #1e293b !important;
    border-color: #334155 !important;
    border-left-color: #3b82f6 !important;
    box-shadow: 0 4px 14px rgba(0, 0, 0, .3) !important;
  }
  [data-bs-theme="dark"] .sm-subject-label {
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .sm-subject-title {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .sm-info-card {
    background-color: #1e293b !important;
    border: 1px solid #334155 !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, .2) !important;
  }
  [data-bs-theme="dark"] .sm-info-title {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .sm-info-card small {
    color: #94a3b8 !important;
  }

  /* 4. Produk Hukum (Referensi Daftar Informasi) */
  [data-bs-theme="dark"] .ph-stat-card,
  [data-bs-theme="dark"] .ph-stat-sm {
    background-color: #1e293b !important;
    border: 1px solid #334155 !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, .2) !important;
  }
  [data-bs-theme="dark"] .ph-stat-card .ph-stat-label,
  [data-bs-theme="dark"] .ph-stat-sm .label {
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .ph-stat-card .ph-stat-value,
  [data-bs-theme="dark"] .ph-stat-sm .value {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .ph-list-card {
    background-color: #1e293b !important;
    border: 1px solid #334155 !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, .2) !important;
    overflow: hidden;
  }
  [data-bs-theme="dark"] .ph-list-head {
    background-color: #243044 !important;
    border-bottom: 1px solid #334155 !important;
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .ph-list-head .fw-semibold {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .ph-list-head small,
  [data-bs-theme="dark"] .ph-list-head .text-muted {
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .ph-list-card .table-responsive {
    background-color: #1e293b !important;
  }
  [data-bs-theme="dark"] .ph-nav {
    background-color: #1e293b !important;
    border: 1px solid #334155 !important;
  }
  [data-bs-theme="dark"] .ph-nav-title {
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .ph-chip {
    background-color: #243044 !important;
    border-color: #334155 !important;
    color: #cbd5e1 !important;
  }
  [data-bs-theme="dark"] .ph-chip:hover {
    background-color: #334155 !important;
    color: #fff !important;
    border-color: #475569 !important;
  }
  [data-bs-theme="dark"] .ph-chip.active {
    background-color: #0d6efd !important;
    border-color: #0d6efd !important;
    color: #fff !important;
  }

  /* 5. Perjalanan Dinas (Referensi Daftar Informasi) */
  [data-bs-theme="dark"] .laporan-editor {
    background-color: #151e2e !important;
    border-color: #334155 !important;
    color: #f1f5f9 !important;
  }

  /* 6. Jadwal Piket (Referensi Daftar Informasi) */
  [data-bs-theme="dark"] .piket-card {
    background-color: #1e293b !important;
    border: 1px solid #334155 !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, .25) !important;
  }
  [data-bs-theme="dark"] .piket-stat {
    border-color: #334155 !important;
  }
  [data-bs-theme="dark"] .piket-stat-fo-pagi {
    background: linear-gradient(135deg, #2b1f14 0%, #1e293b 55%, #352617 100%) !important;
    border-color: #78350f !important;
  }
  [data-bs-theme="dark"] .piket-stat-fo-malam {
    background: linear-gradient(135deg, #132238 0%, #1e293b 55%, #1b3152 100%) !important;
    border-color: #1e40af !important;
  }
  [data-bs-theme="dark"] .piket-stat-ppid {
    background: linear-gradient(135deg, #102a33 0%, #1e293b 55%, #153c48 100%) !important;
    border-color: #0e7490 !important;
  }
  [data-bs-theme="dark"] .piket-stat-label {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .piket-stat-caption {
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .piket-stat-box {
    background: rgba(36, 48, 68, 0.85) !important;
    border: 1px solid #334155 !important;
  }
  [data-bs-theme="dark"] .piket-stat-box-label {
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .piket-stat-box-value {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .piket-stat-foot {
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .piket-date-cell {
    background-color: #243044 !important;
    color: #f1f5f9 !important;
    border-color: #334155 !important;
  }
  [data-bs-theme="dark"] .piket-slot {
    background: linear-gradient(180deg, #1e293b 0%, #243044 100%) !important;
    border: 1px solid #334155 !important;
  }
  [data-bs-theme="dark"] .piket-slot.empty {
    background: #251d20 !important;
    border-color: #ef4444 !important;
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .piket-slot-title {
    color: #2dd4bf !important;
  }
  [data-bs-theme="dark"] .piket-shift-sub {
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .piket-name {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .piket-person {
    border-top-color: #334155 !important;
  }
  [data-bs-theme="dark"] .piket-meta {
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .piket-note {
    color: #cbd5e1 !important;
  }
  [data-bs-theme="dark"] .piket-table th,
  [data-bs-theme="dark"] .piket-table td {
    border-color: #334155 !important;
  }
  [data-bs-theme="dark"] .publikasi-card-no {
    background: rgba(239, 68, 68, 0.2) !important;
    border-color: rgba(239, 68, 68, 0.4) !important;
    color: #fca5a5 !important;
  }

  /* 7. Daftar Informasi Publik: Form, Detil & Preview */
  [data-bs-theme="dark"] .dip-form-wrap {
    background-color: #1e293b !important;
    border: 1px solid #334155 !important;
  }
  [data-bs-theme="dark"] .dip-form-body {
    background-color: #151e2e !important;
  }
  [data-bs-theme="dark"] .dip-form-section {
    background-color: #1e293b !important;
    border: 1px solid #334155 !important;
    box-shadow: 0 2px 6px rgba(0, 0, 0, .2) !important;
  }
  [data-bs-theme="dark"] .dip-form-section-title {
    color: #5eead4 !important;
  }
  [data-bs-theme="dark"] .dip-det-title {
    background: #1e293b !important;
    border: 1px solid #334155 !important;
    border-left: 5px solid #14b8a6 !important;
  }
  [data-bs-theme="dark"] .dip-det-name {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .dip-det-label {
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .dip-card {
    background: #1e293b !important;
    border: 1px solid #334155 !important;
  }
  [data-bs-theme="dark"] .dip-card .card-header {
    background: #243044 !important;
    border-bottom: 1px solid #334155 !important;
    color: #5eead4 !important;
  }
  [data-bs-theme="dark"] .dip-meta-key {
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .dip-meta-val {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .dip-preview-wrap {
    background: #1e293b !important;
    border: 1px solid #334155 !important;
  }
  [data-bs-theme="dark"] .dip-preview-title {
    background: #243044 !important;
    border-bottom: 1px solid #334155 !important;
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .dip-preview-table th,
  [data-bs-theme="dark"] .dip-preview-table td {
    border-color: #334155 !important;
    color: #e2e8f0 !important;
  }
  [data-bs-theme="dark"] .dip-preview-table thead th {
    background: #243044 !important;
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .dip-row-section td {
    background: #172033 !important;
    color: #60a5fa !important;
    font-weight: 700 !important;
  }
  [data-bs-theme="dark"] .dip-row-group td {
    background: #1c2738 !important;
    color: #cbd5e1 !important;
  }
  [data-bs-theme="dark"] .dip-row-subgroup td {
    background: #202d40 !important;
    color: #94a3b8 !important;
  }

  /* 8. Perjadin: Tabs Pengaturan Surat Tugas & Menimbang */
  [data-bs-theme="dark"] .pengaturan-tabs .nav-link {
    color: #cbd5e1 !important;
    background: #1e293b !important;
    border: 1px solid #334155 !important;
  }
  [data-bs-theme="dark"] .pengaturan-tabs .nav-link:hover {
    background: #243044 !important;
    color: #f1f5f9 !important;
    border-color: #475569 !important;
  }
  [data-bs-theme="dark"] .pengaturan-tabs .nav-link.active {
    background: #dc2626 !important;
    border-color: #dc2626 !important;
    color: #fff !important;
    box-shadow: 0 4px 12px rgba(220, 38, 38, .35) !important;
  }

  /* 9. Watermark: Dropzone PDF */
  [data-bs-theme="dark"] .wm-dropzone {
    background: #172033 !important;
    border-color: #3b82f6 !important;
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .wm-dropzone:hover,
  [data-bs-theme="dark"] .wm-dropzone.is-dragover {
    background: #1e293b !important;
    border-color: #60a5fa !important;
  }
  [data-bs-theme="dark"] .wm-file-list {
    background: #1e293b !important;
    border-color: #334155 !important;
  }
  [data-bs-theme="dark"] .wm-file-list li {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .dropzone {
    background: #172033 !important;
    border: 2px dashed #475569 !important;
    color: #e2e8f0 !important;
  }
  [data-bs-theme="dark"] .dropzone .dz-message {
    color: #cbd5e1 !important;
  }
  [data-bs-theme="dark"] .dropzone .dz-preview.dz-file-preview .dz-image {
    background: linear-gradient(to bottom, #1e293b, #0f172a) !important;
  }
  [data-bs-theme="dark"] .dropzone .dz-preview .dz-details {
    color: #f8fafc !important;
  }
  [data-bs-theme="dark"] .dropzone .dz-preview .dz-remove {
    color: #f87171 !important;
  }

  /* 10. Pegawai: Form Tambah/Edit (admin/pegawai/form) */
  [data-bs-theme="dark"] .pegawai-form-wrap {
    background-color: #1e293b !important;
    border: 1px solid #334155 !important;
  }
  [data-bs-theme="dark"] .pegawai-form-body {
    background-color: #151e2e !important;
  }
  [data-bs-theme="dark"] .pegawai-form-section {
    background-color: #1e293b !important;
    border: 1px solid #334155 !important;
  }
  [data-bs-theme="dark"] .pegawai-form-section-title {
    color: #38bdf8 !important;
  }

  /* 11. Cuti: Card Info Quick Items (admin/cuti) */
  [data-bs-theme="dark"] .cuti-quick-item {
    background: #1e293b !important;
    border: 1px solid #334155 !important;
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .cuti-quick-item:hover {
    background: #243044 !important;
    border-color: #3b82f6 !important;
    color: #fff !important;
  }
  [data-bs-theme="dark"] .cuti-quick-item .qa-title {
    color: #f1f5f9 !important;
  }
  [data-bs-theme="dark"] .cuti-quick-item .qa-sub {
    color: #94a3b8 !important;
  }
  [data-bs-theme="dark"] .cuti-qa-blue i { background: rgba(29, 78, 216, .25) !important; color: #93c5fd !important; }
  [data-bs-theme="dark"] .cuti-qa-purple i { background: rgba(109, 40, 217, .25) !important; color: #c4b5fd !important; }
  [data-bs-theme="dark"] .cuti-qa-green i { background: rgba(21, 128, 61, .25) !important; color: #86efac !important; }
  [data-bs-theme="dark"] .cuti-qa-amber i { background: rgba(180, 83, 9, .25) !important; color: #fde68a !important; }
  [data-bs-theme="dark"] .cuti-qa-teal i { background: rgba(15, 118, 110, .25) !important; color: #5eead4 !important; }

  /* 12. Header Cards with linear-gradient (admin/periode-penggajian, data-tunjangan, pegawai-shift) */
  [data-bs-theme="dark"] .card[style*="linear-gradient"],
  [data-bs-theme="dark"] [style*="linear-gradient(120deg"] {
    background: linear-gradient(135deg, #172033 0%, #1e293b 100%) !important;
    border: 1px solid #334155 !important;
    color: #f1f5f9 !important;
  }

  /* 13. WFA: Card & Table (admin/absensi/wfa) */
  [data-bs-theme="dark"] .wfa-card {
    background-color: #1e293b !important;
    border: 1px solid #334155 !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, .25) !important;
  }
  </style>


  <?= $this->renderSection('head') ?>
</head>

<body>

<div class="layout">

<!-- SIDEBAR -->
<aside id="sidebar" class="sidebar <?= (!empty(session('sidebar_collapsed')) && session('sidebar_collapsed')===true) ? 'collapsed':'' ?>">
  <div class="sidebar-header border-bottom">
    <img src="<?= base_url('assets/images/logo_doku.png') ?>" alt="Doku" class="logo-img">
    <span class="ms-2">.Doku</span>
  </div>

  <div class="sidebar-menu">
     <!-- Member Area -->
    <?php if (session('level') <> 'super'): ?>
      <?=view('Modules\Core\Views\layout\sidebar_member') ?>
    <?php endif ?>

    <?php if (session('level') === 'super'): ?>
      <?=view('Modules\Core\Views\layout\sidebar_super') ?>
    <?php endif ?>


    <!-- Admin Area -->
    <?php if (session('level') === 'admin'): ?>
      <?=view('Modules\Core\Views\layout\sidebar_admin') ?>
    <?php endif ?>
  </div>

  <div class="sidebar-footer">
    <div>Doku V.2025.11</div>
    <div class="disk-space-widget">
      <div class="disk-space-title">Disk Server</div>
      <?php if ($diskTotal !== false && $diskFree !== false && $diskUsed !== false): ?>
        <div class="disk-space-progress" aria-hidden="true">
          <span style="width: <?= esc(number_format($diskUsedPct, 1, '.', '')) ?>%;"></span>
        </div>
        <div class="disk-space-row">
          <span class="disk-space-label"><?= esc($uploadLabel) ?></span>
          <span class="disk-space-value"><?= esc($formatDiskSize($uploadUsed)) ?></span>
        </div>
        <div class="disk-space-row">
          <span class="disk-space-label">Ruang Tersedia</span>
          <span class="disk-space-value"><?= esc($formatDiskSize($diskFree)) ?></span>
        </div>
      <?php else: ?>
        <div class="disk-space-row">
          <span class="disk-space-label">Informasi disk tidak tersedia</span>
        </div>
      <?php endif; ?>
    </div>
  </div>
</aside>


  <!-- Overlay for mobile sidebar -->
  <div id="sidebarOverlay" aria-hidden="true"></div>

  <!-- MAIN PANEL -->
  <main class="main" id="mainPanel">
    <div class="main-header">
      <div class="left d-flex align-items-center">

          <!-- Tombol menu -->
          <button class="btn btn-outline-secondary me-2" id="toggleSidebar">
              <i class="bi bi-grid-fill"></i>
          </button>

          <!-- BRAND untuk mobile -->
          <div class="mobile-app-brand d-lg-none me-2">
            <a href="<?= site_url('/') ?>" class="d-flex align-items-center text-decoration-none">
              <img src="<?= base_url('assets/images/logo_doku.png') ?>" alt="logo">
              <span>.Doku</span>
            </a>
          </div>

          <!-- Judul halaman -->
          <div class="title d-none d-lg-block"></div>
      </div>

      <div class="right d-flex align-items-center">
        <!-- Theme Toggle (Dark / Light Mode) -->
        <button type="button" class="btn btn-sm btn-link text-body text-decoration-none p-0 me-2 rounded-circle d-flex align-items-center justify-content-center" id="themeToggleBtn" title="Ganti Mode Gelap/Terang" aria-label="Toggle dark mode" style="width: 36px; height: 36px;">
          <i class="bi bi-moon-stars fs-5" id="themeToggleIcon"></i>
        </button>

        <!-- notifications -->
        <div class="dropdown me-2">
          <a class="nav-link dropdown-toggle position-relative" href="#" id="notifDropdown" data-bs-toggle="dropdown">
            <i class="bi bi-bell fs-5"></i>
            <?php if (!empty($jumlahNotifBaru)): ?>
              <span class="position-absolute top-1 start-100 translate-middle badge rounded-pill bg-danger"><?= $jumlahNotifBaru ?></span>
            <?php endif; ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end p-2" aria-labelledby="notifDropdown" style="min-width:320px">
            <?php if (!empty($notifs)): ?>
              <?php foreach ($notifs as $n): ?>
                <li>
                  <a href="<?= site_url('notifikasi/baca/' . $n['id']) ?>" class="dropdown-item small <?= empty($n['read_at']) ? 'fw-bold' : '' ?>">
                    <div><?= esc($n['judul']) ?></div>
                    <div class="text-muted small"><?= esc($n['pesan']) ?></div>
                    <div class="text-muted small"><?= date('d M Y H:i', strtotime($n['created_at'])) ?></div>
                  </a>
                </li>
                <li><hr class="dropdown-divider"></li>
              <?php endforeach; ?>
            <?php else: ?>
              <li><span class="dropdown-item small text-muted text-center">Tidak ada notifikasi</span></li>
            <?php endif; ?>
            <li><a href="<?= site_url('notifikasi') ?>" class="dropdown-item text-center small text-primary"><i class="bi bi-list"></i> Lihat semua</a></li>
          </ul>
        </div>

        <div class="divider-vertical d-none d-lg-block me-2" style="width:1px;height:28px;background:#e6e9ee"></div>

        <!-- user -->
         <?php 
        $foto = session('foto_wajah') 
            ?? session('foto') 
            ?? 'avatar.png';

        $path = 'uploads/foto_pegawai/';

        // Jika file tidak ada → fallback ke avatar dari assets
        if (!is_file(FCPATH . $path . $foto)) {
            $path = 'assets/images/';
            $foto = 'avatar.png';
        }
        ?>

        <div class="dropdown">
          <a href="#" class="user-box d-flex align-items-center text-decoration-none" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="<?= base_url($path . $foto) ?>" alt="avatar" width="36" height="36" class="rounded-circle">
            <div class="name ms-2 d-none d-lg-block text-secondary fw-bold"><?= esc(session('nama') ?? 'User') ?></div>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow">
             <?php if (session('level') === 'super'): ?>
                <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalPassword"><i class="bi bi-shield-lock text-secondary"></i> Ganti Password</a></li>
              <?php endif ?>
            
            <?php if (session('pegawai_id')): ?>
              <li class="d-lg-none px-3 py-2 text-center border-bottom" >
                  <strong><?= esc(session('nama') ?? 'User') ?></strong>
              </li>
              <li ><a class="dropdown-item" href="<?= site_url('/absensi') ?>"><i class="bi bi-clipboard-check text-info"></i> Absensi</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= site_url('/laporan-harian') ?>"><i class="bi bi-journal-text text-warning"></i> Laporan Harian</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= site_url('/disposisi') ?>"><i class="bi bi-share text-primary"></i> Disposisi</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= site_url('/cuti') ?>"><i class="bi bi-calendar2-check text-success"></i> Cuti</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= site_url('/perangkat-hp') ?>"><i class="bi bi-phone text-danger"></i> Perangkat HP</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= site_url('/profil') ?>"><i class="bi bi-person text-primary"></i> Profil</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalPassword"><i class="bi bi-shield-lock text-secondary"></i> Ganti Password</a></li>

              <?php $jabatanLevelEfektif = pegawai_jabatan_level_efektif(); ?>
              <?php if (in_array($jabatanLevelEfektif, ['pejabat_struktural', 'pimpinan'])): ?>
              <!-- HEADER UNTUK PEJABAT STRUKTURAL -->
              <li class="px-2 py-2 bg-light text-danger  text-center small fw-bold border-top border-bottom mb-2 mt-2">
                  MENU KHUSUS
              </li>

              <?php if ($jabatanLevelEfektif === "pejabat_struktural"): ?>
              <li ><a class="dropdown-item " href="<?= site_url('/cuti/persetujuan') ?>">
                  <i class="bi bi-check2-square "></i> Pertimbangan Cuti
              </a></li>
              <?php endif; ?>
              
              <?php if ($jabatanLevelEfektif === "pejabat_struktural"): ?>
              <li><hr class="dropdown-divider"></li>
              <li ><a class="dropdown-item " href="<?= site_url('/laporan-bawahan') ?>">
                  <i class="bi bi-check2-square "></i> Laporan Bawahan
              </a></li>
              <li><hr class="dropdown-divider"></li>
              <li ><a class="dropdown-item " href="<?= site_url('/absen-bawahan') ?>">
                  <i class="bi bi-check2-square "></i> Absen Bawahan
              </a></li>
              <?php endif; ?>

            <?php endif; ?>

          <?php endif; ?>
              <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="<?= site_url('auth/logout') ?>"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
          </ul>
        </div>

      </div>
    </div>

    <div class="main-content">
      <?= view('Modules\Core\Views\layout\flash') ?>
      <!-- <div class="content-inner"> -->
        <?= $this->renderSection('content') ?>
    </div>

    <footer class="text-center text-muted small">
      <div>Dari <a href="https://ardhani.my.id" target="_blank">Kendro</a> untuk KPU</div>
      <div>
        <a href="#" data-bs-toggle="modal" data-bs-target="#modalCopyleft">
          Copyleft © <?= date('Y') ?>
        </a>
      </div>
    </footer>
  </main>
</div>

<!-- Modal Form -->
<?= $this->include('Modules\Core\Views\layout\_modal_password') ?>
<?= $this->include('Modules\Core\Views\layout\_modal_lisensi') ?>


<!-- LIBS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>
<script>if (typeof Dropzone !== 'undefined') Dropzone.autoDiscover = false;</script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
/* ============================================================
   SIDEBAR + LAYOUT HANDLER
   ============================================================ */
document.addEventListener('DOMContentLoaded', function () {

    const sidebar   = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleSidebar');
    const overlay   = document.getElementById('sidebarOverlay');
    const COLLAPSE_KEY = 'doku_sidebar_collapsed';

    function isMobile() {
        return window.innerWidth <= 992;
    }

    /* Load collapsed-state (desktop only) */
    if (!isMobile()) {
        try {
            if (localStorage.getItem(COLLAPSE_KEY) === '1') {
                sidebar.classList.add('collapsed');
            }
        } catch (e) {}
    }

    /* Toggle Sidebar */
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function (e) {
            e.stopPropagation();

            if (isMobile()) {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
                overlay.setAttribute(
                    'aria-hidden',
                    sidebar.classList.contains('show') ? 'false' : 'true'
                );
            } else {
                sidebar.classList.toggle('collapsed');
                try {
                    localStorage.setItem(
                        COLLAPSE_KEY,
                        sidebar.classList.contains('collapsed') ? '1' : '0'
                    );
                } catch (e) {}
            }
        });
    }

    /* Close sidebar via overlay (mobile) */
    if (overlay) {
        overlay.addEventListener('click', function () {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
            overlay.setAttribute('aria-hidden', 'true');
        });
    }

    /* Close when clicking outside (mobile) */
    document.addEventListener('click', function (e) {
        if (!isMobile()) return;

        if (!sidebar.contains(e.target) &&
            !toggleBtn.contains(e.target) &&
            sidebar.classList.contains('show')) {

            sidebar.classList.remove('show');
            overlay.classList.remove('show');
            overlay.setAttribute('aria-hidden', 'true');
        }
    });

    /* Swipe gestures */
    let touchStartX = 0, touchCurrentX = 0;
    const EDGE_DETECT = 28, SWIPE_THRESHOLD = 60;

    document.addEventListener('touchstart', function (ev) {
        if (ev.touches.length !== 1) return;
        touchStartX   = ev.touches[0].clientX;
        touchCurrentX = touchStartX;
    }, { passive: true });

    document.addEventListener('touchmove', function (ev) {
        if (ev.touches.length !== 1) return;
        touchCurrentX = ev.touches[0].clientX;
    }, { passive: true });

    document.addEventListener('touchend', function () {
        const dx = touchCurrentX - touchStartX;

        if (touchStartX <= EDGE_DETECT && dx > SWIPE_THRESHOLD && isMobile()) {
            sidebar.classList.add('show');
            overlay.classList.add('show');
            overlay.setAttribute('aria-hidden', 'false');
        }

        if (sidebar.classList.contains('show') && dx < -SWIPE_THRESHOLD && isMobile()) {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
            overlay.setAttribute('aria-hidden', 'true');
        }
    }, { passive: true });

    /* Move modals to body */
    document.querySelectorAll('.modal').forEach(m => document.body.appendChild(m));

    /* Fix leftover modal backdrop */
    document.addEventListener('hidden.bs.modal', function () {
        document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
        if (!document.querySelector('.modal.show')) {
            document.body.classList.remove('modal-open');
        }
    });

    /* Reset overlay on resize */
    window.addEventListener('resize', function () {
        if (!isMobile()) {
            overlay.classList.remove('show');
            overlay.setAttribute('aria-hidden', 'true');
            sidebar.classList.remove('show');
        }
    });

    /* Popout fix */
    document.querySelectorAll('.sidebar-popout').forEach(p => {
        p.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    });

});
</script>


<script>
/* ============================================================
   SUMMERNOTE + DROPZONE
   ============================================================ */
$(document).ready(function () {

    /* SUMMERNOTE */
    if ($('#catatan').length) {
        $('#catatan').summernote({
            placeholder: 'Tulis catatan di sini...',
            height: 200,
            buttons: {
                tableSimple: function (context) {
                    const ui = $.summernote.ui;
                    return ui.button({
                        contents: '<i class="bi bi-table"></i>',
                        tooltip: 'Sisipkan tabel',
                        click: function () {
                            const rows = parseInt(prompt('Jumlah baris tabel:', '3'), 10);
                            const cols = parseInt(prompt('Jumlah kolom tabel:', '3'), 10);

                            if (!Number.isInteger(rows) || rows < 1 || !Number.isInteger(cols) || cols < 1) {
                                alert('Jumlah baris/kolom harus angka minimal 1');
                                return;
                            }

                            context.invoke('editor.insertTable', rows + 'x' + cols);
                        }
                    }).render();
                }
            },
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol']],
                ['table', ['tableSimple']],
                ['insert', ['link', 'hr']],
                ['view', ['codeview']]
            ]
        });
    }

    /* DROPZONE */
    Dropzone.autoDiscover = false;
    if (document.querySelector('#dropzoneForm')) {
        new Dropzone("#dropzoneForm", {
            paramName: "lampiran",
            maxFilesize: 40,
            acceptedFiles: "image/jpeg,image/png,image/webp",
            clickable: true,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            timeout: 180000,
            dictInvalidFileType: "Hanya file gambar (JPG, PNG, WEBP) yang diizinkan.",
            accept: function (file, done) {
                const isValidMime = ["image/jpeg", "image/png", "image/webp"].includes((file.type || "").toLowerCase());
                const isValidExt = /\.(jpe?g|png|webp)$/i.test(file.name || "");
                if (!isValidMime && !isValidExt) {
                    done("Hanya file gambar (JPG, PNG, WEBP) yang diizinkan.");
                    return;
                }
                done();
            },
            sending: function (file, xhr, formData) {
                const csrfInput = document.querySelector('#dropzoneForm input[type="hidden"][name^="csrf"]');
                if (csrfInput) {
                    formData.append(csrfInput.name, csrfInput.value);
                }
            },
            success: function (file, response) {
                if (!response || response.success !== true) {
                    this.emit("error", file, (response && response.message) ? response.message : "Upload gagal.");
                    return;
                }
                if (response && response.csrf_name && response.csrf_hash) {
                    document.querySelectorAll('input[type="hidden"][name^="csrf"]').forEach((input) => {
                        input.name = response.csrf_name;
                        input.value = response.csrf_hash;
                    });
                }
                setTimeout(() => window.location.reload(), 900);
            },
            error: function (file, message, xhr) {
                if (xhr && xhr.responseText) {
                    try {
                        const data = JSON.parse(xhr.responseText);
                        if (data && data.csrf_name && data.csrf_hash) {
                            document.querySelectorAll('input[type="hidden"][name^="csrf"]').forEach((input) => {
                                input.name = data.csrf_name;
                                input.value = data.csrf_hash;
                            });
                        }
                    } catch (e) {
                        // response non-JSON, abaikan
                    }
                }
                const text = (typeof message === "string")
                    ? message
                    : ((message && message.message) ? message.message : "Upload gagal.");
                if (window.alert) {
                    alert(text);
                }
            }
        });
    }

});
</script>


<script>
/* ============================================================
   SELECT2 AUTO INIT + FIX FOR MODALS
   ============================================================ */
$(document).ready(function () {

    /* INIT SELECT2 GLOBAL */
    $('.select2').not('.select2-initialized').each(function () {
        $(this).select2({ width: '100%' })
               .addClass('select2-initialized');
    });

    /* RE-INIT SELECT2 WHEN MODAL OPENED */
    $(document).on('shown.bs.modal', '.modal', function () {
        const $modal = $(this);

        $modal.find('.select2').each(function () {
            const $el = $(this);

            if ($el.hasClass('select2-hidden-accessible')) {
                $el.select2('destroy');
            }

            $el.select2({
                dropdownParent: $modal,
                width: '100%'
            });
        });
    });

    /* PREVENT SCROLL BLEED (dropdown scroll menggangu modal) */
    $(document).on('mousewheel DOMMouseScroll',
        '.select2-dropdown .select2-results__options',
        function (e) {
            const ev = e.originalEvent;
            const delta = ev.wheelDelta || -ev.detail;
            this.scrollTop += (delta < 0 ? 1 : -1) * 30;
            e.preventDefault();
        }
    );

});
</script>


<script>
/* ============================================================
   FILTER MOBILE TOGGLE
   ============================================================ */
document.addEventListener('DOMContentLoaded', function () {

    const btnFilterMobile = document.querySelector('.filter-mobile-toggle');

    if (btnFilterMobile) {

        btnFilterMobile.addEventListener('click', function () {
            const fc = document.querySelector('.filter-content');
            if (fc) {
                fc.style.display =
                    (fc.style.display === 'none' || fc.style.display === '')
                    ? 'block'
                    : 'none';
            }
        });

        if (window.jQuery) {
            $('.filter-mobile-toggle').on('click', function () {
                setTimeout(() => {
                    if ($.fn.select2) $('.select2').select2();
                }, 50);
            });
        }
    }

});

/* ============================================================
   FLATPICKR AUTO INIT ON MODAL
   ============================================================ */
document.addEventListener('shown.bs.modal', function (event) {

    const modal = event.target;
    if (!modal) return;

    const inputs = modal.querySelectorAll('.datepicker');
    if (!inputs.length) return;

    inputs.forEach(function (input) {
        flatpickr(input, {
            dateFormat: "Y-m-d",
            allowInput: true,
            disableMobile: true
        });
    });

});


</script>



<script src="<?= base_url('assets/js/style.js') ?>"></script>

<script>
/* ============================================================
   DARK / LIGHT THEME TOGGLE
   ============================================================ */
(function() {
  function updateThemeUI(theme) {
    const icon = document.getElementById('themeToggleIcon');
    const btn = document.getElementById('themeToggleBtn');
    if (!icon || !btn) return;

    if (theme === 'dark') {
      icon.className = 'bi bi-sun-fill text-warning fs-5';
      btn.setAttribute('title', 'Beralih ke Mode Terang');
    } else {
      icon.className = 'bi bi-moon-stars text-secondary fs-5';
      btn.setAttribute('title', 'Beralih ke Mode Gelap');
    }
  }

  document.addEventListener('DOMContentLoaded', function() {
    const currentTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
    updateThemeUI(currentTheme);

    document.getElementById('themeToggleBtn')?.addEventListener('click', function () {
      const current = document.documentElement.getAttribute('data-bs-theme') || 'light';
      const nextTheme = current === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-bs-theme', nextTheme);
      localStorage.setItem('doku_theme', nextTheme);
      updateThemeUI(nextTheme);
    });
  });
})();
</script>

<?= $this->renderSection('script') ?>
</body>
</html>
