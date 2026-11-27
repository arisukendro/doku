<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>
<?php helper('pegawai'); ?>
<?php
  $statusFilter = $request->getGet('status') ?? ($status ?? 'aktif');
?>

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
  .sm-stat {
    background: #fff;
    border: 1px solid #e7edf7;
    border-radius: .75rem;
    padding: .75rem .9rem;
    height: 100%;
  }
</style>

<div class="sm-head d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
  <div>
    <h5 class="mb-1 d-inline-flex align-items-center gap-2">
      <i class="bi bi-people"></i>
      <span>Daftar Pegawai</span>
    </h5>
    <small class="sm-head-sub">Pengelolaan data pegawai aktif dan nonaktif</small>
  </div>
  <div class="d-flex gap-2">
    <?php if (in_array(session('level'), ['admin', 'operator','super'])): ?>
      <a href="<?= site_url('admin/pegawai/form') ?>" class="btn btn-light">
        <i class="bi bi-plus-circle"></i> Baru
      </a>
      <button type="button" class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#modalExportLengkap">
        <i class="bi bi-download"></i> Data Pegawai
      </button>
      <!-- <a href="<?= site_url('admin/pegawai/import') ?>" class="btn btn-outline-primary">
        📥 Impor Data
      </a> -->
    <?php endif ?>
  </div>
</div>

<?php
  $statCards = [
    ['label' => 'Jumlah Pegawai',    'val' => $stats['total_aktif'] ?? 0,            'l' => $stats['total_aktif_l'] ?? 0,            'p' => $stats['total_aktif_p'] ?? 0,            'cls' => 'text-success'],
    ['label' => 'PNS',               'val' => $stats['total_pns'] ?? 0,              'l' => $stats['total_pns_l'] ?? 0,              'p' => $stats['total_pns_p'] ?? 0,              'cls' => ''],
    ['label' => 'PPPK',              'val' => $stats['total_pppk'] ?? 0,             'l' => $stats['total_pppk_l'] ?? 0,             'p' => $stats['total_pppk_p'] ?? 0,             'cls' => ''],
    ['label' => 'Tenaga Pendukung',  'val' => $stats['total_tenaga_pendukung'] ?? 0, 'l' => $stats['total_tenaga_pendukung_l'] ?? 0, 'p' => $stats['total_tenaga_pendukung_p'] ?? 0, 'cls' => ''],
    ['label' => 'Sekretariat',       'val' => $stats['total_sekretariat'] ?? 0,      'l' => $stats['total_sekretariat_l'] ?? 0,      'p' => $stats['total_sekretariat_p'] ?? 0,      'cls' => 'text-success'],
    ['label' => 'Komisioner',        'val' => $stats['total_komisioner'] ?? 0,       'l' => $stats['total_komisioner_l'] ?? 0,       'p' => $stats['total_komisioner_p'] ?? 0,       'cls' => 'text-danger'],
  ];
?>
<div class="row g-2 mb-3">
  <?php foreach ($statCards as $sc): ?>
    <div class="col-6 col-md-2">
      <div class="sm-stat shadow-sm">
        <small class="text-muted d-block"><?= esc($sc['label']) ?></small>
        <div class="fs-5 fw-bold <?= esc($sc['cls']) ?>"><?= (int) $sc['val'] ?></div>
        <div class="small text-muted mt-1 d-flex align-items-center gap-2">
          <span title="Laki-laki"><i class="bi bi-gender-male text-primary"></i> <?= (int) $sc['l'] ?></span>
          <span title="Perempuan"><i class="bi bi-gender-female text-danger"></i> <?= (int) $sc['p'] ?></span>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<!-- Filter -->
<!-- Tombol toggle hanya muncul di mobile -->
<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
  <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<!-- FILTER CONTENT -->
