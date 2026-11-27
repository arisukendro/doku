<?= $this->extend('Modules\\InformasiPublik\\Views\\layout_publik') ?>

<?= $this->section('pageStyles') ?>
  <style>
    body { background: #f3f8f6; }
    .head { background: linear-gradient(120deg,#5a0f1b,#8b1f2f); color:#fff; border-radius:14px; padding:1rem 1.1rem; }
    .head h4 { font-size: 1.28rem; }
    .head small { font-size: .84rem; }
    .panel { border:1px solid #dce8e5; border-radius:12px; background:#fff; }
    .captcha-box {
      border: 1px dashed #169782;
      border-radius: 10px;
      background: #edf9f6;
      padding: .75rem;
    }
    .ttd-box {
      border: 1px dashed #0d6efd;
      border-radius: 10px;
      background: #f8fbff;
      padding: .75rem;
    }
    .ttd-canvas {
      width: 100%;
      height: 180px;
      border: 1px solid #d7e0ec;
      border-radius: 8px;
      background: #fff;
      display: block;
      touch-action: none;
      cursor: crosshair;
    }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

  <div class="container py-4">
    <div class="head mb-3 d-flex justify-content-between align-items-start gap-2 flex-wrap">
      <div>
        <h4 class="mb-1">Form Permohonan Informasi (PPID)</h4>
        <small class="opacity-75">Isi data dengan benar. Lampiran dokumen pelengkap bersifat opsional.</small>
      </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('nomor_tiket')): ?>
      <div class="alert alert-warning border-warning-subtle">
        <div class="fw-semibold mb-1">Simpan ID tiket Anda</div>
        <div class="mb-2">ID tiket: <code id="ticketId"><?= esc((string) session()->getFlashdata('nomor_tiket')) ?></code></div>
        <small class="text-muted">Gunakan ID ini untuk melacak status permohonan informasi.</small>
      </div>
    <?php endif; ?>
    <?php $validationErrors = session()->getFlashdata('validation_errors'); ?>
    <?php if (session()->getFlashdata('error') && empty($validationErrors)): ?>
      <div class="alert alert-danger"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?php if (!empty($validationErrors) && is_array($validationErrors)): ?>
      <div class="alert alert-warning mb-3">
        <div class="fw-semibold mb-1">Periksa input berikut:</div>
        <ul class="mb-0 ps-3">
          <?php foreach ($validationErrors as $err): ?>
            <li><?= esc((string) $err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="panel p-3">
      <form method="post" action="<?= site_url('informasi-publik/permohonan/store') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Nama Pemohon</label>
            <input type="text" name="nama_pemohon" class="form-control" value="<?= esc(old('nama_pemohon')) ?>" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Jenis Identitas</label>
            <select name="jenis_identitas" class="form-select" required>
              <?php $ji = old('jenis_identitas', 'ktp'); ?>
              <option value="ktp" <?= $ji === 'ktp' ? 'selected' : '' ?>>KTP</option>
              <option value="sim" <?= $ji === 'sim' ? 'selected' : '' ?>>SIM</option>
              <option value="passport" <?= $ji === 'passport' ? 'selected' : '' ?>>Passport</option>
              <option value="anggaran_dasar_disahkan" <?= $ji === 'anggaran_dasar_disahkan' ? 'selected' : '' ?>>Anggaran Dasar yang disahkan oleh pejabat</option>
              <option value="surat_kuasa" <?= $ji === 'surat_kuasa' ? 'selected' : '' ?>>Surat Kuasa</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Nomor Identitas</label>
            <input type="text" name="nomor_identitas" class="form-control" value="<?= esc(old('nomor_identitas')) ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">No HP/WA</label>
            <input type="text" name="no_hp" class="form-control" value="<?= esc(old('no_hp')) ?>" required>
          </div>
          <div class="col-12">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="2" required><?= esc(old('alamat')) ?></textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label">Pendidikan (opsional)</label>
            <input type="text" name="pendidikan" class="form-control" value="<?= esc(old('pendidikan')) ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Pekerjaan (opsional)</label>
            <input type="text" name="pekerjaan" class="form-control" value="<?= esc(old('pekerjaan')) ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label">Cara Memperoleh Informasi</label>
            <?php $cara = old('cara_memperoleh', 'salinan_softcopy'); ?>
            <select name="cara_memperoleh" id="cara_memperoleh" class="form-select" required>
              <option value="melihat_membaca_mendengarkan_mencatat" <?= $cara === 'melihat_membaca_mendengarkan_mencatat' ? 'selected' : '' ?>>Melihat / Membaca / Mendengarkan / Mencatat</option>
              <option value="salinan_hardcopy" <?= $cara === 'salinan_hardcopy' ? 'selected' : '' ?>>Mendapat Salinan Informasi Hardcopy</option>
              <option value="salinan_softcopy" <?= $cara === 'salinan_softcopy' ? 'selected' : '' ?>>Mendapat Salinan Informasi Softcopy</option>
            </select>
          </div>

          <div class="col-md-6" id="wrap_cara_salinan">
            <label class="form-label">Cara Memperoleh Salinan</label>
            <?php $cms = old('cara_memperoleh_salinan'); ?>
            <select name="cara_memperoleh_salinan" id="cara_memperoleh_salinan" class="form-select">
              <option value="">Pilih Cara</option>
              <option value="ambil_langsung" <?= $cms === 'ambil_langsung' ? 'selected' : '' ?>>Mengambil Langsung</option>
              <option value="email" <?= $cms === 'email' ? 'selected' : '' ?>>Email</option>
              <option value="kurir_pos" <?= $cms === 'kurir_pos' ? 'selected' : '' ?>>Kurir/POS</option>
              <option value="faksimili" <?= $cms === 'faksimili' ? 'selected' : '' ?>>Whatsapp</option>
            </select>
          </div>

          <div class="col-md-6" id="wrap_format_salinan">
            <label class="form-label">Format Salinan Informasi</label>
            <?php $fs = old('format_salinan', 'terkirim'); ?>
            <select name="format_salinan" id="format_salinan" class="form-select">
              <option value="">Pilih Format</option>
              <option value="tercetak" <?= $fs === 'tercetak' ? 'selected' : '' ?>>Tercetak</option>
              <option value="terkirim" <?= $fs === 'terkirim' ? 'selected' : '' ?>>Terkirim</option>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Dokumen Pelengkap (opsional)</label>
            <input type="file" name="dokumen_pelengkap" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
            <small class="text-muted">Maks 4MB</small>
          </div>
          <div class="col-lg-6">
            <label class="form-label">Rincian Informasi yang Diminta</label>
            <textarea name="informasi_diminta" class="form-control" rows="4" required><?= esc(old('informasi_diminta')) ?></textarea>
          </div>
          <div class="col-lg-6">
            <label class="form-label">Tujuan Penggunaan Informasi</label>
            <textarea name="tujuan_penggunaan" class="form-control" rows="4" required><?= esc(old('tujuan_penggunaan')) ?></textarea>
          </div>
          <div class="col-12">
            <label class="form-label">Tanda Tangan Pemohon</label>
            <div class="ttd-box">
              <canvas id="ttdCanvas" class="ttd-canvas" aria-label="Canvas tanda tangan"></canvas>
              <input type="hidden" name="tanda_tangan_canvas" id="ttdCanvasData" value="<?= esc(old('tanda_tangan_canvas') ?? '') ?>">
              <input type="hidden" name="tanda_tangan_canvas_filled" id="ttdCanvasFilled" value="<?= esc(old('tanda_tangan_canvas_filled', '0')) ?>">
              <div class="d-flex justify-content-between align-items-center mt-2">
                <small class="text-muted">Wajib diisi. Gunakan mouse atau sentuh layar untuk menandatangani.</small>
                <button class="btn btn-sm btn-outline-secondary" id="ttdClearBtn" type="button">
                  <i class="bi bi-eraser"></i> Hapus
                </button>
              </div>
            </div>
          </div>
          <div class="col-12">
            <label class="form-label">Validasi Keamanan</label>
            <div class="captcha-box">
              <div class="mb-2">
                Berapa <strong><?= (int) session('captcha.a') ?></strong> + <strong><?= (int) session('captcha.b') ?></strong> ?
              </div>
              <div class="row g-2">
                <div class="col-md-4">
                  <input type="number" name="captcha" class="form-control" placeholder="Jawaban captcha" required>
                </div>
                <div class="col-md-3">
                  <a href="<?= site_url('informasi-publik/permohonan') ?>" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-arrow-clockwise"></i> Muat Ulang
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="mt-3 d-flex gap-2">
          <button class="btn btn-success" type="submit"><i class="bi bi-send"></i> Kirim Permohonan</button>
          <a href="<?= site_url('informasi-publik') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>

<?= $this->endSection() ?>

<?= $this->section('pageScripts') ?>
  <script>
    (function() {
      const formEl = document.querySelector('form[action$="informasi-publik/permohonan/store"]');
      const caraEl = document.getElementById('cara_memperoleh');
      const wrapCaraSalinan = document.getElementById('wrap_cara_salinan');
      const wrapFormat = document.getElementById('wrap_format_salinan');
      const caraSalinanEl = document.getElementById('cara_memperoleh_salinan');
      const formatEl = document.getElementById('format_salinan');
      const canvas = document.getElementById('ttdCanvas');
      const ttdData = document.getElementById('ttdCanvasData');
      const ttdFilled = document.getElementById('ttdCanvasFilled');
      const clearBtn = document.getElementById('ttdClearBtn');

      function toggleSalinan() {
        if (!caraEl || !wrapCaraSalinan || !wrapFormat || !caraSalinanEl || !formatEl) return;
        const isSalinan = caraEl.value === 'salinan_hardcopy' || caraEl.value === 'salinan_softcopy';
        wrapCaraSalinan.style.display = isSalinan ? '' : 'none';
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

      if (canvas && ttdData && ttdFilled) {
        const ctx = canvas.getContext('2d');
        let drawing = false;

        function resizeCanvas() {
          const ratio = Math.max(window.devicePixelRatio || 1, 1);
          const prevData = ttdFilled.value === '1' ? ttdData.value : '';
          const cssWidth = canvas.clientWidth || 300;
          const cssHeight = 180;
          canvas.width = Math.floor(cssWidth * ratio);
          canvas.height = Math.floor(cssHeight * ratio);
          ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
          ctx.lineCap = 'round';
          ctx.lineJoin = 'round';
          ctx.lineWidth = 2;
          ctx.strokeStyle = '#111827';
          if (prevData) {
            const img = new Image();
            img.onload = function() {
              ctx.drawImage(img, 0, 0, cssWidth, cssHeight);
            };
            img.src = prevData;
          }
        }

        function getPoint(e) {
          const rect = canvas.getBoundingClientRect();
          const point = e.touches ? e.touches[0] : e;
          return { x: point.clientX - rect.left, y: point.clientY - rect.top };
        }

        function syncSignatureData() {
          if (ttdFilled.value === '1') {
            ttdData.value = canvas.toDataURL('image/png');
          } else {
            ttdData.value = '';
          }
        }

        function startDraw(e) {
          e.preventDefault();
          const p = getPoint(e);
          drawing = true;
          ctx.beginPath();
          ctx.moveTo(p.x, p.y);
        }

        function draw(e) {
          if (!drawing) return;
          e.preventDefault();
          const p = getPoint(e);
          ctx.lineTo(p.x, p.y);
          ctx.stroke();
          ttdFilled.value = '1';
        }

        function endDraw() {
          if (!drawing) return;
          drawing = false;
          syncSignatureData();
        }

        canvas.addEventListener('mousedown', startDraw);
        canvas.addEventListener('mousemove', draw);
        window.addEventListener('mouseup', endDraw);
        canvas.addEventListener('touchstart', startDraw, { passive: false });
        canvas.addEventListener('touchmove', draw, { passive: false });
        window.addEventListener('touchend', endDraw);

        if (clearBtn) {
          clearBtn.addEventListener('click', function() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ttdFilled.value = '0';
            ttdData.value = '';
          });
        }

        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        if (formEl) {
          formEl.addEventListener('submit', function(e) {
            if (ttdFilled.value !== '1') {
              e.preventDefault();
              alert('Tanda tangan pemohon wajib diisi.');
              return;
            }
            syncSignatureData();
          });
        }
      }
    })();
  </script>
<?= $this->endSection() ?>
