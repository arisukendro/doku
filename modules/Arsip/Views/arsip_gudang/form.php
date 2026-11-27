<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<?= view('Modules\Arsip\Views\arsip_gudang\_top_nav') ?>

<h5 class="mb-3"><?= esc($title) ?></h5>
<style>
  .field-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: .5rem;
    margin-bottom: .35rem;
  }
  .field-head .form-label {
    margin-bottom: 0;
  }
</style>

<form method="post"
      action="<?= site_url('arsipgudang/store') ?>">

<?= csrf_field() ?>
<input type="hidden" name="id" value="<?= esc($arsip['id'] ?? '') ?>">
<?php
  $isEditMode = !empty($arsip['id']);
  $registerPrefix = strtoupper(trim((string) ($register_klasifikasi_prefix ?? '')));
  $selectedJenisPemiluIds = old('jenis_pemilu_ids');
  if (!is_array($selectedJenisPemiluIds)) {
      $selectedJenisPemiluIds = [];
  }
  if (empty($selectedJenisPemiluIds) && !empty($arsip['jenis_pemilu_ids']) && is_array($arsip['jenis_pemilu_ids'])) {
      $selectedJenisPemiluIds = array_map('strval', $arsip['jenis_pemilu_ids']);
  } else {
      $selectedJenisPemiluIds = array_map('strval', $selectedJenisPemiluIds);
  }
?>

<!-- =====================================================
     IDENTITAS ARSIP
