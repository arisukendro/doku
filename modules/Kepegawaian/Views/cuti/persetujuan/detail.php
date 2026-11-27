<?= $this->extend('Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
#signaturePad {
    touch-action: none;
}
</style>


<?php
$isMenunggu = ($data['status_approval'] === 'menunggu');
$hasStoredSignature = !empty($approver['berkas_tanda_tangan']);
?>

<div class="page-header mb-3">
    <h5>✍️ Detail Persetujuan Cuti</h5>
</div>

<!-- =======================
     INFORMASI PEGAWAI & CUTI
======================= --><div class="card border-0 shadow-sm mb-3">

    <!-- HEADER -->
    <div class="card-header bg-light fw-bold d-flex justify-content-between align-items-center">
        <span>🧑‍💼 Informasi Pegawai & Cuti</span>

        <?php if (($data['status'] ?? '') === 'disetujui'): ?>
            <a href="<?= site_url('cuti/cetak/' . $data['cuti_id']) ?>"
            target="_blank"
            class="btn btn-sm btn-success">
                <i class="bi bi-printer"></i> Cetak
            </a>
        <?php else: ?>
            <button class="btn btn-sm btn-secondary" disabled
                    title="Cuti belum disetujui">
                <i class="bi bi-printer"></i> Cetak
            </button>
        <?php endif; ?>

    </div>

    <!-- BODY -->
    <div class="card-body">
        <table class="table table-sm table-borderless mb-0">
            <tr>
                <td width="180">Nama Pegawai</td>
                <td>: <strong><?= esc($data['nama_pegawai']) ?></strong></td>
            </tr>
            <tr>
                <td>NIP</td>
                <td>: <?= esc($data['nip'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>: <?= esc($data['nama_jabatan'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Unit Kerja</td>
                <td>: <?= esc($data['nama_unit_kerja'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Masa Kerja</td>
                <td>: <?= esc($data['masa_kerja'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>No. HP</td>
                <td>: <?= esc($data['no_hp'] ?? '-') ?></td>
            </tr>

            <tr><td colspan="2"><hr class="my-2"></td></tr>

            <tr>
                <td>Jenis Cuti</td>
                <td>: <?= esc($data['nama_jenis_cuti']) ?></td>
            </tr>
            <tr>
                <td>Tanggal Cuti</td>
                <td>:
                    <?= tanggal_indonesia($data['tanggal_mulai']) ?>
                    s/d
                    <?= tanggal_indonesia($data['tanggal_selesai']) ?>
                </td>
            </tr>
            <tr>
                <td>Lama Cuti</td>
                <td>: <?= esc($data['lama_cuti']) ?> hari</td>
            </tr>
            <tr>
                <td>Alamat Selama Cuti</td>
                <td>: <?= esc($data['alamat_selama_cuti'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Alasan</td>
                <td>: <?= esc($data['alasan_cuti'] ?: '-') ?></td>
            </tr>
        </table>
    </div>
</div>

<!-- =======================
     LAMPIRAN CUTI
======================= -->
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-light fw-bold">
        📎 Lampiran Cuti
    </div>

    <div class="card-body">
        <?php if (!empty($data['berkas_lampiran'])): ?>
            <?php $lampiranUrl = str_starts_with($data['berkas_lampiran'], 'cuti/') ? base_url('uploads/' . $data['berkas_lampiran']) : base_url('uploads/cuti/' . $data['berkas_lampiran']); ?>
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-file-earmark-pdf text-danger fs-2"></i>
                <div>
                    <div class="fw-bold">Berkas Lampiran</div>
                    <a href="<?= $lampiranUrl ?>"
                       target="_blank"
                       class="btn btn-sm btn-outline-primary mt-1">
                        <i class="bi bi-eye"></i> Lihat PDF
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="text-muted fst-italic">
                Tidak ada berkas lampiran yang diunggah oleh pegawai.
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- =======================
     SISA CUTI
======================= -->
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <h6 class="fw-bold mb-3">Sisa Hak Cuti Pegawai</h6>

        <div class="row">
            <?php foreach ($sisaCuti as $row): ?>
                <div class="col-md-4">
                    <div class="border rounded p-2 text-center">
                        <div class="small text-muted">Tahun <?= esc($row['tahun']) ?></div>
                        <div class="fw-bold fs-5"><?= esc($row['sisa']) ?> hari</div>
                        <div class="small text-muted">
                            Terpakai: <?= esc($row['terpakai']) ?> /
                            Hak: <?= esc($row['hak']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</div>

<!-- =======================
     TANDA TANGAN (JIKA SUDAH ADA)
======================= -->
<?php if (!empty($data['tanda_tangan_canvas_url'])): ?>
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-light fw-bold">
        ✍️ Tanda Tangan Digital
    </div>
    <div class="card-body">
        <img src="<?= esc($data['tanda_tangan_canvas_url']) ?>"
     style="height:80px;border:1px solid #ccc;padding:4px;">


    </div>
</div>
<?php endif; ?>


<!-- =======================
     STATUS JIKA SUDAH DIPROSES
======================= -->
<?php if (!$isMenunggu): ?>
    <div class="alert alert-secondary">
        <i class="bi bi-check-circle"></i>
        Persetujuan telah diproses dengan status:
        <strong><?= ucfirst(str_replace('_', ' ', $data['status_approval'])) ?></strong>
    </div>

    <div class="text-end">
        <a href="<?= site_url('cuti/persetujuan') ?>" class="btn btn-secondary">
            Kembali
        </a>
    </div>
<?php endif ?>

<!-- =======================
     FORM PERSETUJUAN
======================= -->
<?php if ($isMenunggu): ?>
<form method="post" action="<?= site_url('cuti/persetujuan/' . $data['id']) ?>">
    <?= csrf_field() ?>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label fw-bold">Keputusan</label>
                <select name="status" id="statusSelect" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="perubahan">Perubahan</option>
                    <option value="ditangguhkan">Ditangguhkan</option>
                    <option value="tidak_disetujui">Tidak Disetujui</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Keterangan</label>
                <textarea name="keterangan"
                          id="keteranganField"
                          class="form-control"
                          rows="3"></textarea>
            </div>
        </div>
    </div>

    <!-- =======================
        TANDA TANGAN PEJABAT
    ======================= -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-light fw-bold">
            ✍️ Tanda Tangan Pejabat
        </div>

        <div class="card-body">
            <!-- PILIH METODE -->
            <div class="mb-3">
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

                <div class="form-check">
                    <input class="form-check-input"
                        type="radio"
                        name="metode_ttd"
                        value="canvas"
                        checked>
                    <label class="form-check-label">
                        Tanda tangan langsung (canvas)
                    </label>
                </div>

                <?php if (!$hasStoredSignature): ?>
                    <div class="text-muted small mt-1">
                        Tanda tangan tersimpan belum tersedia, gunakan canvas.
                    </div>
                <?php endif; ?>
            </div>

            <!-- PREVIEW FILE -->
            <div id="ttdFileBox" class="mb-3 d-none">
                <?php if (!empty($approver['berkas_tanda_tangan'])): ?>
                    <img src="<?= base_url('uploads/tanda_tangan/' . $approver['berkas_tanda_tangan']) ?>"
                        height="80"
                        class="border p-1"
                        alt="Tanda tangan tersimpan">
                <?php else: ?>
                    <div class="text-muted fst-italic small">
                        Tanda tangan tersimpan tidak tersedia
                    </div>
                <?php endif; ?>
            </div>

            <!-- CANVAS -->
            <div id="canvasBox" class="d-none">
                <canvas id="signaturePad"
                        class="border rounded w-100"
                        style="height:180px;"></canvas>

                <input type="hidden" name="tanda_tangan_canvas" id="ttdCanvas">
                <input type="hidden" name="tanda_tangan_canvas_filled" id="ttdCanvasFilled" value="0">

                <div class="mt-2 d-flex gap-2">
                    <button type="button"
                            class="btn btn-sm btn-outline-secondary"
                            onclick="clearSignature()">
                        <i class="bi bi-eraser"></i> Bersihkan
                    </button>
                    <span class="text-muted small align-self-center">
                        * Wajib jika memilih canvas
                    </span>
                </div>
            </div>

        </div>
    </div>


    <div class="text-end">
        <a href="<?= site_url('cuti/persetujuan') ?>" class="btn btn-secondary">
            Kembali
        </a>
        <button class="btn btn-primary">
            Simpan Keputusan
        </button>
    </div>
</form>
<?php endif ?>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
const canvas     = document.getElementById('signaturePad');
const ctx        = canvas.getContext('2d');
const input      = document.getElementById('ttdCanvas');
const canvasFilledInput = document.getElementById('ttdCanvasFilled');
const fileBox    = document.getElementById('ttdFileBox');
const canvasBox  = document.getElementById('canvasBox');
const signatureStrokeColor = '#2f6fbd';

let drawing = false;

/* ===============================
 * RESIZE CANVAS (KRUSIAL)
 * =============================== */
function resizeCanvas() {
    const ratio = Math.max(window.devicePixelRatio || 1, 1);
    const rect  = canvas.getBoundingClientRect();

    canvas.width  = rect.width * ratio;
    canvas.height = rect.height * ratio;

    ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
    ctx.lineWidth = 2;
    ctx.lineCap   = 'round';
    ctx.strokeStyle = signatureStrokeColor;
}

/* ===============================
 * UTIL POSISI
 * =============================== */
function getPos(e) {
    const rect = canvas.getBoundingClientRect();

    if (e.touches && e.touches.length > 0) {
        return {
            x: e.touches[0].clientX - rect.left,
            y: e.touches[0].clientY - rect.top
        };
    }

    return {
        x: e.offsetX,
        y: e.offsetY
    };
}

/* ===============================
 * DRAW START
 * =============================== */
function startDraw(e) {
    e.preventDefault();
    drawing = true;
    canvasFilledInput.value = '1';
    const pos = getPos(e);
    ctx.beginPath();
    ctx.moveTo(pos.x, pos.y);
    ctx.lineTo(pos.x, pos.y);
    ctx.stroke();
}

/* ===============================
 * DRAW MOVE
 * =============================== */
function draw(e) {
    if (!drawing) return;
    e.preventDefault();

    const pos = getPos(e);
    ctx.lineTo(pos.x, pos.y);
    ctx.stroke();
}

/* ===============================
 * DRAW END
 * =============================== */
function stopDraw(e) {
    e.preventDefault();
    drawing = false;
    ctx.beginPath();
}

/* ===============================
 * EVENT MOUSE
 * =============================== */
canvas.addEventListener('mousedown', startDraw);
canvas.addEventListener('mousemove', draw);
canvas.addEventListener('mouseup', stopDraw);
canvas.addEventListener('mouseleave', stopDraw);

/* ===============================
 * EVENT TOUCH (HP)
 * =============================== */
canvas.addEventListener('touchstart', startDraw, { passive: false });
canvas.addEventListener('touchmove', draw, { passive: false });
canvas.addEventListener('touchend', stopDraw);
canvas.addEventListener('touchcancel', stopDraw);

/* ===============================
 * CLEAR
 * =============================== */
function clearSignature() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    input.value = '';
    canvasFilledInput.value = '0';
}

function syncSignatureMode() {
    const selected = document.querySelector('[name="metode_ttd"]:checked');
    const isCanvas = selected && selected.value === 'canvas';

    canvasBox.classList.toggle('d-none', !isCanvas);
    fileBox.classList.toggle('d-none', isCanvas);

    if (isCanvas) {
        setTimeout(resizeCanvas, 50);
    } else {
        clearSignature();
    }
}

/* ===============================
 * TOGGLE METODE
 * =============================== */
document.querySelectorAll('[name="metode_ttd"]').forEach(radio => {
    radio.addEventListener('change', syncSignatureMode);
});

syncSignatureMode();

/* ===============================
 * SUBMIT
 * =============================== */
document.querySelector('form').addEventListener('submit', function (e) {
    const metode = document.querySelector('[name="metode_ttd"]:checked').value;

    if (metode === 'canvas') {
        if (canvasFilledInput.value !== '1' || canvas.toDataURL().length < 1000) {
            e.preventDefault();
            alert('Tanda tangan wajib diisi');
            return;
        }
        input.value = canvas.toDataURL('image/png');
        return;
    }

    if (metode === 'file') {
        input.value = '';
        canvasFilledInput.value = '0';
    }
});
</script>


<?= $this->endSection() ?>
