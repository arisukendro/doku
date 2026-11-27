<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h5 class="me-auto mb-1">📝 Perjalanan Dinas</h5>
  <div class="d-flex gap-2">
    <a href="<?= site_url('perjadin/create') ?>" class="btn btn-primary ">
      <i class="bi bi-plus-circle"></i> Baru
    </a>
    <a href="<?= site_url('pengaturan-surattugas') ?>" class="btn btn-outline-secondary">
      <i class="bi bi-gear"></i> Pengaturan
    </a>
    <a href="<?= site_url('menimbang') ?>" class="btn btn-outline-secondary">
      <i class="bi bi-card-list"></i> Klausul Menimbang
    </a>
    <a href="<?= site_url('perjadin') ?>" class="btn btn-outline-secondary">
      <i class="bi bi-house-fill"></i> Daftar
    </a>
  </div>
</div>


<?php
$defaultStatus = $surat['status_jabatan_penandatangan'];
$jenisPenandatangan = str_contains(strtolower($defaultStatus), 'sekretaris') ? 'sekretaris' : 'ketua';
$kelompokFilter = $jenisPenandatangan === 'ketua' ? 'komisioner' : 'sekretariat';

$statusOptions = ($jenisPenandatangan === 'ketua') ? [
    'Ketua' => 'Ketua',
    'Plt. Ketua' => 'Plt. Ketua',
    'Plh. Ketua' => 'Plh. Ketua'
] : [
    'Sekretaris' => 'Sekretaris',
    'Plt. Sekretaris' => 'Plt. Sekretaris',
    'Plh. Sekretaris' => 'Plh. Sekretaris'
];

$statusAktif = $surat['status_jabatan_penandatangan'];
$namaPenandatanganAktif = '';
foreach ($opsi_penandatangan as $status => $p) {
    if (strcasecmp($status, $statusAktif) === 0) {
        $namaPenandatanganAktif = $p['nama'];
        break;
    }
}
?>