<div class="filter-content">
<form method="get" class="bg-light border rounded p-3 mb-4 shadow-sm">
  <div class="row g-2 align-items-end">
    <div class="col-md-4">
      <label class="form-label small text-muted mb-1">Kata kunci</label>
      <input type="text" name="keyword" class="form-control"
      placeholder="Cari nama pegawai..."
        value="<?= esc($request->getGet('keyword')) ?>">
      </div>
      
      <div class="col-md-2">
        <label class="form-label small text-muted mb-1">Kelompok</label>
        <select name="kelompok" class="form-select">
          <option value="">– Kelompok –</option>
          <option value="komisioner" <?= $request->getGet('kelompok') === 'komisioner' ? 'selected' : '' ?>>Komisioner</option>
          <option value="sekretariat" <?= $request->getGet('kelompok') === 'sekretariat' ? 'selected' : '' ?>>Sekretariat</option>
        </select>
      </div>
      
      <div class="col-md-3">
      <label class="form-label small text-muted mb-1">Jenis</label>
      <select name="jenis" class="form-select">
        <option value="">– Status Pegawai –</option>
        <option value="PNS" <?= $request->getGet('jenis') === 'PNS' ? 'selected' : '' ?>>PNS</option>
        <option value="PPPK" <?= $request->getGet('jenis') === 'PPPK' ? 'selected' : '' ?>>PPPK</option>
        <option value="Tenaga Pendukung" <?= $request->getGet('jenis') === 'Tenaga Pendukung' ? 'selected' : '' ?>>Tenaga Pendukung</option>
      </select>
    </div>

    <div class="col-md-2">
      <label class="form-label small text-muted mb-1">Status Data</label>
      <select name="status" class="form-select">
        <option value="aktif" <?= ($status ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
        <option value="nonaktif" <?= ($status ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
      </select>
    </div>
    
    <div class="col-md-1">
      <button class="btn btn-secondary w-100" type="submit">
        <i class="bi bi-search"></i>
      </button>
    </div>

    <div class="col-md-2">
      <a href="<?= site_url('admin/pegawai') ?>" class="btn btn-outline-secondary w-100">Reset</a>
    </div>
  </div>
</form>
  
  </div>

  <div class="bg-light rounded p-3 shadow-sm">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <small class="text-muted">
      Menampilkan status: <b><?= ($status ?? 'aktif') === 'nonaktif' ? 'Nonaktif' : 'Aktif' ?></b>
    </small>
    <small class="text-muted">
      Hasil filter: <b><?= (int) ($stats['total_filtered'] ?? 0) ?></b>
    </small>
  </div>
  <!-- Tabel -->
  <div class="table-responsive">
    <table class="table table-striped table-hover align-middle mb-0">
      <thead class="table-light fw-semibold text-secondary">
        <tr>
          <th width="5%">#</th>
          <th width="25%">Nama</th>
          <th width="25%">Jabatan</th>
          <th width="25%">Unit / Bagian</th>
          <th width="20%" class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($pegawai)): ?>
          <tr>
            <td colspan="5" class="text-center text-muted">Tidak ada data pegawai</td>
          </tr>
        <?php else: ?>
          <?php $no = 1 + ($pager->getCurrentPage('pegawai') - 1) * $pager->getPerPage('pegawai'); ?>
          <?php foreach ($pegawai as $p): ?>
            <?php
              $warnaBadge = [
                'sekretariat' => 'success',
                'komisioner'  => 'danger',
              ];
              $warna = $warnaBadge[$p['kelompok']] ?? 'secondary';
            ?>
            <tr>
              <td><?= $no++ ?></td>
              <td>
                <div class=""><?= esc(nama_lengkap_pegawai($p)) ?></div>
                <small class="text-muted"><?= esc($p['nip'] ?: '-') ?></small>
              </td>
              <td>
                <div><?= esc($p['nama_jabatan'] ?? '-') ?></div>
                <?php $pltLabels = ($pltMap ?? [])[(int) ($p['id'] ?? 0)]['labels'] ?? []; ?>
                <?php if (!empty($pltLabels)): ?>
                  <div class="mt-1 d-flex flex-wrap gap-1">
                    <?php foreach ($pltLabels as $pltLabel): ?>
                      <span class="badge bg-warning text-dark">
                        <i class="bi bi-person-badge me-1"></i><?= esc($pltLabel) ?>
                      </span>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </td>
              <td>
                <?= esc($p['nama_unit'] ?? '-') ?>
                <span class="badge bg-<?= $warna ?> ms-1"><?= ucfirst($p['kelompok'] ?? '-') ?></span>
              </td>
              <td class="text-center">
                <?php
                  $canEditPegawai = in_array(session('level'), ['admin', 'operator']) || $p['id'] == session('pegawai_id');
                  $isSuperPegawai = session('level') === 'super';
                  $canTogglePegawai = in_array(session('level'), ['admin', 'operator']);
                  $hasDropdownAksi = $canEditPegawai || $isSuperPegawai || $canTogglePegawai;
                  $isNonaktif = ($p['status'] ?? 'aktif') === 'nonaktif';
                ?>
                <?php if ($hasDropdownAksi): ?>
                  <div class="btn-group btn-group-sm" role="group">
                    <a href="<?= site_url('admin/pegawai/detil/' . $p['id']) ?>"
                       class="btn btn-outline-primary"
                       title="Lihat Detail">
                      <i class="bi bi-eye"></i> Detil
                    </a>
                    <button type="button"
                            class="btn btn-outline-primary dropdown-toggle dropdown-toggle-split"
                            data-bs-toggle="dropdown"
                            data-bs-popper-config='{"strategy":"fixed"}'
                            aria-expanded="false">
                      <span class="visually-hidden">Aksi lainnya</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                      <?php if ($canEditPegawai): ?>
                        <li>
                          <a class="dropdown-item" href="<?= site_url('admin/pegawai/form/' . $p['id']) ?>">
                            <i class="bi bi-pencil me-2 text-warning"></i> Edit
                          </a>
                        </li>
                      <?php endif ?>
                      <?php if ($isSuperPegawai): ?>
                        <li>
                          <a class="dropdown-item" href="<?= site_url('admin/pegawai/absensi-policy/' . $p['id']) ?>">
                            <i class="bi bi-geo-alt me-2 text-info"></i> Kebijakan Absensi
                          </a>
                        </li>
                      <?php endif ?>
                      <?php if ($canTogglePegawai): ?>
                        <?php if ($canEditPegawai || $isSuperPegawai): ?>
                          <li><hr class="dropdown-divider"></li>
                        <?php endif ?>
                        <li>
                          <button type="button"
                                  class="dropdown-item <?= $isNonaktif ? 'text-success' : 'text-danger' ?> btnHapusPegawai"
                                  data-bs-toggle="modal"
                                  data-bs-target="#modalHapusPegawai"
                                  data-id="<?= $p['id'] ?>"
                                  data-nama="<?= esc(nama_lengkap_pegawai($p)) ?>"
                                  data-status="<?= esc($p['status'] ?? 'aktif') ?>">
                            <i class="bi <?= $isNonaktif ? 'bi-person-check' : 'bi-person-x' ?> me-2"></i>
                            <?= $isNonaktif ? 'Aktifkan' : 'Nonaktifkan' ?>
                          </button>
                        </li>
                      <?php endif ?>
                    </ul>
                  </div>
                <?php else: ?>
                  <a href="<?= site_url('admin/pegawai/detil/' . $p['id']) ?>"
                     class="btn btn-sm btn-outline-primary"
                     title="Lihat Detail">
                    <i class="bi bi-eye"></i> Detil
                  </a>
                <?php endif ?>
              </td>
            </tr>
          <?php endforeach ?>
        <?php endif ?>
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
    <div><?= $pager->links('pegawai', 'bootstrap') ?></div>
    <small class="text-muted">Total Data: <?= (int) $pager->getTotal('pegawai') ?></small>
  </div>
</div>

<div class="modal fade" id="modalExportLengkap" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="get" action="<?= site_url('admin/pegawai/export-excel-lengkap') ?>" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Download Data Pegawai Lengkap</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p class="small text-muted mb-2">Pilih data tambahan yang ingin disertakan. Sheet pegawai aktif/nonaktif selalu ikut.</p>

        <input type="hidden" name="keyword" value="<?= esc($request->getGet('keyword') ?? '') ?>">
        <input type="hidden" name="kelompok" value="<?= esc($request->getGet('kelompok') ?? '') ?>">
        <input type="hidden" name="jenis" value="<?= esc($request->getGet('jenis') ?? '') ?>">

        <div class="form-check mb-2">
          <input class="form-check-input" type="checkbox" id="inc_pendidikan" name="include[]" value="pendidikan" checked>
          <label class="form-check-label" for="inc_pendidikan">Riwayat Pendidikan</label>
        </div>
        <div class="form-check mb-2">
          <input class="form-check-input" type="checkbox" id="inc_sk" name="include[]" value="sk" checked>
          <label class="form-check-label" for="inc_sk">Riwayat SK</label>
        </div>
        <div class="form-check mb-2">
          <input class="form-check-input" type="checkbox" id="inc_pelatihan" name="include[]" value="pelatihan" checked>
          <label class="form-check-label" for="inc_pelatihan">Riwayat Pelatihan</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="inc_berkas" name="include[]" value="berkas" checked>
          <label class="form-check-label" for="inc_berkas">Berkas Pegawai</label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-success">Download</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Hapus Pegawai -->
<div class="modal fade" id="modalHapusPegawai" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" action="" class="modal-content" id="formHapusPegawai">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title" id="modalPegawaiTitle">Nonaktifkan Pegawai</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p id="modalPegawaiMessage">Pegawai akan dinonaktifkan (bukan dihapus) agar histori tetap tersimpan:</p>
        <div class="fw-bold" id="namaPegawai"></div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-danger" id="modalPegawaiSubmit">Nonaktifkan</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  const modal = document.getElementById('modalHapusPegawai');
  modal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const nama = button.getAttribute('data-nama');
    const status = button.getAttribute('data-status') || 'aktif';
    const nonaktif = status === 'nonaktif';

    document.getElementById('namaPegawai').textContent = nama;
    document.getElementById('formHapusPegawai').action = `<?= site_url('admin/pegawai') ?>/${nonaktif ? 'activate' : 'delete'}/${id}`;
    document.getElementById('modalPegawaiTitle').textContent = nonaktif ? 'Aktifkan Pegawai' : 'Nonaktifkan Pegawai';
    document.getElementById('modalPegawaiMessage').textContent = nonaktif
      ? 'Pegawai akan diaktifkan kembali beserta akun penggunanya jika tersedia.'
      : 'Pegawai akan dinonaktifkan (bukan dihapus) agar histori tetap tersimpan:';
    const submit = document.getElementById('modalPegawaiSubmit');
    submit.textContent = nonaktif ? 'Aktifkan' : 'Nonaktifkan';
    submit.className = `btn ${nonaktif ? 'btn-success' : 'btn-danger'}`;
  });
</script>
<?= $this->endSection() ?>
