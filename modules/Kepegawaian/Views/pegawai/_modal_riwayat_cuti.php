<!-- Modal Tambah Cuti -->
<div class="modal fade" id="modalTambahCuti" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form method="post" action="<?= site_url('riwayat-cuti/store') ?>" enctype="multipart/form-data" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="pegawai_id" value="<?= $pegawai['id'] ?>">

      <div class="modal-header">
        <h5 class="modal-title">Ajukan Cuti Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <?php $tahunNow = date('Y'); ?>
        <div class="row text-center g-2 mb-3">
          <div class="col-4">
            <div class="border rounded p-2 small bg-light">
              <div class="fw-bold text-primary">Sisa cuti <?= $tahunNow ?></div>
              <div><?= $sisaCuti[$tahunNow] ?? 0 ?> hari</div>
            </div>
          </div>
          <div class="col-4">
            <div class="border rounded p-2 small bg-light">
              <div class="fw-bold text-success">Sisa cuti <?= $tahunNow-1 ?></div>
              <div><?= $sisaCuti[$tahunNow-1] ?? 0 ?> hari</div>
            </div>
          </div>
          <div class="col-4">
            <div class="border rounded p-2 small bg-light">
              <div class="fw-bold text-warning">Sisa cuti <?= $tahunNow-2 ?></div>
              <div><?= $sisaCuti[$tahunNow-2] ?? 0 ?> hari</div>
            </div>
          </div>
        </div>

        <div class="row g-2">
          <div class="col-md-6">
            <label class="form-label">Masa Kerja</label>
            <input type="text" name="masa_kerja" class="form-control"
              value="<?= isset($sk_terbaru) ? esc($sk_terbaru['masa_kerja_tahun_aktual'] . ' tahun ' . $sk_terbaru['masa_kerja_bulan_aktual'] . ' bulan') : '' ?>"
              required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Jenis Cuti</label>
            <select name="jenis_cuti" class="form-control" required>
              <option value="">-- Pilih Jenis Cuti --</option>
              <option value="Cuti Tahunan">Cuti Tahunan</option>
              <option value="Cuti Sakit">Cuti Sakit</option>
              <option value="Cuti Alasan Penting">Cuti Alasan Penting</option>
              <option value="Cuti Besar">Cuti Besar</option>
              <option value="Cuti Melahirkan">Cuti Melahirkan</option>
              <option value="Cuti di Luar Tanggungan Negara">Cuti di Luar Tanggungan Negara</option>
            </select>
          </div>
        </div>

        <div class="row g-2 mt-2">
          <div class="col-md-6">
            <label class="form-label">Tanggal Mulai</label>
            <input type="text" name="tanggal_mulai" class="form-control datepicker" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Tanggal Selesai</label>
            <input type="text" name="tanggal_selesai" class="form-control datepicker" required>
          </div>
        </div>

        <div class="row g-2 mt-2">
          <div class="col-md-6">
            <label class="form-label">Alasan Cuti</label>
            <input type="text" name="alasan_cuti" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Alamat Selama Cuti</label>
            <input type="text" name="alamat_selama_cuti" class="form-control" required>
          </div>
        </div>

        <div class="row g-2 mt-2">
          <div class="col-md-6">
            <label class="form-label">Nomor HP</label>
            <input type="text" name="no_hp" class="form-control" value="<?= esc($pegawai['no_hp'] ?? '') ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Berkas Pendukung (jika ada)</label>
            <input type="file" name="berkas" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
          </div>
        </div>

        <!-- PILIH TANDA TANGAN -->
        <div class="row g-2 mt-3">
          <div class="col-md-6">
            <label class="form-label">Tanda Tangan Pemohon</label>
            <select name="tanda_tangan" id="tanda-tangan-select" class="form-control">
              <option value="Ya">Ya, gunakan tanda tangan tersimpan</option>
              <option value="Tidak">Tidak, saya akan tanda tangan langsung</option>
            </select>
          </div>
        </div>

        <!-- CANVAS & PREVIEW -->
        <div id="ttd-container" class="mt-3" style="display:none;">
          <label class="form-label">Gambar Tanda Tangan</label><br>

          <canvas id="ttd-canvas" width="450" height="200" style="border:1px solid #999; border-radius:6px;"></canvas>

          <div class="mt-2">
            <button type="button" id="btnClear" class="btn btn-sm btn-warning">
              <i class="bi bi-x-circle"></i> Bersihkan
            </button>
          </div>

          <input type="hidden" name="ttd_image" id="ttd-image">

          <div class="mt-3">
            <label class="form-label">Preview:</label><br>
            <img id="preview-ttd" src="" class="border rounded" style="max-width:250px; display:none;">
          </div>
        </div>

      </div>

      <div class="modal-footer">
        <button class="btn btn-success">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit Cuti -->
