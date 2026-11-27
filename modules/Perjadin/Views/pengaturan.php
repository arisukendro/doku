<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>
<?php $canManagePerjadin = in_array(session('level'), ['admin', 'operator', 'super'], true); ?>

<style>
  .perjadin-head {
    background: linear-gradient(135deg, #b4232c 0%, #d63b44 58%, #ef6b73 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(182, 35, 44, 0.22);
  }
  .perjadin-head h5 { margin: 0; font-weight: 700; }
  .perjadin-head-sub { color: rgba(255,255,255,.88); }
  .pengaturan-tabs .nav-link {
    color: #6c757d;
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: .5rem;
    font-weight: 600;
    padding: .45rem .85rem;
  }
  .pengaturan-tabs .nav-link.active {
    background: #f8d7da;
    border-color: #f1aeb5;
    color: #842029;
  }
</style>

<div class="perjadin-head mb-3">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <h5 class="me-auto mb-1">📝 Perjalanan Dinas</h5>
      <small class="perjadin-head-sub">Pengaturan surat tugas perjalanan dinas</small>
    </div>
    <div class="d-flex gap-2 flex-wrap">
    <?php if ($canManagePerjadin): ?>
      <a href="<?= site_url('perjadin/create') ?>" class="btn btn-light">
        <i class="bi bi-plus-circle"></i> Baru
      </a>
      <a href="<?= site_url('pengaturan-surattugas') ?>" class="btn btn-outline-light">
        <i class="bi bi-gear"></i> Pengaturan
      </a>
      <a href="<?= site_url('menimbang') ?>" class="btn btn-outline-light">
        <i class="bi bi-card-list"></i> Klausul Menimbang
      </a>
      <a href="<?= site_url('perjadin/monitoring-filter') ?>" class="btn btn-outline-light">
        <i class="bi bi-calendar3"></i> Monitoring
      </a>
    <?php endif; ?>
    </div>
  </div>
</div>

<div class="content-inner py-2 bg-light rounded p-3 ">
  <h6 class="fw-semibold mb-1">Pengaturan Surat Tugas</h6>
  <div class="text-muted mb-2 small">Kelola konfigurasi pejabat, kode ST, SPD, dan LK.</div>
  <?php if (!$canManagePerjadin): ?>
    <div class="alert alert-info">Mode baca saja. Member tidak dapat mengubah pengaturan.</div>
  <?php endif; ?>
  <form action="<?= site_url('pengaturan-surattugas/simpan') ?>" method="post">
    <?= csrf_field() ?>
    <fieldset <?= !$canManagePerjadin ? 'disabled' : '' ?>>

    <ul class="nav nav-pills mb-3 gap-2 flex-wrap pengaturan-tabs" id="pengaturanTabs" role="tablist">
      <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tab-penandatangan">Pejabat Penandatangan</a></li>
      <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-apbn">APBN</a></li>
      <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-pilgub">Pilgub</a></li>
      <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-pilbup">Pilbup</a></li>
    </ul>

    <div class="tab-content bg-light p-4 rounded border">

      <!-- Tab Penandatangan -->
      <div class="tab-pane fade show active" id="tab-penandatangan">
        <div class="row mb-3">
          <?php
          $fields = [
            'ketua_id' => 'Ketua', 'plt_ketua_id' => 'Plt Ketua', 'plh_ketua_id' => 'Plh Ketua',
            'sekretaris_id' => 'Sekretaris', 'plt_sekretaris_id' => 'Plt Sekretaris', 'plh_sekretaris_id' => 'Plh Sekretaris',
          ];
          foreach ($fields as $name => $label):
            $list = str_contains($name, 'ketua') ? $pegawai_komisioner : $pegawai_sekretariat;
          ?>
          <div class="col-md-4">
            <label class="form-label"><?= $label ?></label>
            <select name="<?= $name ?>" class="form-select select2">
              <option value="">- Pilih -</option>
              <?php foreach ($list as $p): ?>
                <option value="<?= $p['id'] ?>" <?= $pengaturan[$name] == $p['id'] ? 'selected' : '' ?>>
                  <?= $p['nama'] ?>
                </option>
              <?php endforeach ?>
            </select>
          </div>
          <?php endforeach ?>
        </div>
      </div>

      <?php
      $jenisList = ['apbn', 'pilgub', 'pilbup'];
      foreach ($jenisList as $jenis):
        $label = strtoupper($jenis);
        ?>
        <div class="tab-pane fade" id="tab-<?= $jenis ?>">

          <div class="row g-3">
            <!-- Penandatangan   -->
            <div class="col-md-3">
              <div class="border p-3 rounded bg-white h-100">
                <h6 class="fw-bold">🖋️ Pejabat <?= $jenis ?></h6>
                <div class="mb-2">
                  <label class="form-label">Pejabat Pembuat Komitmen</label>
                  <select name="ppkom_<?= $jenis ?>_id" class="form-select select2">
                    <option value="">- Pilih -</option>
                    <?php foreach ($pegawai_sekretariat as $p): ?>
                      <option value="<?= $p['id'] ?>" <?= ($pengaturan['ppkom_' . $jenis . '_id'] ?? '') == $p['id'] ? 'selected' : '' ?>>
                        <?= esc($p['nama']) ?>
                      </option>
                    <?php endforeach ?>
                  </select>
                </div>
                <div>
                  <label class="form-label">Bendahara</label>
                  <select name="bendahara_<?= $jenis ?>_id" class="form-select select2">
                    <option value="">- Pilih -</option>
                    <?php foreach ($pegawai_sekretariat as $p): ?>
                      <option value="<?= $p['id'] ?>" <?= ($pengaturan['bendahara_' . $jenis . '_id'] ?? '') == $p['id'] ? 'selected' : '' ?>>
                        <?= esc($p['nama']) ?>
                      </option>
                    <?php endforeach ?>
                  </select>
                </div>
              </div>
            </div>
            <!-- Kode ST -->
            <div class="col-md-3">
              <div class="border p-3 rounded bg-white h-100">
                <h6 class="fw-bold">📄 Surat Tugas</h6>
                <div class="mb-2">
                  <label class="form-label">Kode ST Ketua</label>
                  <input type="text" name="kode_st_<?= $jenis ?>_ketua" class="form-control"
                        value="<?= esc($pengaturan["kode_st_{$jenis}_ketua"] ?? '') ?>">
                </div>
                <div class="mb-2">
                  <label class="form-label">Kode ST Sekretaris</label>
                  <input type="text" name="kode_st_<?= $jenis ?>_sekretaris" class="form-control"
                        value="<?= esc($pengaturan["kode_st_{$jenis}_sekretaris"] ?? '') ?>">
                </div>
                <div class="form-check mt-2">
                  <input class="form-check-input preview-trigger" type="checkbox" name="kode_bulan_<?= $jenis ?>" value="1"
                    id="kodeBulan<?= ucfirst($jenis) ?>"
                    data-preview-group="<?= $jenis ?>"
                    <?= !empty($pengaturan["kode_bulan_{$jenis}"]) ? 'checked' : '' ?>>
                  <label class="form-check-label" for="kodeBulan<?= ucfirst($jenis) ?>">
                    Tampilkan kode bulan
                  </label>
                </div>
                <div class="mt-3 pt-2 border-top small">
                  <div class="text-muted mb-1">Preview Nomor ST:</div>
                  <div class="mb-1">
                    <span class="text-muted">Ketua:</span>
                    <code class="d-block text-break" id="preview-st-ketua-<?= $jenis ?>">-</code>
                  </div>
                  <div>
                    <span class="text-muted">Sekretaris:</span>
                    <code class="d-block text-break" id="preview-st-sekretaris-<?= $jenis ?>">-</code>
                  </div>
                </div>
              </div>
            </div>

            <!-- Kode SPD -->
            <div class="col-md-3">
              <div class="border p-3 rounded bg-white h-100">
                <h6 class="fw-bold">🚗 SPD</h6>
                <div class="mb-2">
                  <label class="form-label">Kode SPD</label>
                  <input type="text" name="kode_spd_<?= $jenis ?>" class="form-control preview-trigger"
                        data-preview-group="<?= $jenis ?>"
                        value="<?= esc($pengaturan["kode_spd_{$jenis}"] ?? '') ?>">
                </div>
                <div class="form-check mt-2">
                  <input class="form-check-input preview-trigger" type="checkbox" name="kode_bulan_spd_<?= $jenis ?>" value="1"
                    id="kodeBulanSpd<?= ucfirst($jenis) ?>"
                    data-preview-group="<?= $jenis ?>"
                    <?= !empty($pengaturan["kode_bulan_spd_{$jenis}"]) ? 'checked' : '' ?>>
                  <label class="form-check-label" for="kodeBulanSpd<?= ucfirst($jenis) ?>">
                    Tampilkan kode bulan
                  </label>
                </div>
                <div class="mt-3 pt-2 border-top small">
                  <div class="text-muted mb-1">Preview Nomor SPD:</div>
                  <code class="d-block text-break" id="preview-spd-<?= $jenis ?>">-</code>
                </div>
              </div>
            </div>

            <!-- Kode LK -->
            <div class="col-md-3">
              <div class="border p-3 rounded bg-white h-100">
                <h6 class="fw-bold">💰 Lembar Konfirmasi</h6>
                <div class="mb-2">
                  <label class="form-label">Kode LK</label>
                  <input type="text" name="kode_lk_<?= $jenis ?>" class="form-control preview-trigger"
                        data-preview-group="<?= $jenis ?>"
                        value="<?= esc($pengaturan["kode_lk_{$jenis}"] ?? '') ?>">
                </div>
                <div class="form-check mt-2">
                  <input class="form-check-input preview-trigger" type="checkbox" name="kode_bulan_lk_<?= $jenis ?>" value="1"
                    id="kodeBulanLk<?= ucfirst($jenis) ?>"
                    data-preview-group="<?= $jenis ?>"
                    <?= !empty($pengaturan["kode_bulan_lk_{$jenis}"]) ? 'checked' : '' ?>>
                  <label class="form-check-label" for="kodeBulanLk<?= ucfirst($jenis) ?>">
                    Tampilkan kode bulan
                  </label>
                </div>
                <div class="mt-3 pt-2 border-top small">
                  <div class="text-muted mb-1">Preview Nomor LK:</div>
                  <code class="d-block text-break" id="preview-lk-<?= $jenis ?>">-</code>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

    </div>

    </fieldset>
    <?php if ($canManagePerjadin): ?>
      <div class="text-end mt-4">
        <button class="btn btn-primary" type="submit">
          <i class="bi bi-save"></i> Simpan
        </button>
      </div>
    <?php endif; ?>
  </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
(function () {
  const romawiMap = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
  const now = new Date();
  const bulanRomawi = romawiMap[now.getMonth()];
  const tahun = String(now.getFullYear());

  function valOf(name) {
    const el = document.querySelector(`[name="${name}"]`);
    return el ? el.value.trim() : '';
  }

  function checkedOf(name) {
    const el = document.querySelector(`[name="${name}"]`);
    return !!(el && el.checked);
  }

  function updatePreview(jenis) {
    const stKetua = valOf(`kode_st_${jenis}_ketua`) || `ST-KETUA-${jenis.toUpperCase()}`;
    const stSek = valOf(`kode_st_${jenis}_sekretaris`) || `ST-SEK-${jenis.toUpperCase()}`;
    const stBulan = checkedOf(`kode_bulan_${jenis}`);

    const fmtSt = (kode) => stBulan
      ? `001/${kode}/${bulanRomawi}/${tahun}`
      : `001/${kode}/${tahun}`;

    const elKetua = document.getElementById(`preview-st-ketua-${jenis}`);
    const elSek = document.getElementById(`preview-st-sekretaris-${jenis}`);
    if (elKetua) elKetua.textContent = fmtSt(stKetua);
    if (elSek) elSek.textContent = fmtSt(stSek);

    const spdKode = (valOf(`kode_spd_${jenis}`) || 'SPD').toUpperCase();
    const spdBulan = checkedOf(`kode_bulan_spd_${jenis}`);
    const elSpd = document.getElementById(`preview-spd-${jenis}`);
    if (elSpd) {
      elSpd.textContent = spdBulan
        ? `001/${spdKode}/${bulanRomawi}/${tahun}`
        : `001/${spdKode}`;
    }

    const lkKode = (valOf(`kode_lk_${jenis}`) || 'LK').toUpperCase();
    const lkBulan = checkedOf(`kode_bulan_lk_${jenis}`);
    const elLk = document.getElementById(`preview-lk-${jenis}`);
    if (elLk) {
      elLk.textContent = lkBulan
        ? `001/${lkKode}/${bulanRomawi}/${tahun}`
        : `001/${lkKode}`;
    }
  }

  ['apbn', 'pilgub', 'pilbup'].forEach((jenis) => {
    ['kode_st_' + jenis + '_ketua', 'kode_st_' + jenis + '_sekretaris', 'kode_bulan_' + jenis,
     'kode_spd_' + jenis, 'kode_bulan_spd_' + jenis,
     'kode_lk_' + jenis, 'kode_bulan_lk_' + jenis].forEach((name) => {
      const el = document.querySelector(`[name="${name}"]`);
      if (!el) return;
      el.addEventListener('input', () => updatePreview(jenis));
      el.addEventListener('change', () => updatePreview(jenis));
    });
    updatePreview(jenis);
  });
})();
</script>
<?= $this->endSection() ?>
