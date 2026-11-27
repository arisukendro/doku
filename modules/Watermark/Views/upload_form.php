<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
  .sm-head {
    background: linear-gradient(135deg, #0d5ca8 0%, #1783d1 58%, #56b9ff 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(13, 92, 168, 0.2);
  }
  .sm-head h5 { margin: 0; font-weight: 700; }
  .sm-head-sub { color: rgba(255,255,255,.9); }
  .wm-dropzone {
    border: 2px dashed #8aa5c5;
    border-radius: .75rem;
    background: #f8fbff;
    padding: 1.1rem;
    text-align: center;
    cursor: pointer;
    transition: all .2s ease;
  }
  .wm-dropzone:hover,
  .wm-dropzone.is-dragover {
    border-color: #2f6fbc;
    background: #eef5ff;
  }
  .wm-file-list {
    margin: .75rem 0 0;
    padding: .65rem .75rem;
    border: 1px solid #bfd2ea;
    border-radius: .65rem;
    background: #ffffff;
    max-height: 180px;
    overflow: auto;
    font-size: .92rem;
  }
  .wm-file-list li {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .5rem;
    text-align: left;
    color: #173b69;
    font-weight: 600;
    padding: .2rem 0;
  }
  .wm-file-remove {
    border: 0;
    background: transparent;
    color: #b42318;
    font-size: .85rem;
    font-weight: 700;
    cursor: pointer;
  }
</style>

<div class="sm-head d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
  <div>
    <h5 class="mb-1 d-inline-flex align-items-center gap-2">
      <i class="bi bi-droplet-half"></i>
      <span>Watermark PDF</span>
    </h5>
    <small class="sm-head-sub d-block">Tambahkan watermark teks/gambar ke dokumen PDF</small>
  </div>
  <button class="btn btn-light mt-1" type="submit" form="watermarkForm">
    Simpan
  </button>
</div>

<div class="row g-0">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-body">
        <form id="watermarkForm" action="<?= site_url('watermark/upload') ?>" method="post" enctype="multipart/form-data">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label class="form-label fw-bold">Pilih PDF</label>
            <div id="pdfDropzone" class="wm-dropzone">
              <div class="fw-semibold">Drag & Drop file PDF ke sini</div>
              <div class="text-muted small mt-1">atau klik area ini untuk memilih file. Hanya format PDF yang diterima.</div>
              <div class="small text-primary mt-1 fw-semibold">Bisa upload banyak file PDF sekaligus. Klik lagi untuk menambah file.</div>
              <input id="pdfInput" type="file" name="pdfs[]" accept="application/pdf,.pdf" multiple hidden>
            </div>
            <div class="d-flex justify-content-end mt-2">
              <button type="button" id="clearPdfList" class="btn btn-sm btn-outline-danger d-none">Hapus Semua</button>
            </div>
            <ul id="pdfFileList" class="wm-file-list list-unstyled d-none"></ul>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Mode Watermark</label>
            <div class="row g-2">
              <div class="col-md-4">
                <select name="wm_type" id="wmType" class="form-select">
                  <option value="text" <?= old('wm_type', 'text') === 'text' ? 'selected' : '' ?>>Teks</option>
                  <option value="image" <?= old('wm_type') === 'image' ? 'selected' : '' ?>>Gambar/Logo</option>
                  <option value="both" <?= old('wm_type') === 'both' ? 'selected' : '' ?>>Gabungan (Teks + Gambar)</option>
                </select>
              </div>
            </div>
          </div>

          <div id="wmTextSection" class="mb-3">
            <label class="form-label fw-bold">Teks Watermark</label>
            <div class="row g-2">
              <div class="col-md-8">
                <label class="form-label small">Baris 1</label>
                <input type="text" name="wm_text[]" class="form-control" value="<?= old('wm_text.0', 'KOMISI PEMILIHAN UMUM') ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label small">Ukuran Font</label>
                <input type="number" name="wm_size[]" class="form-control" min="10" value="<?= old('wm_size.0', 42) ?>">
              </div>

              <div class="col-md-8">
                <label class="form-label small">Baris 2</label>
                <input type="text" name="wm_text[]" class="form-control" value="<?= old('wm_text.1', strtoupper(app_setting('kabkota'))) ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label small">Ukuran Font</label>
                <input type="number" name="wm_size[]" class="form-control" min="10" value="<?= old('wm_size.1', 32) ?>">
              </div>

              <div class="col-md-8">
                <label class="form-label small">Baris 3</label>
                <input type="text" name="wm_text[]" class="form-control" value="<?= old('wm_text.2', 'SALINAN') ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label small">Ukuran Font</label>
                <input type="number" name="wm_size[]" class="form-control" min="10" value="<?= old('wm_size.2', 26) ?>">
              </div>
            </div>
          </div>

          <div id="wmImageSection" class="mb-3">
            <label class="form-label fw-bold">Watermark Gambar/Logo</label>
            <div class="row g-2 align-items-end">
              <div class="col-md-6">
                <label class="form-label small">Upload Logo/Gambar</label>
                <input type="file" name="wm_image" id="wmImageInput" class="form-control" accept=".png,.jpg,.jpeg,.webp,image/png,image/jpeg,image/webp">
              </div>
              <div class="col-md-3">
                <label class="form-label small">Ukuran (%)</label>
                <input type="number" name="image_scale" class="form-control" min="5" max="90" value="<?= old('image_scale', 35) ?>">
              </div>
              <div class="col-md-3">
                <label class="form-label small">Transparansi</label>
                <input type="number" step="0.1" min="0.1" max="1" name="image_opacity" class="form-control" value="<?= old('image_opacity', '0.2') ?>">
              </div>
            </div>
          </div>

          <div id="wmStyleSection" class="mb-3">
            <label class="form-label fw-bold">Tampilan Watermark Teks</label>
            <div class="row g-2 align-items-end">
              <div class="col-md-3">
                <label class="form-label small">Transparansi</label>
                <input type="number" step="0.1" min="0.1" max="1" name="opacity" class="form-control" value="<?= old('opacity', '0.2') ?>">
              </div>
              <div class="col-md-3">
                <label class="form-label small">Red (0-255)</label>
                <input type="number" name="r" min="0" max="255" class="form-control" value="<?= old('r', '100') ?>">
              </div>
              <div class="col-md-3">
                <label class="form-label small">Green (0-255)</label>
                <input type="number" name="g" min="0" max="255" class="form-control" value="<?= old('g', '100') ?>">
              </div>
              <div class="col-md-3">
                <label class="form-label small">Blue (0-255)</label>
                <input type="number" name="b" min="0" max="255" class="form-control" value="<?= old('b', '100') ?>">
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  (function () {
    const form = document.getElementById('watermarkForm');
    const dropzone = document.getElementById('pdfDropzone');
    const input = document.getElementById('pdfInput');
    const fileList = document.getElementById('pdfFileList');
    const clearPdfList = document.getElementById('clearPdfList');
    const wmType = document.getElementById('wmType');
    const wmTextSection = document.getElementById('wmTextSection');
    const wmStyleSection = document.getElementById('wmStyleSection');
    const wmImageSection = document.getElementById('wmImageSection');
    const wmImageInput = document.getElementById('wmImageInput');

    const isPdf = (file) => {
      const name = (file.name || '').toLowerCase();
      const type = (file.type || '').toLowerCase();
      return name.endsWith('.pdf') || type === 'application/pdf';
    };

    const fileKey = (file) => [file.name, file.size, file.lastModified].join('|');
    let currentFiles = [];

    const syncInputFiles = () => {
      const transfer = new DataTransfer();
      currentFiles.forEach((f) => transfer.items.add(f));
      input.files = transfer.files;
    };

    const renderFiles = () => {
      fileList.innerHTML = '';
      if (currentFiles.length === 0) {
        fileList.classList.add('d-none');
        clearPdfList.classList.add('d-none');
        return;
      }

      fileList.classList.remove('d-none');
      clearPdfList.classList.remove('d-none');

      currentFiles.forEach((f, idx) => {
        const li = document.createElement('li');
        const name = document.createElement('span');
        name.textContent = '- ' + f.name;

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'wm-file-remove';
        removeBtn.dataset.index = String(idx);
        removeBtn.textContent = 'Hapus';

        li.appendChild(name);
        li.appendChild(removeBtn);
        fileList.appendChild(li);
      });
    };

    const mergeFiles = (incomingFiles) => {
      const mergedMap = new Map();
      currentFiles.forEach((f) => mergedMap.set(fileKey(f), f));
      Array.from(incomingFiles || []).forEach((f) => mergedMap.set(fileKey(f), f));
      currentFiles = Array.from(mergedMap.values());
      syncInputFiles();
      renderFiles();
    };

    const applyMode = () => {
      const mode = wmType.value;
      const showText = mode === 'text' || mode === 'both';
      const showImage = mode === 'image' || mode === 'both';
      wmTextSection.style.display = showText ? '' : 'none';
      wmStyleSection.style.display = showText ? '' : 'none';
      wmImageSection.style.display = showImage ? '' : 'none';
      wmImageInput.required = showImage;
    };

    dropzone.addEventListener('click', () => input.click());

    ['dragenter', 'dragover'].forEach((evt) => {
      dropzone.addEventListener(evt, (e) => {
        e.preventDefault();
        e.stopPropagation();
        dropzone.classList.add('is-dragover');
      });
    });

    ['dragleave', 'drop'].forEach((evt) => {
      dropzone.addEventListener(evt, (e) => {
        e.preventDefault();
        e.stopPropagation();
        dropzone.classList.remove('is-dragover');
      });
    });

    dropzone.addEventListener('drop', (e) => {
      const files = Array.from(e.dataTransfer.files || []).filter(isPdf);
      if (files.length === 0) {
        alert('Hanya file PDF yang diperbolehkan.');
        return;
      }
      mergeFiles(files);
    });

    input.addEventListener('change', () => {
      const selected = Array.from(input.files || []);
      const pdfOnly = selected.filter(isPdf);
      if (pdfOnly.length !== selected.length) {
        alert('Ada file non-PDF yang dihapus. Hanya PDF yang diterima.');
      }
      mergeFiles(pdfOnly);
    });

    fileList.addEventListener('click', (e) => {
      const btn = e.target.closest('.wm-file-remove');
      if (!btn) return;
      const idx = Number(btn.dataset.index || -1);
      if (idx < 0) return;
      currentFiles = currentFiles.filter((_, i) => i !== idx);
      syncInputFiles();
      renderFiles();
    });

    clearPdfList.addEventListener('click', () => {
      currentFiles = [];
      syncInputFiles();
      renderFiles();
    });

    form.addEventListener('submit', (e) => {
      if (currentFiles.length === 0) {
        e.preventDefault();
        alert('Pilih minimal satu file PDF.');
        return;
      }
      if (currentFiles.some((f) => !isPdf(f))) {
        e.preventDefault();
        alert('Hanya file PDF yang diperbolehkan.');
      }
    });

    wmType.addEventListener('change', applyMode);
    applyMode();
    renderFiles();
  })();
</script>

<?= $this->endSection() ?>
