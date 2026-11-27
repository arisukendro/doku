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
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<form action="<?= site_url('cuti/update/' . $cuti['id']) ?>"
      method="post"
      enctype="multipart/form-data">

<?= csrf_field() ?>

<div class="modal-header">
    <h5 class="modal-title">Perbaiki Pengajuan Cuti</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<!-- =====================
     JENIS CUTI
====================== -->
<div class="mb-3">
    <label class="form-label fw-bold">
        Jenis Cuti <span class="text-danger">*</span>
    </label>
    <select name="jenis_cuti_id" class="form-select" required>
        <?php foreach ($jenisCuti as $jenis): ?>
            <option value="<?= $jenis['id'] ?>"
                <?= $cuti['jenis_cuti_id'] == $jenis['id'] ? 'selected' : '' ?>>
                <?= esc($jenis['nama']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<!-- =====================
     TANGGAL CUTI
====================== -->
<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">Tanggal Mulai</label>
        <input type="date"
               name="tanggal_mulai"
               class="form-control"
               value="<?= esc($cuti['tanggal_mulai']) ?>"
               required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Tanggal Selesai</label>
        <input type="date"
               name="tanggal_selesai"
               class="form-control"
               value="<?= esc($cuti['tanggal_selesai']) ?>"
               required>
    </div>
</div>

<!-- =====================
     MASA KERJA & NO HP
====================== -->
<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">Masa Kerja</label>
        <input type="text"
               class="form-control"
               value="<?= esc($cuti['masa_kerja']) ?>"
               readonly>
    </div>

    <div class="col-md-6">
        <label class="form-label">No. HP</label>
        <input type="text"
               name="no_hp"
               class="form-control"
               value="<?= esc($cuti['no_hp']) ?>"
               required>
    </div>
</div>

<!-- =====================
     ALASAN & ALAMAT
====================== -->
<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">Alasan Cuti</label>
        <textarea name="alasan_cuti"
                  class="form-control"
                  rows="2"
                  required><?= esc($cuti['alasan_cuti']) ?></textarea>
    </div>

    <div class="col-md-6">
        <label class="form-label">Alamat Selama Cuti</label>
        <textarea name="alamat_selama_cuti"
                  class="form-control"
                  rows="2"
                  required><?= esc($cuti['alamat_selama_cuti']) ?></textarea>
    </div>
</div>

<!-- =====================
     BERKAS LAMPIRAN
====================== -->
<div class="mb-3">
    <label class="form-label">
        Berkas Lampiran (PDF)
    </label>
    <input type="file"
           name="berkas"
           class="form-control"
           accept="application/pdf">

    <?php if (!empty($cuti['berkas_lampiran'])): ?>
        <?php $lampiranUrl = str_starts_with($cuti['berkas_lampiran'], 'cuti/') ? base_url('uploads/' . $cuti['berkas_lampiran']) : base_url('uploads/cuti/' . $cuti['berkas_lampiran']); ?>
        <div class="mt-2">
            <a href="<?= $lampiranUrl ?>"
               target="_blank"
               class="btn btn-sm btn-outline-primary">
                <i class="bi bi-file-earmark-pdf"></i> Lihat Berkas Lama
            </a>
        </div>
    <?php endif; ?>
</div>

<hr>

<!-- =====================
     TANDA TANGAN PEGAWAI
====================== -->
<label class="form-label fw-bold">
    Tanda Tangan Pegawai
</label>
<?php $hasStoredSignature = !empty($pegawai['berkas_tanda_tangan']); ?>

<div class="form-check">
    <input class="form-check-input"
           type="radio"
           name="metode_ttd"
           value="file"
           <?= $hasStoredSignature ? '' : 'disabled' ?>>
    <label class="form-check-label">
        Gunakan tanda tangan tersimpan
    </label>
</div>

<div id="ttdFileBox" class="my-2">
    <?php if (!empty($pegawai['berkas_tanda_tangan'])): ?>
        <img src="<?= base_url('uploads/tanda_tangan/' . $pegawai['berkas_tanda_tangan']) ?>"
             height="80"
             class="border p-1">
    <?php else: ?>
        <div class="text-muted fst-italic small">
            Tanda tangan tersimpan tidak tersedia
        </div>
    <?php endif; ?>
</div>

<div class="form-check mt-2">
    <input class="form-check-input"
           type="radio"
           name="metode_ttd"
           value="canvas"
           checked>
    <label class="form-check-label">
        Tanda tangan langsung (canvas)
    </label>
</div>

<div id="canvasBox" class="mt-3">
    <canvas id="ttdCanvas"
            style="width:100%;height:200px;border:1px solid #ccc;background:#fff">
    </canvas>

    <input type="hidden" name="ttd_canvas" id="ttdCanvasInput">
    <input type="hidden" name="ttd_canvas_filled" id="ttdCanvasFilled" value="0">

    <button type="button"
            class="btn btn-sm btn-outline-secondary mt-2"
            onclick="clearCanvas()">
        Bersihkan
    </button>
</div>

<!-- INFO -->
<div class="alert alert-warning small mt-3">
    <i class="bi bi-exclamation-circle"></i>
    Pengajuan cuti ini <strong>perlu diperbaiki</strong> dan akan diajukan ulang
    untuk proses persetujuan.
</div>

</div>

<div class="modal-footer">
    <button type="button"
            class="btn btn-secondary"
            data-bs-dismiss="modal">
        Batal
    </button>
    <button type="submit"
            class="btn btn-warning">
        <i class="bi bi-send"></i> Ajukan Ulang
    </button>
</div>
</form>


<?= $this->endSection() ?>
<?= $this->section('script') ?>

<script>
const canvas   = document.getElementById('ttdCanvas');
const ctx      = canvas.getContext('2d');
const input    = document.getElementById('ttdCanvasInput');
const filledInput = document.getElementById('ttdCanvasFilled');
const fileBox  = document.getElementById('ttdFileBox');
const canvasBox= document.getElementById('canvasBox');

let drawing = false;
let hasStroke = false;

function resizeCanvas() {
    const ratio = window.devicePixelRatio || 1;
    canvas.width  = canvas.clientWidth * ratio;
    canvas.height = canvas.clientHeight * ratio;
    ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
}

function clearCanvas() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    hasStroke = false;
    filledInput.value = '0';
}

