<?= $this->extend('Modules\Core\Views\layout\master') ?>

<?= $this->section('head') ?>
<style>
#ttdCanvas {
    width: 100%;
    height: 200px;
    background: #fff;
    border: 1px solid #ccc;
    touch-action: none;
}
.ct-head {
    background: linear-gradient(135deg, #0d5ca8 0%, #1783d1 58%, #56b9ff 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(13, 92, 168, 0.2);
}
.ct-head h5 { margin: 0; font-weight: 700; }
.ct-head-sub { color: rgba(255,255,255,.9); }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="ct-head mb-3 d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <h5 class="mb-1 d-inline-flex align-items-center gap-2">
            <i class="bi bi-pencil-square"></i>
            <span>Form Pengajuan Cuti</span>
        </h5>
        <small class="ct-head-sub">Lengkapi data pengajuan cuti, lalu kirim untuk proses persetujuan</small>
    </div>
    <a href="<?= site_url('cuti') ?>" class="btn btn-light">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<?php if (isset($sisaTahunan) && (int) $sisaTahunan <= 0): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i>
        Jatah cuti tahunan telah habis. Anda masih dapat mengajukan jenis cuti lain (selain Cuti Tahunan).
    </div>
<?php endif; ?>

<form method="post" action="<?= site_url('cuti/store') ?>" enctype="multipart/form-data">
<?= csrf_field() ?>

<div class="card shadow-sm border-0">
<div class="card-body">

<!-- JENIS CUTI -->
<div class="mb-3">
    <label class="form-label fw-bold">Jenis Cuti</label>
    <select name="jenis_cuti_id" class="form-select" required>
        <option value="">-- Pilih --</option>
        <?php foreach ($jenisCuti as $j): ?>
            <?php
                $namaJenis = strtolower(trim((string) ($j['nama'] ?? '')));
                $isTahunan = str_contains($namaJenis, 'tahunan');
                $tahunanHabis = isset($sisaTahunan) && (int) $sisaTahunan <= 0;
                $disabled = $tahunanHabis && $isTahunan;
            ?>
            <option value="<?= $j['id'] ?>" <?= $disabled ? 'disabled' : '' ?>>
                <?= esc($j['nama']) ?><?= $disabled ? ' (jatah habis)' : '' ?>
            </option>
        <?php endforeach ?>
    </select>
</div>

<!-- TANGGAL -->
<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai" class="form-control datepicker" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Tanggal Selesai</label>
        <input type="date" name="tanggal_selesai" class="form-control datepicker" required>
    </div>
</div>

<!-- MASA KERJA & HP -->
<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">Masa Kerja</label>
        <input type="text" class="form-control" name="masa_kerja"
               value="<?= esc($masaKerja ?? '') ?>" placeholder="Contoh: 2 tahun 5 bulan" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">No HP</label>
        <input type="text" class="form-control" name="no_hp"
               value="<?= esc($noHpPegawai) ?>" required>
    </div>
</div>

<div class="row mb-3">
    <!-- ALASAN -->
    <div class="col-md-6">
        <label class="form-label">Alasan Cuti</label>
        <textarea name="alasan_cuti" class="form-control" placeholder="Alasan cuti" required></textarea>
    </div>
    <!-- ALAMAT SELAMA CUTI -->
    <div class="col-md-6">
        <label class="form-label">
            Alamat Selama Cuti
        </label>
        <textarea name="alamat_selama_cuti"
                class="form-control"
                rows="2"
                placeholder="Alamat lengkap selama menjalani cuti"
                required></textarea>
    </div>
</div>
<!-- BERKAS LAMPIRAN -->
<div class="mb-3">
    <label class="form-label">
        Berkas Lampiran (PDF)
    </label>
    <input type="file"
           name="berkas"
           class="form-control"
           accept="application/pdf">

    <div class="form-text text-muted">
        Opsional. Contoh: surat dokter, surat keterangan, atau dokumen pendukung lain (PDF).
    </div>
</div>

<!-- TANDA TANGAN -->
<hr>
<label class="form-label">
        Tanda Tangan Pegawai
    </label>
<?php $hasStoredSignature = !empty($pegawai['berkas_tanda_tangan']); ?>
<div class="form-check">
    <input class="form-check-input" type="radio" name="metode_ttd" value="file" <?= $hasStoredSignature ? '' : 'disabled' ?>>
    <label class="form-check-label">Gunakan tanda tangan tersimpan</label>
</div>

<?php if ($hasStoredSignature): ?>
    <img src="<?= base_url('uploads/tanda_tangan/'.$pegawai['berkas_tanda_tangan']) ?>"
         height="80" class="border p-1 my-2">
<?php else: ?>
    <div class="text-muted fst-italic small my-2">
        Tanda tangan tersimpan tidak tersedia. Gunakan tanda tangan canvas.
    </div>
<?php endif ?>

<div class="form-check mt-2">
    <input class="form-check-input" type="radio" name="metode_ttd" value="canvas" checked>
    <label class="form-check-label">Tanda tangan langsung (canvas)</label>
</div>

<div id="canvasBox" class="mt-3">
    <canvas id="ttdCanvas"></canvas>
    <input type="hidden" name="ttd_canvas" id="ttdCanvasInput">
    <input type="hidden" name="ttd_canvas_filled" id="ttdCanvasFilled" value="0">
    <button type="button" class="btn btn-sm btn-outline-secondary mt-2"
            onclick="clearCanvas()">Bersihkan</button>
</div>

</div>

<div class="card-footer text-end">
    <a href="<?= site_url('cuti') ?>" class="btn btn-secondary">Kembali</a>
    <button class="btn btn-primary">Kirim</button>
</div>
</div>
</form>

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script>
const canvas = document.getElementById('ttdCanvas');
const ctx = canvas.getContext('2d');
const input = document.getElementById('ttdCanvasInput');
const filledInput = document.getElementById('ttdCanvasFilled');

let drawing = false;
let hasStroke = false;

function resizeCanvas() {
    const ratio = window.devicePixelRatio || 1;
    canvas.width  = canvas.clientWidth * ratio;
    canvas.height = canvas.clientHeight * ratio;
    ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
}

function start(x, y) {
    drawing = true;
    ctx.beginPath();
    ctx.moveTo(x, y);
}

function draw(x, y) {
    if (!drawing) return;
    ctx.lineWidth = 2;
    ctx.lineCap = 'round';
    ctx.strokeStyle = '#2f6fbd';
    ctx.lineTo(x, y);
    ctx.stroke();
    hasStroke = true;
    filledInput.value = '1';
}

function stop() {
    drawing = false;
    ctx.beginPath();
}

// 🖱️ MOUSE
canvas.addEventListener('mousedown', e => start(e.offsetX, e.offsetY));
canvas.addEventListener('mousemove', e => draw(e.offsetX, e.offsetY));
canvas.addEventListener('mouseup', stop);
canvas.addEventListener('mouseleave', stop);

// 📱 TOUCH
canvas.addEventListener('touchstart', e => {
    e.preventDefault();
    const r = canvas.getBoundingClientRect();
    const t = e.touches[0];
    start(t.clientX - r.left, t.clientY - r.top);
});

canvas.addEventListener('touchmove', e => {
    e.preventDefault();
    const r = canvas.getBoundingClientRect();
    const t = e.touches[0];
    draw(t.clientX - r.left, t.clientY - r.top);
});

canvas.addEventListener('touchend', stop);

function clearCanvas() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    hasStroke = false;
    filledInput.value = '0';
}

// 🔥 PENTING: resize SAAT radio canvas dipilih
document.querySelectorAll('[name="metode_ttd"]').forEach(radio => {
    radio.addEventListener('change', () => {
        const box = document.getElementById('canvasBox');
        const show = radio.value === 'canvas';
        box.classList.toggle('d-none', !show);

        if (show) {
            setTimeout(resizeCanvas, 50); // ⬅️ KRUSIAL
        }
    });
});

// simpan base64
document.querySelector('form').addEventListener('submit', function (e) {
    const metode = document.querySelector('input[name="metode_ttd"]:checked').value;
    if (metode === 'canvas') {
        if (!hasStroke) {
            e.preventDefault();
            alert('Tanda tangan canvas masih kosong. Silakan tanda tangani terlebih dahulu.');
            return;
        }
        input.value = canvas.toDataURL('image/png');
    }
});

window.addEventListener('load', () => {
    const isCanvasDefault = document.querySelector('input[name="metode_ttd"]:checked')?.value === 'canvas';
    if (isCanvasDefault) {
        setTimeout(resizeCanvas, 50);
    }
});
</script>

<?= $this->endSection() ?>
