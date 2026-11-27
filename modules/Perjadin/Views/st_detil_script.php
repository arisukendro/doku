<script>
document.addEventListener('DOMContentLoaded', function () {
  // ====== Elemen & Modal ======
  const modalElement = document.getElementById('spdModal');
  const modal = new bootstrap.Modal(modalElement);
  const nomorInput = document.getElementById('nomorSpd');
  const jenisFormulir = document.getElementById('jenisFormulir');
  const jenisFormulirHidden = document.getElementById('jenisFormulirHidden');
  const form = document.getElementById('formSpd');
  const pegawaiIdInput = document.getElementById('pegawaiIdSpd');
  const modalTitle = document.getElementById('spdModalLabel');
  const suratId = <?= json_encode($surat['id']) ?>;
  const namaPegawaiSpd = document.getElementById('namaPegawaiSpd');

  const deleteModalEl = document.getElementById('deleteSpdModal');
  const deleteModal = new bootstrap.Modal(deleteModalEl);
  const deleteSpdId = document.getElementById('deleteSpdId');
  const deleteSpdNama = document.getElementById('deleteSpdNama');

  const pengeluaranModalEl = document.getElementById('pengeluaranSpdModal');
  const pengeluaranModal = new bootstrap.Modal(pengeluaranModalEl);
  const pengeluaranSpdId = document.getElementById('pengeluaranSpdId');
  const pengeluaranTitle = document.getElementById('pengeluaranSpdModalLabel');

  // ====== Generate Nomor SPD/LK ======
  function generateNomor(jenis) {
    const currentValue = nomorInput.value.trim();
    let prefix = '';
    let suffix = '';

    if (currentValue && currentValue.includes('/')) {
      const parts = currentValue.split('/');
      if (parts.length === 4) {
        prefix = parts[0];               // nomor urut
        suffix = parts[2] + '/' + parts[3]; // ROMAWI/Tahun
      }
    }

    fetch(`<?= site_url('spd/generate-nomor') ?>?jenis=${jenis}&surat=${suratId}`)
      .then(res => res.json())
      .then(data => {
        if (data.nomor) {
          const generated = data.nomor;
          const kodeBaru = generated.split('/')[1]; // KODE-SPD atau KODE-LK
          if (prefix && suffix) {
            nomorInput.value = `${prefix}/${kodeBaru}/${suffix}`;
          } else {
            nomorInput.value = generated;
          }
        }
      })
      .catch(err => {
        console.error('Gagal generate nomor SPD:', err);
        nomorInput.value = '';
      });
  }

  // ====== Buat Form SPD ======
  document.querySelectorAll('.btn-spd').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const pegawaiId = this.dataset.pegawai;
      const pegawaiNama = this.dataset.nama;

      form.reset();
      pegawaiIdInput.value = pegawaiId;
      modalTitle.textContent = 'Formulir SPD / Lembar Konfirmasi';
      namaPegawaiSpd.textContent = pegawaiNama;

      nomorInput.removeAttribute('readonly');
      jenisFormulir.removeAttribute('disabled');

      jenisFormulir.value = 'SPD';
      jenisFormulirHidden.value = 'SPD';

      generateNomor('spd');
      modal.show();
    });
  });

  // ====== Edit Form SPD ======
  document.querySelectorAll('.btn-edit-spd').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const pegawaiId = this.dataset.pegawai;
      const pegawaiNama = this.dataset.nama;
      const spdData = JSON.parse(this.dataset.json);

      form.reset();
      pegawaiIdInput.value = pegawaiId;
      modalTitle.textContent = 'Ubah Formulir SPD / Lembar Konfirmasi';
      namaPegawaiSpd.textContent = pegawaiNama;

      nomorInput.setAttribute('readonly', true);
      jenisFormulir.setAttribute('disabled', true);

      nomorInput.value = spdData.nomor_spd || '';
      jenisFormulir.value = spdData.jenis_formulir || 'SPD';
      jenisFormulirHidden.value = spdData.jenis_formulir || 'SPD';

      form.querySelector('[name="tingkat_biaya"]').value = spdData.tingkat_biaya || '';
      form.querySelector('[name="kendaraan"]').value = spdData.kendaraan || '';
      form.querySelector('[name="akun"]').value = spdData.akun || '';

      modal.show();
    });
  });

  // ====== Ganti Jenis Formulir (SPD/LK) saat TAMBAH ======
  jenisFormulir.addEventListener('change', function () {
    if (jenisFormulir.hasAttribute('disabled')) return; // mode edit: tidak merubah
    const jenis = jenisFormulir.value.toLowerCase();
    jenisFormulirHidden.value = jenisFormulir.value; // sinkronkan hidden input
    if (jenis) generateNomor(jenis);
  });

  // ====== Delete SPD ======
  document.querySelectorAll('.btn-delete-spd').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const id = this.dataset.id;
      const nama = this.dataset.nama;
      deleteSpdId.value = id;
      deleteSpdNama.textContent = nama;
      deleteModal.show();
    });
  });


