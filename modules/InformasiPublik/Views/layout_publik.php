<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Graha Cerdas Pemilu') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <?= $this->renderSection('pageHead') ?>
  <?= $this->renderSection('pageStyles') ?>
</head>
<body>
  <?= view('Modules\\InformasiPublik\\Views\\_public_panel', ['publicNavActive' => $publicNavActive ?? '']) ?>
  <?= $this->renderSection('content') ?>
  <?= view('Modules\\InformasiPublik\\Views\\_public_footer') ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <?= $this->renderSection('pageScripts') ?>
</body>
</html>
