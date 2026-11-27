<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <div class="mb-2 fw-bold text-muted">Lokasi Unit Kerja</div>

</div>

<?php
function formatJenis($text) {
    return ucwords(str_replace('_', ' ', $text));
}
?>

<!-- FILTER TOGGLE (mobile) -->
<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
  <i class="bi bi-funnel"></i> Filter
</button>

<!-- FILTER -->
<div class="filter-content">
  <form method="get" class="bg-light border rounded p-3 mb-4 shadow-sm">
    <div class="row g-2">
      <div class="col-md-3">
        <select name="jenis" class="form-select" onchange="this.form.submit()">
            <option value="">Semua Jenis</option>

            <?php foreach ($jenisList as $j): ?>
                <?php $val = $j['jenis']; ?>
                <option value="<?= esc($val) ?>" <?= ($jenis == $val ? 'selected' : '') ?>>
                <?= ucwords(str_replace('_',' ',$val)) ?>
                </option>
            <?php endforeach; ?>
        </select>

      </div>

      <div class="col-md-5">
        <div class="input-group">
          <input type="text" name="q" class="form-control" placeholder="Cari nama atau singkatan..." value="<?= esc($q) ?>">
          <button class="btn btn-outline-secondary">
            <i class="bi bi-search"></i>
          </button>
        </div>
      </div>
    </div>
  </form>
</div>

<?php if (empty($units)): ?>

<div class="alert alert-warning text-center">
  Belum ada data unit kerja.<br>
  <small>Silakan tambahkan dari modul <b>Kepegawaian → Unit Kerja</b>.</small>
</div>

<?php else: ?>

<!-- TABLE -->
<div class="table-responsive bg-light p-3 rounded shadow-sm">
  <table class="table table-hover table-striped align-middle">
    <thead>
      <tr>
        <th width="5%">#</th>
        <th>Unit Kerja</th>
        <th width="12%">Jenis</th>
        <th width="12%">Latitude</th>
        <th width="12%">Longitude</th>
        <th width="10%">Radius</th>
        <th width="10%">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1 + ($pager->getCurrentPage('unitlokasi') - 1) * $pager->getPerPage('unitlokasi'); ?>
      <?php foreach ($units as $r): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td>
          <b><?= esc($r['nama']) ?></b><br>
          <small class="text-muted"><?= esc($r['singkatan'] ?: '-') ?></small>
        </td>
        <td><?= ucwords(str_replace('_',' ', $r['jenis'])) ?></td>
        <td><?= esc($r['latitude'] ?: '-') ?></td>
        <td><?= esc($r['longitude'] ?: '-') ?></td>
        <td><?= esc($r['radius'] ?: '-') ?> m</td>

        <td>
          <button class="btn btn-sm btn-outline-primary"
                  data-bs-toggle="modal"
                  data-bs-target="#modalLokasi"
                  data-id="<?= $r['id'] ?>"
                  data-nama="<?= esc($r['nama']) ?>"
                  data-lat="<?= esc($r['latitude']) ?>"
                  data-lng="<?= esc($r['longitude']) ?>"
                  data-radius="<?= esc($r['radius']) ?>">
            <i class="bi bi-geo"></i> Atur
          </button>
        </td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
</div>

<div class="mt-3">
  <?= $pager->links('unitlokasi', 'bootstrap') ?>
</div>

<?php endif; ?>

<!-- MODAL UPDATE LOKASI -->
<div class="modal fade" id="modalLokasi" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('admin/lokasi-unit-kerja/update') ?>" class="modal-content">
      <?= csrf_field() ?>

      <input type="hidden" name="id" id="lokasi-id">

      <div class="modal-header">
        <h5 class="modal-title">Perbarui Lokasi Unit Kerja</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Unit Kerja</label>
          <input type="text" class="form-control" id="lokasi-nama" disabled>
        </div>

        <p class="text-muted small mb-3">
          Gunakan tombol "Ambil Lokasi" saat admin berdiri di titik kantor.
        </p>

        <div class="row g-2">
          <div class="col-md-4">
            <label class="form-label">Latitude</label>
            <input type="text" name="latitude" id="lokasi-lat" class="form-control" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Longitude</label>
            <input type="text" name="longitude" id="lokasi-lng" class="form-control" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Radius (m)</label>
            <input type="number" name="radius" id="lokasi-radius" class="form-control" required>
          </div>
        </div>

        <div class="mt-3">
          <button type="button" class="btn btn-outline-secondary" id="btnAmbilLokasi">
            <i class="bi bi-crosshair"></i> Ambil Lokasi
          </button>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-primary">💾 Simpan</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>


<?= $this->section('script') ?>
<script>
const modalLokasi = document.getElementById('modalLokasi');
modalLokasi.addEventListener('show.bs.modal', function (event) {
  
  const btn = event.relatedTarget;

  document.getElementById('lokasi-id').value = btn.getAttribute('data-id');
  document.getElementById('lokasi-nama').value = btn.getAttribute('data-nama');
  document.getElementById('lokasi-lat').value = btn.getAttribute('data-lat') || '';
  document.getElementById('lokasi-lng').value = btn.getAttribute('data-lng') || '';
  document.getElementById('lokasi-radius').value = btn.getAttribute('data-radius') || '';

});

document.getElementById('btnAmbilLokasi').addEventListener('click', function () {
  if (!navigator.geolocation) {
    alert('Browser tidak mendukung geolocation.');
    return;
  }

  navigator.geolocation.getCurrentPosition(
    function (pos) {
      document.getElementById('lokasi-lat').value = pos.coords.latitude.toFixed(7);
      document.getElementById('lokasi-lng').value = pos.coords.longitude.toFixed(7);
    },
    function (err) {
      alert('Gagal ambil lokasi: ' + err.message);
    },
    {
      enableHighAccuracy: true,
      timeout: 15000,
      maximumAge: 0
    }
  );
});
</script>
<?= $this->endSection() ?>