// ====== Kelola Pengeluaran SPD ======
document.querySelectorAll('.btn-pengeluaran-spd').forEach(function (btn) {
  btn.addEventListener('click', function () {

    const spdId = this.dataset.spdId;
    const spdNo = this.dataset.spdNo;
    const keperluan = this.dataset.keperluan;
    const nama = this.dataset.nama;

    const modalEl = document.getElementById('pengeluaranSpdModal');
    const modal = new bootstrap.Modal(modalEl);

    document.getElementById('pengeluaranSpdId').value = spdId;
    document.getElementById('pengeluaranNomorSpd').textContent = spdNo;
    document.getElementById('pengeluaranPerihal').textContent = keperluan;
    document.getElementById('pengeluaranNamaPegawai').textContent = nama;

    // Reset input
    modalEl.querySelectorAll('input').forEach(el => {
      if (el.type !== 'hidden' && !el.name.includes('csrf')) {
        el.value = '';
      }
    });

    // 🔥 Ambil data fresh dari server
    fetch(`<?= site_url('spd/pengeluaran') ?>/${spdId}`)
      .then(res => res.json())
      .then(data => {
        if (data) {
          for (const key in data) {
            const field = modalEl.querySelector(`[name="${key}"]`);
            if (field) field.value = data[key] ?? '';
          }
        }
      });

    modal.show();
  });
});


// Cetak UM dan Kuitansi Rampung
let cetakSpdId = null;
let cetakType = null;

const modalTanggalEl = document.getElementById('modalTanggalCetak');
const modalTanggal = new bootstrap.Modal(modalTanggalEl);

document.querySelectorAll('.btn-cetak-kuitansi').forEach(btn => {
  btn.addEventListener('click', function () {
    cetakSpdId = this.dataset.spdId;
    cetakType = this.dataset.type;

    document.getElementById('tanggalCetakInput').value = '';
    modalTanggal.show();
  });
});

document.getElementById('btnProsesCetak').addEventListener('click', function () {
  const tanggal = document.getElementById('tanggalCetakInput').value;

  if (!tanggal) {
    alert('Pilih tanggal terlebih dahulu');
    return;
  }

  const url = `<?= site_url('spd/cetak-kuitansi-') ?>${cetakType}/${cetakSpdId}?tanggal=${tanggal}`;
  window.open(url, '_blank');

  modalTanggal.hide();
});

// Cetak Surat Tugas & SPD dengan pilihan TTD Manual / Digital
let cetakTtdUrl = null;
const modalPilihTtdEl = document.getElementById('modalPilihTtd');
const modalPilihTtd = modalPilihTtdEl ? new bootstrap.Modal(modalPilihTtdEl) : null;

document.querySelectorAll('.btn-cetak-ttd').forEach(btn => {
  btn.addEventListener('click', function () {
    cetakTtdUrl = this.dataset.url;
    const titleEl = document.getElementById('modalPilihTtdTitle');
    if (titleEl) {
      titleEl.textContent = this.dataset.title || 'Pilih Jenis Tanda Tangan';
    }
    const manualRadio = document.getElementById('ttdManual');
    if (manualRadio) {
      manualRadio.checked = true;
    }
    modalPilihTtd?.show();
  });
});

