<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h5 class="me-auto mb-1">📝 Laporan Harian Pegawai</h5>
  <div class="d-flex gap-2">
    <a href="<?= site_url('admin/laporan-harian') ?>" class="btn btn-outline-primary">
      <i class="bi bi-house"></i>
    </a>

  </div>
</div>



<div class="card">
  <div class="card-body">
    <h5 class="card-title"><i class="bi bi-printer"></i> Cetak </h5>
    <hr>
    <form method="post" action="<?= site_url('admin/laporan-harian/cetakPDF') ?>" target="_blank">
      <?= csrf_field() ?>

      <div class="mb-3">
        <label class="form-label">Pilih Pegawai</label>
        <select name="pegawai_id" class="form-select select2">
          <option value="all">Semua Pegawai</option>
          <?php foreach ($pegawaiList as $p): ?>
            <option value="<?= $p['id'] ?>"><?= esc($p['nama']) ?> (<?= esc($p['nama_jabatan'] ?? '-') ?>)</option>
          <?php endforeach; ?>
        </select>
        <div class="form-text">Pilih "Semua Pegawai" untuk mencetak semua pegawai (satu halaman per pegawai).</div>
      </div>

      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label">Periode: Dari Tanggal</label>
          <input type="date" name="tanggal_from" class="form-control" required>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Sampai Tanggal</label>
          <input type="date" name="tanggal_to" class="form-control" required>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Tanggal Ditandatangani</label>
          <input type="date" name="tanggal_ttd" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>
      </div>

      <hr class="my-2">

      <div class="mb-2 fw-semibold">Metode Tanda Tangan</div>
      <div class="mb-3">
        <div class="form-check">
          <input class="form-check-input" type="radio" name="metode_ttd" value="canvas" id="metodeTtdCanvasAdmin" checked>
          <label class="form-check-label" for="metodeTtdCanvasAdmin">Tanda tangan langsung (canvas)</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="metode_ttd" value="file" id="metodeTtdFileAdmin">
          <label class="form-check-label" for="metodeTtdFileAdmin">Gunakan file tanda tangan di tabel pegawai</label>
        </div>
      </div>

      <div id="ttdInfoFileAdmin" class="alert alert-light border small d-none">
        Mode file: PDF akan memakai `berkas_tanda_tangan` dari pegawai yang dicetak.
      </div>

      <div id="ttdCanvasBoxAdmin">
        <canvas id="signaturePadAdmin" class="w-100 border rounded" style="height:180px; background:#fff;"></canvas>
        <input type="hidden" name="tanda_tangan_canvas" id="ttdCanvasAdminInput">
        <div class="mt-2 d-flex gap-2 align-items-center">
          <button type="button" class="btn btn-sm btn-outline-secondary" id="btnClearCanvasAdmin">
            <i class="bi bi-eraser"></i> Bersihkan
          </button>
          <span class="small text-muted">Wajib jika pilih metode canvas</span>
        </div>
      </div>

      <div class="text-end">
        <button class="btn btn-primary" type="submit"><i class="bi bi-printer"></i> Cetak PDF</button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const form = document.querySelector('form[action$="admin/laporan-harian/cetakPDF"]');
  const canvas = document.getElementById('signaturePadAdmin');
  const ctx = canvas ? canvas.getContext('2d') : null;
  const input = document.getElementById('ttdCanvasAdminInput');
  const boxCanvas = document.getElementById('ttdCanvasBoxAdmin');
  const infoFile = document.getElementById('ttdInfoFileAdmin');
  let drawing = false;

  function resizeCanvas() {
    if (!canvas || !ctx) return;
    const ratio = Math.max(window.devicePixelRatio || 1, 1);
    const rect = canvas.getBoundingClientRect();
    canvas.width = rect.width * ratio;
    canvas.height = rect.height * ratio;
    ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';
    ctx.lineWidth = 2.4;
    ctx.strokeStyle = '#1F4F9A';
  }

  function getPos(e) {
    const r = canvas.getBoundingClientRect();
    if (e.touches && e.touches.length) {
      return { x: e.touches[0].clientX - r.left, y: e.touches[0].clientY - r.top };
    }
    return { x: e.clientX - r.left, y: e.clientY - r.top };
  }

  function startDraw(e) {
    if (!canvas || !ctx) return;
    drawing = true;
    const p = getPos(e);
    ctx.beginPath();
    ctx.moveTo(p.x, p.y);
    e.preventDefault();
  }

  function draw(e) {
    if (!drawing || !canvas || !ctx) return;
    const p = getPos(e);
    ctx.lineTo(p.x, p.y);
    ctx.stroke();
    e.preventDefault();
  }

  function stopDraw() {
    drawing = false;
  }

  function clearSignature() {
    if (!canvas || !ctx) return;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
  }

  function toggleMode() {
    const mode = document.querySelector('[name="metode_ttd"]:checked')?.value || 'canvas';
    const isCanvas = mode === 'canvas';
    boxCanvas?.classList.toggle('d-none', !isCanvas);
    infoFile?.classList.toggle('d-none', isCanvas);
    if (isCanvas) setTimeout(resizeCanvas, 50);
  }

  document.getElementById('btnClearCanvasAdmin')?.addEventListener('click', clearSignature);
  canvas?.addEventListener('mousedown', startDraw);
  canvas?.addEventListener('mousemove', draw);
  canvas?.addEventListener('mouseup', stopDraw);
  canvas?.addEventListener('mouseleave', stopDraw);
  canvas?.addEventListener('touchstart', startDraw, { passive: false });
  canvas?.addEventListener('touchmove', draw, { passive: false });
  canvas?.addEventListener('touchend', stopDraw);
  canvas?.addEventListener('touchcancel', stopDraw);

  document.querySelectorAll('[name="metode_ttd"]').forEach(el => {
    el.addEventListener('change', toggleMode);
  });
  toggleMode();

  form?.addEventListener('submit', function (event) {
    const mode = document.querySelector('[name="metode_ttd"]:checked')?.value || 'canvas';
    if (mode === 'canvas') {
      const dataUrl = canvas?.toDataURL('image/png') || '';
      if (dataUrl.length < 1000) {
        alert('Tanda tangan canvas wajib diisi.');
        event.preventDefault();
        return;
      }
      input.value = dataUrl;
      return;
    }
    input.value = '';
  });
});
</script>

<?= $this->endSection() ?>
