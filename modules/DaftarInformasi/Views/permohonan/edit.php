<?= $this->extend('\\Modules\\Core\\Views\\layout\\master') ?>
<?= $this->section('content') ?>

<?= view('Modules\\DaftarInformasi\\Views\\permohonan\\_top_nav') ?>

<?php
  $item = $item ?? [];
  $cara = old('cara_memperoleh', (string) ($item['cara_memperoleh'] ?? 'salinan_softcopy'));
  $cms = old('cara_memperoleh_salinan', (string) ($item['cara_memperoleh_salinan'] ?? ''));
  $fs = old('format_salinan', (string) ($item['format_salinan'] ?? ''));
?>

<style>
  .ttd-canvas { width: 100%; height: 170px; border: 1px dashed #94a3b8; border-radius: 8px; background: #fff; display: block; touch-action: none; cursor: crosshair; }
  .ttd-preview { max-width: 100%; max-height: 110px; object-fit: contain; border: 1px solid #dbe3ec; border-radius: 8px; padding: .2rem; background: #fff; }
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0">Edit Permohonan Informasi</h5>
  <a href="<?= site_url('permohonan-informasi/detil/' . (int) ($item['id'] ?? 0)) ?>" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?= site_url('permohonan-informasi/update/' . (int) ($item['id'] ?? 0)) ?>" enctype="multipart/form-data" id="formEditPermohonan">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Nama Pemohon</label>
          <input type="text" name="nama_pemohon" class="form-control" value="<?= esc(old('nama_pemohon', (string) ($item['nama_pemohon'] ?? ''))) ?>" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Jenis Identitas</label>
          <?php $ji = old('jenis_identitas', (string) ($item['jenis_identitas'] ?? 'ktp')); ?>
          <select name="jenis_identitas" class="form-select" required>
            <option value="ktp" <?= $ji === 'ktp' ? 'selected' : '' ?>>KTP</option>
            <option value="sim" <?= $ji === 'sim' ? 'selected' : '' ?>>SIM</option>
            <option value="passport" <?= $ji === 'passport' ? 'selected' : '' ?>>Passport</option>
            <option value="anggaran_dasar_disahkan" <?= $ji === 'anggaran_dasar_disahkan' ? 'selected' : '' ?>>Anggaran Dasar Disahkan</option>
            <option value="surat_kuasa" <?= $ji === 'surat_kuasa' ? 'selected' : '' ?>>Surat Kuasa</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Nomor Identitas</label>
          <input type="text" name="nomor_identitas" class="form-control" value="<?= esc(old('nomor_identitas', (string) ($item['nomor_identitas'] ?? ''))) ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?= esc(old('email', (string) ($item['email'] ?? ''))) ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">No HP/WA</label>
          <input type="text" name="no_hp" class="form-control" value="<?= esc(old('no_hp', (string) ($item['no_hp'] ?? ''))) ?>" required>
        </div>
        <div class="col-12">
          <label class="form-label">Alamat</label>
          <textarea name="alamat" class="form-control" rows="2" required><?= esc(old('alamat', (string) ($item['alamat'] ?? ''))) ?></textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label">Pendidikan</label>
          <input type="text" name="pendidikan" class="form-control" value="<?= esc(old('pendidikan', (string) ($item['pendidikan'] ?? ''))) ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Pekerjaan</label>
          <input type="text" name="pekerjaan" class="form-control" value="<?= esc(old('pekerjaan', (string) ($item['pekerjaan'] ?? ''))) ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Cara Memperoleh Informasi</label>
          <select name="cara_memperoleh" id="cara_memperoleh" class="form-select" required>
            <option value="melihat_membaca_mendengarkan_mencatat" <?= $cara === 'melihat_membaca_mendengarkan_mencatat' ? 'selected' : '' ?>>Melihat / Membaca / Mendengarkan / Mencatat</option>
            <option value="salinan_hardcopy" <?= $cara === 'salinan_hardcopy' ? 'selected' : '' ?>>Salinan Hardcopy</option>
            <option value="salinan_softcopy" <?= $cara === 'salinan_softcopy' ? 'selected' : '' ?>>Salinan Softcopy</option>
          </select>
        </div>
        <div class="col-md-3" id="wrap_cara_salinan">
          <label class="form-label">Cara Memperoleh Salinan</label>
          <select name="cara_memperoleh_salinan" id="cara_memperoleh_salinan" class="form-select">
            <option value="">Pilih Cara</option>
            <option value="ambil_langsung" <?= $cms === 'ambil_langsung' ? 'selected' : '' ?>>Mengambil Langsung</option>
            <option value="email" <?= $cms === 'email' ? 'selected' : '' ?>>Email</option>
            <option value="kurir_pos" <?= $cms === 'kurir_pos' ? 'selected' : '' ?>>Kurir/POS</option>
            <option value="faksimili" <?= $cms === 'faksimili' ? 'selected' : '' ?>>Whatsapp</option>
          </select>
        </div>
        <div class="col-md-3" id="wrap_format_salinan">
          <label class="form-label">Format Salinan</label>
          <select name="format_salinan" id="format_salinan" class="form-select">
            <option value="">Pilih Format</option>
            <option value="tercetak" <?= $fs === 'tercetak' ? 'selected' : '' ?>>Tercetak</option>
            <option value="terkirim" <?= $fs === 'terkirim' ? 'selected' : '' ?>>Terkirim</option>
          </select>
        </div>
        <div class="col-lg-6">
          <label class="form-label">Informasi Diminta</label>
          <textarea name="informasi_diminta" class="form-control" rows="4" required><?= esc(old('informasi_diminta', (string) ($item['informasi_diminta'] ?? ''))) ?></textarea>
        </div>
        <div class="col-lg-6">
          <label class="form-label">Tujuan Penggunaan</label>
          <textarea name="tujuan_penggunaan" class="form-control" rows="4" required><?= esc(old('tujuan_penggunaan', (string) ($item['tujuan_penggunaan'] ?? ''))) ?></textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label">Dokumen Pelengkap Baru (Opsional)</label>
          <input type="file" name="dokumen_pelengkap" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
        </div>
        <div class="col-md-6">
          <label class="form-label d-block">Dokumen Lama</label>
          <?php if (!empty($item['dokumen_pelengkap'])): ?>
            <a href="<?= base_url($item['dokumen_pelengkap']) ?>" target="_blank" rel="noopener noreferrer">Lihat Lampiran</a>
          <?php else: ?>
            <span class="text-muted">-</span>
          <?php endif; ?>
        </div>

        <div class="col-lg-6">
          <label class="form-label">Tanda Tangan Pemohon</label>
          <?php if (!empty($item['tanda_tangan_path'])): ?>
            <div class="small text-muted mb-1">Tanda tangan saat ini</div>
            <div class="mb-2"><img src="<?= base_url($item['tanda_tangan_path']) ?>" class="ttd-preview" alt="Tanda tangan pemohon saat ini"></div>
          <?php endif; ?>
          <div class="small text-muted mb-1">Isi canvas hanya jika ingin mengganti tanda tangan.</div>
          <canvas id="ttdPemohonCanvas" class="ttd-canvas"></canvas>
          <input type="hidden" name="tanda_tangan_canvas" id="ttdPemohonCanvasData" value="">
          <input type="hidden" name="tanda_tangan_canvas_filled" id="ttdPemohonCanvasFilled" value="0">
          <button type="button" class="btn btn-outline-secondary btn-sm mt-2" id="ttdPemohonClearBtn">Hapus Canvas</button>
        </div>

        <div class="col-lg-6">
          <label class="form-label">Tanda Tangan Penerima</label>
          <?php if (!empty($item['tanda_tangan_penerima_path'])): ?>
            <div class="small text-muted mb-1">Tanda tangan saat ini</div>
            <div class="mb-2"><img src="<?= base_url($item['tanda_tangan_penerima_path']) ?>" class="ttd-preview" alt="Tanda tangan penerima saat ini"></div>
          <?php endif; ?>
          <div class="small text-muted mb-1">Isi canvas hanya jika ingin mengganti tanda tangan.</div>
          <canvas id="ttdPenerimaCanvas" class="ttd-canvas"></canvas>
          <input type="hidden" name="tanda_tangan_penerima_canvas" id="ttdPenerimaCanvasData" value="">
          <input type="hidden" name="tanda_tangan_penerima_canvas_filled" id="ttdPenerimaCanvasFilled" value="0">
          <button type="button" class="btn btn-outline-secondary btn-sm mt-2" id="ttdPenerimaClearBtn">Hapus Canvas</button>
        </div>
      </div>

      <div class="card border mt-4">
        <div class="card-header fw-semibold">Status dan Catatan Admin</div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Status</label>
              <?php $st = old('status', (string) ($item['status'] ?? 'diajukan')); ?>
              <select name="status" class="form-select" required>
                <?php foreach (['diajukan','diverifikasi','diproses','selesai','ditolak'] as $opt): ?>
                  <option value="<?= esc($opt) ?>" <?= $st === $opt ? 'selected' : '' ?>><?= esc(ucfirst($opt)) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-8">
              <label class="form-label">Catatan Admin</label>
              <input type="text" name="catatan_admin" class="form-control" value="<?= esc(old('catatan_admin', (string) ($item['catatan_admin'] ?? ''))) ?>">
            </div>
          </div>
        </div>
      </div>

      <div class="mt-3">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script>
  (function() {
    const caraEl = document.getElementById('cara_memperoleh');
    const wrapCara = document.getElementById('wrap_cara_salinan');
    const wrapFormat = document.getElementById('wrap_format_salinan');
    const caraSalinanEl = document.getElementById('cara_memperoleh_salinan');
    const formatEl = document.getElementById('format_salinan');

    function toggleSalinan() {
      const isSalinan = caraEl.value === 'salinan_hardcopy' || caraEl.value === 'salinan_softcopy';
      wrapCara.style.display = isSalinan ? '' : 'none';
      wrapFormat.style.display = isSalinan ? '' : 'none';
      caraSalinanEl.required = isSalinan;
      formatEl.required = isSalinan;
      if (!isSalinan) {
        caraSalinanEl.value = '';
        formatEl.value = '';
      }
    }
    if (caraEl) caraEl.addEventListener('change', toggleSalinan);
    toggleSalinan();

    function setupCanvas(canvasId, dataId, filledId, clearId) {
      const canvas = document.getElementById(canvasId);
      const dataEl = document.getElementById(dataId);
      const filledEl = document.getElementById(filledId);
      const clearBtn = document.getElementById(clearId);
      if (!canvas || !dataEl || !filledEl) return;

      const ctx = canvas.getContext('2d');
      let drawing = false;
      function resize() {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        const width = canvas.clientWidth || 300;
        const height = 170;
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
        if (filledEl.value === '1') dataEl.value = canvas.toDataURL('image/png');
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
      window.addEventListener('resize', resize);
      resize();
    }

    setupCanvas('ttdPemohonCanvas', 'ttdPemohonCanvasData', 'ttdPemohonCanvasFilled', 'ttdPemohonClearBtn');
    setupCanvas('ttdPenerimaCanvas', 'ttdPenerimaCanvasData', 'ttdPenerimaCanvasFilled', 'ttdPenerimaClearBtn');
  })();
</script>

<?= $this->endSection() ?>
