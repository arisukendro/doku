<?= $this->extend('Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<h4>Koreksi Uang Makan</h4>

<form method="post">
<?= csrf_field() ?>

<!-- IDENTITAS -->
<div class="mb-3">
    <label class="form-label">Nama Pegawai</label>
    <input class="form-control"
           value="<?= esc($rekap['nama']) ?>"
           readonly>
</div>

<!-- HARI DIBAYAR -->
<div class="mb-3">
    <label class="form-label">Hari Dibayar</label>
    <input type="number"
           id="hari_dibayar"
           name="hari_dibayar"
           class="form-control"
           value="<?= (int) $rekap['hari_dibayar'] ?>"
           min="0"
           required>
</div>

<!-- TARIF -->
<div class="mb-3">
    <label class="form-label">Tarif per Hari</label>
    <input type="number"
           id="tarif_per_hari"
           name="tarif_per_hari"
           class="form-control"
           value="<?= (int) $rekap['tarif_per_hari'] ?>"
           min="0"
           required>
</div>

<!-- TOTAL -->
<div class="mb-3">
    <label class="form-label">Total Uang Makan</label>
    <input id="total_uang_makan"
           class="form-control fw-bold"
           value="<?= number_format($rekap['total_uang_makan'], 0, ',', '.') ?>"
           readonly>
</div>

<!-- CATATAN -->
<div class="mb-3">
    <label class="form-label">Catatan Koreksi</label>
    <textarea name="catatan"
              class="form-control" placeholder="Misal: Perubahan hari dibayar dari 20 menjadi 21"
              rows="3"><?= esc($rekap['catatan'] ?? '') ?></textarea>
</div>

<!-- AKSI -->
<button class="btn btn-success">Simpan Koreksi</button>
<a href="<?= site_url(
        'admin/periode-penggajian/monitoring/' .
        $rekap['periode_id'] .
        '/uang-makan'
    ) ?>"
   class="btn btn-secondary">
   Kembali
</a>

</form>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
function formatRibuan(angka) {
    return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function hitungTotal() {
    const hari  = parseInt(document.getElementById('hari_dibayar').value) || 0;
    const tarif = parseInt(document.getElementById('tarif_per_hari').value) || 0;
    const total = Math.max(hari * tarif, 0);

    document.getElementById('total_uang_makan').value = formatRibuan(total);
}

// trigger realtime
document.getElementById('hari_dibayar').addEventListener('input', hitungTotal);
document.getElementById('tarif_per_hari').addEventListener('input', hitungTotal);

// hitung awal
hitungTotal();
</script>
<?= $this->endSection() ?>
