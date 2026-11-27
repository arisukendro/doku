<?php
  $kabkota = trim((string) (app_setting('kabkota') ?? 'Kabupaten/Kota'));
  $tahun = date('Y');
?>
<style>
  .gcp-public-footer {
    margin-top: 1.2rem;
    border-top: 1px solid #dbe8e5;
    background: #f7fbfa;
    color: #4c6470;
    font-size: .9rem;
    position: relative;
    z-index: 2;
    clear: both;
  }
  .gcp-public-footer .inner {
    padding: .8rem 0;
    text-align: center;
  }
</style>
<footer class="gcp-public-footer">
  <div class="container">
    <div class="inner">
      &copy; <?= esc($tahun) ?> Komisi Pemilihan Umum <?= esc($kabkota) ?>. Seluruh hak cipta dilindungi.
    </div>
  </div>
</footer>
