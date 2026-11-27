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
  .profil-table-wrap {
    background: #f8f9fa;
    border-radius: .5rem;
    padding: 1rem;
    box-shadow: 0 .125rem .25rem rgba(0,0,0,.075);
  }
  .profil-identity-card {
    background: #fff;
    border: 1px solid #e7edf7;
    border-radius: .75rem;
    padding: 1rem;
    box-shadow: 0 .125rem .25rem rgba(0,0,0,.05);
  }
  .profil-bio-section {
    min-width: 0;
  }
  .profil-bio-title {
    font-size: .95rem;
    font-weight: 600;
    color: #1f2f46;
    margin-bottom: .45rem;
  }
  .profil-photo {
    width: 104px;
    height: 104px;
    object-fit: cover;
    border-radius: .65rem;
    border: 1px solid #dce5f2;
    background: #f3f6fb;
  }
  .profil-name {
    font-size: 1.15rem;
    font-weight: 700;
    color: #1f2f46;
    line-height: 1.25;
  }
  .profil-meta-list {
    margin-top: .35rem;
    display: grid;
    gap: .22rem;
  }
  .profil-meta-item {
    font-size: .92rem;
    color: #49586d;
  }
  .profil-meta-item i {
    width: 1rem;
    margin-right: .35rem;
    color: #1b6ec2;
  }
  .profil-compact-grid {
    display: grid;
    grid-template-columns: minmax(300px, 1fr) minmax(320px, 1.2fr);
    gap: 1rem;
    align-items: start;
  }
  .profil-bio-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: .55rem .85rem;
  }
  .profil-bio-item {
    background: #f8fbff;
    border: 1px solid #e4ecf7;
    border-radius: .55rem;
    padding: .45rem .6rem;
  }
  .profil-bio-item.wide {
    grid-column: 1 / -1;
  }
  .profil-bio-key {
    display: block;
    font-size: .72rem;
    color: #64748b;
    margin-bottom: .08rem;
    text-transform: uppercase;
    letter-spacing: .02em;
  }
  .profil-bio-val {
    font-size: .9rem;
    color: #1f2f46;
    line-height: 1.3;
    word-break: break-word;
  }
  @media (max-width: 991.98px) {
    .profil-compact-grid {
      grid-template-columns: 1fr;
    }
  }
  @media (max-width: 575.98px) {
    .profil-bio-grid {
      grid-template-columns: 1fr;
    }
  }
</style>

<div class="sm-head d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
  <div>
    <h5 class="mb-1 d-inline-flex align-items-center gap-2">
      <i class="bi bi-person-badge"></i>
      <span>Profil Pegawai</span>
    </h5>
    <div class="sm-head-sub small">Informasi pribadi, jabatan, dan riwayat kepegawaian.</div>
  </div>
  <div>
    <?php if (!in_array(session('level'), ['admin', 'operator']) || $pegawai['id'] == session('pegawai_id')): ?>
      <a href="<?= site_url('/form-pegawai' ) ?>" class="btn btn-light">
        <i class="bi bi-pencil-square"></i> Edit Profil
      </a>
    <?php endif ?>
  </div>
</div>

<!-- Profil Pegawai -->
<?php
  $fotoProfil = !empty($pegawai['foto'])
    ? base_url('uploads/foto_pegawai/' . $pegawai['foto'])
    : base_url('assets/images/avatar.png');
