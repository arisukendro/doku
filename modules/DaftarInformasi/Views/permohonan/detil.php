<?= $this->extend('\\Modules\\Core\\Views\\layout\\master') ?>
<?= $this->section('content') ?>

<?= view('Modules\\DaftarInformasi\\Views\\permohonan\\_top_nav') ?>

<?php
$jenisIdentitasMap = [
  'ktp' => 'KTP',
  'sim' => 'SIM',
  'passport' => 'Passport',
  'anggaran_dasar_disahkan' => 'Anggaran Dasar yang disahkan oleh pejabat',
  'surat_kuasa' => 'Surat Kuasa',
];
$caraMemperolehMap = [
  'melihat_membaca_mendengarkan_mencatat' => 'Melihat / Membaca / Mendengarkan / Mencatat',
  'salinan_hardcopy' => 'Mendapat Salinan Informasi Hardcopy',
  'salinan_softcopy' => 'Mendapat Salinan Informasi Softcopy',
];
$caraSalinanMap = [
  'ambil_langsung' => 'Mengambil Langsung',
  'email' => 'Email',
  'kurir_pos' => 'Kurir/POS',
  'faksimili' => 'Whatsapp',
];
$formatSalinanMap = [
  'tercetak' => 'Tercetak',
  'terkirim' => 'Terkirim',
];
$ttdPemohonPath = (string) ($item['tanda_tangan_path'] ?? '');
$ttdPenerimaPath = (string) ($item['tanda_tangan_penerima_path'] ?? '');
$canPrintForm = !empty($ttdPemohonExists) && !empty($ttdPenerimaExists);
?>