// ===== MOUSE =====
canvas.addEventListener('mousedown', e => {
    drawing = true;
    ctx.beginPath();
    ctx.moveTo(e.offsetX, e.offsetY);
});

canvas.addEventListener('mousemove', e => {
    if (!drawing) return;
    ctx.lineWidth = 2;
    ctx.lineCap = 'round';
    ctx.strokeStyle = '#2f6fbd';
    ctx.lineTo(e.offsetX, e.offsetY);
    ctx.stroke();
    hasStroke = true;
    filledInput.value = '1';
});

canvas.addEventListener('mouseup', () => drawing = false);
canvas.addEventListener('mouseleave', () => drawing = false);

// ===== TOUCH =====
canvas.addEventListener('touchstart', e => {
    e.preventDefault();
    const r = canvas.getBoundingClientRect();
    const t = e.touches[0];
    drawing = true;
    ctx.beginPath();
    ctx.moveTo(t.clientX - r.left, t.clientY - r.top);
});

canvas.addEventListener('touchmove', e => {
    e.preventDefault();
    if (!drawing) return;
    const r = canvas.getBoundingClientRect();
    const t = e.touches[0];
    ctx.lineTo(t.clientX - r.left, t.clientY - r.top);
    ctx.stroke();
    hasStroke = true;
    filledInput.value = '1';
});

canvas.addEventListener('touchend', () => drawing = false);

// ===== TOGGLE METODE =====
document.querySelectorAll('[name="metode_ttd"]').forEach(radio => {
    radio.addEventListener('change', () => {
        const isCanvas = radio.value === 'canvas';
        canvasBox.classList.toggle('d-none', !isCanvas);
        fileBox.classList.toggle('d-none', isCanvas);

        if (isCanvas) setTimeout(resizeCanvas, 50);
    });
});

// ===== SUBMIT =====
document.querySelector('form').addEventListener('submit', (e) => {
    const metode = document.querySelector('[name="metode_ttd"]:checked').value;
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
    const isCanvasDefault = document.querySelector('[name="metode_ttd"]:checked')?.value === 'canvas';
    if (isCanvasDefault) {
        setTimeout(resizeCanvas, 50);
    }
});
</script>
<?= $this->endSection() ?>
