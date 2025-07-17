<?= $this->extend('layout/kepegawaian') ?>
<?= $this->section('content_kepegawaian') ?>
<?= view('layout/flash') ?>

<h5><?= isset($pegawai) ? '✏️ Edit Pegawai' : '➕ Tambah Pegawai' ?></h5>

<form method="post" action="<?= site_url('pegawai/save') ?>" enctype="multipart/form-data" class="bg-light p-4 rounded">
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= $pegawai['id'] ?? '' ?>">

  <!-- Kelompok Pegawai -->
  <div class="mb-3">
    <label class="form-label">Kelompok Pegawai</label>
    <select name="kelompok" class="form-select" required onchange="toggleKelompok(this.value)">
      <option value="">- Pilih -</option>
      <option value="komisioner" <?= isset($pegawai['kelompok']) && $pegawai['kelompok'] == 'komisioner' ? 'selected' : '' ?>>Komisioner</option>
      <option value="sekretariat" <?= isset($pegawai['kelompok']) && $pegawai['kelompok'] == 'sekretariat' ? 'selected' : '' ?>>Sekretariat</option>
    </select>
  </div>

  <!-- Semua field lain dibungkus div ini -->
  <div id="formLainnya" style="display: none;">

    <!-- Form Komisioner -->
    <div class="row mb-3" id="formKomisioner" style="display:none;">
      <div class="col-md-6">
        <label class="form-label">Jabatan Komisioner</label>
        <select name="jabatan_id" class="form-select">
          <option value="">- Pilih Jabatan -</option>
          <?php foreach ($jabatanKomisioner as $j): ?>
            <option value="<?= $j['id'] ?>" <?= ($pegawai['jabatan_id'] ?? '') == $j['id'] ? 'selected' : '' ?>>
              <?= $j['nama'] ?>
            </option>
          <?php endforeach ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Divisi Komisioner</label>
        <select name="divisi_id" class="form-select">
          <option value="">- Pilih Divisi -</option>
          <?php foreach ($divisiKomisioner as $d): ?>
            <option value="<?= $d['id'] ?>" <?= ($pegawai['divisi_id'] ?? '') == $d['id'] ? 'selected' : '' ?>>
              <?= $d['nama'] ?>
            </option>
          <?php endforeach ?>
        </select>
      </div>
    </div>

    <!-- Form Sekretariat -->
    <div class="row mb-3" id="formSekretariat" style="display:none;">
      <div class="col-md-6">
        <label class="form-label">Jabatan Sekretariat</label>
        <select name="jabatan_id" class="form-select">
          <option value="">- Pilih Jabatan -</option>
          <?php foreach ($jabatanSekretariat as $j): ?>
            <option value="<?= $j['id'] ?>" <?= ($pegawai['jabatan_id'] ?? '') == $j['id'] ? 'selected' : '' ?>>
              <?= $j['nama'] ?>
            </option>
          <?php endforeach ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Subbagian Sekretariat</label>
        <select name="divisi_id" class="form-select">
          <option value="">- Pilih Subbagian -</option>
          <?php foreach ($subbagianSekretariat as $s): ?>
            <option value="<?= $s['id'] ?>" <?= ($pegawai['divisi_id'] ?? '') == $s['id'] ? 'selected' : '' ?>>
              <?= $s['nama'] ?>
            </option>
          <?php endforeach ?>
        </select>
      </div>
    </div>

    <!-- Nama Jabatan Fungsional -->
    <div class="mb-3" id="formFungsional" style="display: none;">
      <label class="form-label">Nama Jabatan Fungsional</label>
      <input type="text" name="nama_jabatan_fungsional" class="form-control" value="<?= $pegawai['nama_jabatan_fungsional'] ?? '' ?>">
    </div>

    <!-- Nama & NIK -->
    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" value="<?= $pegawai['nama'] ?? '' ?>" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">NIK</label>
        <input type="text" name="nik" class="form-control" value="<?= $pegawai['nik'] ?? '' ?>" required>
      </div>
    </div>

    <!-- NIP dan Jenis Kepegawaian (Sekretariat Saja) -->
    <div class="row mb-3" id="formJenisKepegawaian" style="display: none;">
      <div class="col-md-6">
        <label class="form-label">Status Kepegawaian</label>
        <select name="jenis_kepegawaian" class="form-select">
          <option value="">- Pilih Status Kepegawaian -</option>
          <option value="PNS" <?= ($pegawai['jenis_kepegawaian'] ?? '') === 'PNS' ? 'selected' : '' ?>>PNS</option>
          <option value="PPPK" <?= ($pegawai['jenis_kepegawaian'] ?? '') === 'PPPK' ? 'selected' : '' ?>>PPPK</option>
          <option value="Tenaga Pendukung" <?= ($pegawai['jenis_kepegawaian'] ?? '') === 'Tenaga Pendukung' ? 'selected' : '' ?>>Tenaga Pendukung</option>
          <option value="Magang" <?= ($pegawai['jenis_kepegawaian'] ?? '') === 'Magang' ? 'selected' : '' ?>>Magang</option>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">NIP</label>
        <input type="text" name="nip" class="form-control" value="<?= $pegawai['nip'] ?? '' ?>">
      </div>
    </div>

    <!-- Data Pribadi -->
    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">Tempat Lahir</label>
        <input type="text" name="tempat_lahir" class="form-control" value="<?= $pegawai['tempat_lahir'] ?? '' ?>" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" value="<?= $pegawai['tanggal_lahir'] ?? '' ?>" required>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-select" required>
          <option value="">- Pilih -</option>
          <option value="L" <?= ($pegawai['jenis_kelamin'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
          <option value="P" <?= ($pegawai['jenis_kelamin'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= $pegawai['email'] ?? '' ?>">
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">No. HP</label>
        <input type="text" name="no_hp" class="form-control" value="<?= $pegawai['no_hp'] ?? '' ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Foto Profil</label>
        <input type="file" name="foto" class="form-control" accept="image/*">
      </div>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-success">Simpan</button>
      <a href="<?= site_url('pegawai') ?>" class="btn btn-secondary">Kembali</a>
    </div>

  </div> <!-- end #formLainnya -->

</form>

<script>
  function toggleKelompok(value) {
    const isKom = value === 'komisioner';
    const isSek = value === 'sekretariat';

    document.getElementById('formKomisioner').style.display = isKom ? 'flex' : 'none';
    document.getElementById('formSekretariat').style.display = isSek ? 'flex' : 'none';
    document.getElementById('formJenisKepegawaian').style.display = isSek ? 'flex' : 'none';
    document.getElementById('formFungsional').style.display = isSek ? 'block' : 'none';
    document.getElementById('formLainnya').style.display = isKom || isSek ? 'block' : 'none';
  }

  // Trigger on load
  toggleKelompok('<?= $pegawai['kelompok'] ?? '' ?>');
</script>

<?= $this->endSection() ?>