<style>
  .meta-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .65rem 1rem; }
  .meta-item small { color: #6c757d; display: block; margin-bottom: .15rem; }
  .meta-item div { font-weight: 500; color: #1f2937; }
  .box-lite { border: 1px solid #e5e7eb; border-radius: .6rem; background: #fff; }
  .box-head { padding: .8rem .95rem; border-bottom: 1px solid #edf0f2; font-weight: 700; }
  .box-body { padding: .9rem .95rem; }
  .ttd-canvas { width: 100%; height: 190px; border: 1px dashed #94a3b8; border-radius: 8px; background: #fff; display: block; touch-action: none; cursor: crosshair; }
  .ttd-preview { max-width: 100%; max-height: 130px; object-fit: contain; border: 1px solid #dbe3ec; border-radius: 8px; background: #fff; padding: .2rem; }
  @media (max-width: 768px) { .meta-grid { grid-template-columns: 1fr; } }
</style>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
  <h5 class="mb-0">Detail Permohonan Informasi</h5>
  <div class="d-flex gap-2">
    <a href="<?= site_url('permohonan-informasi') ?>" class="btn btn-outline-secondary btn-sm">Kembali</a>
    <a href="<?= site_url('permohonan-informasi/edit/' . (int) ($item['id'] ?? 0)) ?>" class="btn btn-outline-warning btn-sm">
      <i class="bi bi-pencil"></i> Edit
    </a>
    <?php if ($canPrintForm): ?>
      <a href="<?= site_url('permohonan-informasi/cetak-formulir/' . (int) ($item['id'] ?? 0)) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-dark btn-sm">
        <i class="bi bi-printer"></i> Cetak Formulir PDF
      </a>
    <?php else: ?>
      <button class="btn btn-dark btn-sm" type="button" disabled title="Tanda tangan pemohon dan penerima harus lengkap">
        <i class="bi bi-printer"></i> Cetak Formulir PDF
      </button>
    <?php endif; ?>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="box-lite">
      <div class="box-head">Data Permohonan</div>
      <div class="box-body">
        <div class="meta-grid">
          <div class="meta-item"><small>No Tiket</small><div><?= esc($item['nomor_permohonan'] ?? '-') ?></div></div>
          <div class="meta-item"><small>Status</small><div><span class="badge bg-secondary"><?= esc($item['status'] ?? '-') ?></span></div></div>
          <div class="meta-item"><small>Tgl Permohonan</small><div><?= esc(!empty($item['created_at']) ? date('d M Y H:i', strtotime((string) $item['created_at'])) : '-') ?></div></div>
          <div class="meta-item"><small>Nama Pemohon</small><div><?= esc($item['nama_pemohon'] ?? '-') ?></div></div>
          <div class="meta-item"><small>Jenis Identitas</small><div><?= esc($jenisIdentitasMap[$item['jenis_identitas'] ?? ''] ?? '-') ?></div></div>
          <div class="meta-item"><small>Nomor Identitas</small><div><?= esc($item['nomor_identitas'] ?? '-') ?></div></div>
          <div class="meta-item"><small>Email</small><div><?= esc($item['email'] ?? '-') ?></div></div>
          <div class="meta-item"><small>No HP</small><div><?= esc($item['no_hp'] ?? '-') ?></div></div>
          <div class="meta-item"><small>Pendidikan</small><div><?= esc($item['pendidikan'] ?? '-') ?></div></div>
          <div class="meta-item"><small>Pekerjaan</small><div><?= esc($item['pekerjaan'] ?? '-') ?></div></div>
          <div class="meta-item"><small>Cara Memperoleh Informasi</small><div><?= esc($caraMemperolehMap[$item['cara_memperoleh'] ?? ''] ?? '-') ?></div></div>
          <div class="meta-item"><small>Cara Memperoleh Salinan</small><div><?= esc($caraSalinanMap[$item['cara_memperoleh_salinan'] ?? ''] ?? '-') ?></div></div>
          <div class="meta-item"><small>Format Salinan</small><div><?= esc($formatSalinanMap[$item['format_salinan'] ?? ''] ?? '-') ?></div></div>
          <div class="meta-item"><small>Dokumen Pelengkap</small><div><?php if (!empty($item['dokumen_pelengkap'])): ?><a href="<?= base_url($item['dokumen_pelengkap']) ?>" target="_blank" rel="noopener noreferrer">Lihat Lampiran</a><?php else: ?>-<?php endif; ?></div></div>
        </div>
        <hr>
        <div class="mb-2">
          <small class="text-muted d-block">Alamat</small>
          <div><?= nl2br(esc($item['alamat'] ?? '-')) ?></div>
        </div>
        <div class="mb-2">
          <small class="text-muted d-block">Informasi Diminta</small>
          <div><?= nl2br(esc($item['informasi_diminta'] ?? '-')) ?></div>
        </div>
        <div>
          <small class="text-muted d-block">Tujuan Penggunaan</small>
          <div><?= nl2br(esc($item['tujuan_penggunaan'] ?? '-')) ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="box-lite mb-3">
      <div class="box-head">Tanda Tangan</div>
      <div class="box-body">
        <div class="mb-3">
          <small class="text-muted d-block mb-1">Tanda Tangan Pemohon</small>
          <?php if ($ttdPemohonPath !== '' && !empty($ttdPemohonExists)): ?>
            <img src="<?= base_url($ttdPemohonPath) ?>" alt="Tanda tangan pemohon" class="ttd-preview">
          <?php else: ?>
            <div class="text-muted">Belum ada tanda tangan pemohon.</div>
          <?php endif; ?>
        </div>

        <hr>

        <form method="post" action="<?= site_url('permohonan-informasi/simpan-ttd-penerima/' . (int) ($item['id'] ?? 0)) ?>" id="formTtdPenerima">
          <?= csrf_field() ?>
          <small class="text-muted d-block mb-2">Tanda Tangan Petugas Pelayanan Informasi (Penerima Permohonan)</small>
          <?php if ($ttdPenerimaPath !== '' && !empty($ttdPenerimaExists)): ?>
            <div class="mb-2">
              <img src="<?= base_url($ttdPenerimaPath) ?>" alt="Tanda tangan penerima" class="ttd-preview">
            </div>
            <div class="small text-success"><i class="bi bi-check-circle-fill"></i> Tanda tangan penerima sudah tersimpan.</div>
          <?php else: ?>
            <canvas id="ttdPenerimaCanvas" class="ttd-canvas"></canvas>
            <input type="hidden" name="tanda_tangan_penerima_canvas" id="ttdPenerimaCanvasData" value="">
            <input type="hidden" name="tanda_tangan_penerima_canvas_filled" id="ttdPenerimaCanvasFilled" value="0">
            <div class="d-flex justify-content-end gap-2 mt-2">
              <button type="button" class="btn btn-outline-secondary btn-sm" id="ttdPenerimaClearBtn"><i class="bi bi-eraser"></i> Hapus</button>
              <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-check2-square"></i> Simpan TTD Penerima</button>
            </div>
          <?php endif; ?>
        </form>
      </div>
    </div>

    <div class="box-lite mb-3">
      <div class="box-head">Update Status</div>
      <div class="box-body">
        <form method="post" action="<?= site_url('permohonan-informasi/update-status/' . (int) ($item['id'] ?? 0)) ?>">
          <?= csrf_field() ?>
          <div class="mb-2">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
              <?php foreach (['diajukan', 'diverifikasi', 'diproses', 'selesai', 'ditolak'] as $st): ?>
                <option value="<?= esc($st) ?>" <?= (string) ($item['status'] ?? '') === (string) $st ? 'selected' : '' ?>><?= esc(ucfirst($st)) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-2">
            <label class="form-label">Catatan</label>
            <input type="text" name="catatan_admin" class="form-control" value="<?= esc($item['catatan_admin'] ?? '') ?>">
          </div>
          <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="box-lite mt-3">
  <div class="box-head">Riwayat Proses</div>
  <div class="box-body">
    <?php if (!empty($riwayat)): ?>
      <?php foreach ($riwayat as $rw): ?>
        <div class="border-start border-3 ps-3 mb-3">
          <div class="fw-semibold"><?= esc(ucfirst((string) ($rw['status'] ?? '-'))) ?></div>
          <div class="small text-muted mb-1">
            <?= esc($rw['processed_nama'] ?? 'Sistem') ?>
            <?php if (!empty($rw['created_at'])): ?>
              • <?= esc(date('d M Y H:i', strtotime((string) $rw['created_at']))) ?>
            <?php endif; ?>
          </div>
          <div>
            <?php if (!empty($rw['catatan'])): ?>
              <?= nl2br(esc((string) $rw['catatan'])) ?>
            <?php else: ?>
              <span class="text-muted">Tanpa catatan</span>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="text-muted">Belum ada riwayat proses.</div>
    <?php endif; ?>
  </div>
</div>

<script>
  (function() {
    const form = document.getElementById('formTtdPenerima');
    const canvas = document.getElementById('ttdPenerimaCanvas');
    const dataEl = document.getElementById('ttdPenerimaCanvasData');
    const filledEl = document.getElementById('ttdPenerimaCanvasFilled');
    const clearBtn = document.getElementById('ttdPenerimaClearBtn');
    if (!form || !canvas || !dataEl || !filledEl) return;

    const ctx = canvas.getContext('2d');
    let drawing = false;

    function resizeCanvas() {
      const ratio = Math.max(window.devicePixelRatio || 1, 1);
      const width = canvas.clientWidth || 300;
      const height = 190;
      canvas.width = Math.floor(width * ratio);
      canvas.height = Math.floor(height * ratio);
      ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
      ctx.lineCap = 'round';
      ctx.lineJoin = 'round';
      ctx.lineWidth = 2;
      ctx.strokeStyle = '#111827';
    }

    function point(e) {
      const rect = canvas.getBoundingClientRect();
      const p = e.touches ? e.touches[0] : e;
      return { x: p.clientX - rect.left, y: p.clientY - rect.top };
    }

    function start(e) {
      e.preventDefault();
      const p = point(e);
      drawing = true;
      ctx.beginPath();
      ctx.moveTo(p.x, p.y);
    }

    function move(e) {
      if (!drawing) return;
      e.preventDefault();
      const p = point(e);
      ctx.lineTo(p.x, p.y);
      ctx.stroke();
      filledEl.value = '1';
    }

    function end() {
      if (!drawing) return;
      drawing = false;
      if (filledEl.value === '1') {
        dataEl.value = canvas.toDataURL('image/png');
      }
    }

    canvas.addEventListener('mousedown', start);
    canvas.addEventListener('mousemove', move);
    window.addEventListener('mouseup', end);
    canvas.addEventListener('touchstart', start, { passive: false });
    canvas.addEventListener('touchmove', move, { passive: false });
    window.addEventListener('touchend', end);

    if (clearBtn) {
      clearBtn.addEventListener('click', function() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        filledEl.value = '0';
        dataEl.value = '';
      });
    }

    form.addEventListener('submit', function(e) {
      if (filledEl.value !== '1') {
        e.preventDefault();
        alert('Tanda tangan penerima wajib diisi.');
      }
    });

    window.addEventListener('resize', resizeCanvas);
    resizeCanvas();
  })();
</script>

<?= $this->endSection() ?>
