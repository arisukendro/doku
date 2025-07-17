<?= $this->extend('layout/master') ?>
<?= $this->section('content') ?>
<?= view('layout/flash') ?>

<a href="<?= site_url('kegiatan') ?>" class="btn btn-secondary mb-3">
  <i class="bi bi-arrow-left-circle"></i> Kembali ke Daftar 
</a>


<h4><?= esc($kegiatan['judul']) ?></h4>
<div class="d-flex flex-wrap gap-4 align-items-center text-muted mb-3">  
  <div><i class="bi bi-person-circle me-1"></i> <?= esc($kegiatan['nama']) ?></div>
  <div><i class="bi bi-calendar-event me-1"></i> <?= date('d-m-Y', strtotime($kegiatan['tanggal'])) ?></div>
  <div><i class="bi bi-tags me-1"></i> <?= esc($kegiatan['tags']) ?></div>
</div>

<hr>

<p><strong>Catatan:</p>
<form action="<?= site_url('kegiatan/simpan-catatan/' . $kegiatan['id']) ?>" method="post" id="formCatatan">
  <div class="mb-3">
    <textarea id="catatan" name="catatan" class="form-control"><?= htmlspecialchars_decode($kegiatan['catatan']) ?></textarea>
  </div>

  <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
  <div class="d-flex align-items-center gap-3">
    <button class="btn btn-success" type="submit">Simpan Catatan</button>
    <?php if (session()->getFlashdata('catatan_success')): ?>
      <span class="text-success" id="notifCatatan"><?= session('catatan_success') ?></span>
    <?php elseif (session()->getFlashdata('catatan_error')): ?>
      <span class="text-danger" id="notifCatatan"><?= session('catatan_error') ?></span>
    <?php endif ?>
  </div>
  <br>
  <?php endif ?>