===================================================== -->
<div class="card mb-3">
    <div class="card-header fw-bold">Identitas Arsip</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-12">
                <div id="judul-wrapper">
                    <?php if (!empty($arsip['judul_list'])): ?>
                        <?php foreach ($arsip['judul_list'] as $j): ?>
                            <div class="input-group mb-2 judul-item">

                                <!-- JUDUL -->
                                 
                                <input type="text"
                                    name="judul_arsip[]"
                                    class="form-control"
                                    value="<?= esc($j['judul_arsip']) ?>"
                                    placeholder="Judul Arsip"
                                    required>

                                <!-- HAPUS -->
                                <button type="button"
                                        class="btn btn-outline-danger"
                                        onclick="hapusJudul(this)">
                                    &times;
                                </button>

                            </div>
                        <?php endforeach ?>
                    <?php else: ?>

                        <!-- MODE CREATE -->
                        <div class="input-group mb-2 judul-item">
                            <input type="text"
                                name="judul_arsip[]"
                                class="form-control"
                                placeholder="Judul Arsip"
                                required>

                            <button type="button"
                                    class="btn btn-outline-danger"
                                    onclick="hapusJudul(this)">
                                &times;
                            </button>
                        </div>

                    <?php endif ?>
                    </div>


                <button type="button"
                        class="btn btn-sm btn-outline-primary"
                        onclick="tambahJudul()">
                    + Tambah Judul Arsip
                </button>
            </div>

            <div class="border-top my-1 opacity-25 mt-3"></div>


            <div class="col-md-6">
                <div class="field-head">
                    <label class="form-label">Klasifikasi Arsip</label>
                    <div class="btn-group btn-group-sm">
                        <a href="<?= site_url('klasifikasiarsip') ?>" target="_blank" class="btn btn-outline-primary">Tambah</a>
                        <button type="button" id="btnReloadKlasifikasi" class="btn btn-outline-secondary">Reload</button>
                    </div>
                </div>
                <select name="klasifikasi_id" id="klasifikasi_id" class="form-select select2" required>
                    <option value="">-- Pilih --</option>
                    <?php foreach ($klasifikasi as $k): ?>
                        <?php
                          $kodePrefix = strtoupper(trim((string) explode('.', (string) ($k['kode'] ?? ''))[0]));
                          if ($isEditMode && $registerPrefix !== '' && $kodePrefix !== $registerPrefix) {
                              continue;
                          }
                        ?>
                        <option value="<?= $k['id'] ?>"
                            <?= ($arsip['klasifikasi_id'] ?? '') == $k['id'] ? 'selected' : '' ?>>
                            <?= esc($k['kode'].' - '.$k['nama']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="col-md-6">
                <div class="field-head">
                    <label class="form-label">Jenis Pemilu</label>
                    <div class="btn-group btn-group-sm">
                        <a href="<?= site_url('jenispemilu') ?>" target="_blank" class="btn btn-outline-primary">Tambah</a>
                        <button type="button" id="btnReloadJenisPemilu" class="btn btn-outline-secondary">Reload</button>
                    </div>
                </div>
                <select name="jenis_pemilu_ids[]"
                        id="jenis_pemilu_id"
                        class="form-select select2"
                        data-selected="<?= esc(implode(',', $selectedJenisPemiluIds)) ?>"
                        multiple>
                    <?php foreach ($jenisPemilu as $jp): ?>
                        <?php $jpId = (string) ($jp['id'] ?? ''); ?>
                        <?php if ($jpId === '') continue; ?>
                        <option value="<?= $jp['id'] ?>"
                            <?= in_array($jpId, $selectedJenisPemiluIds, true) ? 'selected' : '' ?>>
                            <?= esc($jp['nama']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
                <small class="text-muted">Bisa pilih lebih dari 1. Kosongkan pilihan untuk Non Pemilu.</small>
            </div>

            <div class="col-md-2">
                <label class="form-label">Nomor Register</label>
                <input type="text"
                       name="kode_register"
                       id="kode_register"
                       class="form-control"
                       value="<?= esc(old('kode_register', $arsip['kode_register'] ?? '')) ?>"
                       required>
                <small class="text-muted">Terisi otomatis, tetapi tetap bisa diubah.</small>
            </div>

            <div class="col-md-3">
                <label class="form-label">Bulan Penciptaan Berkas</label>
                <select name="bulan" class="form-select" required>
                    <option value="">-- Pilih Bulan --</option>
                    <?php
                    $bulanList = [
                        1 => 'Januari',
                        2 => 'Februari',
                        3 => 'Maret',
                        4 => 'April',
                        5 => 'Mei',
                        6 => 'Juni',
                        7 => 'Juli',
                        8 => 'Agustus',
                        9 => 'September',
                        10 => 'Oktober',
                        11 => 'November',
                        12 => 'Desember'
                    ];
                    foreach ($bulanList as $key => $label):
                    ?>
                        <option value="<?= $key ?>"
                            <?= ($arsip['bulan'] ?? '') == $key ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>


            <div class="col-md-1">
                <label class="form-label">Tahun</label>
                <input type="number" name="tahun" class="form-control"
                       value="<?= esc($arsip['tahun'] ?? '') ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Kata Kunci Pencarian</label>
                <input type="text" name="kata_kunci" class="form-control"
                       value="<?= esc($arsip['kata_kunci'] ?? '') ?>"
                       placeholder="pisahkan dengan koma">
            </div>

        </div>
    </div>
</div>

<!-- =====================================================
     RETENSI DAN STATUS
===================================================== -->
<div class="card mb-3">
    <div class="card-header fw-bold">Retensi dan Status</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-12">
                <div class="alert alert-warning py-2 px-3 small mb-2">
                    <strong>Perhatian:</strong> retensi hasil pencarian bisa saja tidak tepat.
                    Pastikan selalu cek kembali ke naskah JRA yang berlaku sebelum menyimpan.
                </div>
                <div class="field-head">
                    <label class="form-label">Pencarian JRA KPU</label>
                    <div class="btn-group btn-group-sm">
                        <a href="<?= site_url('jrakpu') ?>" target="_blank" class="btn btn-outline-primary">Kelola JRA</a>
                    </div>
                </div>
                <select id="jra_lookup" class="form-select">
                    <option value=""></option>
                </select>
                <input type="hidden" name="jra_kpu_id" id="jra_kpu_id" value="<?= esc(old('jra_kpu_id', $arsip['jra_kpu_id'] ?? '')) ?>">
                <small class="text-muted">Cari kode/uraian/retensi JRA, lalu pilih untuk isi otomatis retensi dan nasib akhir.</small>
                <div id="jra_raw_info" class="border rounded bg-light p-2 mt-2 small d-none">
                    <div><strong>Retensi Aktif (JRA):</strong> <span id="jra_raw_aktif">-</span></div>
                    <div><strong>Retensi Inaktif (JRA):</strong> <span id="jra_raw_inaktif">-</span></div>
                    <div><strong>Nasib Akhir (JRA):</strong> <span id="jra_raw_nasib">-</span></div>
                </div>
            </div>

            <!-- =========================
            * RETENSI
            * ========================= -->
            <div class="col-md-3">
                <label class="form-label">Retensi Aktif (th)</label>
                <input type="number"
                       name="retensi_aktif"
                       class="form-control"
                       value="<?= esc($arsip['retensi_aktif'] ?? '') ?>"
                       required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Retensi Inaktif (th)</label>
                <input type="number"
                       name="retensi_inaktif"
                       class="form-control"
                       value="<?= esc($arsip['retensi_inaktif'] ?? '') ?>"
                       required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Nasib Akhir</label>
                <select name="definitif" id="definitif" class="form-select" required>
                    <option value="permanen" <?= ($arsip['definitif'] ?? '') === 'permanen' ? 'selected' : '' ?>>Permanen</option>
                    <option value="musnah" <?= ($arsip['definitif'] ?? '') === 'musnah' ? 'selected' : '' ?>>Musnah</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Tanggal Referensi Retensi</label>
                <input type="date"
                       name="retensi_tanggal_referensi"
                       id="retensi_tanggal_referensi"
                       class="form-control"
                       value="<?= esc(old('retensi_tanggal_referensi', $arsip['retensi_tanggal_referensi'] ?? '')) ?>"
                       required>
            </div>

            <?php
              $bulanNames = [
                  1 => 'Januari',
                  2 => 'Februari',
                  3 => 'Maret',
                  4 => 'April',
                  5 => 'Mei',
                  6 => 'Juni',
                  7 => 'Juli',
                  8 => 'Agustus',
                  9 => 'September',
                  10 => 'Oktober',
                  11 => 'November',
                  12 => 'Desember',
              ];
              $dbBulan = (int) ($arsip['bulan'] ?? 0);
              $dbTahun = (int) ($arsip['tahun'] ?? 0);
              $dbBerkasTercipta = ($dbBulan >= 1 && $dbBulan <= 12 && $dbTahun > 0)
                  ? '01 ' . ($bulanNames[$dbBulan] ?? '-') . ' ' . $dbTahun
                  : '-';
            ?>

            <div class="col-12">
                <small class="text-muted d-block">
                    <strong>Tersimpan di Database</strong> tidak berubah saat kamu mengubah input sampai kamu klik <strong>Simpan</strong>.
                    <strong>Preview</strong> akan berubah mengikuti input saat ini.
                </small>
            </div>

            <div class="col-lg-6">
                <div class="card border-secondary h-100">
                    <div class="card-header fw-bold bg-light">Tersimpan di Database</div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle mb-0">
                                <tbody>
                                    <tr>
                                        <th style="width: 42%;">Retensi Tersimpan (JRA)</th>
                                        <td id="db_jra_nama"><?= esc($jraSelectedLabel ?? '-') ?></td>
                                    </tr>
                                    <tr>
                                        <th>Berkas Tercipta (wajib)</th>
                                        <td id="db_berkas_tercipta"><?= esc($dbBerkasTercipta) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Referensi Retensi</th>
                                        <td id="db_tanggal_referensi"><?= esc($arsip['retensi_tanggal_referensi'] ?? '-') ?></td>
                                    </tr>
                                    <tr>
                                        <th>Retensi (angka)</th>
                                        <td id="db_retensi_angka">
                                            <?= esc((string) ($arsip['retensi_aktif'] ?? '-')) ?> th aktif
                                            + <?= esc((string) ($arsip['retensi_inaktif'] ?? '-')) ?> th inaktif
                                            | Nasib: <?= esc(strtoupper((string) ($arsip['definitif'] ?? '-'))) ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card border-primary h-100">
                    <div class="card-header fw-bold text-white bg-primary">Preview Berdasarkan Input Saat Ini</div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle mb-0">
                                <tbody>
                                    <tr>
                                        <th style="width: 42%;">Berkas Tercipta (wajib)</th>
                                        <td id="preview_berkas_tercipta">-</td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Referensi Retensi</th>
                                        <td id="preview_tanggal_referensi">-</td>
                                    </tr>
                                    <tr>
                                        <th>Nama Retensi Dipilih (JRA)</th>
                                        <td id="preview_jra_nama">-</td>
                                    </tr>
                                    <tr>
                                        <th>Retensi JRA (preview)</th>
                                        <td id="preview_jra_retensi">-</td>
                                    </tr>
                                    <tr>
                                        <th>Estimasi Batas Aktif</th>
                                        <td id="preview_batas_aktif">-</td>
                                    </tr>
                                    <tr>
                                        <th>Status Retensi Saat Ini</th>
                                        <td id="preview_status_retensi">-</td>
                                    </tr>
                                    <tr>
                                        <th>Estimasi Batas Inaktif / Nasib Akhir</th>
                                        <td id="preview_batas_inaktif">-</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<div class="row  mb-4">

    <!-- =====================================================
         UNIT & KOREKTOR
    ===================================================== -->
    <div class="col-md-5">
        <div class="card mb-3 h-100">
            <div class="card-header fw-bold">Unit & Korektor</div>
            <div class="card-body">
                <div class="row g-3">

                    <div class="col-12">
                        <label class="form-label">Unit Pengolah</label>
                        <select name="unit_pengolah" id="unit_pengolah" class="form-select select2" required>
                            <option value="">-- Pilih Unit --</option>
                            <?php foreach ($unit as $u): ?>
                                <option value="<?= $u['id'] ?>"
                                    <?= ($arsip['unit_pengolah'] ?? '') == $u['id'] ? 'selected' : '' ?>>
                                    <?= esc($u['nama']) ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Korektor/Penanggung Jawab</label>
                        <select name="korektor" class="form-select select2">
                            <option value="">-- Pilih Korektor --</option>
                            <?php foreach ($pegawai as $p): ?>
                                <option value="<?= $p['id'] ?>"
                                    <?= ($arsip['korektor'] ?? '') == $p['id'] ? 'selected' : '' ?>>
                                    <?= esc($p['nama']) ?>
                                    <?= $p['nama_jabatan'] ? ' ('.$p['nama_jabatan'].')' : '' ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>

                </div>
            </div>
        </div>
    </div>


    <!-- =====================================================
         BERKAS FISIK
    ===================================================== -->
    <div class="col-md-4">
        <div class="card mb-3 h-100">
            <div class="card-header fw-bold">Berkas Fisik</div>
            <div class="card-body">
                <div class="row g-3">

                    <?php $ket = isset($arsip['keterangan']) ? explode(',', $arsip['keterangan']) : []; ?>

                    <div class="col-12">
                        <label class="form-label">Keterangan Berkas</label>
                        <div class="d-flex gap-4 mt-2 flex-wrap">
                            <?php foreach (['Asli','Fotocopy','Tembusan'] as $k): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                           name="keterangan[]" value="<?= $k ?>"
                                           <?= in_array($k, $ket) ? 'checked' : '' ?>>
                                    <label class="form-check-label"><?= $k ?></label>
                                </div>
                            <?php endforeach ?>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Jumlah Berkas</label>
                        <input type="text"
                               name="jumlah_berkas"
                               class="form-control"
                               placeholder="Contoh: 3 Bendel"
                               value="<?= esc($arsip['jumlah_berkas'] ?? '') ?>">
                    </div>

                </div>
            </div>
        </div>
    </div>
   
    <!-- =====================================================
         PENYIMPANAN
    ===================================================== -->
    <div class="col-md-3">
        <div class="card mb-3 h-100">
            <div class="card-header fw-bold">Penyimpanan Fisik (Opsional)</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="field-head">
                        <label class="form-label">Boks Arsip</label>
                        <div class="btn-group btn-group-sm">
                            <a href="<?= site_url('arsip-boks') ?>" target="_blank" class="btn btn-outline-primary">Tambah</a>
                            <button type="button" id="btnReloadBoks" class="btn btn-outline-secondary">Reload</button>
                        </div>
                    </div>
                        <select name="kode_boks"
                            id="kode_boks"
                            class="form-select select2"
                            data-selected="<?= esc($arsip['kode_boks'] ?? '') ?>">

                            <?php if (!empty($arsip['kode_boks'])): ?>
                                <option value="<?= esc($arsip['kode_boks']) ?>" selected>
                                    Boks <?= esc($arsip['kode_boks']) ?>
                                </option>
                            <?php else: ?>
                                <option value="">-- Pilih Unit terlebih dahulu --</option>
                            <?php endif ?>
                        </select>

                </div>
            </div>
        </div>
    </div>

</div>


<div class="d-flex justify-content-between">
    <a href="<?= site_url('arsipgudang') ?>" class="btn btn-secondary">← Kembali</a>
    <button class="btn btn-primary">💾 Simpan Arsip</button>
</div>

</form>

<?= $this->endSection() ?>


<?= $this->section('script') ?>
<script>
/* =====================================================
 * DOM READY (NON-jQUERY)
 * ===================================================== */
document.addEventListener('DOMContentLoaded', function () {
});


/* =====================================================
 * JUDUL ARSIP
 * ===================================================== */
function tambahJudul() {
    const wrapper = document.getElementById('judul-wrapper');
    const div = document.createElement('div');
    div.className = 'input-group mb-2 judul-item';
    div.innerHTML = `
        <input type="text" name="judul_arsip[]" class="form-control" placeholder="Judul Arsip" required>
        <button type="button" class="btn btn-outline-danger" onclick="hapusJudul(this)">&times;</button>
    `;
    wrapper.appendChild(div);
}

function hapusJudul(btn) {
    const wrapper = document.getElementById('judul-wrapper');
    if (wrapper.querySelectorAll('.judul-item').length <= 1) {
        alert('Minimal harus ada satu judul arsip.');
        return;
    }
    btn.closest('.judul-item').remove();
}


/* =====================================================
 * BOKS ARSIP (SELECT2) — FINAL
 * ===================================================== */
$(function () {
    const $unit = $('#unit_pengolah');
    const $boks = $('#kode_boks');
    const $klasifikasi = $('#klasifikasi_id');
    const $jenisPemilu = $('#jenis_pemilu_id');
    const $jraLookup = $('#jra_lookup');
    const $jraIdInput = $('#jra_kpu_id');
    const $retensiAktif = $('input[name="retensi_aktif"]');
    const $retensiInaktif = $('input[name="retensi_inaktif"]');
    const $kodeRegister = $('#kode_register');
    const $definitif = $('#definitif');
    const $bulan = $('select[name="bulan"]');
    const $tahun = $('input[name="tahun"]');
    const $retensiReferensi = $('#retensi_tanggal_referensi');
    const $jraRawInfo = $('#jra_raw_info');
    const $jraRawAktif = $('#jra_raw_aktif');
    const $jraRawInaktif = $('#jra_raw_inaktif');
    const $jraRawNasib = $('#jra_raw_nasib');
    let lastJraRawAktif = '';
    let lastJraRawInaktif = '';
    let lastJraRawNasib = '';
    const isEditMode = <?= !empty($arsip['id']) ? 'true' : 'false' ?>;
    const registerPrefix = '<?= esc(strtoupper(trim((string) ($register_klasifikasi_prefix ?? ''))), 'js') ?>';

    $unit.select2();
    $boks.select2();
    $klasifikasi.select2();
    $jenisPemilu.select2({
        placeholder: '-- Tidak Spesifik (Non Pemilu) --',
        allowClear: true,
        closeOnSelect: false
    });
    $jraLookup.select2({
        width: '100%',
        placeholder: 'Ketik kode/uraian/retensi JRA...',
        allowClear: true,
        minimumInputLength: 1,
        ajax: {
            url: `<?= site_url('arsipgudang/jra-search') ?>`,
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { q: params.term || '' };
            },
            processResults: function (data) {
                return { results: (data && data.items) ? data.items : [] };
            },
            cache: true
        }
    });

    $jraLookup.on('select2:select', function (e) {
        const item = e.params && e.params.data ? e.params.data : null;
        if (!item) return;

        if ($jraIdInput.length) {
            $jraIdInput.val(item.id !== null && item.id !== undefined ? String(item.id) : '');
        }
        const jraText = String(item.text || '').trim();
        if (jraText !== '') {
            $('#preview_jra_nama').text(jraText);
        }

        if (item.retensi_aktif !== null && item.retensi_aktif !== undefined) {
            $retensiAktif.val(item.retensi_aktif);
        }
        if (item.retensi_inaktif !== null && item.retensi_inaktif !== undefined) {
            $retensiInaktif.val(item.retensi_inaktif);
        }
        if (item.definitif) {
            $definitif.val(item.definitif).trigger('change');
        }

        lastJraRawAktif = String(item.retensi_aktif_raw || '').trim();
        lastJraRawInaktif = String(item.retensi_inaktif_raw || '').trim();
        lastJraRawNasib = String(item.nasib_akhir_raw || '').trim();

        $jraRawAktif.text(lastJraRawAktif || '-');
        $jraRawInaktif.text(lastJraRawInaktif || '-');
        $jraRawNasib.text(lastJraRawNasib || '-');
        $jraRawInfo.removeClass('d-none');

        if (!$retensiReferensi.val()) {
            syncTanggalReferensiDariPenciptaan();
        }
        renderTabelReferensi();
    });

    function toDateYmd(dateObj) {
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const d = String(dateObj.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function addYears(ymd, years) {
        if (!ymd || Number.isNaN(years)) return '';
        const dt = new Date(`${ymd}T00:00:00`);
        if (Number.isNaN(dt.getTime())) return '';
        dt.setFullYear(dt.getFullYear() + years);
        return toDateYmd(dt);
    }

    function formatTanggal(ymd) {
        if (!ymd) return '-';
        const dt = new Date(`${ymd}T00:00:00`);
        if (Number.isNaN(dt.getTime())) return '-';
        return dt.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
    }

    function compareYmd(a, b) {
        // returns -1, 0, 1 for YYYY-MM-DD string compare
        const da = new Date(`${a}T00:00:00`);
        const db = new Date(`${b}T00:00:00`);
        if (Number.isNaN(da.getTime()) || Number.isNaN(db.getTime())) return 0;
        if (da.getTime() < db.getTime()) return -1;
        if (da.getTime() > db.getTime()) return 1;
        return 0;
    }

    function statusRetensi(tanggalRef, batasAktif, batasInaktif) {
        const today = toDateYmd(new Date());
        if (!tanggalRef || !batasAktif || !batasInaktif) return '-';

        // Jika hari ini sebelum batas aktif -> masih masa aktif
        if (compareYmd(today, batasAktif) === -1) {
            return 'AKTIF';
        }
        // Jika hari ini sebelum batas inaktif -> masa inaktif
        if (compareYmd(today, batasInaktif) === -1) {
            return 'INAKTIF';
        }
        return 'SELESAI (LEWAT BATAS INAKTIF)';
    }

    function getTanggalPenciptaan() {
        const bulanVal = parseInt($bulan.val(), 10);
        const tahunVal = parseInt($tahun.val(), 10);
        if (!bulanVal || !tahunVal) return '';
        const mm = String(bulanVal).padStart(2, '0');
        return `${tahunVal}-${mm}-01`;
    }

    function syncTanggalReferensiDariPenciptaan() {
        const tgl = getTanggalPenciptaan();
        if (tgl) {
            $retensiReferensi.val(tgl);
        }
    }

    function renderTabelReferensi() {
        const tglCipta = getTanggalPenciptaan();
        const tglRef = String($retensiReferensi.val() || '');
        const aktif = parseInt($retensiAktif.val(), 10) || 0;
        const inaktif = parseInt($retensiInaktif.val(), 10) || 0;

        const batasAktif = addYears(tglRef, aktif);
        const batasInaktif = addYears(batasAktif, inaktif);

        $('#preview_berkas_tercipta').text(formatTanggal(tglCipta));
        $('#preview_tanggal_referensi').text(formatTanggal(tglRef));
        $('#preview_jra_retensi').text(
            `Aktif: ${lastJraRawAktif || (aktif + ' Tahun')} | Inaktif: ${lastJraRawInaktif || (inaktif + ' Tahun')} | Nasib Akhir: ${lastJraRawNasib || ($definitif.val() || '-')}`
        );
        $('#preview_batas_aktif').text(formatTanggal(batasAktif));
        $('#preview_status_retensi').text(statusRetensi(tglRef, batasAktif, batasInaktif));
        $('#preview_batas_inaktif').text(
            `${formatTanggal(batasInaktif)} (${String($definitif.val() || '-').toUpperCase()})`
        );
    }

    const loadBoksByUnit = (unitId, selectedValue = '') => {
        if (!unitId) {
            $boks.prop('disabled', true)
                .empty()
                .append(new Option('-- Pilih Unit terlebih dahulu --', ''))
                .trigger('change');
            return;
        }

        $boks.prop('disabled', true)
            .empty()
            .append(new Option('Memuat boks...', ''))
            .trigger('change');

        fetch(`<?= site_url('arsipgudang/boks-by-unit') ?>/${unitId}`)
            .then(res => res.json())
            .then(data => {
                $boks.empty();

                if (!Array.isArray(data) || !data.length) {
                    $boks.append(new Option('(Belum ada boks untuk unit ini)', ''));
                    $boks.prop('disabled', true).trigger('change');
                    return;
                }

                $boks.append(new Option('-- Kosongkan --', ''));
                data.forEach(row => {
                    const val = String(row.boks ?? '');
                    if (!val) return;
                    $boks.append(new Option('Boks ' + val, val, false, val === String(selectedValue)));
                });

                $boks.prop('disabled', false).trigger('change');
            })
            .catch(() => {
                $boks.empty().append(new Option('Gagal memuat boks', '')).prop('disabled', true).trigger('change');
            });
    };

    const loadKlasifikasi = (selectedValue = '') => {
        fetch(`<?= site_url('arsipgudang/klasifikasi-options') ?>`)
            .then(res => res.json())
            .then(data => {
                $klasifikasi.empty().append(new Option('-- Pilih --', ''));
                (Array.isArray(data) ? data : []).forEach(row => {
                    const val = String(row.id ?? '');
                    const kode = String(row.kode ?? '');
                    const kodePrefix = kode.split('.')[0].trim().toUpperCase();
                    if (registerPrefix && kodePrefix !== registerPrefix) {
                        return;
                    }
                    const label = `${row.kode ?? '-'} - ${row.nama ?? '-'}`;
                    if (!val) return;
                    $klasifikasi.append(new Option(label, val, false, val === String(selectedValue)));
                });
                $klasifikasi.trigger('change');
            });
    };

    const updateRegisterSuggestion = () => {
        if (isEditMode) return;
        const klasifikasiId = String($klasifikasi.val() || '').trim();
        if (!klasifikasiId) {
            $kodeRegister.val('');
            return;
        }

        fetch(`<?= site_url('arsipgudang/register-suggestion') ?>?klasifikasi_id=${encodeURIComponent(klasifikasiId)}`)
            .then(res => res.json())
            .then(data => {
                const kode = String((data && data.kode_register) || '').trim();
                if (kode !== '') {
                    $kodeRegister.val(kode);
                }
            })
            .catch(() => {});
    };

    const parseSelectedValues = (value) => {
        if (Array.isArray(value)) {
            return value.map(v => String(v).trim()).filter(v => v !== '');
        }
        if (value === null || value === undefined) {
            return [];
        }
        return String(value)
            .split(',')
            .map(v => v.trim())
            .filter(v => v !== '');
    };

    const loadJenisPemilu = (selectedValues = []) => {
        const selectedSet = new Set(parseSelectedValues(selectedValues));
        fetch(`<?= site_url('arsipgudang/jenis-pemilu-options') ?>`)
            .then(res => res.json())
            .then(data => {
                $jenisPemilu.empty();
                (Array.isArray(data) ? data : []).forEach(row => {
                    const val = String(row.id ?? '');
                    if (!val) return;
                    $jenisPemilu.append(new Option(row.nama ?? '-', val, false, selectedSet.has(val)));
                });
                $jenisPemilu.trigger('change');
            });
    };

    // AUTO LOAD SAAT EDIT
    const unitIdAwal = $unit.val();
    const boksAwal = $boks.data('selected');
    const klasifikasiAwal = $klasifikasi.val();
    const jenisPemiluAwal = parseSelectedValues($jenisPemilu.data('selected'));

    loadBoksByUnit(unitIdAwal, boksAwal);
    loadKlasifikasi(klasifikasiAwal);
    loadJenisPemilu(jenisPemiluAwal);
    if (!isEditMode && !$kodeRegister.val()) {
        updateRegisterSuggestion();
    }

    if (!$retensiReferensi.val()) {
        syncTanggalReferensiDariPenciptaan();
    }
    renderTabelReferensi();

    // EVENT GANTI UNIT
    $unit.on('change', function () {
        loadBoksByUnit($(this).val(), '');
    });
    $klasifikasi.on('change', updateRegisterSuggestion);
    $bulan.on('change', function () {
        if (!$retensiReferensi.val()) {
            syncTanggalReferensiDariPenciptaan();
        }
        renderTabelReferensi();
    });
    $tahun.on('input', function () {
        if (!$retensiReferensi.val()) {
            syncTanggalReferensiDariPenciptaan();
        }
        renderTabelReferensi();
    });
    $retensiReferensi.on('change', renderTabelReferensi);
    $retensiAktif.on('input', renderTabelReferensi);
    $retensiInaktif.on('input', renderTabelReferensi);
    $definitif.on('change', renderTabelReferensi);

    // TOMBOL RELOAD
    $('#btnReloadBoks').on('click', function () {
        loadBoksByUnit($unit.val(), $boks.val() || boksAwal || '');
    });

    $('#btnReloadKlasifikasi').on('click', function () {
        loadKlasifikasi($klasifikasi.val());
    });

    $('#btnReloadJenisPemilu').on('click', function () {
        loadJenisPemilu($jenisPemilu.val() || []);
    });

});
</script>

<?= $this->endSection() ?>
