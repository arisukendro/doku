<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('head') ?> <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"> <?= $this->endSection() ?>
<?= $this->section('content') ?>

<style>
  .perjadin-head {
    background: linear-gradient(135deg, #b4232c 0%, #d63b44 58%, #ef6b73 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(182, 35, 44, 0.22);
  }
  .perjadin-head h5 { margin: 0; font-weight: 700; }
  .perjadin-head-sub { color: rgba(255,255,255,.88); }
</style>

<div class="perjadin-head mb-3">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <h5 class="me-auto mb-1">📝 Perjalanan Dinas</h5>
      <small class="perjadin-head-sub">Formulir tambah surat tugas perjalanan dinas</small>
    </div>
    <div class="d-flex gap-2 flex-wrap">
    <a href="<?= site_url('perjadin/create') ?>" class="btn btn-light">
      <i class="bi bi-plus-circle"></i> Baru
    </a>
    <a href="<?= site_url('pengaturan-surattugas') ?>" class="btn btn-outline-light">
      <i class="bi bi-gear"></i> Pengaturan
    </a>
    <a href="<?= site_url('menimbang') ?>" class="btn btn-outline-light">
      <i class="bi bi-card-list"></i> Klausul Menimbang
    </a>
    <a href="<?= site_url('perjadin/monitoring-filter') ?>" class="btn btn-outline-light">
      <i class="bi bi-calendar3"></i> Monitoring
    </a>
    </div>
  </div>
</div>

<h6 class="fw-semibold mb-1">Formulir Tambah Surat Tugas</h6>
<div class="text-muted mb-3 small">Isi data perjalanan dinas dan pegawai yang ditugaskan.</div>

<div class="content-inner py-2 bg-light rounded p-3 ">
  <form id="formSuratTugas" action="<?= site_url('perjadin/store') ?>" method="post">
    <?= csrf_field() ?>

    <div class="row g-4">
      <!-- Kolom Kiri -->
      <div class="col-md-3">
        <div class="mb-3">
          <label class="form-label">Jenis ST</label>
          <select name="jenis_st" class="form-select" required>
            <option value="">- Pilih -</option>
            <option value="APBN">APBN</option>
            <option value="Pilgub">Pilgub</option>
            <option value="Pilbup">Pilbup</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Pejabat Penandatangan</label>
          <select name="jenis_penandatangan" id="jenisPenandatangan" class="form-select" required onchange="filterJenis()" disabled>
            <option value="">- Pilih -</option>
            <option value="ketua">Ketua</option>
            <option value="sekretaris">Sekretaris</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Status Jabatan Penandatangan</label>
          <select name="status_jabatan_penandatangan" id="status_jabatan_penandatangan" class="form-select" onchange="tampilkanNama()" disabled>
            <option value="">– Pilih Jenis ST dahulu –</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Nama Penandatangan</label>
          <input type="text" name="nama_penandatangan" id="namaPenandatangan" class="form-control" readonly required>
        </div>

        <div class="mb-3">
          <label class="form-label">Tempat Ditandatangani</label>
          <input type="text" name="tempat_ttd" class="form-control" value="<?= esc($nama_kota ?? '') ?>" required placeholder="Contoh: <?=app_setting('kabkota')?> ">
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
          <input type="text" name="nomor" id="inputNomor" class="form-control" required placeholder="Otomatis setelah pilih Pejabat Penandatangan">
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
                <input type="text" name="lokasi[nama_lokasi][]" class="form-control mb-2" placeholder="Nama Lokasi (contoh: Kantor Kec. <?=app_setting('kabkota')?> )" required>
                <input type="text" name="lokasi[alamat_lokasi][]" class="form-control mb-2" placeholder="Alamat Lokasi (opsional)">
                <input type="text" name="lokasi[kota_lokasi][]" class="form-control" placeholder="Kota (contoh: <?=app_setting('kabkota')?> )" required>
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
      <div class="col-md-5">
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
                      <input type="checkbox" value="<?= $p['id'] ?>" class="form-check-input pegawai-check">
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
      <a href="<?= site_url('perjadin') ?>" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
let selectedPegawai = new Set();

// Inisialisasi dari checkbox yang sudah dicentang saat load awal
$(document).ready(function () {
  $('#tabelPegawai input.pegawai-check:checked').each(function () {
    selectedPegawai.add($(this).val());
  });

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

  // Reset penandatangan jika Jenis ST diubah
  $('select[name="jenis_st"]').on('change', function () {
    const jenisSt = $(this).val();
    $('#jenisPenandatangan').val('').prop('disabled', !jenisSt);
    $('#status_jabatan_penandatangan').html('<option value="">– Pilih Jenis Penandatangan –</option>').prop('disabled', true);
    $('#namaPenandatangan').val('');
    $('#inputNomor').val('');
  });

  table.draw();
});

// DataTables search filter berdasarkan kelompok
let kelompokAktif = '';
$.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
  const row = settings.aoData[dataIndex].nTr;
  const kelompok = row.getAttribute('data-kelompok');
  if (!kelompokAktif) return false;
  return kelompok === kelompokAktif;
});