document.getElementById('btnProsesCetakTtd')?.addEventListener('click', function () {
  if (!cetakTtdUrl) return;
  const selected = document.querySelector('input[name="jenisTtdOption"]:checked');
  const ttd = selected ? selected.value : 'manual';
  const separator = cetakTtdUrl.includes('?') ? '&' : '?';
  window.open(`${cetakTtdUrl}${separator}ttd=${encodeURIComponent(ttd)}`, '_blank');
  modalPilihTtd?.hide();
});


// ====== Dropzone Dokumentasi (Upload) ======
const dropzoneDokumentasiEl = document.getElementById('dropzoneDokumentasi');
if (dropzoneDokumentasiEl && typeof Dropzone !== 'undefined') {
  Dropzone.autoDiscover = false;

  const dz = dropzoneDokumentasiEl.dropzone
    ? dropzoneDokumentasiEl.dropzone
    : new Dropzone(dropzoneDokumentasiEl, {
        paramName: "file",
        maxFilesize: 5,
        acceptedFiles: "image/jpeg,image/png",
        clickable: true,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        timeout: 180000,
      });

  if (!dz.__csrfBound) {
    dz.__csrfBound = true;

    dz.on('sending', function (file, xhr, formData) {
      const csrfInput = dropzoneDokumentasiEl.querySelector('input[type="hidden"][name^="csrf"]');
      if (csrfInput) {
        formData.append(csrfInput.name, csrfInput.value);
      }
    });

    dz.on('success', function (file, response) {
      if (response && response.csrf_name && response.csrf_hash) {
        document.querySelectorAll('input[type="hidden"][name^="csrf"]').forEach((input) => {
          input.name = response.csrf_name;
          input.value = response.csrf_hash;
        });
      }
      location.reload();
    });

    dz.on('error', function (file, message, xhr) {
      if (xhr && xhr.responseText) {
        try {
          const payload = JSON.parse(xhr.responseText);
          if (payload && payload.csrf_name && payload.csrf_hash) {
            document.querySelectorAll('input[type="hidden"][name^="csrf"]').forEach((input) => {
              input.name = payload.csrf_name;
              input.value = payload.csrf_hash;
            });
          }
          if (payload && payload.error && typeof payload.error === 'string') {
            message = payload.error;
          }
        } catch (e) {
          // response non-JSON, abaikan
        }
      }

      const text = (typeof message === "string")
        ? message
        : ((message && message.message) ? message.message : "Upload gagal.");
      if (window.alert) {
        alert(text);
      }
    });
  }
}

// ====== Editor Laporan (Summernote, serupa modul Agenda Kegiatan) ======
const laporanStatus = document.getElementById('laporanAutosaveStatus');
if (laporanStatus) {
  laporanStatus.textContent = 'Mode edit aktif';
  laporanStatus.className = 'small text-muted';
}

if ($('#isi_laporan').length && typeof $.fn.summernote === 'function') {
  $('#isi_laporan').summernote({
    placeholder: 'Tulis laporan perjalanan dinas di sini...',
    height: 260,
    buttons: {
      tableSimple: function (context) {
        const ui = $.summernote.ui;
        return ui.button({
          contents: '<i class="bi bi-table"></i>',
          tooltip: 'Sisipkan tabel',
          click: function () {
            const rows = parseInt(prompt('Jumlah baris tabel:', '3'), 10);
            const cols = parseInt(prompt('Jumlah kolom tabel:', '3'), 10);
            if (!Number.isInteger(rows) || rows < 1 || !Number.isInteger(cols) || cols < 1) {
              alert('Jumlah baris/kolom harus angka minimal 1');
              return;
            }
            context.invoke('editor.insertTable', rows + 'x' + cols);
          }
        }).render();
      }
    },
    toolbar: [
      ['style', ['bold', 'italic', 'underline', 'clear']],
      ['para', ['ul', 'ol']],
      ['table', ['tableSimple']],
      ['insert', ['link', 'hr']],
      ['view', ['codeview']]
    ]
  });
}


});
</script>
