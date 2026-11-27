<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>
<?php helper('pegawai'); ?>


<!-- Profil Pegawai -->
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
  <div class="d-flex gap-4 align-items-center">
    <?php if (!empty($pegawai['foto'])): ?>
      <img src="<?= base_url('uploads/foto_pegawai/' . $pegawai['foto']) ?>" 
           class="shadow-sm border rounded" 
           style="width: 100px; height: 100px; object-fit: cover;">
    <?php endif ?>

    <div>
      <h4 class="mb-1 fw-semibold"><?= esc(nama_lengkap_pegawai($pegawai)) ?></h4>
      <div class="text-muted small">
        <div><i class="bi bi-person-badge"></i> <?= ucfirst($pegawai['kelompok']) ?></div>
        <div><i class="bi bi-briefcase"></i> <?= esc($pegawai['nama_jabatan'] ?? '-') ?></div>
        <div><i class="bi bi-diagram-3"></i> <?= esc($pegawai['nama_unit'] ?? '-') ?></div>
          <?= isset($pegawai['jenis_kepegawaian']) && $pegawai['jenis_kepegawaian'] !== '' 
      ? '<div><i class="bi bi-award"></i> ' . esc($pegawai['jenis_kepegawaian']) . '</div>' 
      : '' ?>

      </div>
    </div>
  </div>

  <div>
    <?php if (in_array(session('level'), ['admin', 'operator']) || $pegawai['id'] == session('pegawai_id')): ?>
      <a href="<?= site_url('pegawai/form/' . $pegawai['id']) ?>" class="btn btn-sm btn-outline-primary">
        <i class="bi bi-pencil-square"></i> Edit Profil
      </a>
    <?php endif ?>
  </div>
</div>