$('#tabelPegawai tbody').on('change', 'input.pegawai-check', function () {
  const id = $(this).val();
  if (this.checked) {
    selectedPegawai.add(id);
  } else {
    selectedPegawai.delete(id);
  }
});

$('#tabelPegawai').on('draw.dt', function () {
  $('#tabelPegawai input.pegawai-check').each(function () {
    const id = $(this).val();
    this.checked = selectedPegawai.has(id);
  });
});

function filterJenis() {
  const jenis = $('#jenisPenandatangan').val();
  const jenisSt = $('select[name="jenis_st"]').val();

  $('#namaPenandatangan').val('');
  $('#status_jabatan_penandatangan').html('<option value="">– Pilih –</option>').prop('disabled', true);
  $('#inputNomor').val('');

  if (!jenis || !jenisSt) {
    kelompokAktif = '';
    $('#tabelPegawai').DataTable().draw();
    return;
  }

  $.get(`<?= site_url('perjadin/penandatangan') ?>/${jenis}`, function (data) {
    let opsi = '<option value="">– Pilih Penandatangan –</option>';
    data.forEach(p => {
      opsi += `<option value="${p.label}" data-nama="${p.nama}">${p.label}</option>`;
    });
    $('#status_jabatan_penandatangan').html(opsi).prop('disabled', false);
    generateNomor(jenisSt, jenis);
  });

  kelompokAktif = (jenis === 'ketua') ? 'komisioner' : 'sekretariat';
  $('#tabelPegawai').DataTable().search('').draw();
}

function tampilkanNama() {
  const nama = $('#status_jabatan_penandatangan option:selected').data('nama') || '';
  $('#namaPenandatangan').val(nama);
}

function generateNomor(jenisSt, jenis) {
  if (!jenisSt || !jenis) return;
  $.get(`<?= site_url('perjadin/generate-nomor') ?>/${jenisSt}/${jenis}`, function (res) {
    $('#inputNomor').val(res.format);
  });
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

document.getElementById('formSuratTugas').addEventListener('submit', function (e) {
  // Validasi dasar
  let isValid = true;
  let message = '';

  const jenis = document.getElementById('jenisPenandatangan').value;
  const opsi = document.getElementById('status_jabatan_penandatangan').value;
  const nama = document.getElementById('namaPenandatangan').value;

  if (!jenis || !opsi || !nama) {
    isValid = false;
    message = 'Penandatangan harus lengkap.';
  }

  const namaLokasi = document.querySelectorAll('input[name="lokasi[nama_lokasi][]"]');
  const kotaLokasi = document.querySelectorAll('input[name="lokasi[kota_lokasi][]"]');
  if (namaLokasi.length === 0 || kotaLokasi.length === 0) {
    isValid = false;
    message = 'Minimal satu lokasi harus diisi.';
  }

  if (selectedPegawai.size === 0) {
    isValid = false;
    message = 'Minimal satu pegawai harus dipilih.';
  }

  if (!isValid) {
    e.preventDefault();
    alert(message);
    return;
  }

  // Tambahkan input hidden untuk semua pegawai yang dipilih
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
</script>
<?= $this->endSection() ?>
