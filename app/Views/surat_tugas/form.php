<?php
/** @var array $pegawai */
/** @var array $menimbang */
?>

<?= $this->extend('layout/master') ?>

<?= $this->section('head') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view('layout/flash') ?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h4 class="me-auto mb-0">➕ Tambah Surat Tugas</h4>

  <div class="d-flex gap-2">
    <a href="<?= site_url('menimbang') ?>" class="btn btn-outline-secondary">
      <i class="bi bi-card-list"></i> Menimbang
    </a>
  </div>
</div>

<div class="bg-light p-4 rounded">
<form id="formSuratTugas" action="<?= site_url('surattugas/store') ?>" method="post">
  <?= csrf_field() ?>

  <div class="row g-4">
    <!-- Kolom Kiri -->
    <div class="col-md-4">
      <div class="mb-3">
        <label class="form-label">Jenis Surat Tugas</label>
        <select name="jenis_penandatangan" id="jenisPenandatangan" class="form-select" required onchange="filterJenis()">
          <option value="">- Pilih -</option>
          <option value="ketua">Ketua</option>
          <option value="sekretaris">Sekretaris</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Opsi Penandatangan</label>
        <select id="opsiPenandatangan" class="form-select" onchange="tampilkanNama()" disabled>
          <option value="">– Pilih Jenis ST dahulu –</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Nama Penandatangan</label>
        <input type="text" name="nama_penandatangan" id="namaPenandatangan" class="form-control" readonly required>
      </div>

      <div class="mb-3">
        <label class="form-label">Tempat TTD</label>
        <input type="text" name="tempat_ttd" class="form-control" required placeholder="Contoh: Cilacap">
      </div>

      <div class="mb-3">
        <label class="form-label">Tanggal Ditandatangani</label>
        <input type="date" name="tanggal_ditandatangani" class="form-control" value="<?= date('Y-m-d') ?>" required>
      </div>
    </div>

    <!-- Kolom Tengah -->
    <div class="col-md-4">
      <div class="mb-3">
        <label class="form-label">Nomor Surat Tugas</label>
        <input type="text" name="nomor" id="inputNomor" class="form-control" readonly required placeholder="Akan diisi otomatis setelah pilih jenis ST">
      </div>

      <div class="mb-3">
        <label class="form-label">Dasar</label>
        <input type="text" name="dasar" class="form-control" required placeholder="Contoh: Permohonan kegiatan dari ...">
      </div>

      <div class="mb-3">
        <label class="form-label">Keperluan</label>
        <input type="text" name="keperluan" class="form-control" required placeholder="Contoh: Monitoring tahapan Pemilu">
      </div>

      <div class="mb-3">
        <label class="form-label">Tanggal Berangkat</label>
        <input type="date" name="tanggal_berangkat" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Tanggal Pulang</label>
        <input type="date" name="tanggal_pulang" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Lokasi Tujuan</label>
        <div id="lokasiWrapper">
          <div class="lokasi-item border rounded p-3 mb-2 bg-white">
            <div class="mb-2">
              <input type="text" name="lokasi[nama_lokasi][]" class="form-control mb-2" placeholder="Nama Lokasi (contoh: Kecamatan Sidareja)" required>
              <input type="text" name="lokasi[alamat_lokasi][]" class="form-control mb-2" placeholder="Alamat Lokasi (opsional)">
              <input type="text" name="lokasi[kota_lokasi][]" class="form-control" placeholder="Kota (contoh: Cilacap)" required>
            </div>
            <div class="text-end">
              <button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusLokasi(this)">Hapus</button>
            </div>
          </div>
        </div>
        <button type="button" class="btn btn-outline-secondary mt-2" onclick="tambahLokasi()">+ Tambah Lokasi</button>
      </div>
    </div>

    <!-- Kolom Pegawai Ditugaskan -->
    <div class="col-md-4">
      <label class="form-label">Pegawai yang Diberi Tugas</label>
      <div class="mb-2">
        <input type="text" class="form-control" id="cariPegawai" placeholder="Cari nama pegawai...">
      </div>
      <div class="table-responsive" style="max-height: 500px; overflow-y:auto">
        <table id="tabelPegawai" class="table table-bordered table-sm align-middle">
          <thead class="table-light">
            <tr>
              <th width="40px">#</th>
              <th>Nama</th>
              <th>Jabatan</th>
            </tr>
          </thead>
          <tbody id="daftarPegawai">
            <?php foreach ($pegawai as $kelompok => $daftar): ?>
              <?php foreach ($daftar as $p): ?>
                <tr data-kelompok="<?= strtolower($kelompok) ?>">
                  <td class="text-center">
                    <input type="checkbox" name="pegawai_ids[]" value="<?= $p['id'] ?>" class="form-check-input">
                  </td>
                  <td><?= esc($p['nama']) ?></td>
                  <td><?= esc($p['jabatan'] ?? '-') ?></td>
                </tr>
              <?php endforeach ?>
            <?php endforeach ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="text-end mt-4">
    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
    <a href="<?= site_url('surattugas') ?>" class="btn btn-secondary">Batal</a>
  </div>
