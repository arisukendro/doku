<?= $this->extend('layout/kepegawaian') ?>
<?= $this->section('content_kepegawaian') ?>
<?= view('layout/flash') ?>

<a href="<?= site_url('pegawai') ?>" class="btn btn-secondary mb-3">
  <i class="bi bi-arrow-left-circle"></i> Kembali ke Daftar 
</a>

<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
  <!-- Kiri: Foto dan Data Pegawai -->
  <div class="d-flex gap-4 align-items-center">
    <?php if (!empty($pegawai['foto'])): ?>
      <img src="<?= base_url('uploads/foto_pegawai/' . $pegawai['foto']) ?>" 
           class="rounded shadow" 
           style="width: 100px; height: 100px; object-fit: cover; border-radius: 10px;">
    <?php endif ?>

    <div>
      <h4 class="mb-1"><?= esc($pegawai['nama']) ?></h4>
      <div class="text-muted small">
        <div><i class="bi bi-person-badge"></i> <?= ucfirst($pegawai['kelompok']) ?></div>
        <div><i class="bi bi-briefcase"></i> <?= esc($jabatan_nama) ?></div>
        <div><i class="bi bi-diagram-3"></i> <?= esc($divisi_nama) ?></div>
        <div><i class="bi bi-award"></i> <?= $pegawai['jenis_kepegawaian'] ?></div>
      </div>
    </div>
  </div>

  <!-- Kanan: Tombol Edit -->
  <div>
    <a href="<?= site_url('pegawai/form/' . $pegawai['id']) ?>" class="btn btn-sm btn-outline-primary">
      <i class="bi bi-pencil-square"></i> Edit Profil
    </a>
  </div>
</div>



<div class="bg-light p-4 rounded mb-4">
  <h5>Biodata</h5>
  <table class="table table-borderless mb-0">
    <tr><th>NIP</th><td><?= esc($pegawai['nip']) ?></td></tr>
    <tr><th>Jenis Kelamin</th><td><?= $pegawai['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td></tr>
    <tr><th>Tempat / Tgl Lahir</th><td><?= esc($pegawai['tempat_lahir']) ?> / <?= date('d-m-Y', strtotime($pegawai['tanggal_lahir'])) ?></td></tr>
    <tr><th>Email</th><td><?= esc($pegawai['email']) ?></td></tr>
    <tr><th>No HP</th><td><?= esc($pegawai['no_hp']) ?></td></tr>
  </table>
</div>

<div class="bg-light p-4 rounded">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5>Berkas Pegawai</h5>
    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalUpload">
      <i class="bi bi-upload"></i> Upload Berkas
    </button>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-sm">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Jenis</th>
          <th>File</th>
          <th>Upload</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($berkas as $i => $b): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= esc($b['nama']) ?></td>
          <td><?= esc(ucfirst($b['jenis_berkas'])) ?></td>
          <td>
            <a href="<?= base_url($b['path']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-eye"></i>
            </a>
                <button 
                    class="btn btn-sm btn-outline-danger btnHapusBerkas" 
                    data-bs-toggle="modal" 
                    data-bs-target="#modalHapusBerkas"
                    data-id="<?= $b['id'] ?>" 
                    data-nama="<?= esc($b['nama']) ?>"
                    >
                    <i class="bi bi-trash"></i>
                </button>

            </td>

          <td><?= date('d-m-Y H:i', strtotime($b['created_at'])) ?></td>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Upload -->
<div class="modal fade" id="modalUpload" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('pegawai/upload') ?>" enctype="multipart/form-data" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="pegawai_id" value="<?= $pegawai['id'] ?>">
      <div class="modal-header">
        <h5 class="modal-title">Upload Berkas Pegawai</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Nama Berkas</label>
          <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Jenis Berkas</label>
          <select name="jenis_berkas" class="form-select" required>
            <option value="ijazah">Ijazah</option>
            <option value="sk">SK</option>
            <option value="sertifikat">Sertifikat</option>
            <option value="foto">Foto</option>
            <option value="lainnya">Lainnya</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">File (PDF, JPG, PNG)</label>
          <input type="file" name="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary">Upload</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Hapus Berkas -->
<div class="modal fade" id="modalHapusBerkas" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="" class="modal-content" id="formHapusBerkas">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title">Hapus Berkas</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Yakin ingin menghapus berkas berikut?</p>
        <div class="fw-bold" id="namaBerkas"></div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-danger">Hapus</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  // Modal Hapus Berkas
  const modal = document.getElementById('modalHapusBerkas');
  modal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const nama = button.getAttribute('data-nama');

    document.getElementById('namaBerkas').textContent = nama;
    document.getElementById('formHapusBerkas').action = `<?= site_url('pegawai/delete-berkas') ?>/${id}`;
  });
</script>
<?= $this->endSection() ?>
