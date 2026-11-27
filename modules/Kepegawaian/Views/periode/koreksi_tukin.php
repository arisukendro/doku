<?= $this->extend('Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<h4>Koreksi Tunjangan Kinerja</h4>

<form method="post">
    <?= csrf_field() ?>

    <!-- =====================
         IDENTITAS PEGAWAI
    ====================== -->
    <div class="mb-3">
        <label>Nama Pegawai</label>
        <input class="form-control" value="<?= esc($rekap['nama']) ?>" readonly>
    </div>

    <!-- =====================
         BARIS 1: NILAI DASAR
    ====================== -->
    <div class="row">
        <div class="col-md-4 mb-2">
            <label>Tunjangan Kehadiran</label>
            <input id="tukin_kehadiran"
                   class="form-control"
                   value="<?= $rekap['tukin_kehadiran'] ?>"
                   readonly>
        </div>

        <div class="col-md-4 mb-2">
            <label>Tunjangan Prestasi</label>
            <input id="tukin_prestasi"
                   class="form-control"
                   value="<?= $rekap['tukin_prestasi'] ?>"
                   readonly>
        </div>

        <div class="col-md-4 mb-2">
            <label>Tunjangan Pokok</label>
            <input id="tukin_pokok"
                   class="form-control"
                   value="<?= $rekap['tukin_pokok'] ?>"
                   readonly>
        </div>
    </div>

    <!-- =====================
         BARIS 2: POTONGAN & HASIL
    ====================== -->
    <div class="row">
        <div class="col-md-3 mb-2">
            <label>Potongan Kehadiran</label>
            <input type="text"
                   name="potongan_kehadiran"
                   id="potongan_kehadiran"
                   value="<?= number_format($rekap['potongan_kehadiran'], 0, ',', '.') ?>"
                   class="form-control"
                   required>
        </div>

        <div class="col-md-3 mb-2">
            <label>Potongan Prestasi</label>
            <input type="text"
                   name="potongan_prestasi"
                   id="potongan_prestasi"
                   value="<?= number_format($rekap['potongan_prestasi'], 0, ',', '.') ?>"
                   class="form-control"
                   required>
        </div>

        <div class="col-md-3 mb-2">
            <label>Rapel / Penyesuaian (+ / -)</label>
            <input type="text"
                   name="rapel"
                   id="rapel"
                   value="<?= number_format($rekap['rapel'] ?? 0, 0, ',', '.') ?>"
                   class="form-control text-success fw-bold"
                   placeholder="0">
        </div>

        <div class="col-md-3 mb-2">
            <label>Tukin Diterima</label>

            <!-- TAMPILAN -->
            <input id="tukin_diterima_display"
                   class="form-control fw-bold bg-light"
                   value="<?= number_format($rekap['tukin_diterima'], 0, ',', '.') ?>"
                   readonly>

            <!-- NILAI DIKIRIM KE SERVER -->
            <input type="hidden"
                   name="tukin_diterima"
                   id="tukin_diterima"
                   value="<?= $rekap['tukin_diterima'] ?>">
        </div>
    </div>

    <!-- =====================
         CATATAN
    ====================== -->
    <div class="mb-3">
        <label>Catatan Koreksi</label>
        <textarea name="catatan"
                  class="form-control"
                  rows="3"><?= esc($rekap['catatan'] ?? '') ?></textarea>
    </div>

    <!-- =====================
         AKSI
    ====================== -->
    <button class="btn btn-success">Simpan Koreksi</button>
    <a href="<?= site_url('admin/periode-penggajian/monitoring/'.$rekap['periode_id'].'/tukin') ?>"
       class="btn btn-secondary">Kembali</a>
</form>

<?= $this->endSection() ?>


<?= $this->section('script') ?>
<script>
/* =====================
   FORMAT RIBUAN
===================== */
function formatRibuan(angka) {
    angka = angka.toString().replace(/[^0-9]/g, '');
    return angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function unformatRibuan(str) {
    return str.replace(/\./g, '');
}

/* =====================
   HITUNG TUKIN OTOMATIS
===================== */
function hitungTukin() {
    const kehadiran = parseInt(unformatRibuan(document.getElementById('tukin_kehadiran').value)) || 0;
    const prestasi  = parseInt(unformatRibuan(document.getElementById('tukin_prestasi').value)) || 0;
    const potKeh    = parseInt(unformatRibuan(document.getElementById('potongan_kehadiran').value)) || 0;
    const potPres   = parseInt(unformatRibuan(document.getElementById('potongan_prestasi').value)) || 0;

    const rawRapel  = document.getElementById('rapel').value;
    const isNeg     = rawRapel.trim().startsWith('-');
    const cleanRapel = parseInt(rawRapel.replace(/[^0-9]/g, '')) || 0;
    const rapel     = isNeg ? -cleanRapel : cleanRapel;

    const bersih = Math.max((kehadiran - potKeh) + (prestasi - potPres), 0);
    const total  = Math.max(bersih + rapel, 0);

    // tampilkan ke user
    document.getElementById('tukin_diterima_display').value = formatRibuan(total);

    // kirim ke server
    document.getElementById('tukin_diterima').value = total;
}

/* =====================
   FORMAT INPUT DINAMIS
===================== */
function attachRibuanInput(id) {
    const el = document.getElementById(id);
    el.addEventListener('input', function () {
        const raw = unformatRibuan(this.value);
        if (raw === '') return;
        this.value = formatRibuan(raw);
        hitungTukin();
    });
}

function attachSignedRibuanInput(id) {
    const el = document.getElementById(id);
    el.addEventListener('input', function () {
        const raw = this.value;
        const isNeg = raw.trim().startsWith('-');
        const clean = raw.replace(/[^0-9]/g, '');
        if (clean === '') {
            this.value = isNeg ? '-' : '';
        } else {
            this.value = (isNeg ? '-' : '') + formatRibuan(clean);
        }
        hitungTukin();
    });
}

attachRibuanInput('potongan_kehadiran');
attachRibuanInput('potongan_prestasi');
attachSignedRibuanInput('rapel');

/* =====================
   FORMAT AWAL READONLY
===================== */
document.getElementById('tukin_kehadiran').value =
    formatRibuan(document.getElementById('tukin_kehadiran').value);

document.getElementById('tukin_prestasi').value =
    formatRibuan(document.getElementById('tukin_prestasi').value);

document.getElementById('tukin_pokok').value =
    formatRibuan(document.getElementById('tukin_pokok').value);

document.getElementById('tukin_diterima_display').value =
    formatRibuan(document.getElementById('tukin_diterima').value);
</script>
<?= $this->endSection() ?>
