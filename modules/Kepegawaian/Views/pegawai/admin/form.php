<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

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
  .pegawai-form-wrap {
    border: 1px solid #dbe7e6;
    border-radius: .9rem;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 8px 20px rgba(15, 23, 42, .06);
  }
  .pegawai-form-head {
    background: linear-gradient(135deg, #1f5f92 0%, #2e7fbc 58%, #57a7e3 100%);
    color: #fff;
    padding: .95rem 1.1rem;
  }
  .pegawai-form-head h5 {
    margin: 0;
    font-weight: 700;
  }
  .pegawai-form-head small { color: rgba(255,255,255,.9); }
  .pegawai-form-body {
    padding: 1rem 1.1rem 1.2rem;
    background: #f8fbfb;
  }
  .pegawai-form-section {
    border: 1px solid #deebea;
    border-radius: .75rem;
    background: #fff;
    padding: .9rem;
    box-shadow: 0 2px 6px rgba(15, 23, 42, .04);
  }
  .pegawai-form-section-title {
    font-size: .9rem;
    font-weight: 700;
    color: #245c58;
    margin-bottom: .7rem;
  }
</style>

<div class="sm-head d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
  <div>
    <h5 class="mb-1 d-inline-flex align-items-center gap-2">
      <i class="bi bi-people"></i>
      <span>Daftar Pegawai</span>
    </h5>
    <small class="sm-head-sub">
      <?= empty($pegawai['id']) ? 'Tambah data pegawai baru' : 'Edit data pegawai' ?>
    </small>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= site_url('admin/pegawai') ?>" class="btn btn-light">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  </div>
</div>

<div class="pegawai-form-wrap">
  <div class="pegawai-form-head d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <h5><?= empty($pegawai['id']) ? 'Tambah Data Pegawai' : 'Edit Data Pegawai' ?></h5>
      <small>Kelola profil, jabatan, unit kerja, dan akun pegawai secara terstruktur.</small>
    </div>
  </div>

  <div class="pegawai-form-body">
    <form method="post" action="<?= site_url('admin/pegawai/save') ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $pegawai['id'] ?? '' ?>">

      <div class="pegawai-form-section mb-3">
        <div class="pegawai-form-section-title">Data Utama</div>
        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Kelompok Pegawai</label>
            <select name="kelompok" class="form-select" required onchange="handleKelompokChange(this.value)">
              <option value="">- Pilih -</option>
              <option value="komisioner" <?= ($pegawai['kelompok'] ?? '') === 'komisioner' ? 'selected' : '' ?>>Komisioner</option>
              <option value="sekretariat" <?= ($pegawai['kelompok'] ?? '') === 'sekretariat' ? 'selected' : '' ?>>Sekretariat</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Nama (tanpa gelar)</label>
            <input type="text" name="nama" class="form-control" value="<?= esc($pegawai['nama'] ?? '') ?>" required>
          </div>
        </div>

        <div class="row mb-0">
          <div class="col-md-6">
            <label class="form-label">Gelar Depan</label>
            <input type="text" name="gelar_depan" class="form-control" value="<?= esc($pegawai['gelar_depan'] ?? '') ?>" placeholder="Contoh: Dr., H., Ir.">
          </div>
          <div class="col-md-6">
            <label class="form-label">Gelar Belakang</label>
            <input type="text" name="gelar_belakang" class="form-control" value="<?= esc($pegawai['gelar_belakang'] ?? '') ?>" placeholder="Contoh: S.E., M.Si.">
          </div>
        </div>
      </div>

  <div id="formLainnya" style="display:none;">
    <div class="pegawai-form-section mb-3">
      <div class="pegawai-form-section-title">Data Personal</div>
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">NIK</label>
          <input type="text" name="nik" class="form-control" value="<?= esc($pegawai['nik'] ?? '') ?>" minlength="16" maxlength="16" pattern="\d{16}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Jenis Kelamin</label>
          <select name="jenis_kelamin" class="form-select" required>
            <option value="">- Pilih -</option>
            <option value="L" <?= ($pegawai['jenis_kelamin'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
            <option value="P" <?= ($pegawai['jenis_kelamin'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option>
          </select>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Tempat Lahir</label>
          <input type="text" name="tempat_lahir" class="form-control" value="<?= esc($pegawai['tempat_lahir'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Tanggal Lahir</label>
          <input type="date" name="tanggal_lahir" class="form-control datepicker" value="<?= esc($pegawai['tanggal_lahir'] ?? '') ?>" required>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Alamat</label>
          <input type="text" name="alamat" class="form-control" value="<?= esc($pegawai['alamat'] ?? '') ?>" required>
        </div>
      </div>

      <div class="row mb-0">
        <div class="col-md-6">
          <label>Email</label>
          <input type="email" name="email" class="form-control" value="<?= esc($pegawai['email'] ?? '') ?>" required>
          <small class="text-muted d-block mt-1">Email ini akan digunakan sebagai username jika didaftarkan sebagai pengguna sistem</small>
        </div>
        <div class="col-md-6">
          <label>No. HP</label>
          <input type="text" name="no_hp" class="form-control" value="<?= esc($pegawai['no_hp'] ?? '') ?>" required>
        </div>
      </div>
    </div>

    <div class="pegawai-form-section mb-3">
      <div class="pegawai-form-section-title">Jabatan dan Unit Kerja</div>
      <div class="row mb-0">
        <div class="col-md-6">
          <label class="form-label">Jabatan</label>
          <select name="jabatan_id" class="form-select select2" required>
            <option value="">- Pilih Jabatan -</option>
            <?php foreach ($jabatan as $j): ?>
              <option value="<?= $j['id'] ?>"
                data-kelompok="<?= esc($j['kelompok']) ?>"
                <?= ($pegawai['jabatan_id'] ?? '') == $j['id'] ? 'selected' : '' ?>>
                <?= esc($j['nama']) ?>
              </option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Unit Kerja / Divisi / Bagian</label>
          <select name="unit_id" class="form-select select2" required>
            <option value="">- Pilih Unit Kerja -</option>
            <?php foreach ($unitKerja as $u): ?>
              <option value="<?= $u['id'] ?>"
                data-kelompok="<?= esc($u['kelompok']) ?>"
                <?= ($pegawai['unit_id'] ?? '') == $u['id'] ? 'selected' : '' ?>>
                <?= esc($u['nama']) ?>
              </option>
            <?php endforeach ?>
          </select>
        </div>
      </div>
    </div>

    <div class="pegawai-form-section mb-3">
      <div class="pegawai-form-section-title">Berkas Pegawai</div>
      <div class="row mb-0 align-items-start">
      <!-- Foto Profil -->
      <div class="col-md-6">
        <label class="form-label">Foto Profil</label>
        <input  type="file"  name="foto"  class="form-control"  accept="image/*" <?= empty($pegawai['id']) ? 'required' : '' ?>  >

        <?php if (!empty($pegawai['foto'])): ?>
          <div class="mt-2">
            <small class="text-muted d-block mb-1">Foto saat ini:</small>
            <img src="<?= base_url('uploads/foto_pegawai/' . $pegawai['foto']) ?>" 
                alt="Foto Profil" 
                class="rounded shadow-sm border" 
                style="max-width: 150px; height: auto;">
          </div>
        <?php endif; ?>
      </div>

      <!-- Tanda Tangan -->
      <div class="col-md-6">
        <label class="form-label">Tanda Tangan</label>
        <input type="file" name="tanda_tangan" class="form-control" accept="image/png">
        <?php if (!empty($pegawai['berkas_tanda_tangan'])): ?>
          <div class="mt-2">
            <small class="text-muted d-block mb-1">Tanda tangan saat ini:</small>
            <img src="<?= base_url('uploads/tanda_tangan/' . $pegawai['berkas_tanda_tangan']) ?>" 
                alt="Tanda Tangan" 
                class="border shadow-sm bg-white rounded p-2" 
                style="max-width: 200px; height: auto;">
          </div>
        <?php endif; ?>
        <small class="text-muted d-block mt-1">*Gunakan file berformat <strong>PNG transparan</strong>.</small>
      </div>
    </div>
    </div>

    <div id="statusKepegawaianSection" class="pegawai-form-section mb-3" style="display:none;">
      <div class="pegawai-form-section-title">Status Kepegawaian</div>
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Status Kepegawaian</label>
          <select name="jenis_kepegawaian" class="form-select" onchange="handleKepegawaianChange(this.value)" >
            <option value="">- Pilih Status -</option>
            <option value="PNS" <?= ($pegawai['jenis_kepegawaian'] ?? '') === 'PNS' ? 'selected' : '' ?>>PNS</option>
            <option value="PPPK" <?= ($pegawai['jenis_kepegawaian'] ?? '') === 'PPPK' ? 'selected' : '' ?>>PPPK</option>
            <option value="Tenaga Pendukung" <?= ($pegawai['jenis_kepegawaian'] ?? '') === 'Tenaga Pendukung' ? 'selected' : '' ?>>Tenaga Pendukung</option>
          </select>
        </div>
      </div>

      <div class="row mb-0" id="formJenisKepegawaian" style="display:none;">
        <div class="col-md-6" id="formNip">
          <label class="form-label">NIP</label>
          <input type="text" name="nip" class="form-control" value="<?= esc($pegawai['nip'] ?? '') ?>">
        </div>
        <div class="col-md-3" id="formGolongan" style="display:none;">
          <label class="form-label">Golongan</label>
          <select name="golongan" class="form-select">
            <option value="">- Pilih Golongan -</option>
            <?php
              $golonganList = ['IA','IB','IC','ID','IIA','IIB','IIC','IID','IIIA','IIIB','IIIC','IIID','IVA','IVB','IVC','IVD','IVE'];
              foreach ($golonganList as $g):
            ?>
              <option value="<?= $g ?>" <?= ($pegawai['golongan'] ?? '') === $g ? 'selected' : '' ?>><?= $g ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="col-md-3" id="formPangkat" style="display:none;">
          <label class="form-label">Pangkat</label>
          <input type="text" name="pangkat" class="form-control" value="<?= esc($pegawai['pangkat'] ?? '') ?>" readonly>
        </div>
      </div>
    </div>

    <div class="pegawai-form-section mb-3">
      <div class="pegawai-form-section-title">Akun Sistem</div>
      <div class="row mb-0">
        <div class="col-md-6">
          <div class="form-check">
            <input
                class="form-check-input"
                type="checkbox"
                name="buat_user"
                id="buatUser"
                value="1"

                <?= old('buat_user', empty($pegawai['id'])) ? 'checked' : '' ?>
                <?= (!empty($pegawai['id']) && $sudahPunyaUser) ? 'disabled' : '' ?>
              >

            <label class="form-check-label" for="buatUser">
              Buatkan akun login untuk pegawai ini
            </label>
          </div>
          <small class="text-muted">
            Username: <strong>Email</strong> &nbsp;|&nbsp; Password awal: <strong>No. HP</strong>
          </small>
        </div>
      </div>
    </div>


    <div class="d-flex justify-content-end gap-2">
      <a href="<?= site_url('admin/pegawai') ?>" class="btn btn-outline-secondary">Batal</a>
      <button type="submit" class="btn btn-primary">💾 Simpan</button>
    </div>
  </div>
    </form>
  </div>
</div>
<script>
  // Peta Golongan → Pangkat
  const mapPangkat = {
    'IA': 'Juru Muda', 'IB': 'Juru Muda Tingkat I', 'IC': 'Juru', 'ID': 'Juru Tingkat I',
    'IIA': 'Pengatur Muda', 'IIB': 'Pengatur Muda Tingkat I', 'IIC': 'Pengatur', 'IID': 'Pengatur Tingkat I',
    'IIIA': 'Penata Muda', 'IIIB': 'Penata Muda Tingkat I', 'IIIC': 'Penata', 'IIID': 'Penata Tingkat I',
    'IVA': 'Pembina', 'IVB': 'Pembina Tingkat I', 'IVC': 'Pembina Utama Muda',
    'IVD': 'Pembina Utama Madya', 'IVE': 'Pembina Utama'
  };

  // Tampilkan/sembunyikan field sesuai jenis kepegawaian
  function handleKepegawaianChange(value) {
    const formJenis = document.getElementById('formJenisKepegawaian');
    const formGol = document.getElementById('formGolongan');
    const formPang = document.getElementById('formPangkat');

    if (value === 'PNS') {
      formJenis.style.display = 'flex';
      formGol.style.display = 'block';
      formPang.style.display = 'block';
    } else if (value === 'PPPK') {
      formJenis.style.display = 'flex';
      formGol.style.display = 'none';
      formPang.style.display = 'none';
    } else {
      formJenis.style.display = 'none';
    }
  }

  // Reset field hanya jika user benar-benar mengubah jenis kepegawaian
  document.addEventListener('DOMContentLoaded', function () {
    const jenisSelect = document.querySelector('select[name="jenis_kepegawaian"]');
    jenisSelect.addEventListener('change', function () {
      document.querySelector('input[name="nip"]').value = '';
      document.querySelector('select[name="golongan"]').value = '';
      document.querySelector('input[name="pangkat"]').value = '';
      handleKepegawaianChange(this.value);
    });
  });

  // Isi otomatis pangkat berdasar golongan
  document.addEventListener('DOMContentLoaded', function () {
    const golonganSelect = document.querySelector('select[name="golongan"]');
    if (golonganSelect) {
      golonganSelect.addEventListener('change', function () {
        const gol = this.value.toUpperCase();
        document.querySelector('input[name="pangkat"]').value = mapPangkat[gol] || '';
      });
    }
  });

  // Tampilkan/sembunyikan form berdasarkan kelompok
  function toggleKelompok(value) {
    const formLain = document.getElementById('formLainnya');
    const statusSection = document.getElementById('statusKepegawaianSection');
    const showLain = (value === 'komisioner' || value === 'sekretariat');

    formLain.style.display = showLain ? 'block' : 'none';
    statusSection.style.display = (value === 'sekretariat') ? 'block' : 'none';
  }

  // Cache semua option jabatan dan unit kerja
  const cacheOptions = { jabatan_id: [], unit_id: [] };

  document.addEventListener('DOMContentLoaded', function () {
    ['jabatan_id', 'unit_id'].forEach(name => {
      const select = document.querySelector(`select[name="${name}"]`);
      cacheOptions[name] = Array.from(select.options).map(opt => ({
        value: opt.value,
        text: opt.text,
        kelompok: opt.dataset.kelompok || ''
      }));
    });

    const kelompok = '<?= esc($pegawai['kelompok'] ?? '') ?>';
    const jenis = '<?= esc($pegawai['jenis_kepegawaian'] ?? '') ?>';
    if (kelompok) {
      toggleKelompok(kelompok);
      filterOptionsByKelompok(kelompok);
    }
    if (jenis) {
      handleKepegawaianChange(jenis);
    }
  });

  // Filter jabatan & unit kerja berdasarkan kelompok
  function filterOptionsByKelompok(kelompok) {
    ['jabatan_id', 'unit_id'].forEach(name => {
      const select = document.querySelector(`select[name="${name}"]`);
      const selectedValue = select.value;
      const options = cacheOptions[name];

      select.innerHTML = '<option value="">-- Pilih --</option>';

      options.forEach(opt => {
        if (opt.kelompok === kelompok) {
          const newOpt = document.createElement('option');
          newOpt.value = opt.value;
          newOpt.textContent = opt.text;
          newOpt.dataset.kelompok = opt.kelompok;
          select.appendChild(newOpt);
        }
      });

      const stillExists = Array.from(select.options).some(o => o.value === selectedValue);
      if (stillExists) select.value = selectedValue;

      // refresh Select2 bila aktif
      if (typeof $ !== 'undefined' && $(select).data('select2')) {
        $(select).trigger('change.select2');
      }
    });
  }

  // Handler utama saat ganti kelompok
  function handleKelompokChange(value) {
    toggleKelompok(value);
    filterOptionsByKelompok(value);
  }
</script>


<?= $this->endSection() ?>