<div class="modal fade" id="modalEditCuti" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form method="post" action="<?= site_url('riwayat-cuti/update') ?>" enctype="multipart/form-data" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="edit-id">
      <input type="hidden" name="pegawai_id" value="<?= $pegawai['id'] ?>">

      <div class="modal-header">
        <h5 class="modal-title">Ubah Pengajuan Cuti</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <?php $tahunNow = date('Y'); ?>
        <div class="col-md-12 col-12">
          <div class="row text-center g-2 mb-3">
            <div class="col-4">
                <div class="border rounded p-2 small bg-light">
                    <div class="fw-bold text-primary">Sisa cuti <?= $tahunNow ?></div>
                    <div><?= $sisaCuti[$tahunNow] ?? 0 ?> hari</div>
                </div>
            </div>

            <div class="col-4">
                <div class="border rounded p-2 small bg-light">
                    <div class="fw-bold text-success">Sisa cuti <?= $tahunNow - 1 ?></div>
                    <div><?= $sisaCuti[$tahunNow-1] ?? 0 ?> hari</div>
                </div>
            </div>

            <div class="col-4">
                <div class="border rounded p-2 small bg-light">
                    <div class="fw-bold text-warning">Sisa cuti <?= $tahunNow - 2 ?></div>
                    <div><?= $sisaCuti[$tahunNow-2] ?? 0 ?> hari</div>
                </div>
            </div>
          </div>
        </div>

        <div class="row g-2">
          <div class="col-md-6">
            <label class="form-label">Masa Kerja</label>
            <input type="text" name="masa_kerja" id="edit-masa-kerja" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Jenis Cuti</label>
            <select name="jenis_cuti" id="edit-jenis-cuti" class="form-control" required>
              <option value="Cuti Tahunan">Cuti Tahunan</option>
              <option value="Cuti Sakit">Cuti Sakit</option>
              <option value="Cuti Alasan Penting">Cuti Alasan Penting</option>
              <option value="Cuti Besar">Cuti Besar</option>
              <option value="Cuti Melahirkan">Cuti Melahirkan</option>
              <option value="Cuti di Luar Tanggungan Negara">Cuti di Luar Tanggungan Negara</option>
            </select>
          </div>
        </div>

        <div class="row g-2 mt-2">
          <div class="col-md-6">
            <label class="form-label">Tanggal Mulai</label>
            <input type="text" name="tanggal_mulai" id="edit-tanggal-mulai" class="form-control datepicker" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Tanggal Selesai</label>
            <input type="text" name="tanggal_selesai" id="edit-tanggal-selesai" class="form-control datepicker" required>
          </div>
        </div>

        <div class="row g-2 mt-2 align-items-center">
          <div class="col-md-6">
            <label class="form-label">Alasan Cuti</label>
            <input type="text"  name="alasan_cuti" id="edit-alasan" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Alamat Selama Cuti</label>
            <input type="text"  name="alamat_selama_cuti" id="edit-alamat" class="form-control" >
          </div>
        </div>


        <div class="row g-2 mt-2 align-items-center">
          <div class="col-md-6">
            <label class="form-label">Nomor HP</label>
            <input type="text" name="no_hp" id="edit-no-hp" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">Berkas Pendukung (jika ada)</label>
            <input type="file" name="berkas" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
          </div>
        </div>
        <div class="row g-2 mt-2 align-items-center">
          <div class="col-md-6">
            <label class="form-label">Tanda Tangan Pemohon</label>
            <select name="tanda_tangan" id="edit-tanda-tangan" class="form-control select2">
              <option value="Ya">Ya, gunakan tanda tangan tersimpan</option>
              <option value="Tidak">Tidak, saya akan tanda tangan langsung</option>
            </select>
          </div>
        </div>

        <div id="preview-ttd" class="mt-2 d-none text-center">
            <label class="form-label fw-bold">Preview Tanda Tangan</label>
            <div>
                <img id="ttd-img" src="" alt="TTD" class="img-thumbnail" style="max-height:120px">
            </div>
        </div>

      </div>

      <div class="modal-footer">
        <button class="btn btn-success">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Hapus Cuti -->