<!-- Biodata -->
<div class="bg-white border rounded shadow-sm p-4 mb-4">
  <h5 class="fw-semibold mb-3">Biodata Pegawai</h5>
  <table class="table table-borderless mb-0">
    <tr><th style="width: 200px;">NIP</th><td><?= esc($pegawai['nip']) ?></td></tr>
    <tr><th>Jenis Kelamin</th><td><?= $pegawai['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td></tr>
    <tr><th>Tempat / Tgl Lahir</th><td><?= esc($pegawai['tempat_lahir']) ?> / <?= date('d-m-Y', strtotime($pegawai['tanggal_lahir'])) ?></td></tr>
    <tr><th>Email</th><td><?= esc($pegawai['email']) ?></td></tr>
    <tr><th>No HP</th><td><?= esc($pegawai['no_hp']) ?></td></tr>
  </table>
</div>

<!-- Tabs -->
<ul class="nav nav-tabs mb-4" id="riwayatTabs" role="tablist">
  <?php
    $tabs = [
      ['id' => 'sk', 'label' => '📄 SK'],
      ['id' => 'pendidikan', 'label' => '🎓 Pendidikan'],
      ['id' => 'pelatihan', 'label' => '📚 Pelatihan'],
      ['id' => 'cuti', 'label' => '📝 Cuti'],
      ['id' => 'berkas', 'label' => '📎 Berkas Lain'],
    ];
    foreach ($tabs as $i => $t):
  ?>
    <li class="nav-item" role="presentation">
      <button class="nav-link <?= $i === 0 ? 'active' : '' ?>" id="<?= $t['id'] ?>-tab"
              data-bs-toggle="tab" data-bs-target="#tab-<?= $t['id'] ?>"
              type="button" role="tab"><?= $t['label'] ?></button>
    </li>
  <?php endforeach ?>
</ul>

<div class="tab-content" id="riwayatTabsContent">

  <!-- SK -->
  <div class="tab-pane fade show active" id="tab-sk" role="tabpanel">
    <div class="bg-white border rounded shadow-sm p-4 mb-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-semibold">📄 Riwayat SK Pegawai</h5>
        <?php if (in_array(session('level'), ['admin', 'operator']) || $pegawai['id'] == session('pegawai_id')): ?>
          <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalTambahSk">
            <i class="bi bi-plus-circle"></i> Tambah SK
          </button>
        <?php endif ?>
      </div>

      <?php if (!empty($riwayat_sk)): ?>
        <div class="table-responsive">
          <table class="table table-sm table-striped align-middle">
            <thead class="table-light">
              <tr>
                <th>#</th><th>Judul SK</th><th>Tanggal</th><th>Berkas</th><th>Masa Kerja</th><th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($riwayat_sk as $i => $rs): ?>
                <tr>
                  <td><?= $i + 1 ?></td>
                  <td><?= esc($rs['judul_sk']) ?></td>
                  <td><?= date('d-m-Y', strtotime($rs['tanggal_sk'])) ?></td>
                  <td><?php if ($rs['berkas']): ?><a href="<?= base_url('uploads/sk/' . $rs['berkas']) ?>" target="_blank">📄</a><?php endif ?></td>
                  <td><?= $rs['masa_kerja_tahun'].' th '.$rs['masa_kerja_bulan'].' bln' ?></td>
                  <td class="text-center">
                    <button class="btn btn-sm btn-outline-warning me-1" onclick='editSk(<?= json_encode($rs) ?>)'><i class="bi bi-pencil-square"></i></button>
                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapusSk" data-id="<?= $rs['id'] ?>" data-nama="<?= esc($rs['judul_sk']) ?>"><i class="bi bi-trash"></i></button>
                  </td>
                </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="text-muted fst-italic">Belum ada data SK.</div>
      <?php endif ?>
    </div>
  </div>

  <!-- Pendidikan -->
  <div class="tab-pane fade" id="tab-pendidikan" role="tabpanel">
    <div class="bg-white border rounded shadow-sm p-4 mb-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-semibold">🎓 Riwayat Pendidikan</h5>
        <?php if (in_array(session('level'), ['admin', 'operator']) || $pegawai['id'] == session('pegawai_id')): ?>
          <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalTambahPendidikan">
            <i class="bi bi-plus-circle"></i> Tambah Pendidikan
          </button>
        <?php endif ?>
      </div>

      <?php if (!empty($riwayat_pendidikan)): ?>
        <div class="table-responsive">
          <table class="table table-sm table-striped align-middle">
            <thead class="table-light">
              <tr>
                <th>#</th><th>Tingkat</th><th>Instansi</th><th>Jurusan</th><th>Tahun</th><th>Ijazah</th><th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($riwayat_pendidikan as $i => $rp): ?>
                <tr>
                  <td><?= $i + 1 ?></td>
                  <td><?= esc($rp['tingkat']) ?></td>
                  <td><?= esc($rp['nama_instansi']) ?></td>
                  <td><?= esc($rp['jurusan']) ?></td>
                  <td><?= esc($rp['tahun_lulus']) ?></td>
                  <td><?php if ($rp['berkas']): ?><a href="<?= base_url('uploads/ijasah/' . $rp['berkas']) ?>" target="_blank">📄</a><?php endif ?></td>
                  <td class="text-center">
                    <button class="btn btn-sm btn-outline-warning me-1" onclick='editPendidikan(<?= json_encode($rp) ?>)'><i class="bi bi-pencil-square"></i></button>
                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapusPendidikan" data-id="<?= $rp['id'] ?>" data-nama="<?= esc($rp['tingkat'].' - '.$rp['nama_instansi']) ?>"><i class="bi bi-trash"></i></button>
                  </td>
                </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="text-muted fst-italic">Belum ada data pendidikan.</div>
      <?php endif ?>
    </div>
  </div>

  <!-- Pelatihan -->
  <div class="tab-pane fade" id="tab-pelatihan" role="tabpanel">
    <div class="bg-white border rounded shadow-sm p-4 mb-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-semibold">📚 Riwayat Pelatihan</h5>
        <?php if (in_array(session('level'), ['admin', 'operator']) || $pegawai['id'] == session('pegawai_id')): ?>
          <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalTambahPelatihan">
            <i class="bi bi-plus-circle"></i> Tambah Pelatihan
          </button>
        <?php endif ?>
      </div>

      <?php if (!empty($riwayat_pelatihan)): ?>
        <div class="table-responsive">
          <table class="table table-sm table-striped align-middle">
            <thead class="table-light">
              <tr>
                <th>#</th><th>Nama</th><th>Penyelenggara</th><th>Tahun</th><th>Sertifikat</th><th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($riwayat_pelatihan as $i => $rp): ?>
                <tr>
                  <td><?= $i + 1 ?></td>
                  <td><?= esc($rp['nama_pelatihan']) ?></td>
                  <td><?= esc($rp['penyelenggara']) ?></td>
                  <td><?= esc($rp['tahun']) ?></td>
                  <td><?php if ($rp['berkas']): ?><a href="<?= base_url('uploads/sertifikat/' . $rp['berkas']) ?>" target="_blank">📄</a><?php endif ?></td>
                  <td class="text-center">
                    <button class="btn btn-sm btn-outline-warning me-1" onclick='editPelatihan(<?= json_encode($rp) ?>)'><i class="bi bi-pencil-square"></i></button>
                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapusPelatihan" data-id="<?= $rp['id'] ?>" data-nama="<?= esc($rp['nama_pelatihan']) ?>"><i class="bi bi-trash"></i></button>
                  </td>
                </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="text-muted fst-italic">Belum ada data pelatihan.</div>
      <?php endif ?>
    </div>
  </div>

  <!-- Cuti -->
  <div class="tab-pane fade" id="tab-cuti" role="tabpanel">
    <div class="bg-white border rounded shadow-sm p-4 mb-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-semibold">📝 Riwayat Cuti</h5>
        <?php if (in_array(session('level'), ['admin', 'operator']) || $pegawai['id'] == session('pegawai_id')): ?>
          <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalTambahCuti" <?= empty($pegawai['atasan_id']) ? 'disabled' : '' ?>>
            <i class="bi bi-plus-circle"></i> Tambah Cuti
          </button>
        <?php endif ?>
      </div>

      <?php if (empty($pegawai['atasan_id'])): ?>
        <div class="alert alert-warning small d-flex align-items-center">
          <i class="bi bi-exclamation-triangle me-2"></i> 
          Atasan Langsung belum diisi. Lengkapi profil untuk mengajukan cuti.
        </div>
      <?php endif ?>

      <?php if (!empty($riwayat_cuti)): ?>
        <div class="table-responsive">
          <table class="table table-sm table-striped align-middle">
            <thead class="table-light">
              <tr>
                <th>#</th><th>Jenis Cuti</th><th>Tanggal</th><th>Status</th><th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($riwayat_cuti as $i => $rc): ?>
                <?php
                  $jenisCuti = $rc['jenis_cuti'] ?? ($rc['nama_jenis_cuti'] ?? ('Jenis #' . ($rc['jenis_cuti_id'] ?? '-')));
                  $statusAtasan = $rc['status_atasan'] ?? null;
                  $statusPejabat = $rc['status_pejabat'] ?? ($rc['status'] ?? null);
                  $fileCuti = $rc['berkas'] ?? ($rc['berkas_lampiran'] ?? null);
                ?>
                <tr>
                  <td><?= $i + 1 ?></td>
                  <td><?= esc($jenisCuti) ?></td>
                  <td><?= date('d-m-Y', strtotime($rc['tanggal_mulai'])) ?> s/d <?= date('d-m-Y', strtotime($rc['tanggal_selesai'])) ?></td>
                  <td>
                    <?php if ($statusPejabat === 'Disetujui'): ?>
                      <span class="badge bg-success">Disetujui</span>
                    <?php elseif ($statusAtasan === 'Menunggu'): ?>
                      <span class="badge bg-warning text-dark">Menunggu Atasan</span>
                    <?php else: ?>
                      <span class="badge bg-secondary"><?= esc($statusPejabat ?? '-') ?></span>
                    <?php endif ?>
                  </td>
                  <td class="text-center">
                    <a href="<?= site_url('riwayatcuti/detail/'.$rc['id']) ?>" target="_blank" class="btn btn-sm btn-outline-info me-1"><i class="bi bi-eye"></i></a>
                    <?php if (!empty($fileCuti)): ?><a href="<?= base_url('uploads/cuti/' . $fileCuti) ?>" target="_blank" class="btn btn-sm btn-outline-secondary me-1"><i class="bi bi-file-earmark-pdf"></i></a><?php endif ?>
                    <button class="btn btn-sm btn-outline-warning me-1" onclick='editCuti(<?= json_encode($rc) ?>)'><i class="bi bi-pencil-square"></i></button>
                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapusCuti" data-id="<?= $rc['id'] ?>" data-label="<?= esc($jenisCuti) ?>"><i class="bi bi-trash"></i></button>
                  </td>
                </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="text-muted fst-italic">Belum ada data cuti.</div>
      <?php endif ?>
    </div>
  </div>

  <!-- Berkas -->
  <div class="tab-pane fade" id="tab-berkas" role="tabpanel">
    <div class="bg-white border rounded shadow-sm p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-semibold">📎 Berkas Pegawai</h5>
        <?php if (in_array(session('level'), ['admin', 'operator']) || $pegawai['id'] == session('pegawai_id')): ?>
          <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalUpload">
            <i class="bi bi-upload"></i> Upload Berkas
          </button>
        <?php endif ?>
      </div>

      <?php if (!empty($berkas)): ?>
        <div class="table-responsive">
          <table class="table table-sm table-striped align-middle">
            <thead class="table-light">
              <tr><th>#</th><th>Nama</th><th>Jenis</th><th>File</th><th>Upload</th></tr>
            </thead>
            <tbody>
              <?php foreach ($berkas as $i => $b): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td><?= esc($b['nama']) ?></td>
                <td><?= esc(ucfirst($b['jenis_berkas'])) ?></td>
                <td>
                  <a href="<?= base_url($b['path']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary me-1"><i class="bi bi-eye"></i></a>
                  <button class="btn btn-sm btn-outline-danger btnHapusBerkas" data-bs-toggle="modal" data-bs-target="#modalHapusBerkas" data-id="<?= $b['id'] ?>" data-nama="<?= esc($b['nama']) ?>"><i class="bi bi-trash"></i></button>
                </td>
                <td><?= date('d-m-Y H:i', strtotime($b['created_at'])) ?></td>
              </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="text-muted fst-italic">Belum ada berkas diunggah.</div>
      <?php endif ?>
    </div>
  </div>
</div>

<!-- Include Semua Modal -->
<?= $this->include('Modules\Kepegawaian\Views\pegawai\_modal_riwayat_sk') ?>
<?= $this->include('Modules\Kepegawaian\Views\pegawai\_modal_riwayat_pendidikan') ?>
<?= $this->include('Modules\Kepegawaian\Views\pegawai\_modal_riwayat_pelatihan') ?>
<?= $this->include('Modules\Kepegawaian\Views\pegawai\_modal_riwayat_cuti') ?>
<?= $this->include('Modules\Kepegawaian\Views\pegawai\_modal_berkas') ?>

<?= $this->endSection() ?>
