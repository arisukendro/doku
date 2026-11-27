<?php
$isEdit = !empty($isEdit);
$p = $isEdit ? 'edit_item_' : 'item_';
$currentCover = !empty($item['cover']) ? base_url($item['cover']) : '';
?>

<div class="row g-3">
  <div class="col-12">
    <div class="dip-form-section">
      <div class="dip-form-section-title"><i class="bi bi-info-circle me-1"></i> Informasi Utama</div>
      <div class="row g-3">
        <div class="col-md-4 col-lg-3">
          <div class="field-head">
            <label class="form-label">Grup</label>
            <div class="btn-group btn-group-sm">
              <a href="<?= site_url('daftar-informasi/grup') ?>" target="_blank" class="btn btn-outline-primary">Tambah</a>
              <button type="button" id="<?= $p ?>btn_reload_grup" class="btn btn-outline-secondary">Reload</button>
            </div>
          </div>
          <select name="grup_id" id="<?= $p ?>grup_id" class="form-select">
            <option value="">Tanpa grup</option>
            <?php foreach (($grup ?? []) as $k): ?>
              <option value="<?= (int) $k['id'] ?>"><?= esc(($k['kode'] ? $k['kode'] . '. ' : '') . $k['nama']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-8 col-lg-9">
          <label class="form-label">Nama Dokumen</label>
          <input type="text" name="nama_dokumen" id="<?= $p ?>nama_dokumen" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Kata Kunci Pencarian</label>
          <input type="text" name="kata_kunci" id="<?= $p ?>kata_kunci" class="form-control" placeholder="Contoh: dpt, pemilih, pleno, keputusan, ppid">
          <small class="text-muted">Pisahkan dengan koma agar lebih mudah ditemukan saat pencarian.</small>
        </div>
        <div class="col-md-6">
          <div class="row g-3">
            <div class="col-md-12" id="<?= $p ?>jenis_pemilu_wrap">
              <div class="field-head">
                <label class="form-label">Jenis Pemilu</label>
                <div class="btn-group btn-group-sm">
                  <a href="<?= site_url('jenispemilu') ?>" target="_blank" class="btn btn-outline-primary">Tambah</a>
                  <button type="button" id="<?= $p ?>btn_reload_jenis_pemilu" class="btn btn-outline-secondary">Reload</button>
                </div>
              </div>
              <select name="jenis_pemilu_ids[]" id="<?= $p ?>jenis_pemilu_id" class="form-select select2" multiple>
                <?php foreach (($jenisPemilu ?? []) as $jp): ?>
                  <option value="<?= (int) $jp['id'] ?>">
                    <?= esc($jp['nama'] ?? '-') ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <small class="text-muted">Kosongkan jika Non Pemilu.</small>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <label class="form-label">Unit Penguasa</label>
          <select name="unit_penguasa" id="<?= $p ?>unit_penguasa" class="form-select select2" required>
            <option value="">Pilih Unit Kerja</option>
            <?php foreach (($unitKerja ?? []) as $u): ?>
              <?php $unitValue = (string) ($u['id'] ?? ''); ?>
              <option value="<?= esc($unitValue, 'attr') ?>">
                <?= esc(($u['singkatan'] ?: '-') . ' - ' . ($u['nama'] ?? '-')) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6 col-lg-4">
          <label class="form-label">Penanggung Jawab</label>
          <input type="text" name="penanggung_jawab" id="<?= $p ?>penanggung_jawab" class="form-control" placeholder="Contoh: Ketua KPU <?=app_setting('kabkota')?>" required>
        </div>
        <div class="col-md-6 col-lg-4">
          <label class="form-label">Waktu dan Tempat</label>
          <input type="text" name="waktu_tempat" id="<?= $p ?>waktu_tempat" class="form-control" placeholder="Cilacap, 2026" required>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="dip-form-section h-100">
      <div class="dip-form-section-title"><i class="bi bi-link-45deg me-1"></i> Sumber Informasi</div>
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label d-block">Bentuk Informasi</label>
          <input type="hidden" name="bentuk_informasi" id="<?= $p ?>bentuk_informasi" value="">
          <div class="d-flex align-items-center gap-3 flex-nowrap overflow-auto pb-1">
            <div class="form-check">
              <input class="form-check-input js-bentuk-info" type="checkbox" value="Softcopy" id="<?= $p ?>bentuk_softcopy">
              <label class="form-check-label" for="<?= $p ?>bentuk_softcopy">Softcopy</label>
            </div>
            <div class="form-check">
              <input class="form-check-input js-bentuk-info" type="checkbox" value="Hardcopy" id="<?= $p ?>bentuk_hardcopy">
              <label class="form-check-label" for="<?= $p ?>bentuk_hardcopy">Hardcopy</label>
            </div>
            <div class="form-check mb-0">
              <input class="form-check-input js-bentuk-info" type="checkbox" value="Manual" id="<?= $p ?>bentuk_manual_check">
              <label class="form-check-label" for="<?= $p ?>bentuk_manual_check">Lainnya:</label>
            </div>
            <input type="text" id="<?= $p ?>bentuk_manual_text" class="form-control form-control-sm" style="min-width:260px;" placeholder="">
          </div>
        </div>

        <div class="col-12">
          <label class="form-label">Jenis Informasi</label>
          <select name="jenis_informasi" id="<?= $p ?>jenis_informasi" class="form-select" required>
            <?php foreach (($jenisInformasiMap ?? [
              'setiap_saat' => 'Setiap Saat',
              'berkala' => 'Berkala',
              'serta_merta' => 'Serta Merta',
              'dikecualikan' => 'Dikecualikan',
            ]) as $k => $label): ?>
              <option value="<?= esc($k) ?>" <?= $k === 'setiap_saat' ? 'selected' : '' ?>><?= esc($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-6" id="<?= $p ?>sumber_pdf_wrap">
          <label class="form-label">Berkas PDF</label>
          <input type="file" name="sumber_file_upload" id="<?= $p ?>sumber_file_upload" class="form-control" accept=".pdf,application/pdf">
        </div>
        <div class="col-md-6" id="<?= $p ?>sumber_url_wrap">
          <label class="form-label">URL Sumber</label>
          <input type="url" name="sumber_url" id="<?= $p ?>sumber_url" class="form-control" placeholder="https://...">
        </div>
        <div class="col-12">
          <small class="text-muted d-block">
            Boleh isi PDF dan/atau URL, atau dikosongkan jika data belum tersedia.
            Jika PDF dan URL kosong, item tidak akan ditampilkan di preview DIP.
          </small>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="dip-form-section h-100">
      <div class="dip-form-section-title"><i class="bi bi-image me-1"></i> Thumbnail</div>
      <label class="form-label">Unggah Thumbnail (Opsional)</label>
      <input type="file" name="cover_upload" id="<?= $p ?>cover_upload" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
      <div class="mt-2 border rounded-2 bg-white p-2 text-center">
        <img
          id="<?= $p ?>cover_preview"
          src="<?= esc($currentCover) ?>"
          data-existing-src="<?= esc($currentCover) ?>"
          alt="Preview thumbnail"
          class="img-fluid rounded <?= $currentCover === '' ? 'd-none' : '' ?>"
          style="max-height: 240px; object-fit: contain;">
        <small id="<?= $p ?>cover_preview_empty" class="text-muted <?= $currentCover === '' ? '' : 'd-none' ?>">Belum ada thumbnail.</small>
      </div>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="dip-form-section h-100">
      <div class="dip-form-section-title"><i class="bi bi-hourglass-split me-1"></i> Retensi Arsip</div>
      <div class="alert alert-warning py-2 px-3 small mb-3">
        <strong>Perhatian:</strong> retensi hasil pencarian bisa saja tidak tepat.
        Pastikan selalu cek kembali ke naskah JRA yang berlaku sebelum menyimpan.
      </div>
      <div class="row g-3 mb-1">
        <div class="col-12">
          <div class="field-head">
            <label class="form-label">Pencarian Retensi (JRA KPU)</label>
            <div class="btn-group btn-group-sm">
              <a href="<?= site_url('jrakpu') ?>" target="_blank" class="btn btn-outline-primary">Kelola JRA</a>
            </div>
          </div>
          <select id="<?= $p ?>jra_lookup" class="form-select">
            <option value=""></option>
          </select>
          <input type="hidden" name="jra_kpu_id" id="<?= $p ?>jra_kpu_id" value="">
          <small class="text-muted">
            Cari kode/uraian/retensi, lalu pilih untuk mengisi otomatis retensi aktif, inaktif, dan nasib akhir.
          </small>
          <div class="small text-muted mt-1">
            Retensi tersimpan saat ini:
            <strong><span id="<?= $p ?>retensi_jra_selected_text"><?= esc($jraSelectedLabel ?? '-') ?></span></strong>
          </div>
          <div id="<?= $p ?>retensi_jra_info" class="border rounded bg-light p-2 mt-2 small d-none">
            <div><strong>Retensi Aktif (JRA):</strong> <span id="<?= $p ?>retensi_jra_aktif_text">-</span></div>
            <div><strong>Retensi Inaktif (JRA):</strong> <span id="<?= $p ?>retensi_jra_inaktif_text">-</span></div>
            <div><strong>Nasib Akhir (JRA):</strong> <span id="<?= $p ?>retensi_jra_nasib_text">-</span></div>
            <small class="text-muted d-block mt-1">
              Jika terdapat frasa seperti "setelah tidak berlaku", gunakan tanggal referensi retensi yang sesuai kondisi tersebut.
            </small>
          </div>
        </div>
      </div>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Retensi Aktif</label>
          <input type="number" name="retensi_aktif_tahun" id="<?= $p ?>retensi_aktif_tahun" class="form-control" placeholder="th" min="0" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Inaktif</label>
          <input type="number" name="retensi_inaktif_tahun" id="<?= $p ?>retensi_inaktif_tahun" class="form-control" placeholder="th" min="0" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Nasib Akhir</label>
          <select name="nasib_akhir" id="<?= $p ?>nasib_akhir" class="form-select" required>
            <option value="permanen" selected>Permanen</option>
            <option value="musnah">Musnah</option>
            <option value="dinilai_kembali">Dinilai Kembali</option>
          </select>
        </div>
        <div class="w-100"></div>
        <div class="col-md-4">
          <label class="form-label">Retensi Mulai Dari</label>
          <select name="retensi_mulai_dari" id="<?= $p ?>retensi_mulai_dari" class="form-select" required>
            <option value="tanggal_terbit" selected>Tanggal Terbit Dokumen</option>
            <option value="custom">Custom</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Tanggal Referensi Retensi</label>
          <input type="date" name="retensi_tanggal_referensi" id="<?= $p ?>retensi_tanggal_referensi" class="form-control" required>
        </div>
        <div class="col-md-4" id="<?= $p ?>retensi_manual_wrap">
          <label class="form-label">Keterangan Retensi Manual</label>
          <input type="text" name="retensi_keterangan_manual" id="<?= $p ?>retensi_keterangan_manual" class="form-control" placeholder="Contoh: Aktif 1 tahun setelah tidak berlaku, Inaktif 4 tahun">
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="dip-form-section h-100">
      <div class="dip-form-section-title"><i class="bi bi-broadcast-pin me-1"></i> Status Publikasi</div>
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label">Publikasi</label>
          <select name="publikasi" id="<?= $p ?>publikasi" class="form-select" required>
            <option value="tidak">Tidak</option>
            <option value="ya">Ya</option>
          </select>
          <small class="text-muted">Jika Ya, data akan tampil di portal publik.</small>
        </div>
        <div class="col-12">
          <label class="form-label">Favorit</label>
          <select name="favorit" id="<?= $p ?>favorit" class="form-select">
            <option value="0">Tidak</option>
            <option value="1">Ya</option>
          </select>
          <small class="text-muted">Tandai dokumen prioritas untuk pengelolaan internal.</small>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="dip-form-section">
      <div class="dip-form-section-title"><i class="bi bi-journal-text me-1"></i> Ringkasan dan Catatan</div>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Ringkasan Isi Informasi Publik</label>
          <textarea name="ringkasan" id="<?= $p ?>ringkasan" class="form-control" rows="3" required></textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label">Catatan</label>
          <textarea name="catatan" id="<?= $p ?>catatan" class="form-control" rows="3"></textarea>
        </div>
      </div>
    </div>
  </div>
</div>