<div class="content-inner">
  <h6 class="fw-semi-bold py-2 ">Formulir Edit Surat Tugas Perjadin</h6>
  <hr>
  <form id="formSuratTugas" action="<?= site_url('perjadin/update/' . $surat['id']) ?>" method="post">
    <?= csrf_field() ?>
    <div class="row g-4">
      <!-- Kolom 1 -->
      <div class="col-md-3">
        <div class="mb-3">
          <label>Jenis ST</label>
          <input type="text" class="form-control bg-light" value="<?= esc($surat['jenis_st']) ?>" readonly>
          <input type="hidden" name="jenis_st" value="<?= esc($surat['jenis_st']) ?>">
        </div>

        <div class="mb-3">
          <label>Pejabat Penandatangan</label>
          <input type="text" class="form-control bg-light" value="<?= ucfirst($jenisPenandatangan) ?>" readonly>
          <input type="hidden" name="jenis_penandatangan" id="jenisPenandatangan" value="<?= $jenisPenandatangan ?>">
        </div>

        <div class="mb-3">
          <label>Status Jabatan Penandatangan</label>
          <select name="status_jabatan_penandatangan" id="status_jabatan_penandatangan" class="form-select" onchange="tampilkanNama()">
            <option value="">– Pilih –</option>
            <?php foreach ($statusOptions as $value => $label): ?>
              <?php
                $namaPegawai = $opsi_penandatangan[$value]['nama'] ?? '';
                $selected = strcasecmp($value, $statusAktif) === 0 ? 'selected' : '';
              ?>
              <option value="<?= $value ?>" data-nama="<?= $namaPegawai ?>" <?= $selected ?>>
                  <?= esc($label) ?>
              </option>
            <?php endforeach ?>
          </select>
        </div>

        <div class="mb-3">
          <label>Nama Penandatangan</label>
          <input type="text" name="nama_penandatangan" id="nama_ttd" class="form-control"
            value="<?= esc($namaPenandatanganAktif) ?>" readonly required>
        </div>

        <div class="mb-3">
          <label>Tempat Ditandatangani</label>
          <input type="text" name="tempat_ditandatangani" class="form-control" value="<?= esc($surat['tempat_ttd']) ?>" required>
        </div>

        <div class="mb-3">
          <label>Tanggal Ditandatangani</label>
          <input type="date" name="tanggal_ditandatangani" class="form-control" value="<?= esc($surat['tanggal_ditandatangani']) ?>" required>
        </div>
      </div>

      <!-- Kolom 2 -->
      <div class="col-md-4">
        <div class="mb-3">
          <label>Nomor Surat Tugas</label>
          <input
            type="text"
            name="nomor"
            id="inputNomor"
            class="form-control"
            value="<?= esc($surat['nomor']) ?>"
            required>
          <small class="text-muted d-block mt-1">Bisa diedit manual jika diperlukan.</small>
        </div>

        <div class="mb-3">
          <label>Dasar</label>
          <input type="text" name="dasar" class="form-control" required value="<?= esc($surat['dasar']) ?>">
        </div>

        <div class="mb-3">
          <label>Keperluan</label>
          <input type="text" name="keperluan" class="form-control" required value="<?= esc($surat['keperluan']) ?>">
        </div>

        <div class="mb-3">
          <label>Tanggal Berangkat</label>
          <input type="date" name="tanggal_berangkat" class="form-control" value="<?= esc($surat['tanggal_berangkat']) ?>" required>
        </div>

        <div class="mb-3">
          <label>Tanggal Pulang</label>
          <input type="date" name="tanggal_pulang" class="form-control" value="<?= esc($surat['tanggal_pulang']) ?>" required>
        </div>

        <div class="mb-3">
          <label>Lokasi Tujuan</label>
          <div id="lokasiWrapper">
              <?php foreach ($surat['lokasi'] as $lok): ?>
              <div class="lokasi-item border rounded p-2 mb-2 bg-white">
                  <input type="text" name="lokasi[nama_lokasi][]" class="form-control mb-1" value="<?= esc($lok['nama_lokasi']) ?>" placeholder="Nama Lokasi" required>
                  <input type="text" name="lokasi[alamat_lokasi][]" class="form-control mb-1" value="<?= esc($lok['alamat_lokasi']) ?>" placeholder="Alamat Lokasi">
                  <input type="text" name="lokasi[kota_lokasi][]" class="form-control" value="<?= esc($lok['kota_lokasi']) ?>" placeholder="Kota" required>
                  <button type="button" class="btn btn-sm btn-outline-danger mt-1" onclick="hapusLokasi(this)">Hapus</button>
              </div>
              <?php endforeach ?>
          </div>
          <button type="button" class="btn btn-outline-secondary mt-2" onclick="tambahLokasi()">+ Tambah Lokasi</button>
        </div>
      </div>

      <!-- Kolom 3 -->
      <div class="col-md-5">
        <label>Pegawai yang Diberi Tugas</label>
        <input type="text" class="form-control mb-2" id="cariPegawai" placeholder="Cari nama pegawai...">
        <div class="table-responsive" style="max-height:500px; overflow-y:auto">
          <table class="table table-bordered table-sm align-middle" id="tabelPegawai">
            <thead class="table-light">
              <tr>
                <th width="40px">#</th>
                <th>Nama</th>
                <th>Jabatan</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($pegawai as $p): ?>
                <tr data-kelompok="<?= esc($p['kelompok']) ?>">
                  <td class="text-center">
                    <input type="checkbox" value="<?= $p['id'] ?>" class="form-check-input pegawai-check"
                      <?= in_array($p['id'], $pegawai_terpilih) ? 'checked' : '' ?>>
                  </td>
                  <td><?= esc($p['nama']) ?></td>
                  <td><?= esc($p['jabatan'] ?? '-') ?></td>
                </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="text-end mt-4">
      <a href="<?= site_url('perjadin') ?>" class="btn btn-secondary">Batal</a>
      <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
    </div>
  </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
  const selectedPegawai = new Set(<?= json_encode($pegawai_terpilih ?? []) ?>);
  let kelompokAktif = '';

  // Pasang filter kelompok sebelum inisialisasi DataTable
  $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
    const row = settings.aoData[dataIndex].nTr;
    const kelompok = row.getAttribute('data-kelompok');
    if (!kelompokAktif) return true;
    return kelompok === kelompokAktif;
  });

  $(document).ready(function () {
    // Set kelompokAktif awal sesuai jenis penandatangan
    const jenisPenandatangan = document.getElementById('jenisPenandatangan')?.value || '';
    kelompokAktif = jenisPenandatangan === 'ketua' ? 'komisioner'
                  : jenisPenandatangan === 'sekretaris' ? 'sekretariat'
                  : '';

    // Inisialisasi DataTable
    const table = $('#tabelPegawai').DataTable({
      pageLength: 10,
      lengthChange: false,
      info: false,
      ordering: false,
      searching: true,
      paging: true,
      language: {
        search: '',
        searchPlaceholder: 'Cari nama pegawai...'
      },
      dom: 't<"d-flex justify-content-between mt-2"p>'
    });

    // Search custom
    $('#cariPegawai').on('keyup', function () {
      table.search(this.value).draw();
    });

    // Centang pegawai yang sudah tersimpan
    table.on('draw.dt', function () {
      $('#tabelPegawai input.pegawai-check').each(function () {
        const id = this.value;
        this.checked = selectedPegawai.has(id);
      });
    });

    // Tangkap perubahan checkbox
    $('#tabelPegawai').on('change', '.pegawai-check', function () {
      const id = this.value;
      if (this.checked) {
        selectedPegawai.add(id);
      } else {
        selectedPegawai.delete(id);
      }
    });

    table.draw(); // Apply filter awal
  });

  function tampilkanNama() {
    const select = document.getElementById('status_jabatan_penandatangan');
    const selected = select?.options[select.selectedIndex];
    const nama = selected?.getAttribute('data-nama') || '';
    document.getElementById('nama_ttd').value = nama;
  }

  function tambahLokasi() {
    const wrapper = document.getElementById('lokasiWrapper');
    const el = document.createElement('div');
    el.className = 'lokasi-item border rounded p-2 mb-2 bg-white';
    el.innerHTML = `
      <input type="text" name="lokasi[nama_lokasi][]" class="form-control mb-1" placeholder="Nama Lokasi" required>
      <input type="text" name="lokasi[alamat_lokasi][]" class="form-control mb-1" placeholder="Alamat Lokasi">
      <input type="text" name="lokasi[kota_lokasi][]" class="form-control" placeholder="Kota" required>
      <button type="button" class="btn btn-sm btn-outline-danger mt-1" onclick="hapusLokasi(this)">Hapus</button>
    `;
    wrapper.appendChild(el);
  }

  function hapusLokasi(btn) {
    btn.closest('.lokasi-item').remove();
  }

  // Saat submit, injeksi hidden input pegawai yang dicentang
  document.getElementById('formSuratTugas').addEventListener('submit', function (e) {
    document.querySelectorAll('input.dynamic-pegawai').forEach(el => el.remove());
    selectedPegawai.forEach(function (id) {
      const input = document.createElement('input');
      input.type = 'hidden';
      input.name = 'pegawai_ids[]';
      input.value = id;
      input.classList.add('dynamic-pegawai');
      e.target.appendChild(input);
    });
  });

  window.onload = function () {
    tampilkanNama();
  };
</script>

<?= $this->endSection() ?>
