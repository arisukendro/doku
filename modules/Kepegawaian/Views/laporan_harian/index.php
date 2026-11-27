<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
  .lh-hero {
    background: linear-gradient(135deg, #0d5ca8 0%, #1783d1 58%, #56b9ff 100%);
    color: #fff;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 14px;
    padding: 1rem 1.2rem;
    margin-bottom: 1rem;
    box-shadow: 0 8px 20px rgba(13, 92, 168, 0.2);
  }
  [data-bs-theme="dark"] .lh-hero {
    background: linear-gradient(135deg, #0b3f75 0%, #125c99 60%, #1d75b8 100%);
    border-color: rgba(255,255,255,.12);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
  }
  .lh-hero .title {
    font-size: 1.15rem;
    font-weight: 700;
    color: #fff;
  }
  .lh-hero .subtitle {
    font-size: .88rem;
    color: rgba(255,255,255,.9);
  }
  .lh-kpi .card {
    border-radius: 12px;
    border: 1px solid #edf0f5;
    box-shadow: 0 3px 10px rgba(20, 34, 64, .05);
  }
  .lh-kpi .kpi-label {
    font-size: .75rem;
    text-transform: uppercase;
    letter-spacing: .03em;
    color: #6b7583;
  }
  .lh-kpi .kpi-value {
    font-size: 1.1rem;
    font-weight: 700;
    color: #1f2f46;
  }
  [data-bs-theme="dark"] .lh-kpi .card {
    border-color: var(--bs-border-color, #334155);
  }
  [data-bs-theme="dark"] .lh-kpi .kpi-label {
    color: #94a3b8;
  }
  [data-bs-theme="dark"] .lh-kpi .kpi-value {
    color: #f1f5f9;
  }
</style>

<div class="lh-hero">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <div class="title">Laporan Harian Pegawai</div>
      <div class="subtitle">Pantau kepatuhan pengisian laporan dan lengkapi aktivitas kerja harian.</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <?php if (!in_array(session('level'), ['admin', 'operator']) || $pegawai['id'] == session('pegawai_id')): ?>
        <a href="#" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalForm">
          <i class="bi bi-plus-circle"></i> Isi Laporan
        </a>
        <a href="#" class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#modalCetak">
          <i class="bi bi-printer"></i> Cetak
        </a>
      <?php endif ?>
    </div>
  </div>
</div>


<?php if (!empty($notif)): ?>
  <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <div><?= $notif ?></div>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>


<!-- Tombol toggle hanya muncul di mobile -->
<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
  <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<!-- FILTER CONTENT -->
<div class="filter-content">
  <form method="get" class="bg-white border rounded p-3 mb-3 shadow-sm">
    <div class="d-flex align-items-center mb-2 text-muted small fw-semibold">
      <i class="bi bi-sliders2 me-2"></i> Filter Periode
    </div>
    <div class="row g-2">
    <div class="col-md-3 col-6">
      <label class="form-label mb-1">Bulan</label>
      <select name="bulan" class="form-select" onchange="this.form.submit()">
        <?php
        $bulanList = [
          1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
          7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
        ];
        foreach ($bulanList as $num => $nama): ?>
          <option value="<?= $num ?>" <?= ($bulan == $num) ? 'selected' : '' ?>>
            <?= $nama ?>
          </option>
        <?php endforeach ?>
      </select>
    </div>

    <div class="col-md-3 col-6">
      <label class="form-label mb-1">Tahun</label>
      <select name="tahun" class="form-select" onchange="this.form.submit()">
        <?php foreach ($tahunList as $y): ?>
          <option value="<?= $y ?>" <?= ($tahun == $y) ? 'selected' : '' ?>><?= $y ?></option>
        <?php endforeach ?>
      </select>
    </div>
    </div>
  </form>
</div>

<?php if (!empty($statistikLaporan)): ?>
  <?php
    $s = $statistikLaporan;
    $badgeClass = 'bg-success';
    if (($s['persen_terisi'] ?? 0) < 100 && ($s['persen_terisi'] ?? 0) >= 75) {
      $badgeClass = 'bg-warning text-dark';
    } elseif (($s['persen_terisi'] ?? 0) < 75) {
      $badgeClass = 'bg-danger';
    }
  ?>
  <div class="row g-2 mb-3 lh-kpi">
    <div class="col-md-3 col-6">
      <div class="card h-100">
        <div class="card-body">
          <div class="kpi-label">Kepatuhan</div>
          <div class="kpi-value"><span class="badge <?= $badgeClass ?>"><?= number_format((float) ($s['persen_terisi'] ?? 0), 1) ?>%</span></div>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="card h-100">
        <div class="card-body">
          <div class="kpi-label">Hari Kerja</div>
          <div class="kpi-value"><?= (int) ($s['target_hari_kerja'] ?? 0) ?> hari</div>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="card h-100">
        <div class="card-body">
          <div class="kpi-label">Sudah Diisi</div>
          <div class="kpi-value text-success"><?= (int) ($s['hari_terisi'] ?? 0) ?> hari</div>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="card h-100">
        <div class="card-body">
          <div class="kpi-label">Belum Diisi</div>
          <div class="kpi-value text-danger"><?= (int) ($s['hari_belum_isi'] ?? 0) ?> hari</div>
        </div>
      </div>
    </div>
  </div>

  <div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
      <?php if (!empty($s['tanggal_belum_isi'])): ?>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div class="fw-semibold">Tanggal Belum Diisi</div>
          <span class="badge text-bg-danger"><?= count($s['tanggal_belum_isi']) ?> tanggal</span>
        </div>
        <div class="d-flex flex-wrap gap-1">
          <?php foreach ($s['tanggal_belum_isi'] as $item): ?>
            <span class="badge text-bg-light border"><?= esc($item['label']) ?></span>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="fw-semibold text-success">
          Semua tanggal hari kerja pada periode ini sudah terisi.
        </div>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>

<div class="bg-white rounded shadow-sm border p-3">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
    <h6 class="mb-0 fw-bold text-dark">Riwayat Laporan</h6>
    <small class="text-muted">Total: <?= $pager->getTotal('laporanharian') ?> laporan</small>
  </div>
  <div class="table-responsive">
  <table class="table table-striped table-hover align-middle mb-0">
<thead class="bg-light fw-semibold text-secondary">
  <tr>
    <th width="60" class="text-center px-3 py-2">No</th>
    <th class="px-3 py-2">Hari, Tanggal</th>
    <th class="px-3 py-2">Catatan</th>
    <th class="px-3 py-2">Output</th>
    <th width="120" class="text-center px-3 py-2">Aksi</th>
  </tr>
</thead>
<tbody>
  <?php if (!empty($laporan)): ?>
    <?php $no = 1 + (10 * (($pager->getCurrentPage('laporanharian') ?? 1) - 1)); ?>
    <?php foreach ($laporan as $row): ?>
      <tr>
        <td class="text-center px-3"><?= $no++ ?></td>
          <td class="px-3">
            <div><?= esc(nama_hari_indonesia($row['tanggal'])) ?></div>
            <small class="text-muted"><?= esc(tanggal_indonesia($row['tanggal'])) ?></small>
          </td>
          <td class="text-start px-3"><?= esc($row['catatan']) ?></td>
          <td class="text-start px-3"><?= esc($row['output']) ?></td>
            <td class="text-center px-3">
              <button 
                class="btn btn-sm btn-outline-secondary"
                data-bs-toggle="modal"
                data-bs-target="#modalForm"
                data-id="<?= $row['id'] ?>"
                data-tanggal="<?= $row['tanggal'] ?>"
                data-catatan="<?= esc($row['catatan'], 'attr') ?>"
                data-output="<?= esc($row['output'], 'attr') ?>">
                <i class="bi bi-pencil"></i>
              </button>

              <button 
                class="btn btn-sm btn-outline-danger"
                data-bs-toggle="modal"
                data-bs-target="#modalDelete"
                data-id="<?= $row['id'] ?>"
                data-tanggal="<?= esc(hari_tanggal($row['tanggal']), 'attr') ?>">
                <i class="bi bi-trash"></i>
              </button>
            </td>
          </tr>
        <?php endforeach ?>
      <?php else: ?>
        <tr><td colspan="5" class="text-center text-muted py-3">Belum ada laporan bulan ini</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
  </div>

  <div class="d-flex justify-content-between align-items-center mt-3">
    <?= $pager->links('laporanharian', 'bootstrap') ?>
    <small class="text-muted">Halaman <?= (int) ($pager->getCurrentPage('laporanharian') ?? 1) ?></small>
  </div>
</div>

<!-- ===== Modal Form Tambah/Edit ===== -->
<div class="modal fade" id="modalForm" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="post" action="<?= site_url('laporan-harian/save') ?>" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="form_id">

      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">Form Laporan Harian</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Tanggal</label>
          <input type="date" name="tanggal" id="form_tanggal" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Catatan</label>
          <textarea name="catatan" id="form_catatan" class="form-control" rows="3" minlength="20" required></textarea>
          <small class="text-muted">Minimal 20 karakter.</small>
        </div>
        <div class="mb-3">
          <label class="form-label">Output / Hasil Kerja</label>
          <textarea name="output" id="form_output" class="form-control" rows="3"></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-success">
          <i class="bi bi-save"></i> Simpan
        </button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>

<!-- ===== Modal Konfirmasi Delete ===== -->
<div class="modal fade" id="modalDelete" tabindex="-1" aria-labelledby="modalDeleteLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post" action="<?= site_url('laporan-harian/delete') ?>" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="delete_id">

      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="modalDeleteLabel">Hapus Laporan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p>Apakah Anda yakin ingin menghapus laporan tanggal <strong id="delete_tanggal"></strong>?</p>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Hapus</button>
      </div>
    </form>
  </div>
</div>

<!-- ===== Modal Cetak PDF ===== -->
<div class="modal fade" id="modalCetak" tabindex="-1" aria-labelledby="modalCetakLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="post" action="<?= site_url('/laporan-harian/cetakPDF') ?>" target="_blank" class="modal-content">
      <?= csrf_field() ?>

      <div class="modal-header bg-secondary text-white">
        <h5 class="modal-title" id="modalCetakLabel">
          <i class="bi bi-printer"></i> Cetak Laporan Harian
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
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
          <input type="hidden" name="pegawai_id" value="<?= session('pegawai_id') ?>">
        </div>

        <hr class="my-2">

        <div class="mb-2 fw-semibold">Metode Tanda Tangan</div>
        <div class="mb-3">
          <div class="form-check">
            <input class="form-check-input" type="radio" name="metode_ttd" value="canvas" id="metodeTtdCanvas" checked>
            <label class="form-check-label" for="metodeTtdCanvas">Tanda tangan langsung (canvas)</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="metode_ttd" value="file" id="metodeTtdFile">
            <label class="form-check-label" for="metodeTtdFile">Gunakan file tanda tangan tersimpan</label>
          </div>
        </div>

        <div id="ttdFileBoxCetak" class="mb-3 d-none">
          <?php if (!empty($pegawai['berkas_tanda_tangan'])): ?>
            <img src="<?= base_url('uploads/tanda_tangan/' . $pegawai['berkas_tanda_tangan']) ?>"
                 alt="Tanda tangan tersimpan"
                 style="max-height:80px;border:1px solid #ccd3df;padding:4px;border-radius:6px;">
          <?php else: ?>
            <div class="small text-muted fst-italic">Tanda tangan tersimpan tidak tersedia.</div>
          <?php endif; ?>
        </div>

        <div id="ttdCanvasBoxCetak">
          <canvas id="signaturePadCetak"
                  class="w-100 border rounded"
                  style="height:180px; background:#fff;"></canvas>
          <input type="hidden" name="tanda_tangan_canvas" id="ttdCanvasCetakInput">
          <div class="mt-2 d-flex gap-2 align-items-center">
            <button type="button" class="btn btn-sm btn-outline-secondary" id="btnClearCanvasCetak">
              <i class="bi bi-eraser"></i> Bersihkan
            </button>
            <span class="small text-muted">Wajib jika pilih metode canvas</span>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-primary" type="submit">
          <i class="bi bi-printer"></i> Cetak PDF
        </button>
      </div>

    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // Modal Form (Tambah/Edit)
  const modalForm = document.getElementById('modalForm');
  modalForm.addEventListener('show.bs.modal', event => {
    const btn = event.relatedTarget;
    const id = btn?.getAttribute('data-id') || '';
    const tanggal = btn?.getAttribute('data-tanggal') || '';
    const catatan = btn?.getAttribute('data-catatan') || '';
    const output = btn?.getAttribute('data-output') || '';

    document.getElementById('form_id').value = id;
    document.getElementById('form_tanggal').value = tanggal;
    document.getElementById('form_catatan').value = catatan;
    document.getElementById('form_output').value = output;
  });

  // Modal Delete
  const modalDelete = document.getElementById('modalDelete');
  modalDelete.addEventListener('show.bs.modal', event => {
    const btn = event.relatedTarget;
    const id = btn.getAttribute('data-id');
    const tanggal = btn.getAttribute('data-tanggal');
    document.getElementById('delete_id').value = id;
    document.getElementById('delete_tanggal').textContent = tanggal;
  });

   // Tutup modal cetak ketika submit ditekan
    const modalCetak = document.getElementById('modalCetak');
    const formCetak  = modalCetak.querySelector('form');

    formCetak.addEventListener('submit', (event) => {
        const metode = (formCetak.querySelector('[name="metode_ttd"]:checked')?.value || 'canvas');
        if (metode === 'canvas') {
          const dataUrl = signaturePadToDataUrl();
          if (!dataUrl || dataUrl.length < 1000) {
            alert('Tanda tangan canvas wajib diisi.');
            event.preventDefault();
            return;
          }
          document.getElementById('ttdCanvasCetakInput').value = dataUrl;
        } else {
          document.getElementById('ttdCanvasCetakInput').value = '';
        }

        const modal = bootstrap.Modal.getInstance(modalCetak);
        modal?.hide();
    });

  const canvas = document.getElementById('signaturePadCetak');
  const ctx = canvas ? canvas.getContext('2d') : null;
  const canvasBox = document.getElementById('ttdCanvasBoxCetak');
  const fileBox = document.getElementById('ttdFileBoxCetak');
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

  function signaturePadToDataUrl() {
    if (!canvas) return '';
    return canvas.toDataURL('image/png');
  }

  function clearSignature() {
    if (!canvas || !ctx) return;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
  }

  document.getElementById('btnClearCanvasCetak')?.addEventListener('click', clearSignature);
  canvas?.addEventListener('mousedown', startDraw);
  canvas?.addEventListener('mousemove', draw);
  canvas?.addEventListener('mouseup', stopDraw);
  canvas?.addEventListener('mouseleave', stopDraw);
  canvas?.addEventListener('touchstart', startDraw, { passive: false });
  canvas?.addEventListener('touchmove', draw, { passive: false });
  canvas?.addEventListener('touchend', stopDraw);
  canvas?.addEventListener('touchcancel', stopDraw);

  function toggleTtdMode() {
    const metode = document.querySelector('[name="metode_ttd"]:checked')?.value || 'canvas';
    const isCanvas = metode === 'canvas';
    canvasBox?.classList.toggle('d-none', !isCanvas);
    fileBox?.classList.toggle('d-none', isCanvas);
    if (isCanvas) setTimeout(resizeCanvas, 50);
  }

  document.querySelectorAll('[name="metode_ttd"]').forEach(el => {
    el.addEventListener('change', toggleTtdMode);
  });

  modalCetak.addEventListener('shown.bs.modal', () => {
    toggleTtdMode();
  });

});
</script>

<?= $this->endSection() ?>
