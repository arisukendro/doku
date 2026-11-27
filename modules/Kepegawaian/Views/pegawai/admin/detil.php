<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>
<?php helper('pegawai'); ?>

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
</style>

<div class="sm-head d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
  <div>
    <h5 class="mb-1 d-inline-flex align-items-center gap-2">
      <i class="bi bi-people"></i>
      <span>Daftar Pegawai</span>
    </h5>
    <small class="sm-head-sub">Detail profil dan riwayat pegawai</small>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= site_url('admin/pegawai') ?>" class="btn btn-light">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  </div>
</div>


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
        <span class="me-3">
          <i class="bi bi-person-badge"></i> <?= ucfirst($pegawai['kelompok']) ?>
        </span>

        <span class="me-3">
          <i class="bi bi-briefcase"></i> <?= esc($pegawai['nama_jabatan'] ?? '-') ?>
        </span>

        <span class="me-3">
          <i class="bi bi-diagram-3"></i> <?= esc($pegawai['nama_unit'] ?? '-') ?>
        </span>

        <?php if (!empty($pegawai['jenis_kepegawaian'])): ?>
          <span class="me-3">
            <i class="bi bi-award"></i> <?= esc($pegawai['jenis_kepegawaian']) ?>
          </span>
        <?php endif ?>

        <?php if (!empty($plt_aktif)): ?>
          <?php foreach ($plt_aktif as $pltLabel): ?>
            <span class="badge bg-warning text-dark me-1">
              <i class="bi bi-person-badge me-1"></i><?= esc($pltLabel) ?>
            </span>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

    </div>

  </div>

  <div>
    <?php if (in_array(session('level'), ['admin', 'operator','super']) || $pegawai['id'] == session('pegawai_id')): ?>
      <a href="<?= site_url('admin/pegawai/form/' . $pegawai['id']) ?>" class="btn btn-sm btn-outline-primary">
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
    <tr>
      <th>Atasan Langsung</th>
      <td>
        <?php if (!empty($atasan_langsung) && ($atasan_langsung['status'] ?? '') === 'found'): ?>
          <a href="<?= site_url('admin/pegawai/detil/' . (int) $atasan_langsung['id']) ?>" class="fw-semibold text-decoration-none">
            <?= esc(nama_lengkap_pegawai($atasan_langsung)) ?>
          </a>
          <?php if (!empty($atasan_langsung['is_plt'])): ?>
            <span class="badge bg-warning text-dark ms-1"><?= esc($atasan_langsung['jenis_plt'] ?: 'Plt') ?>.</span>
          <?php endif; ?>
          <div class="small text-muted">
            <?= esc($atasan_langsung['jabatan_label'] ?? '-') ?><?= !empty($atasan_langsung['unit_label']) ? ' — ' . esc($atasan_langsung['unit_label']) : '' ?>
          </div>
        <?php elseif (!empty($atasan_langsung) && ($atasan_langsung['status'] ?? '') === 'kosong'): ?>
          <span class="badge bg-warning text-dark">Posisi Atasan Kosong</span>
          <span class="small text-muted ms-1">
            (<?= esc($atasan_langsung['jabatan_label'] ?? '-') ?><?= !empty($atasan_langsung['unit_label']) ? ' — ' . esc($atasan_langsung['unit_label']) : '' ?>)
          </span>
          <a href="<?= site_url('admin/pengaturan-struktur') ?>" class="small ms-2">Atur Plt./Struktur</a>
        <?php elseif (!empty($atasan_langsung) && ($atasan_langsung['status'] ?? '') === 'puncak'): ?>
          <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Puncak Struktur</span>
        <?php else: ?>
          <span class="text-muted fst-italic">Belum dipetakan di Pengaturan Struktur</span>
          <a href="<?= site_url('admin/pengaturan-struktur') ?>" class="small ms-2">Atur Struktur</a>
        <?php endif; ?>
      </td>
    </tr>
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
      <div class="mb-3">
        <h5 class="fw-semibold">📝 Riwayat Cuti</h5>
      </div>

      <?php if (!empty($riwayat_cuti)): ?>
        <div class="table-responsive">
          <table class="table table-sm table-striped align-middle">
            <thead class="table-light">
              <tr>
                <th>#</th><th>Jenis Cuti</th><th>Tanggal</th><th>Status</th>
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
                  <?php if (!empty($b['path'])): ?>
                    <a href="<?= base_url($b['path']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary me-1"><i class="bi bi-eye"></i></a>
                  <?php else: ?>
                    <span class="text-muted small">Berkas tidak tersedia</span>
                  <?php endif; ?>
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