$kelompokLabel = ucfirst((string) ($pegawai['kelompok'] ?? '-'));
$jabatanLabel = (string) ($jabatan_nama ?? $pegawai['nama_jabatan'] ?? '-');
$divisiLabel = (string) ($divisi_nama ?? $pegawai['nama_unit'] ?? '-');
$jenisLabel = trim((string) ($pegawai['jenis_kepegawaian'] ?? ''));
$tanggalLahir = !empty($pegawai['tanggal_lahir']) ? date('d-m-Y', strtotime($pegawai['tanggal_lahir'])) : '-';
?>
<div class="profil-identity-card mb-4">
  <div class="profil-compact-grid">
    <div class="d-flex flex-wrap align-items-center gap-3">
      <img src="<?= esc($fotoProfil) ?>" alt="Foto Pegawai" class="profil-photo">
      <div>
        <div class="profil-name"><?= esc(nama_lengkap_pegawai($pegawai)) ?></div>
        <div class="profil-meta-list">
          <div class="profil-meta-item"><i class="bi bi-person-badge"></i><?= esc($kelompokLabel) ?></div>
          <div class="profil-meta-item"><i class="bi bi-briefcase"></i><?= esc($jabatanLabel) ?></div>
          <div class="profil-meta-item"><i class="bi bi-diagram-3"></i><?= esc($divisiLabel) ?></div>
          <?php if ($jenisLabel !== ''): ?>
            <div class="profil-meta-item"><i class="bi bi-award"></i><?= esc($jenisLabel) ?></div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="profil-bio-section">
      <div class="profil-bio-title">Biodata Pegawai</div>
      <div class="profil-bio-grid">
        <div class="profil-bio-item">
          <span class="profil-bio-key">NIP</span>
          <div class="profil-bio-val"><?= esc($pegawai['nip']) ?></div>
        </div>
        <div class="profil-bio-item">
          <span class="profil-bio-key">Jenis Kelamin</span>
          <div class="profil-bio-val"><?= $pegawai['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></div>
        </div>
        <div class="profil-bio-item wide">
          <span class="profil-bio-key">Tempat / Tgl Lahir</span>
          <div class="profil-bio-val"><?= esc($pegawai['tempat_lahir']) ?> / <?= esc($tanggalLahir) ?></div>
        </div>
        <div class="profil-bio-item">
          <span class="profil-bio-key">Email</span>
          <div class="profil-bio-val"><?= esc($pegawai['email']) ?></div>
        </div>
        <div class="profil-bio-item">
          <span class="profil-bio-key">No HP</span>
          <div class="profil-bio-val"><?= esc($pegawai['no_hp']) ?></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Tabs -->
<ul class="nav nav-tabs mb-4" id="riwayatTabs" role="tablist">
  <?php
    $tabs = [
      ['id' => 'sk', 'label' => '📄 SK'],
      ['id' => 'pendidikan', 'label' => '🎓 Pendidikan'],
      ['id' => 'pelatihan', 'label' => '📚 Pelatihan'],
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
        <div class="table-responsive profil-table-wrap">
          <table class="table table-sm table-striped table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>#</th><th>Judul SK</th><th>Tanggal</th><th>Masa Kerja</th><th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($riwayat_sk as $i => $rs): ?>
                <tr>
                  <td><?= $i + 1 ?></td>
                  <td><?= esc($rs['judul_sk']) ?></td>
                  <td><?= date('d-m-Y', strtotime($rs['tanggal_sk'])) ?></td>
                  <td><?= $rs['masa_kerja_tahun'].' th '.$rs['masa_kerja_bulan'].' bln' ?></td>
                  <td class="text-center">
                    <?php if (!empty($rs['berkas'])): ?>
                      <a href="<?= base_url('uploads/sk/' . $rs['berkas']) ?>"
                        class="btn btn-sm btn-outline-info me-1"
                        download="<?= esc($rs['berkas']) ?>"
                        title="Download SK">
                        <i class="bi bi-download"></i>
                      </a>
                      <?php endif ?>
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
        <div class="table-responsive profil-table-wrap">
          <table class="table table-sm table-striped table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>#</th><th>Tingkat</th><th>Instansi</th><th>Jurusan</th><th>Tahun</th><th class="text-center">Aksi</th>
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
                  <td class="text-center">
                    <?php if (!empty($rp['berkas'])): ?>
                      <a href="<?= base_url('uploads/ijazah/' . $rp['berkas']) ?>"
                        class="btn btn-sm btn-outline-info me-1"
                        download="<?= esc($rp['berkas']) ?>"
                        title="Download SK">
                        <i class="bi bi-download"></i>
                      </a>
                      <?php endif ?>

                    <button class="btn btn-sm btn-outline-warning me-1"
                            onclick='editPendidikan(<?= json_encode($rp) ?>)'>
                      <i class="bi bi-pencil-square"></i>
                    </button>

                    <button class="btn btn-sm btn-outline-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#modalHapusPendidikan"
                            data-id="<?= $rp['id'] ?>"
                            data-nama="<?= esc($rp['tingkat'].' - '.$rp['nama_instansi']) ?>">
                      <i class="bi bi-trash"></i>
                    </button>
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
        <div class="table-responsive profil-table-wrap">
          <table class="table table-sm table-striped table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>#</th><th>Nama</th><th>Penyelenggara</th><th>Tahun</th><th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($riwayat_pelatihan as $i => $rp): ?>
                
                <tr>
                  <td><?= $i + 1 ?></td>
                  <td><?= esc($rp['nama_pelatihan']) ?></td>
                  <td><?= esc($rp['penyelenggara']) ?></td>
                  <td><?= esc($rp['tahun']) ?></td>
                  <td class="text-center">
                    <?php if ($rp['berkas']): ?>
                      <a href="<?= base_url('uploads/sertifikat/' . $rp['berkas']) ?>"
                        class="btn btn-sm btn-outline-info me-1"
                        download="<?= esc($rp['berkas']) ?>"
                        title="Download SK">
                        <i class="bi bi-download"></i>
                      </a>
                      <?php endif ?>
                    
                      <button class="btn btn-sm btn-outline-warning me-1"
                      onclick='editPelatihan(<?= json_encode($rp) ?>)'>
                      <i class="bi bi-pencil-square"></i>
                    </button>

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


  <!-- Berkas -->
  <div class="tab-pane fade" id="tab-berkas" role="tabpanel">
    <div class="bg-white border rounded shadow-sm p-4">

      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-semibold">📎 Berkas Pegawai</h5>

        <?php if (in_array(session('level'), ['admin', 'operator']) || $pegawai['id'] == session('pegawai_id')): ?>
          <button class="btn btn-sm btn-outline-primary"
                  data-bs-toggle="modal"
                  data-bs-target="#modalUpload">
            <i class="bi bi-upload"></i> Upload Berkas
          </button>
        <?php endif ?>
      </div>

      <?php if (!empty($berkas)): ?>
        <div class="table-responsive profil-table-wrap">
          <table class="table table-sm table-striped table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th width="40">#</th>
                <th>Nama Berkas</th>
                <th width="140">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($berkas as $i => $b): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td><?= esc($b['nama']) ?></td>
                <td>
                  <?php if (!empty($b['file'])): ?>
                    <a href="<?= base_url('uploads/berkas/' . $b['file']) ?>"
                      class="btn btn-sm btn-outline-info me-1"
                      download
                      title="Download Berkas">
                      <i class="bi bi-download"></i>
                    </a>
                  <?php endif ?>

                  <button class="btn btn-sm btn-outline-warning me-1"
                          onclick='editBerkas(<?= json_encode($b) ?>)'>
                    <i class="bi bi-pencil-square"></i>
                  </button>

                  <button class="btn btn-sm btn-outline-danger"
                          data-bs-toggle="modal"
                          data-bs-target="#modalHapusBerkas"
                          data-id="<?= $b['id'] ?>"
                          data-nama="<?= esc($b['nama']) ?>">
                    <i class="bi bi-trash"></i>
                  </button>
                </td>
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
<?= $this->include('Modules\Kepegawaian\Views\pegawai\_modal_berkas') ?>

<?= $this->endSection() ?>


<?= $this->section('script') ?>
  <!-- riwayat sk -->
  <script>
    function editSk(data) {
      const modal = new bootstrap.Modal(document.getElementById('modalEditSk'));
      document.getElementById('edit-sk-id').value = data.id ?? '';
      document.getElementById('edit-judul-sk').value = data.judul_sk ?? '';
      document.getElementById('edit-tanggal-sk').value = data.tanggal_sk ?? '';
      document.getElementById('edit-masa-kerja-tahun').value = data.masa_kerja_tahun ?? '';
      document.getElementById('edit-masa-kerja-bulan').value = data.masa_kerja_bulan ?? '';
      modal.show();
    }

    const hapusModalSk = document.getElementById('modalHapusSk');
    hapusModalSk.addEventListener('show.bs.modal', function (event) {
      const button = event.relatedTarget;
      const id = button.getAttribute('data-id');
      const nama = button.getAttribute('data-nama');

      document.getElementById('judulSk').textContent = nama;
      document.getElementById('formHapusSk').action = `<?= site_url('riwayat-sk/delete') ?>/${id}`;
    });
  </script>


  <!-- riwayat PENDIDIKAN -->
  <script>
  function editPendidikan(data) {
    document.getElementById('edit-id').value = data.id;
    document.getElementById('edit-tingkat').value = data.tingkat;
    document.getElementById('edit-instansi').value = data.nama_instansi;
    document.getElementById('edit-jurusan').value = data.jurusan;
    document.getElementById('edit-tahun').value = data.tahun_lulus;

    new bootstrap.Modal(document.getElementById('modalEditPendidikan')).show();
  }

  // Modal Hapus Pendidikan
  const hapusPendidikanModal = document.getElementById('modalHapusPendidikan');
  hapusPendidikanModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const nama = button.getAttribute('data-nama');

    document.getElementById('namaPendidikan').textContent = nama;
    document.getElementById('formHapusPendidikan').action = `<?= site_url('riwayat-pendidikan/delete') ?>/${id}`;
  });
