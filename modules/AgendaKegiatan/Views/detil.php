<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
  .sm-head {
    background: linear-gradient(135deg, #7a4c00 0%, #b57500 58%, #e6ac32 100%);
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(122, 76, 0, 0.2);
  }
  .sm-head,
  .sm-head h5,
  .sm-head small,
  .sm-head span {
    color: #fff !important;
  }
  .sm-head h5 { margin: 0; font-weight: 700; }
  .sm-head-sub { color: rgba(255,255,255,.95) !important; }
  .sm-subject {
    background: #fff;
    border: 1px solid #efe3c8;
    border-left: 5px solid #b57500;
    border-radius: .85rem;
    box-shadow: 0 8px 20px rgba(61, 37, 0, 0.08);
    padding: 1rem 1.1rem;
  }
  .sm-subject-label {
    font-size: .78rem;
    letter-spacing: .04em;
    text-transform: uppercase;
    color: #64748b;
    font-weight: 700;
    margin-bottom: .35rem;
  }
  .sm-subject-title {
    margin: 0;
    color: #0f2f53;
    font-size: 1.05rem;
    font-weight: 400;
    line-height: 1.35;
  }
  .sm-info-title {
    color: #163a66;
    font-weight: 700;
    margin-bottom: .75rem;
  }
  .sm-info-card {
    background: #fff;
    border: 1px solid #e7edf7;
    border-radius: .8rem;
    padding: .85rem .9rem;
    height: 100%;
    box-shadow: 0 2px 8px rgba(15, 45, 80, 0.05);
  }
  .sm-info-card small {
    color: #6b7f99;
  }
</style>

<div class="sm-head mb-3">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <h5 class="mb-1">Detail Agenda Kegiatan</h5>
      <small class="sm-head-sub d-block">Detail agenda dan dokumentasi kegiatan</small>
    </div>
  </div>
</div>

<div class="sm-subject mb-3">
  <div class="sm-subject-label">Judul Kegiatan</div>
  <h2 class="sm-subject-title"><?= esc($kegiatan['judul'] ?? '-') ?></h2>
</div>

<div class="mb-4">
  <div class="sm-info-title">Informasi Kegiatan</div>
  <div class="row g-3 text-muted">
    <div class="col-md-4">
      <div class="sm-info-card d-flex gap-2 align-items-start">
        <i class="bi bi-calendar-event fs-5 text-primary"></i>
        <div>
          <small>Tanggal</small><br>
          <span><?= hari_tanggal($kegiatan['tanggal']) ?></span>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="sm-info-card d-flex gap-2 align-items-start">
        <i class="bi bi-tags fs-5 text-primary"></i>
        <div>
          <small>Tags</small><br>
          <?php if (!empty($kegiatan['tags'])): ?>
            <span class="badge bg-info text-dark text-wrap"><?= esc($kegiatan['tags']) ?></span>
          <?php else: ?>
            <span class="text-muted">-</span>
          <?php endif ?>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="sm-info-card d-flex gap-2 align-items-start">
        <i class="bi bi-person-circle fs-5 text-primary"></i>
        <div>
          <small>Pembuat</small><br>
          <span><?= esc($kegiatan['nama'] ?? '-') ?></span>
        </div>
      </div>
    </div>
  </div>
</div>

<?php $canManageAgenda = (bool) ($canManageAgenda ?? false); ?>
<?php if ($canManageAgenda): ?>
  <form action="<?= site_url('agenda-kegiatan/simpan-catatan/' . $kegiatan['id']) ?>" method="post" id="formCatatan">
    <?= csrf_field() ?>
    <div class="d-flex justify-content-between align-items-center mb-2">
      <p class="mb-0"><strong>Catatan:</strong></p>
      <div class="text-end d-flex align-items-center gap-3">
        <div class="form-check form-switch m-0">
          <input class="form-check-input" type="checkbox" id="autosaveToggle">
          <label class="form-check-label small text-muted" for="autosaveToggle" id="autosaveLabel">Autosave nonaktif</label>
        </div>
        <?php $catatanSuccess = session()->getFlashdata('catatan_success'); ?>
        <?php $catatanError = session()->getFlashdata('catatan_error'); ?>
        <span
          id="notifCatatan"
          class="small <?= $catatanSuccess ? 'text-success' : ($catatanError ? 'text-danger' : 'text-muted') ?>"
          <?= (!$catatanSuccess && !$catatanError) ? 'style="display:none;"' : '' ?>
        ><?= esc($catatanSuccess ?: ($catatanError ?: '')) ?></span>
      </div>
    </div>
    <div class="mb-3">
      <textarea id="catatan" name="catatan" class="form-control"><?= htmlspecialchars_decode($kegiatan['catatan']) ?></textarea>
    </div>

  <div class="d-flex align-items-center gap-3">
    <button class="btn btn-success" type="submit">Simpan Catatan</button>
  </div>
  <br>
  </form>
<?php else: ?>
  <div class="mb-3">
    <p class="mb-2"><strong>Catatan:</strong></p>
    <div class="border rounded p-3 bg-light">
      <?php if (!empty($kegiatan['catatan'])): ?>
        <?= htmlspecialchars_decode($kegiatan['catatan']) ?>
      <?php else: ?>
        <span class="text-muted">Belum ada catatan.</span>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>

<!-- <hr/> -->
<ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
  <li class="nav-item"><a class="nav-link active" id="dokumen-tab" data-bs-toggle="tab" href="#dokumen" role="tab">Dokumen</a></li>
  <li class="nav-item"><a class="nav-link" id="gambar-tab" data-bs-toggle="tab" href="#gambar" role="tab">Galeri Gambar</a></li>
  <li class="nav-item"><a class="nav-link" id="audio-tab" data-bs-toggle="tab" href="#audio" role="tab">Rekaman Audio</a></li>
  <li class="nav-item"><a class="nav-link" id="video-tab" data-bs-toggle="tab" href="#video" role="tab">Video</a></li>
</ul>

<div class="tab-content">

  <!-- Dokumen -->
  <div class="tab-pane fade show active" id="dokumen" role="tabpanel">
    <?php if ($canManageAgenda): ?>
    <form action="<?= site_url('agenda-kegiatan/upload/' . $kegiatan['id'] . '/dokumen') ?>" method="post" enctype="multipart/form-data" class="mb-3 js-upload-form" data-refresh-tab="dokumen">
      <?= csrf_field() ?>
      <div class="input-group">
        <input type="file" name="lampiran" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx" required>
        <button class="btn btn-primary" type="submit">Unggah</button>
      </div>
    </form>
    <?php endif ?>
    <?php if (!empty($dokumen)): ?>
      <ul class="list-group" id="dokumenList">
        <?php foreach ($dokumen as $file): ?>
          <li class="list-group-item d-flex justify-content-between align-items-center" data-lampiran-item data-lampiran-id="<?= (int) $file['id'] ?>">
            <?php
              $ext = pathinfo($file['nama_file'], PATHINFO_EXTENSION);
              $icon = 'bi-file-earmark-text';
              if (in_array($ext, ['pdf'])) $icon = 'bi-file-earmark-pdf text-danger';
              elseif (in_array($ext, ['doc', 'docx'])) $icon = 'bi-file-earmark-word text-primary';
              elseif (in_array($ext, ['xls', 'xlsx'])) $icon = 'bi-file-earmark-excel text-success';
            ?>
            
            <div class="d-flex align-items-center gap-2">
              <i class="bi <?= $icon ?>"></i>
              <?= esc(basename($file['nama_file'])) ?>
            </div>
            
            <div class="d-flex gap-2">
              <a href="<?= base_url('uploads/kegiatan/' . $file['nama_file']) ?>" class="btn btn-sm btn-outline-primary" download>
                <i class="bi bi-download"></i> Unduh
              </a>
              <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapusDokumen<?= $file['id'] ?>">
                <i class="bi bi-trash"></i> Hapus
              </button>

              <!-- Modal Hapus -->
              <div class="modal fade" id="modalHapusDokumen<?= $file['id'] ?>" tabindex="-1">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <form action="<?= site_url('agenda-kegiatan/hapus-lampiran/' . $file['id']) ?>" method="post" class="js-delete-lampiran">
                      <?= csrf_field() ?>
                      <div class="modal-header">
                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        Yakin ingin menghapus dokumen <strong><?= esc(basename($file['nama_file'])) ?></strong>?
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </li>

        <?php endforeach ?>
      </ul>
    <?php endif ?>
  </div>

  <!-- Gambar -->
  <div class="tab-pane fade" id="gambar" role="tabpanel">
    <?php if ($canManageAgenda): ?>
    <form action="<?= site_url('agenda-kegiatan/upload/' . $kegiatan['id'] . '/gambar') ?>" class="dropzone border rounded p-3 mb-3" id="kegiatanDropzone">
      <?= csrf_field() ?>
    </form>
    <?php endif ?>
    <div class="row" id="gambarGrid">
      <?php foreach ($gambar as $img): ?>
        <div class="col-md-3 mb-3" data-lampiran-item data-lampiran-id="<?= (int) $img['id'] ?>">
          <div class="card">
            <a href="<?= base_url('uploads/kegiatan/' . $img['nama_file']) ?>" target="">
              <img src="<?= base_url('uploads/kegiatan/' . $img['nama_file']) ?>" class="card-img-top img-thumbnail object-fit-cover fixed-height" alt="Gambar">
            </a>
            <div class="card-body p-2 text-center">
              <?php if ($canManageAgenda): ?>
              <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapusGambar<?= $img['id'] ?>">
                <i class="bi bi-trash"></i> Hapus
              </button>
              <?php endif ?>  
              <div class="modal fade" id="modalHapusGambar<?= $img['id'] ?>" tabindex="-1">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <form action="<?= site_url('agenda-kegiatan/hapus-lampiran/' . $img['id']) ?>" method="post" class="js-delete-lampiran">
                      <?= csrf_field() ?>
                      <div class="modal-header">
                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        Yakin ingin menghapus gambar ini?
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>
      <?php endforeach ?>
    </div>
  </div>

  <!-- Audio -->
  <div class="tab-pane fade" id="audio" role="tabpanel">
    <?php if ($canManageAgenda): ?>
    <div class="row">
      <!-- Rekam Audio -->
      <div class="col-md-6">

        <h5>Rekam Audio</h5>
        
        <div class="card p-3">
            
            <!-- Tombol Rekam -->
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div>
                <button id="startRecord" class="btn btn-danger">🎙️ Mulai Rekam</button>
                <button id="stopRecord" class="btn btn-secondary" disabled>⏹️ Stop</button>
              </div>
              <div id="timer" class="fw-bold">00:00</div>
            </div>

          <!-- PREVIEW AUDIO -->
          <audio id="recordedAudio" class="w-100 d-none mb-2" controls></audio>

          <!-- FORM UPLOAD (tersembunyi di awal) -->
          <form action="<?= site_url('agenda-kegiatan/upload-audio/' . $kegiatan['id']) ?>" method="post" enctype="multipart/form-data" id="uploadForm" class="d-none js-upload-form" data-refresh-tab="audio">
            <?= csrf_field() ?>
            <input type="file" name="audioBlob" id="audioBlob" hidden>
          </form>
        </div>


      </div>

      <!-- Upload Audio Manual -->
      <div class="col-md-6">
        <h5>Upload Manual</h5>
        <form action="<?= site_url('agenda-kegiatan/upload/' . $kegiatan['id'] . '/audio') ?>" method="post" enctype="multipart/form-data" class="js-upload-form" data-refresh-tab="audio">
          <?= csrf_field() ?>
          <div class="mb-2">
            <input type="file" name="lampiran" class="form-control" accept="audio/*" required>
          </div>
          <button type="submit" class="btn btn-primary">Upload</button>
        </form>
      </div>
    </div>
    <hr>
    <?php endif ?>  

    <!-- List Rekaman -->
    <h5>Daftar Audio</h5>
    <ul class="list-group" id="audioList">
      <?php foreach ($audio as $a): ?>
        <li class="list-group-item d-flex justify-content-between align-items-center" data-lampiran-item data-lampiran-id="<?= (int) $a['id'] ?>">
          <audio src="<?= base_url('uploads/kegiatan/' . $a['nama_file']) ?>" controls></audio>

          <div>
            <span><?= esc(basename($a['nama_file'])) ?></span>
            <button class="btn btn-sm btn-outline-success ms-2 btn-transkrip" data-id="<?= $a['id'] ?>" data-bs-toggle="modal" data-bs-target="#modalTranskrip">
              <i class="bi bi-translate"></i> Transkrip
            </button>
            <a href="<?= base_url('uploads/kegiatan/' . $a['nama_file']) ?>" class="btn btn-sm btn-outline-primary" download>
              <i class="bi bi-download"></i> Unduh
            </a>
            <?php if ($canManageAgenda): ?>
            <button class="btn btn-sm btn-outline-danger ms-2" data-bs-toggle="modal" data-bs-target="#modalHapusAudio<?= $a['id'] ?>">
              <i class="bi bi-trash"></i> Hapus
            </button>
            <?php endif ?>
            <!-- modal hapus  -->
            <div class="modal fade" id="modalHapusAudio<?= $a['id'] ?>" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <form action="<?= site_url('agenda-kegiatan/hapus-lampiran/' . $a['id']) ?>" method="post" class="js-delete-lampiran">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                      <h5 class="modal-title">Konfirmasi Hapus</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      Yakin ingin menghapus audio: <strong><?= esc(basename($a['nama_file'])) ?></strong>?
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                      <button type="submit" class="btn btn-danger">Hapus</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>


            <!-- modal transkrip -->
            <!-- Modal Transkripsi -->
            <div class="modal fade" id="modalTranskrip" tabindex="-1">
              <div class="modal-dialog modal-lg">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Hasil Transkripsi Audio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <div id="transkripLoading" class="text-muted">⏳ Memproses transkripsi...</div>
                    <pre id="transkripText" class="d-none text-wrap"></pre>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </li>
      <?php endforeach ?>
    </ul>
  </div>

  <!-- Video -->
  <div class="tab-pane fade" id="video" role="tabpanel">
    <?php if ($canManageAgenda): ?>
    <form action="<?= site_url('agenda-kegiatan/upload/' . $kegiatan['id'] . '/video') ?>" method="post" enctype="multipart/form-data" class="mb-3 js-upload-form" data-refresh-tab="video">
      <?= csrf_field() ?>
      <div class="input-group">
        <input type="file" name="lampiran" class="form-control" accept="video/mp4,video/webm,video/x-matroska" required>
        <button class="btn btn-primary" type="submit">Unggah Video</button>
      </div>
    </form>
    <?php endif ?>

    <?php if (!empty($video)): ?>
      <div class="row" id="videoGrid">
        <?php foreach ($video as $vid): ?>
          <div class="col-md-6 mb-3" data-lampiran-item data-lampiran-id="<?= (int) $vid['id'] ?>">
            <div class="card">
              <video controls class="w-100">
                <source src="<?= base_url('uploads/kegiatan/' . $vid['nama_file']) ?>" type="video/mp4">
                Browser tidak mendukung video.
              </video>
              <div class="card-body text-center">
                <?php if ($canManageAgenda): ?>
                  <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $vid['id'] ?>"><i class="bi bi-trash"></i> Hapus</button>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- Modal Hapus -->
          <div class="modal fade" id="modalHapus<?= $vid['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
              <div class="modal-content">
                <form action="<?= site_url('agenda-kegiatan/hapus-lampiran/' . $vid['id']) ?>" method="post" class="js-delete-lampiran">
                  <?= csrf_field() ?>
                  <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    Yakin ingin menghapus video ini?
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach ?>
      </div>
    <?php endif ?>
  </div>

</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const formCatatan = document.getElementById('formCatatan');
    const catatanInput = document.getElementById('catatan');
    const autosaveToggle = document.getElementById('autosaveToggle');
    const autosaveLabel = document.getElementById('autosaveLabel');
    const notifCatatan = document.getElementById('notifCatatan');
    let autosaveTimer = null;
    let isSaving = false;
    let lastSavedValue = catatanInput ? catatanInput.value : '';

    const setStatus = (text, type = 'muted') => {
      if (!autosaveLabel) return;
      autosaveLabel.textContent = text;
      autosaveLabel.className = `form-check-label small text-${type}`;
    };

    const setNotif = (text, type = 'success') => {
      if (!notifCatatan) return;
      notifCatatan.textContent = text;
      notifCatatan.className = `small text-${type}`;
      notifCatatan.style.display = 'inline';
      setTimeout(() => {
        notifCatatan.style.display = 'none';
      }, 2500);
    };

    const updateCsrfFields = (csrfName, csrfHash) => {
      if (!csrfName || !csrfHash) return;
      window.__agendaCsrf = { name: csrfName, hash: csrfHash };
      document.querySelectorAll('input[type="hidden"][name^="csrf"]').forEach((input) => {
        input.name = csrfName;
        input.value = csrfHash;
      });
    };

    const saveCatatan = async (source = 'manual') => {
      if (!formCatatan || !catatanInput || isSaving) return;

      const plain = catatanInput.value.replace(/<[^>]*>/g, '').replace(/\u00a0/g, ' ').trim();
      if (!plain) {
        setStatus('Catatan kosong', 'danger');
        return;
      }

      const currentValue = catatanInput.value;
      if (source === 'auto' && currentValue === lastSavedValue) {
        return;
      }

      isSaving = true;
      setStatus(source === 'auto' ? 'Autosave menyimpan...' : 'Menyimpan...', 'warning');

      try {
        const formData = new FormData(formCatatan);
        const response = await fetch(formCatatan.action, {
          method: 'POST',
          body: formData,
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });
        const payload = await response.json();
        updateCsrfFields(payload.csrf_name, payload.csrf_hash);

        if (!response.ok || !payload.success) {
          throw new Error(payload.message || 'Gagal menyimpan catatan.');
        }

        lastSavedValue = currentValue;
        const jam = payload.saved_at || '';
        setStatus(source === 'auto' ? `Autosave aktif • tersimpan ${jam}` : `Tersimpan ${jam}`, 'success');
        if (source === 'manual') {
          setNotif(payload.message || 'Data disimpan.', 'success');
        }
      } catch (error) {
        setStatus(error.message || 'Gagal menyimpan', 'danger');
        if (source === 'manual') {
          setNotif(error.message || 'Gagal menyimpan catatan.', 'danger');
        }
      } finally {
        isSaving = false;
      }
    };

    if (formCatatan && catatanInput) {
      formCatatan.addEventListener('submit', (e) => {
        e.preventDefault();
        saveCatatan('manual');
      });
    }

    if (catatanInput) {
      catatanInput.addEventListener('input', () => {
        if (autosaveToggle && autosaveToggle.checked) {
          setStatus('Autosave aktif • perubahan belum disimpan', 'warning');
        }
      });
    }

    if (autosaveToggle) {
      autosaveToggle.checked = false;
      setStatus('Autosave nonaktif', 'muted');
      autosaveToggle.addEventListener('change', () => {
        if (autosaveToggle.checked) {
          setStatus('Autosave aktif', 'primary');
          if (autosaveTimer) clearInterval(autosaveTimer);
          autosaveTimer = setInterval(() => saveCatatan('auto'), 15000);
        } else {
          if (autosaveTimer) clearInterval(autosaveTimer);
          autosaveTimer = null;
          setStatus('Autosave nonaktif', 'muted');
        }
      });
    }
  });

  //audio record
  document.addEventListener('DOMContentLoaded', () => {
    let mediaRecorder;
    let audioChunks = [];

    const startBtn = document.getElementById('startRecord');
    const stopBtn = document.getElementById('stopRecord');
    const timerEl = document.getElementById('timer');
    const audioInput = document.getElementById('audioBlob');
    const audioPreview = document.getElementById('recordedAudio');
    const uploadForm = document.getElementById('uploadForm');
    if (!startBtn || !stopBtn || !timerEl || !audioInput || !audioPreview || !uploadForm) {
      return;
    }

    startBtn.addEventListener('click', async () => {
      const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
      mediaRecorder = new MediaRecorder(stream);
      audioChunks = [];

      mediaRecorder.ondataavailable = event => {
        if (event.data.size > 0) audioChunks.push(event.data);
      };

      mediaRecorder.onstop = () => {
        const blob = new Blob(audioChunks, { type: 'audio/webm' });
        const url = URL.createObjectURL(blob);

        // Preview rekaman
        audioPreview.src = url;
        audioPreview.classList.remove('d-none');

        // Simpan ke input hidden untuk upload
        const file = new File([blob], 'rekaman.webm', { type: 'audio/webm' });
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        audioInput.files = dataTransfer.files;
        uploadForm.requestSubmit();
      };

      mediaRecorder.start();
      startBtn.disabled = true;
      stopBtn.disabled = false;

      // Timer mulai
      startTime = Date.now();
      timerInterval = setInterval(() => {
        const elapsed = Math.floor((Date.now() - startTime) / 1000);
        const min = String(Math.floor(elapsed / 60)).padStart(2, '0');
        const sec = String(elapsed % 60).padStart(2, '0');
        timerEl.textContent = `${min}:${sec}`;
      }, 1000);
    });

    stopBtn.addEventListener('click', () => {
      mediaRecorder.stop();
      clearInterval(timerInterval);
      timerEl.textContent = '00:00';
      startBtn.disabled = false;
      stopBtn.disabled = true;
    });

  });