<div class="modal fade" id="modalHapusCuti" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="" id="formHapusCuti" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title">Hapus Riwayat Cuti</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Yakin ingin menghapus cuti berikut?</p>
        <div class="fw-bold" id="cutiInfo"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-danger">Hapus</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>


<!-- ====================================================== -->
<!-- JAVASCRIPT UNTUK CANVAS TANDA TANGAN                   -->
<!-- ====================================================== -->
  <script>
  document.addEventListener('DOMContentLoaded', function() {

    const selectTTD = document.getElementById('tanda-tangan-select');
    const container = document.getElementById('ttd-container');
    const canvas = document.getElementById('ttd-canvas');
    const ctx = canvas.getContext('2d');
    const inputImage = document.getElementById('ttd-image');
    const preview = document.getElementById('preview-ttd');
    const btnClear = document.getElementById('btnClear');

    let drawing = false;

    function showCanvas() {
      container.style.display = (selectTTD.value === 'Tidak') ? 'block' : 'none';
    }

    selectTTD.addEventListener('change', showCanvas);

    // Start
    canvas.addEventListener('mousedown', () => drawing = true);
    canvas.addEventListener('mouseup', () => {
      drawing = false;
      inputImage.value = canvas.toDataURL("image/png");
      preview.src = inputImage.value;
      preview.style.display = "block";
    });
    canvas.addEventListener('mouseleave', () => drawing = false);

    canvas.addEventListener('mousemove', function(e) {
      if (!drawing) return;
      const rect = canvas.getBoundingClientRect();
      ctx.lineWidth = 2;
      ctx.lineCap = "round";
      ctx.strokeStyle = "#000";

      ctx.lineTo(e.clientX - rect.left, e.clientY - rect.top);
      ctx.stroke();
      ctx.beginPath();
      ctx.moveTo(e.clientX - rect.left, e.clientY - rect.top);
    });

    btnClear.addEventListener('click', function() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      inputImage.value = "";
      preview.style.display = "none";
    });

  });
  </script>
  <script>

    function editCuti(data) {
      const modal = new bootstrap.Modal(document.getElementById('modalEditCuti'));
      document.getElementById('edit-id').value = data.id ?? '';
      document.getElementById('edit-masa-kerja').value = data.masa_kerja ?? '';
      document.getElementById('edit-jenis-cuti').value = data.jenis_cuti ?? '';
      document.getElementById('edit-tanggal-mulai').value = data.tanggal_mulai ?? '';
      document.getElementById('edit-tanggal-selesai').value = data.tanggal_selesai ?? '';
      document.getElementById('edit-alasan').value = data.alasan_cuti ?? '';
      document.getElementById('edit-alamat').value = data.alamat_selama_cuti ?? '';
      document.getElementById('edit-no-hp').value = data.no_hp ?? '';
      document.getElementById('edit-tanda-tangan').value = data.tanda_tangan ?? 'Ya';

      modal.show();
    }

    const hapusModalCuti = document.getElementById('modalHapusCuti');
    hapusModalCuti.addEventListener('show.bs.modal', function (event) {
      const button = event.relatedTarget;
      const id = button.getAttribute('data-id');
      const label = button.getAttribute('data-label');

      document.getElementById('cutiInfo').textContent = label;
      document.getElementById('formHapusCuti').action = `<?= site_url('riwayat-cuti/delete') ?>/${id}`;
    });

  </script>

