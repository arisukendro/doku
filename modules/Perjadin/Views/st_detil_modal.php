
<!-- MODAL SPD -->
<div class="modal fade" id="spdModal" tabindex="-1" aria-labelledby="spdModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-scrollable">
    <div class="modal-content">
      <form id="formSpd" method="post" action="<?= site_url('spd/save') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="surat_tugas_id" value="<?= esc($surat['id']) ?>">
        <input type="hidden" name="pegawai_id" id="pegawaiIdSpd">
        <div class="modal-header">
          <h5 class="modal-title" id="spdModalLabel">Form SPD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <div  class="fw-bold"><?= nl2br(esc($surat['keperluan'])) ?></div>
          </div>
          <div class="mb-3">
            <i class="bi bi-users"></i> <div id="namaPegawaiSpd" class="form-control-plaintext ps-1"></div>
          </div>
          
          <hr>
          <div class="mb-3">
            <label>Nomor SPD</label>
            <input type="text" class="form-control" name="nomor" id="nomorSpd">
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Jenis Formulir</label>
              <select class="form-select" id="jenisFormulir" required>
                <option value="SPD">SPD</option>
                <option value="LK">Lembar Konfirmasi</option>
              </select>
              <input type="hidden" name="jenis_formulir" id="jenisFormulirHidden">
            </div>
            <div class="col-md-6">
              <label class="form-label">Tingkat biaya perjalanan</label>
              <select name="tingkat_biaya" class="form-select">
                <option value="">- Kosongi -</option>
                <?php foreach (['Tingkat A','Tingkat B','Tingkat C','Tingkat D','Tingkat E','Tingkat F'] as $tingkat): ?>
                  <option value="<?= $tingkat ?>"><?= $tingkat ?></option>
                <?php endforeach ?>
              </select>
            </div>
          </div>

          <div class="row g-3 mt-3">
            <div class="col-md-6">
              <label class="form-label">Kendaraan</label>
              <input type="text" name="kendaraan" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Akun</label>
              <input type="text" name="akun" class="form-control">
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-primary" type="submit">Simpan</button>
          <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL DELETE SPD -->
<div class="modal fade" id="deleteSpdModal" tabindex="-1" aria-labelledby="deleteSpdModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post" action="<?= site_url('spd/delete') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="spd_id" id="deleteSpdId">
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="deleteSpdModalLabel">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> Konfirmasi Hapus
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p>Anda yakin ingin menghapus formulir SPD atas nama:</p>
          <h6 class="fw-bold" id="deleteSpdNama"></h6>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-danger">Ya, Hapus</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>


