<?= $this->extend('layout/kepegawaian') ?>
<?= $this->section('content_kepegawaian') ?>
<?= view('layout/flash') ?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h5 class="mb-0">👤 Daftar Pegawai</h5>
  <div class="d-flex gap-2">
    <a href="<?= site_url('pegawai/form') ?>" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Tambah
    </a>
    <a href="<?= site_url('pegawai/import') ?>" class="btn btn-outline-primary">
      📥 Impor Data
    </a>
  </div>
</div>


<div class="bg-light p-4 rounded">
  <!-- filter pencarian -->
  <div class="mb-4 row justify-content-center">
    <div class="col-12">
      <form method="get" action="<?= site_url('pegawai') ?>">
        <div class="input-group input-group-md flex-wrap gap-2">

          <!-- Input Kata Kunci -->
          <input type="text" name="keyword" class="form-control" 
                placeholder="Cari nama pegawai..." 
                value="<?= esc($request->getGet('keyword')) ?>" 
                style="flex-basis: 30%; min-width: 160px;">

          <!-- Dropdown Kelompok -->
          <select name="kelompok" class="form-select w-auto" style="min-width: 140px;">
            <option value="">– Kelompok –</option>
            <option value="komisioner" <?= $request->getGet('kelompok') === 'komisioner' ? 'selected' : '' ?>>Komisioner</option>
            <option value="sekretariat" <?= $request->getGet('kelompok') === 'sekretariat' ? 'selected' : '' ?>>Sekretariat</option>
          </select>

          <!-- Dropdown Jenis Kepegawaian -->
          <select name="jenis" class="form-select w-auto" style="min-width: 160px;">
            <option value="">– Jenis –</option>
            <option value="PNS" <?= $request->getGet('jenis') === 'PNS' ? 'selected' : '' ?>>PNS</option>
            <option value="PPPK" <?= $request->getGet('jenis') === 'PPPK' ? 'selected' : '' ?>>PPPK</option>
            <option value="Tenaga Pendukung" <?= $request->getGet('jenis') === 'Tenaga Pendukung' ? 'selected' : '' ?>>Tenaga Pendukung</option>
            <option value="Magang" <?= $request->getGet('jenis') === 'Magang' ? 'selected' : '' ?>>Magang</option>
          </select>

          <!-- Tombol Cari -->
          <button class="btn btn-outline-secondary" type="submit">
            <i class="bi bi-search"></i>
          </button>
        </div>
      </form>
    </div>
  </div>
  <!-- //filter pencarian -->

<div class="table-responsive bg-light p-3 rounded">
  <table class="table table-bordered table-hover">
    <thead>
      <tr>
        <th>#</th>
        <th>ID</th>
        <th>Nama</th>
        <th>Kelompok</th>
        <th>Jabatan</th>
        <th>Divisi / Subbag</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
        <?php
        // Buat peta id => nama untuk lookup cepat
        $mapJabatan = [];
        foreach ($jabatanKomisioner as $j) $mapJabatan['komisioner'][$j['id']] = $j['nama'];
        foreach ($jabatanSekretariat as $j) $mapJabatan['sekretariat'][$j['id']] = $j['nama'];

        $mapDivisi = [];
        foreach ($divisiKomisioner as $d) $mapDivisi['komisioner'][$d['id']] = $d['nama'];
        foreach ($subbagianSekretariat as $d) $mapDivisi['sekretariat'][$d['id']] = $d['nama'];
        ?>

      <?php $no = 1 + ($pager->getCurrentPage('pegawai') - 1) * $pager->getPerPage('pegawai'); ?>
      <?php foreach ($pegawai as $p): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= esc($p['id']) ?></td>
          <td><?= esc($p['nama']) ?></td>
          <td><?= ucfirst($p['kelompok']) ?></td>
          <td><?= esc($mapJabatan[$p['kelompok']][$p['jabatan_id']] ?? '-') ?></td>
            <td><?= esc($mapDivisi[$p['kelompok']][$p['divisi_id']] ?? '-') ?></td>
          <td>
            <a href="<?= site_url('pegawai/detil/' . $p['id']) ?>" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-eye"></i>
            </a>
            <a href="<?= site_url('pegawai/form/' . $p['id']) ?>" class="btn btn-sm btn-warning">
                <i class="bi bi-pencil"></i>
            </a>
            <button 
                class="btn btn-sm btn-outline-danger btnHapusPegawai"
                data-bs-toggle="modal"
                data-bs-target="#modalHapusPegawai"
                data-id="<?= $p['id'] ?>"
                data-nama="<?= esc($p['nama']) ?>"
                >
                <i class="bi bi-trash"></i>
            </button>
          </td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table>
</div>

<div class="mt-3">
  <?= $pager->links('pegawai', 'bootstrap') ?>
</div>


<!-- Modal Hapus Pegawai -->
<div class="modal fade" id="modalHapusPegawai" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="" class="modal-content" id="formHapusPegawai">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title">Hapus Pegawai</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Yakin ingin menghapus pegawai berikut?</p>
        <div class="fw-bold" id="namaPegawai"></div>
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
  const modal = document.getElementById('modalHapusPegawai');
  modal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const nama = button.getAttribute('data-nama');

    document.getElementById('namaPegawai').textContent = nama;
    document.getElementById('formHapusPegawai').action = `<?= site_url('pegawai/delete') ?>/${id}`;
  });


</script>
<?= $this->endSection() ?>