</script>


  <!-- riwayat pelatihan -->
  <script>
  function editPelatihan(data) {
    console.log('EDIT DATA PELATIHAN:', data);

    if (!data || !data.id) {
      alert('ID pelatihan tidak ditemukan');
      return;
    }

  
    document.getElementById('edit-pelatihan-id').value = data.id;
    document.getElementById('edit-pelatihan-nama').value = data.nama_pelatihan ?? '';
    document.getElementById('edit-pelatihan-penyelenggara').value = data.penyelenggara ?? '';
    document.getElementById('edit-pelatihan-tahun').value = data.tahun ?? '';

    new bootstrap.Modal(
      document.getElementById('modalEditPelatihan')
    ).show();
  }

  // Modal Hapus Pelatihan
  const hapusPelatihanModal = document.getElementById('modalHapusPelatihan');
  hapusPelatihanModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const nama = button.getAttribute('data-nama');

    document.getElementById('namaPelatihan').textContent = nama;
    document.getElementById('formHapusPelatihan').action =
      `<?= site_url('riwayat-pelatihan/delete') ?>/${id}`;
  });

  /* =========================
    EDIT BERKAS
  ========================= */
  function editBerkas(data) {
    console.log('EDIT BERKAS:', data);

    if (!data || !data.id) {
      alert('ID berkas tidak ditemukan');
      return;
    }

    document.getElementById('edit-berkas-id').value   = data.id;
    document.getElementById('edit-berkas-nama').value = data.nama ?? '';

    new bootstrap.Modal(
      document.getElementById('modalEditBerkas')
    ).show();
  }

  /* =========================
    HAPUS BERKAS
  ========================= */
  const modalHapusBerkas = document.getElementById('modalHapusBerkas');
  modalHapusBerkas.addEventListener('show.bs.modal', function (event) {

    const button = event.relatedTarget;
    const id     = button.getAttribute('data-id');
    const nama   = button.getAttribute('data-nama');

    document.getElementById('namaBerkas').textContent = nama;
    document.getElementById('formHapusBerkas').action =
      `<?= site_url('berkas-pegawai/delete') ?>/${id}`;
  });
</script>


  <?= $this->endSection() ?>