<!-- MODAL PENGELUARAN SPD -->
<div class="modal fade" id="pengeluaranSpdModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form method="post" action="<?= site_url('spd/simpanPengeluaran') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="spd_id" id="pengeluaranSpdId">

      <div class="modal-content">
        <div class="modal-header bg-primary text-white py-2">
          <h6 class="modal-title mb-0">
            <i class="bi bi-cash-stack me-1"></i> Pengeluaran SPD
          </h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body py-3">

          <!-- INFO SPD -->
          <div class="mb-3 small">
            <div><strong>Nama:</strong> <span id="pengeluaranNamaPegawai"></span></div>
            <div><strong>Perihal:</strong> <span id="pengeluaranPerihal"></span></div>
            <div><strong>Nomor SPD:</strong> <span id="pengeluaranNomorSpd"></span></div>
          </div>

          <hr class="my-2">

          <!-- RINCIAN BIAYA -->
          <div class="row g-2 mb-2">
            <div class="col-md-3">
              <label class="form-label small mb-1">Uang Harian</label>
              <input type="number" name="uang_harian" class="form-control form-control-sm" min="0">
            </div>
            <div class="col-md-9">
              <label class="form-label small mb-1">&nbsp;</label>
              <input type="text" name="ket_uang_harian" class="form-control form-control-sm" placeholder="Keterangan">
            </div>
          </div>

          <div class="row g-2 mb-2">
            <div class="col-md-3">
              <label class="form-label small mb-1">Transport</label>
              <input type="number" name="uang_transport" class="form-control form-control-sm" min="0">
            </div>
            <div class="col-md-9">
              <label class="form-label small mb-1">&nbsp;</label>
              <input type="text" name="ket_uang_transport" class="form-control form-control-sm" placeholder="Keterangan">
            </div>
          </div>

          <div class="row g-2 mb-2">
            <div class="col-md-3">
              <label class="form-label small mb-1">Tiket</label>
              <input type="number" name="uang_tiket" class="form-control form-control-sm" min="0">
            </div>
            <div class="col-md-9">
              <label class="form-label small mb-1">&nbsp;</label>
              <input type="text" name="ket_uang_tiket" class="form-control form-control-sm" placeholder="Keterangan">
            </div>
          </div>

          <div class="row g-2 mb-2">
            <div class="col-md-3">
              <label class="form-label small mb-1">Penginapan</label>
              <input type="number" name="uang_penginapan" class="form-control form-control-sm" min="0">
            </div>
            <div class="col-md-9">
              <label class="form-label small mb-1">&nbsp;</label>
              <input type="text" name="ket_uang_penginapan" class="form-control form-control-sm" placeholder="Keterangan">
            </div>
          </div>

          <div class="row g-2 mb-2">
            <div class="col-md-3">
              <label class="form-label small mb-1">Lain-lain</label>
              <input type="number" name="uang_lain" class="form-control form-control-sm" min="0">
            </div>
            <div class="col-md-9">
              <label class="form-label small mb-1">&nbsp;</label>
              <input type="text" name="ket_uang_lain" class="form-control form-control-sm" placeholder="Keterangan">
            </div>
          </div>

          <hr class="my-2">

          <div class="row g-2">
            <div class="col-md-3">
              <label class="form-label small mb-1">Uang Muka</label>
              <input type="number" name="uang_muka" class="form-control form-control-sm" min="0">
            </div>
            <div class="col-md-9">
              <label class="form-label small mb-1">&nbsp;</label>
              <input type="text" name="ket_uang_muka" class="form-control form-control-sm" placeholder="Keterangan">
            </div>
          </div>

        </div>

        <div class="modal-footer py-2">
          <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
          <a href="#" target="_blank" class="btn btn-success btn-sm d-none" id="btnCetakPengeluaran">
            <i class="bi bi-printer"></i> Cetak
          </a>
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
        </div>

      </div>
    </form>
  </div>
</div>

<!-- MODAL CETAK UM & KUITANSI RAMPUNG -->
<div class="modal fade" id="modalTanggalCetak" tabindex="-1">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white py-2">
        <h6 class="modal-title mb-0">Pilih Tanggal Cetak</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body py-3">
        <input type="date" id="tanggalCetakInput" class="form-control form-control-sm">
      </div>
      <div class="modal-footer py-2">
        <button type="button" class="btn btn-primary btn-sm" id="btnProsesCetak">
          Cetak
        </button>
      </div>
    </div>
  </div>
</div>


<!-- ===================== -->
<!-- MODAL CETAK LAPORAN -->
<!-- ===================== -->
<div class="modal fade" id="modalCetakLaporan" tabindex="-1">
  <div class="modal-dialog">
    <form method="get"
          action="<?= site_url('perjadin/cetak-laporan/' . $surat['id']) ?>"
          target="_blank"
          class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-calendar-event"></i> Tanggal Cetak Laporan
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <div class="mb-3">
          <label class="form-label">Tanggal Dicetak</label>
          <input type="date"
                 name="tanggal"
                 class="form-control"
                 value="<?= date('Y-m-d') ?>"
                 required>
        </div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary"
                data-bs-dismiss="modal">
          Batal
        </button>
        <button type="submit" class="btn btn-dark">
          <i class="bi bi-printer"></i> Cetak
        </button>
      </div>

    </form>
  </div>
</div>

<!-- MODAL PILIH JENIS TTD (SURAT TUGAS & SPD) -->
<div class="modal fade" id="modalPilihTtd" tabindex="-1">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white py-2">
        <h6 class="modal-title mb-0" id="modalPilihTtdTitle">Pilih Jenis Tanda Tangan</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body py-3">
        <div class="form-check mb-2">
          <input class="form-check-input" type="radio" name="jenisTtdOption" id="ttdManual" value="manual" checked>
          <label class="form-check-label" for="ttdManual">
            TTD Manual
          </label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="jenisTtdOption" id="ttdDigital" value="digital">
          <label class="form-check-label" for="ttdDigital">
            TTD Digital (<code>${ttd_pengirim}</code>)
          </label>
        </div>
      </div>
      <div class="modal-footer py-2">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary btn-sm" id="btnProsesCetakTtd">
          <i class="bi bi-printer"></i> Cetak
        </button>
      </div>
    </div>
  </div>
</div>
