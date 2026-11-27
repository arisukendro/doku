<?php
  $currentTab = strtolower((string) ($request->getGet('tab') ?: 'apbn'));
  if (!in_array($currentTab, ['apbn', 'pilgub', 'pilbup'], true)) {
    $currentTab = 'apbn';
  }
  $selectedTahun = (string) ($filters['tahun'] ?? $request->getGet('tahun') ?? date('Y'));
  $tahunByJenisMap = $tahunByJenis ?? [];
?>

<form method="get" class="bg-white p-3 mb-4 rounded border shadow-sm">
  <div class="row g-2 align-items-end">
    <div class="col-12 col-md-6 col-lg-3">
      <label class="form-label small text-muted mb-1">Nomor</label>
      <input type="text" name="nomor" class="form-control" placeholder="Nomor ST"
             value="<?= esc($request->getGet('nomor')) ?>">
    </div>

    <div class="col-12 col-md-6 col-lg-3">
      <label class="form-label small text-muted mb-1">Keperluan</label>
      <input type="text" name="keperluan" class="form-control" placeholder="Keperluan"
             value="<?= esc($request->getGet('keperluan')) ?>">
    </div>

    <div class="col-12 col-md-6 col-lg-3">
      <label class="form-label small text-muted mb-1">Tempat Tujuan</label>
      <input type="text" name="lokasi" class="form-control" placeholder="Tempat Tujuan"
             value="<?= esc($request->getGet('lokasi')) ?>">
    </div>

    <div class="col-12 col-md-6 col-lg-3">
      <label class="form-label small text-muted mb-1">Pegawai Ditugaskan</label>
      <input type="text" name="pegawai" class="form-control" placeholder="Nama Pegawai"
             value="<?= esc($request->getGet('pegawai')) ?>">
    </div>

    <div class="col-6 col-md-4 col-lg-2">
      <label class="form-label small text-muted mb-1">Jenis</label>
      <select name="tab" id="filterJenisSelect" class="form-select">
        <option value="apbn" <?= $currentTab === 'apbn' ? 'selected' : '' ?>>APBN</option>
        <option value="pilgub" <?= $currentTab === 'pilgub' ? 'selected' : '' ?>>Pilgub</option>
        <option value="pilbup" <?= $currentTab === 'pilbup' ? 'selected' : '' ?>>Pilbup</option>
      </select>
    </div>

    <div class="col-6 col-md-4 col-lg-2">
      <label class="form-label small text-muted mb-1">Tahun</label>
      <select name="tahun" id="filterTahunSelect" class="form-select">
        <?php $hasTahun = false; ?>
        <?php foreach ($tahunList as $row):
          $th = $row['tahun'] ?? null;
          if ($th === null || $th === '') {
            continue;
          }
          $hasTahun = true;
        ?>
          <option value="<?= esc($th) ?>" <?= $selectedTahun === (string) $th ? 'selected' : '' ?>><?= esc($th) ?></option>
        <?php endforeach ?>
        <?php if (!$hasTahun): ?>
          <option value="<?= date('Y') ?>" selected><?= date('Y') ?></option>
        <?php endif ?>
      </select>
    </div>

    <div class="col-12 col-md-4 col-lg-3 ms-lg-auto d-flex gap-2">
      <button class="btn btn-outline-primary w-100 text-nowrap" type="submit">
        <i class="bi bi-search"></i> Terapkan
      </button>
      <a href="<?= site_url('perjadin') . '?tab=apbn' ?>" class="btn btn-outline-secondary w-100 text-nowrap">
        Reset
      </a>
    </div>
  </div>
</form>

<script>
(function () {
  const tahunByJenis = <?= json_encode($tahunByJenisMap, JSON_UNESCAPED_UNICODE) ?>;
  const jenisEl = document.getElementById('filterJenisSelect');
  const tahunEl = document.getElementById('filterTahunSelect');
  if (!jenisEl || !tahunEl) return;

  jenisEl.addEventListener('change', function () {
    const jenis = this.value || 'apbn';
    const list = Array.isArray(tahunByJenis[jenis]) ? tahunByJenis[jenis] : [];
    const prevVal = tahunEl.value;
    const fallbackYear = '<?= date('Y') ?>';

    tahunEl.innerHTML = '';
    if (list.length === 0) {
      const opt = document.createElement('option');
      opt.value = fallbackYear;
      opt.textContent = fallbackYear;
      opt.selected = true;
      tahunEl.appendChild(opt);
      return;
    }

    const prevInt = parseInt(prevVal, 10);
    const targetVal = list.includes(prevInt) ? String(prevInt) : String(list[0]);

    list.forEach(function (th) {
      const opt = document.createElement('option');
      opt.value = String(th);
      opt.textContent = String(th);
      if (String(th) === targetVal) {
        opt.selected = true;
      }
      tahunEl.appendChild(opt);
    });
  });
})();
</script>