</form>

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
    <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
    <form action="<?= site_url('kegiatan/upload/' . $kegiatan['id'] . '/dokumen') ?>" method="post" enctype="multipart/form-data" class="mb-3">
      <div class="input-group">
        <input type="file" name="lampiran" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx" required>
        <button class="btn btn-primary" type="submit">Unggah</button>
      </div>
    </form>
    <?php endif ?>
    <?php if (!empty($dokumen)): ?>
      <ul class="list-group">
        <?php foreach ($dokumen as $file): ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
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
                    <form action="<?= site_url('kegiatan/hapus-lampiran/' . $file['id']) ?>" method="post">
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
    <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
    <form action="<?= site_url('kegiatan/upload/' . $kegiatan['id'] . '/gambar') ?>" class="dropzone border rounded p-3 mb-3" id="dropzoneForm"></form>
    <?php endif ?>
    <div class="row">
      <?php foreach ($gambar as $img): ?>
        <div class="col-md-3 mb-3">
          <div class="card">
            <a href="<?= base_url('uploads/kegiatan/' . $img['nama_file']) ?>" target="">
              <img src="<?= base_url('uploads/kegiatan/' . $img['nama_file']) ?>" class="card-img-top img-thumbnail object-fit-cover fixed-height" alt="Gambar">
            </a>
            <div class="card-body p-2 text-center">
              <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
              <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapusGambar<?= $img['id'] ?>">
                <i class="bi bi-trash"></i> Hapus
              </button>
              <?php endif ?>  
              <div class="modal fade" id="modalHapusGambar<?= $img['id'] ?>" tabindex="-1">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <form action="<?= site_url('kegiatan/hapus-lampiran/' . $img['id']) ?>" method="post">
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
    <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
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
          <form action="<?= site_url('kegiatan/upload-audio/' . $kegiatan['id']) ?>" method="post" enctype="multipart/form-data" id="uploadForm" class="d-none">
            <input type="text" name="audioName" id="audioName" placeholder="Nama file audio (opsional)" class="form-control mb-2" >
            <input type="hidden" name="nama" id="uploadAudioName">
            <input type="file" name="audioBlob" id="audioBlob" hidden>
            <button type="submit" class="btn btn-primary w-100">💾 Simpan Rekaman</button>
          </form>
        </div>


      </div>

      <!-- Upload Audio Manual -->
      <div class="col-md-6">
        <h5>Upload Manual</h5>
        <form action="<?= site_url('kegiatan/upload/' . $kegiatan['id'] . '/audio') ?>" method="post" enctype="multipart/form-data">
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
    <ul class="list-group">
      <?php foreach ($audio as $a): ?>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <audio src="<?= base_url('uploads/kegiatan/' . $a['nama_file']) ?>" controls></audio>

          <div>
            <span><?= esc(basename($a['nama_file'])) ?></span>
            <button class="btn btn-sm btn-outline-success ms-2 btn-transkrip" data-id="<?= $a['id'] ?>" data-bs-toggle="modal" data-bs-target="#modalTranskrip">
              <i class="bi bi-translate"></i> Transkrip
            </button>
            <a href="<?= base_url('uploads/kegiatan/' . $a['nama_file']) ?>" class="btn btn-sm btn-outline-primary" download>
              <i class="bi bi-download"></i> Unduh
            </a>
            <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
            <button class="btn btn-sm btn-outline-danger ms-2" data-bs-toggle="modal" data-bs-target="#modalHapusAudio<?= $a['id'] ?>">
              <i class="bi bi-trash"></i> Hapus
            </button>
            <?php endif ?>
            <!-- modal hapus  -->
            <div class="modal fade" id="modalHapusAudio<?= $a['id'] ?>" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <form action="<?= site_url('kegiatan/hapus-lampiran/' . $a['id']) ?>" method="post">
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
    <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
    <form action="<?= site_url('kegiatan/upload/' . $kegiatan['id'] . '/video') ?>" method="post" enctype="multipart/form-data" class="mb-3">
      <div class="input-group">
        <input type="file" name="lampiran" class="form-control" accept="video/mp4,video/webm,video/x-matroska" required>
        <button class="btn btn-primary" type="submit">Unggah Video</button>
      </div>
    </form>
    <?php endif ?>

    <?php if (!empty($video)): ?>
      <div class="row">
        <?php foreach ($video as $vid): ?>
          <div class="col-md-6 mb-3">
            <div class="card">
              <video controls class="w-100">
                <source src="<?= base_url('uploads/kegiatan/' . $vid['nama_file']) ?>" type="video/mp4">
                Browser tidak mendukung video.
              </video>
              <div class="card-body text-center">
                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $vid['id'] ?>"><i class="bi bi-trash"></i> Hapus</button>
              </div>
            </div>
          </div>

          <!-- Modal Hapus -->
          <div class="modal fade" id="modalHapus<?= $vid['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
              <div class="modal-content">
                <form action="<?= site_url('kegiatan/hapus-lampiran/' . $vid['id']) ?>" method="post">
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
  // flash pesan simpan catatan
  setTimeout(() => {
    const notif = document.getElementById('notifCatatan');
    if (notif) notif.style.display = 'none';
  }, 3000); // Hilang dalam 3 detik

  //audio record
  document.addEventListener('DOMContentLoaded', () => {
    let mediaRecorder;
    let audioChunks = [];

    const startBtn = document.getElementById('startRecord');
    const stopBtn = document.getElementById('stopRecord');
    const timerEl = document.getElementById('timer');
    const audioInput = document.getElementById('audioBlob');
    const audioPreview = document.getElementById('recordedAudio');
    const audioNameInput = document.getElementById('uploadAudioName');
    const uploadForm = document.getElementById('uploadForm');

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

        audioNameInput.value = document.getElementById('audioName').value || 'rekaman';
        uploadForm.classList.remove('d-none');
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
  // transkripsi audio 
document.querySelectorAll('.btn-transkrip').forEach(button => {
  button.addEventListener('click', function () {
    const id = this.getAttribute('data-id');
    const transkripText = document.getElementById('transkripText');
    const transkripLoading = document.getElementById('transkripLoading');

    transkripText.classList.add('d-none');
    transkripLoading.classList.remove('d-none');
    transkripText.textContent = '';

    fetch(`<?= site_url('kegiatan/transkrip-audio/') ?>${id}`)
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
});
</script>

<?= $this->endSection() ?>
