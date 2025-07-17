<?= $this->extend('layout/master') ?>
<?= $this->section('content') ?>

<a href="<?= site_url('suratmasuk') ?>" class="btn btn-secondary mb-3">
  <i class="bi bi-arrow-left-circle"></i> Kembali ke Daftar 
</a>

<!-- Judul surat -->
<div class="mb-4">
  <h4 class="mb-3"><?= esc($surat['perihal']) ?></h4>

  <?php if ($surat['berkas']) : ?>
    <a href="<?= base_url('uploads/surat_masuk/' . $surat['berkas']) ?>" class="btn btn-outline-success btn-sm mb-3 float-end" target="_blank">
      <i class="bi bi-download"></i> Unduh Berkas
    </a>
  <?php endif ?>

  <div class="row text-muted">
    <div class="col-md-6 mb-2">
      <i class="bi bi-person-fill"></i> <strong>Pengirim:</strong> <?= esc($surat['pengirim']) ?>
    </div>
    <div class="col-md-6 mb-2">
      <i class="bi bi-hash"></i> <strong>Nomor Surat:</strong> <?= esc($surat['nomor_surat']) ?>
    </div>
    <div class="col-md-6 mb-2">
      <i class="bi bi-calendar-event"></i> <strong>Tanggal Surat:</strong> <?= date('d-m-Y', strtotime($surat['tanggal_surat'])) ?>
    </div>
    <div class="col-md-6 mb-2">
      <i class="bi bi-inbox"></i> <strong>Tanggal Diterima:</strong> <?= date('d-m-Y', strtotime($surat['tanggal_diterima'])) ?>
    </div>
    <div class="col-md-6 mb-2">
      <i class="bi bi-tags"></i> <strong>Tags:</strong> <?= esc($surat['tags']) ?: '-' ?>
    </div>
  </div>
</div>

<!-- Tabs -->
<ul class="nav nav-tabs mb-3" id="tabsSurat" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="tab-disposisi" data-bs-toggle="tab" data-bs-target="#disposisiTab" type="button" role="tab">
      <i class="bi bi-share-fill"></i> Disposisi
    </button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="tab-preview" data-bs-toggle="tab" data-bs-target="#previewTab" type="button" role="tab">
      <i class="bi bi-file-earmark-pdf"></i> Preview Berkas
    </button>
  </li>
</ul>

<div class="tab-content" id="tabsSuratContent">
  <!-- TAB Disposisi -->
  <div class="tab-pane fade show active" id="disposisiTab" role="tabpanel">

    <!-- Form Disposisi -->
    <!-- Form Tambah Disposisi -->
    <?php
    $userLevel = session('level');
    $userId    = session('id');
    ?>

    <?php if (in_array($userLevel, ['admin', 'operator', 'pejabat'])): ?>
      <form action="<?= site_url('suratmasuk/disposisi/' . $surat['id']) ?>" method="post" class="mb-4">
        <?= csrf_field() ?>

        <div class="row g-3 align-items-center">

          <?php if (in_array(session('level'), ['admin', 'operator']) ): ?>
            <div class="col-md-4">
              <label>Disposisi Dari (Pejabat):</label>
              <select name="dari_user_id" class="form-select select2" required>
                <option value="">-- Pilih Pejabat --</option>
                <?php foreach ($users as $u): ?>
                  <?php if (in_array($u['level'], ['pimpinan', 'pejabat'])): ?>
                    <option value="<?= $u['id'] ?>"><?= esc($u['nama']) ?> (<?= esc($u['jabatan']) ?>)</option>
                  <?php endif ?>
                <?php endforeach ?>
              </select>
            </div>
          <?php else: ?>
            <input type="hidden" name="dari_user_id" value="<?= session('user_id') ?>">
          <?php endif ?>

          <div class="col-md-4">
            <label>Tujuan:</label>
            <select name="ke_user_id" class="form-select select2" required>
              <option value="">-- Pilih Penerima --</option>
              <?php foreach ($users as $u): ?>
                <?php if (in_array($u['level'], ['pimpinan', 'pejabat']) && $u['id'] != session('user_id')): ?>
                  <option value="<?= $u['id'] ?>"><?= esc($u['nama']) ?> (<?= esc($u['jabatan']) ?>)</option>
                <?php endif ?>
              <?php endforeach ?>
            </select>
          </div>

          <div class="col-md-3">
            <label>Catatan:</label>
            <input type="text" name="catatan" class="form-control" required>
          </div>

          <div class="col-md-1">
            <label>&nbsp;</label>
            <button class="btn btn-primary w-100">Kirim</button>
          </div>
        </div>
      </form>

    <?php else: ?>
      <div class="alert alert-secondary">Anda tidak memiliki akses untuk mengisi disposisi.</div>
    <?php endif ?>


    <!-- Tabel Disposisi -->
    <?php if ($disposisi): ?>
      <div class="table-responsive">
        <table class="table table-bordered table-sm">
          <thead class="table-light">
            <tr>
              <th>Dari</th>
              <th>Ke</th>
              <th>Catatan</th>
              <th>Waktu</th>
              <th>Aksi</th>
            </tr>
          </thead>

          <tbody>
            <?php foreach ($disposisi as $d): ?>
              <tr>
                <td>
                  <strong><?= esc($d['dari_nama']) ?></strong><br>
                  <small class="text-muted"><?= esc($d['dari_jabatan']) ?></small>
                </td>
                <td>
                  <strong><?= esc($d['ke_nama']) ?></strong><br>
                  <small class="text-muted"><?= esc($d['ke_jabatan']) ?></small>
                </td>
                <td><?= esc($d['catatan']) ?></td>
                <td><small><?= date('d/m/Y H:i', strtotime($d['created_at'])) ?></small></td>
                <td class="text-center">
                  <?php if ($d['dari_user_id'] == session('user_id') || (in_array(session('level'), ['admin', 'operator']) )) : ?>
                    <a href="<?= site_url('suratmasuk/hapusdisposisi/' . $d['id']) ?>" class="text-danger ms-2" onclick="return confirm('Yakin ingin menghapus disposisi ini?')">
                      <i class="bi bi-trash"></i>
                    </a>
                  <?php endif ?>
                </td>

              </tr>
            <?php endforeach ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="alert alert-secondary">Belum ada disposisi.</div>
    <?php endif ?>

  </div>

  <!-- TAB Preview -->
  <div class="tab-pane fade" id="previewTab" role="tabpanel">
    <?php if ($surat['berkas']) : ?>
      <div class="ratio ratio-4x3">
        <iframe src="<?= base_url('uploads/surat_masuk/' . $surat['berkas']) ?>" frameborder="0"></iframe>
      </div>
    <?php else: ?>
      <div class="alert alert-warning">Tidak ada berkas untuk ditampilkan.</div>
    <?php endif ?>
  </div>
</div>




<?= $this->endSection() ?>