</script>

<script>
  window.__agendaCsrf = window.__agendaCsrf || {
    name: '<?= csrf_token() ?>',
    hash: '<?= csrf_hash() ?>',
  };

  document.addEventListener('DOMContentLoaded', () => {
    const tabStorageKey = 'agenda_active_tab_<?= (int) ($kegiatan['id'] ?? 0) ?>';

    const updateCsrfFields = (csrfName, csrfHash) => {
      const name = csrfName || window.__agendaCsrf.name || '<?= csrf_token() ?>';
      const hash = csrfHash || window.__agendaCsrf.hash || '';
      if (!name || !hash) return;
      window.__agendaCsrf = { name, hash };
      document.querySelectorAll('input[type="hidden"][name^="csrf"]').forEach((input) => {
        input.name = name;
        input.value = hash;
      });
    };

    const syncFormCsrf = (form) => {
      if (!form) return;
      const name = window.__agendaCsrf.name || '<?= csrf_token() ?>';
      const value = window.__agendaCsrf.hash || (document.querySelector('input[type="hidden"][name^="csrf"]')?.value || '');
      if (!value) return;

      form.querySelectorAll('input[type="hidden"][name^="csrf"]').forEach((el) => el.remove());
      const hidden = document.createElement('input');
      hidden.type = 'hidden';
      hidden.name = name;
      hidden.value = value;
      form.appendChild(hidden);
    };

    // Persistensi tab aktif (Dokumen / Gambar / Audio / Video)
    const tabLinks = document.querySelectorAll('#mediaTabs [data-bs-toggle="tab"]');
    tabLinks.forEach((el) => {
      el.addEventListener('shown.bs.tab', (e) => {
        const target = e.target.getAttribute('href') || e.target.getAttribute('data-bs-target');
        if (!target) return;
        try { sessionStorage.setItem(tabStorageKey, target); } catch (err) {}
        if (history.replaceState) {
          history.replaceState(null, '', target);
        }
      });
    });

    let desiredTab = window.location.hash || '';
    if (!desiredTab) {
      try { desiredTab = sessionStorage.getItem(tabStorageKey) || ''; } catch (err) {}
    }
    if (desiredTab) {
      const tabTrigger = document.querySelector(`#mediaTabs [href="${desiredTab}"], #mediaTabs [data-bs-target="${desiredTab}"]`);
      if (tabTrigger && window.bootstrap && bootstrap.Tab) {
        bootstrap.Tab.getOrCreateInstance(tabTrigger).show();
      }
    }

    const notify = (message, isError = false) => {
      if (!message) return;
      const box = document.createElement('div');
      box.className = `alert ${isError ? 'alert-danger' : 'alert-success'} py-2 px-3 position-fixed`;
      box.style.right = '16px';
      box.style.bottom = '16px';
      box.style.zIndex = '9999';
      box.textContent = message;
      document.body.appendChild(box);
      setTimeout(() => box.remove(), 2200);
    };

    const fetchFreshDocument = async () => {
      const url = new URL(window.location.href);
      url.searchParams.set('_ts', String(Date.now()));
      const response = await fetch(url.toString(), {
        cache: 'no-store',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
      });
      const html = await response.text();
      return new DOMParser().parseFromString(html, 'text/html');
    };

    const refreshTabPane = async (paneId) => {
      if (!paneId) return;
      const targetPane = document.getElementById(paneId);
      if (!targetPane) return;

      const doc = await fetchFreshDocument();
      const latestPane = doc.getElementById(paneId);
      if (!latestPane) return;
      targetPane.innerHTML = latestPane.innerHTML;
      updateCsrfFields(window.__agendaCsrf.name, window.__agendaCsrf.hash);
    };

    const refreshElementById = async (elementId) => {
      const currentEl = document.getElementById(elementId);
      if (!currentEl) return;
      const doc = await fetchFreshDocument();
      const latestEl = doc.getElementById(elementId);
      if (!latestEl) return;
      currentEl.innerHTML = latestEl.innerHTML;
      updateCsrfFields(window.__agendaCsrf.name, window.__agendaCsrf.hash);
    };

    const refreshAudioList = () => refreshElementById('audioList');

    const parseJsonSafe = async (response) => {
      const text = await response.text();
      try {
        return JSON.parse(text);
      } catch (e) {
        return {
          success: false,
          message: response.status === 403
            ? 'Sesi atau token CSRF kadaluarsa. Silakan muat ulang halaman lalu coba lagi.'
            : `Server mengembalikan respons tidak valid (HTTP ${response.status}).`,
        };
      }
    };

    document.addEventListener('submit', async (event) => {
      const form = event.target;
      if (!(form instanceof HTMLFormElement)) return;

      if (form.classList.contains('js-upload-form')) {
        event.preventDefault();
        const submitBtn = form.querySelector('button[type="submit"]');
        const origBtnHtml = submitBtn ? submitBtn.innerHTML : '';
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Mengunggah...';
        }
        try {
          syncFormCsrf(form);
          const formData = new FormData(form);
          const response = await fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
              'X-Requested-With': 'XMLHttpRequest',
              'X-CSRF-TOKEN': window.__agendaCsrf.hash || ''
            },
          });
          const payload = await parseJsonSafe(response);
          updateCsrfFields(payload.csrf_name, payload.csrf_hash);
          if (!response.ok || !payload.success) {
            throw new Error(payload.message || 'Upload gagal.');
          }
          const paneId = form.dataset.refreshTab || form.closest('.tab-pane')?.id || '';
          try { sessionStorage.setItem(tabStorageKey, '#' + paneId); } catch (err) {}
          if (paneId === 'audio') {
            await refreshAudioList();
            form.reset();
          } else {
            await refreshTabPane(paneId);
          }
          notify(payload.message || 'Berhasil disimpan.');
        } catch (error) {
          notify(error.message || 'Terjadi kesalahan saat upload.', true);
        } finally {
          if (submitBtn && document.body.contains(submitBtn)) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = origBtnHtml;
          }
        }
        return;
      }

      if (form.classList.contains('js-delete-lampiran')) {
        event.preventDefault();
        try {
          syncFormCsrf(form);
          const formData = new FormData(form);
          const response = await fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
              'X-Requested-With': 'XMLHttpRequest',
              'X-CSRF-TOKEN': window.__agendaCsrf.hash || ''
            },
          });
          const payload = await parseJsonSafe(response);
          updateCsrfFields(payload.csrf_name, payload.csrf_hash);
          if (!response.ok || !payload.success) {
            throw new Error(payload.message || 'Gagal menghapus lampiran.');
          }

          const paneId = form.closest('.tab-pane')?.id || '';
          const deletedItem = form.closest('[data-lampiran-item]');
          const modalEl = form.closest('.modal');
          if (modalEl) {
            const modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) modalInstance.hide();
          }

          if (deletedItem) {
            deletedItem.remove();
          }
          if (payload.deleted_id) {
            document.querySelectorAll(`[data-lampiran-item][data-lampiran-id="${payload.deleted_id}"]`).forEach((el) => el.remove());
          }
          document.querySelectorAll('.modal-backdrop').forEach((el) => el.remove());
          document.body.classList.remove('modal-open');
          document.body.style.removeProperty('overflow');
          document.body.style.removeProperty('padding-right');

          if (paneId === 'audio') {
            await refreshAudioList();
          } else if (paneId === 'gambar') {
            await refreshElementById('gambarGrid');
          } else if (paneId) {
            await refreshTabPane(paneId);
          }
          notify(payload.message || 'Lampiran berhasil dihapus.');
        } catch (error) {
          notify(error.message || 'Terjadi kesalahan saat menghapus.', true);
        }
      }
    });

    const dzEl = document.getElementById('kegiatanDropzone');
    if (typeof Dropzone !== 'undefined' && dzEl) {
      Dropzone.autoDiscover = false;
      if (dzEl.dropzone) {
        dzEl.dropzone.destroy();
      }
      new Dropzone(dzEl, {
        url: dzEl.getAttribute('action'),
        paramName: 'file',
        parallelUploads: 1,
        maxFilesize: 40,
        acceptedFiles: 'image/jpeg,image/png,image/webp',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        timeout: 180000,
        dictInvalidFileType: 'Hanya file gambar (JPG, PNG, WEBP) yang diizinkan.',
        sending: function (_file, xhr, formData) {
          const csrfName = window.__agendaCsrf.name || '<?= csrf_token() ?>';
          const csrfVal = window.__agendaCsrf.hash || '';
          if (csrfVal) {
            if (xhr && typeof xhr.setRequestHeader === 'function') {
              xhr.setRequestHeader('X-CSRF-TOKEN', csrfVal);
            }
            if (typeof formData.set === 'function') {
              formData.set(csrfName, csrfVal);
            }
          }
        },
        success: async function (_file, response) {
          updateCsrfFields(response?.csrf_name, response?.csrf_hash);
          if (!response || response.success !== true) {
            notify((response && response.message) ? response.message : 'Upload gambar gagal.', true);
            return;
          }
          await refreshElementById('gambarGrid');
          notify(response.message || 'Gambar berhasil diunggah.');
        },
        error: function (file, message, xhr) {
          let errMsg = 'Upload gambar gagal.';
          if (xhr && xhr.responseText) {
            try {
              const data = JSON.parse(xhr.responseText);
              updateCsrfFields(data.csrf_name, data.csrf_hash);
              errMsg = data.message || data.error || errMsg;
            } catch (e) {
              // ignore json parse
            }
          } else if (typeof message === 'string') {
            errMsg = message;
          } else if (message && (message.message || message.error)) {
            errMsg = message.message || message.error;
          }
          if (file && file.previewElement) {
            const msgEl = file.previewElement.querySelector('[data-dz-errormessage]');
            if (msgEl) msgEl.textContent = errMsg;
          }
          notify(errMsg, true);
        },
        complete: function (file) {
          this.removeFile(file);
        }
      });
    }
  });

  // transkripsi audio 
document.addEventListener('click', function (event) {
  const button = event.target.closest('.btn-transkrip');
  if (!button) return;
  const id = button.getAttribute('data-id');
  if (!id) return;
    const transkripText = document.getElementById('transkripText');
    const transkripLoading = document.getElementById('transkripLoading');

    transkripText.classList.add('d-none');
    transkripLoading.classList.remove('d-none');
    transkripText.textContent = '';

    fetch(`<?= site_url('agenda-kegiatan/transkrip-audio/') ?>${id}`)
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          transkripText.innerHTML = data.text;
          transkripLoading.classList.add('d-none');
          transkripText.classList.remove('d-none');
        } else {
          transkripLoading.textContent = data.message || 'Gagal mentranskripsi.';
        }
      })
      .catch(err => {
        transkripLoading.textContent = 'Gagal memproses permintaan.';
      });
});
</script>

<?= $this->endSection() ?>