</form>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
document.getElementById('formSuratTugas').addEventListener('submit', function (e) {
  let isValid = true;
  let message = '';

  const jenis = document.getElementById('jenisPenandatangan').value;
  const opsi = document.getElementById('opsiPenandatangan').value;
  const nama = document.getElementById('namaPenandatangan').value;

  if (!jenis) {
    isValid = false;
    message = 'Jenis Surat Tugas harus dipilih.';
  } else if (!opsi) {
    isValid = false;
    message = 'Opsi Penandatangan harus dipilih.';
  } else if (!nama) {
    isValid = false;
    message = 'Nama Penandatangan harus tersedia.';
  }

  const namaLokasi = document.querySelectorAll('input[name="lokasi[nama_lokasi][]"]');
  const kotaLokasi = document.querySelectorAll('input[name="lokasi[kota_lokasi][]"]');

  if (namaLokasi.length === 0 || kotaLokasi.length === 0) {
    isValid = false;
    message = 'Minimal satu lokasi harus ditambahkan.';
  } else {
    for (let i = 0; i < namaLokasi.length; i++) {
      if (!namaLokasi[i].value.trim() || !kotaLokasi[i].value.trim()) {
        isValid = false;
        message = 'Semua lokasi harus memiliki Nama dan Kota.';
        break;
      }
    }
  }

  const pegawaiChecked = document.querySelectorAll('input[name="pegawai_ids[]"]:checked');
  if (pegawaiChecked.length === 0) {
    isValid = false;
    message = 'Pilih minimal satu pegawai yang diberi tugas.';
  }

  if (!isValid) {
    e.preventDefault();
    alert(message);
  }
});

let kelompokAktif = '';

$.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
  const row = settings.aoData[dataIndex].nTr;
  const kelompok = row.getAttribute('data-kelompok');
  if (!kelompokAktif) return false;
  return kelompok === kelompokAktif;
});

$(document).ready(function () {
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

  $('#cariPegawai').on('keyup', function () {
    table.search(this.value).draw();
  });

  table.draw();
});

function filterJenis() {
  const jenis = $('#jenisPenandatangan').val();
  $('#namaPenandatangan').val('');
  $('#opsiPenandatangan').html('<option value="">– Pilih –</option>');
  $('#opsiPenandatangan').prop('disabled', true);
  $('#inputNomor').val('');

  if (!jenis) {
    kelompokAktif = '';
    $('#tabelPegawai').DataTable().draw();
    return;
  }

  $.get(`<?= site_url('surattugas/penandatangan') ?>/${jenis}`, function (data) {
    let opsi = '<option value="">– Pilih Penandatangan –</option>';
    data.forEach(p => {
      opsi += `<option value="${p.label}" data-nama="${p.nama}">${p.label}</option>`;
    });
    $('#opsiPenandatangan').html(opsi).prop('disabled', false);
  });

  kelompokAktif = (jenis === 'ketua') ? 'komisioner' :
                  (jenis === 'sekretaris') ? 'sekretariat' : '';
  $('#tabelPegawai').DataTable().search('').draw();
}

function tampilkanNama() {
  const nama = $('#opsiPenandatangan option:selected').data('nama') || '';
  const jenis = $('#jenisPenandatangan').val();
  const opsi = $('#opsiPenandatangan').val();

  $('#namaPenandatangan').val(nama);

  if (jenis && opsi) {
    $.get(`<?= site_url('surattugas/generate-nomor') ?>/${jenis}/${encodeURIComponent(opsi)}`, function (res) {
      $('#inputNomor').val(res.format);
    });
  }
}

function tambahLokasi() {
  const wrapper = document.getElementById('lokasiWrapper');
  const el = document.createElement('div');
  el.className = 'lokasi-item border rounded p-3 mb-2 bg-white';
  el.innerHTML = `
    <div class="mb-2">
      <input type="text" name="lokasi[nama_lokasi][]" class="form-control mb-2" placeholder="Nama Lokasi" required>
      <input type="text" name="lokasi[alamat_lokasi][]" class="form-control mb-2" placeholder="Alamat Lokasi">
      <input type="text" name="lokasi[kota_lokasi][]" class="form-control" placeholder="Kota" required>
    </div>
    <div class="text-end">
      <button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusLokasi(this)">Hapus</button>
    </div>
  `;
  wrapper.appendChild(el);
}

function hapusLokasi(button) {
  button.closest('.lokasi-item').remove();
}
</script>


</script>

<?= $this->endSection() ?>
