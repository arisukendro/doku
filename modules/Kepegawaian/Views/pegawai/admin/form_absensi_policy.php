<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
  .policy-hero {
    background: linear-gradient(135deg, #fff7ed 0%, #ffffff 58%, #ecfeff 100%);
    border: 1px solid #f3e8d5;
    border-radius: 14px;
    padding: 1rem 1.2rem;
    margin-bottom: 1rem;
    box-shadow: 0 3px 10px rgba(72, 42, 12, 0.06);
  }
  .policy-hero .title { font-size: 1.15rem; font-weight: 700; color: #7c2d12; }
  .policy-hero .subtitle { font-size: .88rem; color: #6b7280; }
</style>

<div class="policy-hero">
  <div class="title">Kebijakan Absensi Lokasi</div>
  <div class="subtitle">
    Pegawai: <strong><?= esc($pegawai['nama'] ?? '-') ?></strong>
    <?php if (!empty($pegawai['nip'])): ?>
      (NIP: <?= esc($pegawai['nip']) ?>)
    <?php endif; ?>
  </div>
</div>

<div class="content-inner">
  <?php if (empty($canPersistAbsensiPolicy)): ?>
    <div class="alert alert-warning">
      Struktur database untuk kebijakan absensi belum tersedia. Import SQL terlebih dahulu sebelum menyimpan.
    </div>
  <?php endif; ?>

  <form method="post" action="<?= site_url('admin/pegawai/absensi-policy/' . (int) ($pegawai['id'] ?? 0)) ?>" class="bg-light p-4 rounded">
    <?= csrf_field() ?>

    <div class="row mb-3">
      <div class="col-md-4">
        <label class="form-label">Mode Absensi</label>
        <select name="absensi_mode" id="absensi_mode" class="form-select" onchange="handleAbsensiModeChange(this.value)">
          <option value="unit_radius" <?= ($pegawai['absensi_mode'] ?? 'unit_radius') === 'unit_radius' ? 'selected' : '' ?>>Sesuai Radius Unit</option>
          <option value="bebas_radius" <?= ($pegawai['absensi_mode'] ?? '') === 'bebas_radius' ? 'selected' : '' ?>>Bebas Radius</option>
        </select>
      </div>
      <div class="col-md-4" id="absensi-radius-wrap">
        <label class="form-label">Radius Override (meter)</label>
        <input type="number"
               name="absensi_radius_override"
               min="0"
               step="1"
               class="form-control"
               value="<?= esc((string) ($pegawai['absensi_radius_override'] ?? '')) ?>"
               placeholder="Kosongkan jika ikut radius unit">
      </div>
      <div class="col-md-4 d-flex align-items-end">
        <div class="alert alert-info py-2 px-3 mb-0 w-100" id="absensi-mode-info">
          Mode mengikuti radius unit kerja.
        </div>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-3">
        <label class="form-label">Berlaku Mulai</label>
        <input type="date" name="absensi_berlaku_mulai" class="form-control datepicker" value="<?= esc($pegawai['absensi_berlaku_mulai'] ?? '') ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">Berlaku Sampai</label>
        <input type="date" name="absensi_berlaku_sampai" class="form-control datepicker" value="<?= esc($pegawai['absensi_berlaku_sampai'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Catatan Kebijakan</label>
        <input type="text" name="absensi_catatan" class="form-control" value="<?= esc($pegawai['absensi_catatan'] ?? '') ?>" placeholder="Contoh: Mobilitas lapangan / tugas dinas luar">
      </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
      <a href="<?= site_url('admin/pegawai/detil/' . (int) ($pegawai['id'] ?? 0)) ?>" class="btn btn-outline-secondary">
        Kembali
      </a>
      <button type="submit" class="btn btn-primary" <?= empty($canPersistAbsensiPolicy) ? 'disabled' : '' ?>>Simpan Kebijakan</button>
    </div>
  </form>
</div>

<script>
  function handleAbsensiModeChange(mode) {
    const wrapRadius = document.getElementById('absensi-radius-wrap');
    const info = document.getElementById('absensi-mode-info');
    const radiusInput = document.querySelector('input[name="absensi_radius_override"]');

    if (!wrapRadius || !info || !radiusInput) return;

    if (mode === 'bebas_radius') {
      wrapRadius.style.display = 'none';
      radiusInput.value = '';
      info.className = 'alert alert-warning py-2 px-3 mb-0 w-100';
      info.textContent = 'Pegawai bisa absen dari lokasi mana saja. GPS tetap direkam sebagai audit.';
      return;
    }

    wrapRadius.style.display = 'block';
    info.className = 'alert alert-info py-2 px-3 mb-0 w-100';
    info.textContent = 'Mode mengikuti radius unit kerja.';
  }

  document.addEventListener('DOMContentLoaded', function () {
    const mode = document.getElementById('absensi_mode');
    if (mode) {
      handleAbsensiModeChange(mode.value);
    }
  });
</script>

<?= $this->endSection() ?>
