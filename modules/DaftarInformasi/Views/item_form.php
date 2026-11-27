<?= $this->extend('\\Modules\\Core\\Views\\layout\\master') ?>
<?= $this->section('content') ?>

<style>
  .dip-form-wrap {
    border: 1px solid #dbe7e6;
    border-radius: .9rem;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 8px 20px rgba(15, 23, 42, .06);
  }
  .dip-form-head {
    background: linear-gradient(135deg, #0f766e 0%, #12967d 55%, #28b08e 100%);
    color: #fff;
    padding: .95rem 1.1rem;
  }
  .dip-form-head h5 {
    margin: 0;
    font-weight: 700;
  }
  .dip-form-head small {
    color: rgba(255, 255, 255, .9);
  }
  .dip-form-body {
    padding: 1rem 1.1rem 1.2rem;
    background: #f8fbfb;
  }
  .dip-form-section {
    border: 1px solid #deebea;
    border-radius: .75rem;
    background: #fff;
    padding: .9rem;
    box-shadow: 0 2px 6px rgba(15, 23, 42, .04);
  }
  .dip-form-section-title {
    font-size: .9rem;
    font-weight: 700;
    color: #245c58;
    margin-bottom: .7rem;
  }
  .field-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .5rem;
    margin-bottom: .25rem;
  }
</style>

<?= view('Modules\\DaftarInformasi\\Views\\_top_nav', ['canManage' => $canManage]) ?>

<?php
  $retensiMulaiDari = old('retensi_mulai_dari', $item['retensi_mulai_dari'] ?? 'tanggal_terbit');
  $retensiTanggalReferensi = old(
      'retensi_tanggal_referensi',
      $item['retensi_tanggal_referensi'] ?? ''
  );

$payload = [
      'grup_id' => old('grup_id', $item['grup_id'] ?? ''),
      'nama_dokumen' => old('nama_dokumen', $item['nama_dokumen'] ?? ''),
      'kata_kunci' => old('kata_kunci', $item['kata_kunci'] ?? ''),
      'ringkasan' => old('ringkasan', $item['ringkasan'] ?? ''),
      'unit_penguasa' => old('unit_penguasa', $item['unit_penguasa'] ?? ''),
      'publikasi' => old('publikasi', $item['publikasi'] ?? 'tidak'),
      'favorit' => old('favorit', $item['favorit'] ?? 0),
      'jenis_pemilu_ids' => old('jenis_pemilu_ids', $itemJenisPemiluIds ?? []),
      'penanggung_jawab' => old('penanggung_jawab', $item['penanggung_jawab'] ?? ''),
      'waktu_tempat' => old('waktu_tempat', $item['waktu_tempat'] ?? ''),
      'bentuk_informasi' => old('bentuk_informasi', $item['bentuk_informasi'] ?? ''),
      'jenis_informasi' => old('jenis_informasi', $item['jenis_informasi'] ?? 'setiap_saat'),
      'sumber_url' => old('sumber_url', $item['sumber_url'] ?? ''),
      'retensi_aktif_tahun' => old('retensi_aktif_tahun', $item['retensi_aktif_tahun'] ?? 0),
      'retensi_inaktif_tahun' => old('retensi_inaktif_tahun', $item['retensi_inaktif_tahun'] ?? 0),
      'retensi_mulai_dari' => $retensiMulaiDari,
      'retensi_tanggal_referensi' => $retensiTanggalReferensi,
      'nasib_akhir' => old('nasib_akhir', $item['nasib_akhir'] ?? 'permanen'),
      'retensi_keterangan_manual' => old('retensi_keterangan_manual', $item['retensi_keterangan_manual'] ?? ''),
      'catatan' => old('catatan', $item['catatan'] ?? ''),
  ];
if (!is_array($payload['jenis_pemilu_ids'])) {
    $payload['jenis_pemilu_ids'] = $payload['jenis_pemilu_ids'] !== ''
        ? [(string) $payload['jenis_pemilu_ids']]
        : [];
}
?>

<div class="dip-form-wrap">
  <div class="dip-form-head d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <h5><?= esc($formTitle ?? 'Form Item Informasi') ?></h5>
      <small>Kelola data informasi publik secara terstruktur.</small>
    </div>
  </div>
  <div class="dip-form-body">
    <form action="<?= esc($formAction) ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <?= view('Modules\\DaftarInformasi\\Views\\item_form_fields', ['grup' => $grup, 'unitKerja' => $unitKerja, 'jenisPemilu' => $jenisPemilu ?? [], 'jenisInformasiMap' => $jenisInformasiMap, 'item' => $item ?? null, 'jraSelectedLabel' => $jraSelectedLabel ?? null]) ?>

      <div class="mt-3 d-flex gap-2">
        <button type="submit" class="btn btn-success">
          <i class="bi bi-check2-circle"></i> <?= esc($submitLabel ?? 'Simpan') ?>
        </button>
        <a href="<?= site_url('daftar-informasi') ?>" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  (function () {
    const data = <?= json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

    function setValue(id, value) {
      const el = document.getElementById(id);
      if (!el) return;
      if (el.tagName === 'SELECT') {
        if (el.multiple) {
          const values = Array.isArray(value) ? value.map(v => String(v)) : [];
          Array.from(el.options).forEach(opt => {
            opt.selected = values.includes(opt.value);
          });
          return;
        }
        const option = Array.from(el.options).find(opt => opt.value === String(value ?? ''));
        if (option) el.value = String(value ?? '');
        return;
      }
      el.value = value ?? '';
    }

    function syncBentukInformasi() {
      const hidden = document.getElementById('item_bentuk_informasi');
      if (!hidden) return;
      const values = [];
      const soft = document.getElementById('item_bentuk_softcopy');
      const hard = document.getElementById('item_bentuk_hardcopy');
      const manualCheck = document.getElementById('item_bentuk_manual_check');
      const manualText = document.getElementById('item_bentuk_manual_text');
      if (soft && soft.checked) values.push('Softcopy');
      if (hard && hard.checked) values.push('Hardcopy');
      if (manualCheck && manualCheck.checked) {
        const txt = manualText ? manualText.value.trim() : '';
        if (txt) values.push(txt);
      }
      hidden.value = values.join(', ');
      hidden.setCustomValidity(hidden.value.trim() === '' ? 'Bentuk informasi wajib diisi.' : '');
    }

    function applyBentukInformasi(rawValue) {
      const raw = String(rawValue || '');
      const value = raw.toLowerCase();
      const soft = document.getElementById('item_bentuk_softcopy');
      const hard = document.getElementById('item_bentuk_hardcopy');
      const manualCheck = document.getElementById('item_bentuk_manual_check');
      const manualText = document.getElementById('item_bentuk_manual_text');
      const hidden = document.getElementById('item_bentuk_informasi');
      if (soft) soft.checked = value.includes('softcopy');
      if (hard) hard.checked = value.includes('hardcopy');

      let manualValue = '';
      const manualMatch = raw.match(/(?:manual|lainnya)\s*:\s*(.+)$/i);
      if (manualMatch && manualMatch[1]) {
        manualValue = manualMatch[1].trim();
      } else {
        const parts = raw.split(',').map(part => part.trim()).filter(Boolean);
        const manualParts = parts.filter(part => {
          const lower = part.toLowerCase();
          return lower !== 'softcopy' && lower !== 'hardcopy' && lower !== 'manual' && lower !== 'lainnya';
        });
        manualValue = manualParts.join(', ');
      }

      if (manualCheck) manualCheck.checked = manualValue !== '' || value.includes('manual') || value.includes('lainnya');
      if (manualText) manualText.value = manualValue;
      if (hidden) hidden.value = raw;
    }

    function toggleRetensiManual() {
      const mulaiEl = document.getElementById('item_retensi_mulai_dari');
      const wrapEl = document.getElementById('item_retensi_manual_wrap');
      const inputEl = document.getElementById('item_retensi_keterangan_manual');
      if (!mulaiEl || !wrapEl || !inputEl) return;

      const isManual = mulaiEl.value === 'custom';
      wrapEl.style.display = isManual ? '' : 'none';
      inputEl.disabled = !isManual;
      if (!isManual) inputEl.value = '';
    }

    function bindCoverPreview() {
      const inputEl = document.getElementById('item_cover_upload');
      const imgEl = document.getElementById('item_cover_preview');
      const emptyEl = document.getElementById('item_cover_preview_empty');
      if (!inputEl || !imgEl || !emptyEl) return;

      inputEl.addEventListener('change', function() {
        const file = inputEl.files && inputEl.files[0] ? inputEl.files[0] : null;
        if (!file) {
          const existing = imgEl.getAttribute('data-existing-src');
          if (existing) {
            imgEl.src = existing;
            imgEl.classList.remove('d-none');
            emptyEl.classList.add('d-none');
          } else {
            imgEl.src = '';
            imgEl.classList.add('d-none');
            emptyEl.classList.remove('d-none');
          }
          return;
        }

        if (!file.type.startsWith('image/')) {
          return;
        }

        imgEl.src = URL.createObjectURL(file);
        imgEl.classList.remove('d-none');
        emptyEl.classList.add('d-none');
      });
    }

    function bindReloadOptions() {
      const grupSelect = document.getElementById('item_grup_id');
      const jenisPemiluSelect = document.getElementById('item_jenis_pemilu_id');
      const reloadGrupBtn = document.getElementById('item_btn_reload_grup');
      const reloadJenisPemiluBtn = document.getElementById('item_btn_reload_jenis_pemilu');

      const refillSelect = function(selectEl, rows, placeholder, labelBuilder) {
        if (!selectEl) return;
        const selected = selectEl.multiple
          ? Array.from(selectEl.selectedOptions).map(opt => String(opt.value))
          : [String(selectEl.value)];
        selectEl.innerHTML = '';
        if (!selectEl.multiple) {
          const defaultOpt = document.createElement('option');
          defaultOpt.value = '';
          defaultOpt.textContent = placeholder;
          selectEl.appendChild(defaultOpt);
        }

        (Array.isArray(rows) ? rows : []).forEach(function(row) {
          const val = String(row.id ?? '');
          if (!val) return;
          const opt = document.createElement('option');
          opt.value = val;
          opt.textContent = labelBuilder(row);
          if (selected.includes(val)) {
            opt.selected = true;
          }
          selectEl.appendChild(opt);
        });
      };

      if (reloadGrupBtn && grupSelect) {
        reloadGrupBtn.addEventListener('click', function() {
          fetch('<?= site_url('daftar-informasi/grup-options') ?>')
            .then(function(res) { return res.json(); })
            .then(function(rows) {
              refillSelect(grupSelect, rows, 'Tanpa grup', function(row) {
                const kode = String(row.kode ?? '').trim();
                return (kode ? kode + '. ' : '') + String(row.nama ?? '-');
              });
            });
        });
      }

      if (reloadJenisPemiluBtn && jenisPemiluSelect) {
        reloadJenisPemiluBtn.addEventListener('click', function() {
          fetch('<?= site_url('daftar-informasi/jenis-pemilu-options') ?>')
            .then(function(res) { return res.json(); })
            .then(function(rows) {
              refillSelect(jenisPemiluSelect, rows, '', function(row) {
                return String(row.nama ?? '-');
              });
            });
        });
      }
    }

    function bindJraLookup() {
      const jq = window.jQuery || window.$;
      if (!jq || typeof jq.fn.select2 !== 'function') {
        return;
      }

      const idPrefix = document.getElementById('item_jra_lookup') ? 'item_' : 'edit_item_';
      const $lookup = jq('#' + idPrefix + 'jra_lookup');
      if (!$lookup.length) {
        return;
      }

      const aktifInput = document.getElementById(idPrefix + 'retensi_aktif_tahun');
      const inaktifInput = document.getElementById(idPrefix + 'retensi_inaktif_tahun');
      const nasibInput = document.getElementById(idPrefix + 'nasib_akhir');
      const mulaiInput = document.getElementById(idPrefix + 'retensi_mulai_dari');
      const manualInput = document.getElementById(idPrefix + 'retensi_keterangan_manual');
      const jraIdInput = document.getElementById(idPrefix + 'jra_kpu_id');
      const infoWrap = document.getElementById(idPrefix + 'retensi_jra_info');
      const aktifText = document.getElementById(idPrefix + 'retensi_jra_aktif_text');
      const inaktifText = document.getElementById(idPrefix + 'retensi_jra_inaktif_text');
      const nasibText = document.getElementById(idPrefix + 'retensi_jra_nasib_text');
      const selectedText = document.getElementById(idPrefix + 'retensi_jra_selected_text');

      const applyJraSelection = function(item) {
        if (!item) return;

        if (aktifInput && item.retensi_aktif_tahun !== null && item.retensi_aktif_tahun !== undefined) {
          aktifInput.value = item.retensi_aktif_tahun;
        }
        if (inaktifInput && item.retensi_inaktif_tahun !== null && item.retensi_inaktif_tahun !== undefined) {
          inaktifInput.value = item.retensi_inaktif_tahun;
        }
        if (nasibInput && item.nasib_akhir) {
          nasibInput.value = item.nasib_akhir;
        }
        if (jraIdInput) {
          const idVal = item.id !== null && item.id !== undefined ? String(item.id) : '';
          jraIdInput.value = idVal;
        }

        const aktifRaw = String(item.retensi_aktif_raw || '').trim();
        const inaktifRaw = String(item.retensi_inaktif_raw || '').trim();
        const nasibRaw = String(item.nasib_akhir_raw || '').trim();

        if (aktifText) aktifText.textContent = aktifRaw || '-';
        if (inaktifText) inaktifText.textContent = inaktifRaw || '-';
        if (nasibText) nasibText.textContent = nasibRaw || '-';
        if (infoWrap) infoWrap.classList.remove('d-none');
        if (selectedText) selectedText.textContent = String(item.text || '-');

        if (manualInput) {
          const chunks = [];
          if (aktifRaw) chunks.push('Aktif: ' + aktifRaw);
          if (inaktifRaw) chunks.push('Inaktif: ' + inaktifRaw);
          manualInput.value = chunks.join(' | ');
        }

        const fullText = (aktifRaw + ' ' + inaktifRaw).toLowerCase();
        if (mulaiInput && fullText.includes('setelah')) {
          mulaiInput.value = 'custom';
          toggleRetensiManual();
        }

        // Jika ada informasi retensi non-numeric / bersyarat, otomatis aktifkan mode custom
        // agar keterangan manual ikut tersimpan (input disabled tidak akan terkirim).
        if (mulaiInput) {
          const needsManual = (
            fullText.includes('setelah') ||
            fullText.includes('tidak berlaku') ||
            fullText.includes('sampai') ||
            fullText.includes('selama') ||
            fullText.includes('permanent') ||
            fullText.includes('permanen')
          );
          if (needsManual && mulaiInput.value !== 'custom') {
            mulaiInput.value = 'custom';
            toggleRetensiManual();
          }
        }
      };

      if ($lookup.hasClass('select2-hidden-accessible')) {
        $lookup.select2('destroy');
      }
      $lookup.off('select2:select');

      $lookup.select2({
        width: '100%',
        placeholder: 'Ketik kode atau uraian JRA...',
        allowClear: true,
        minimumInputLength: 1,
        minimumResultsForSearch: 0,
        ajax: {
          url: '<?= site_url('daftar-informasi/jra-search') ?>',
          dataType: 'json',
          delay: 250,
          data: function(params) {
            return { q: params.term || '' };
          },
          processResults: function(resp) {
            return { results: (resp && resp.items) ? resp.items : [] };
          },
          cache: true
        }
      });

      $lookup.on('select2:select', function(e) {
        applyJraSelection(e.params && e.params.data ? e.params.data : null);
      });

      // Saat edit: coba tampilkan nama retensi yang "sudah terisi" berdasarkan nilai saat ini.
      const preloadCurrent = function() {
        if (!selectedText) return;
        if (String(selectedText.textContent || '').trim() !== '-' && String(selectedText.textContent || '').trim() !== '') {
          return;
        }

        const aktifVal = aktifInput ? String(aktifInput.value || '').trim() : '';
        const inaktifVal = inaktifInput ? String(inaktifInput.value || '').trim() : '';
        const nasibVal = nasibInput ? String(nasibInput.value || '').trim() : '';
        if (!aktifVal && !inaktifVal && !nasibVal) return;

        const qs = new URLSearchParams({ aktif: aktifVal, inaktif: inaktifVal, nasib: nasibVal }).toString();
        fetch('<?= site_url('daftar-informasi/jra-match') ?>' + '?' + qs)
          .then(function(res) { return res.json(); })
          .then(function(resp) {
            const item = resp && resp.item ? resp.item : null;
            if (!item) return;

            // Set label "terpilih saat ini"
            if (selectedText) selectedText.textContent = String(item.text || '-');

            // Isi panel info agar user bisa cek ulang.
            const aktifRaw = String(item.retensi_aktif_raw || '').trim();
            const inaktifRaw = String(item.retensi_inaktif_raw || '').trim();
            const nasibRaw = String(item.nasib_akhir_raw || '').trim();
            if (aktifText) aktifText.textContent = aktifRaw || '-';
            if (inaktifText) inaktifText.textContent = inaktifRaw || '-';
            if (nasibText) nasibText.textContent = nasibRaw || '-';
            if (infoWrap) infoWrap.classList.remove('d-none');

            // Optional: tampilkan opsi terpilih pada select2 (tanpa memaksa value ke DB)
            try {
              const opt = new Option(item.text || '', String(item.id || ''), false, false);
              $lookup.append(opt);
            } catch (e) {}
          });
      };

      preloadCurrent();
    }

    setValue('item_grup_id', data.grup_id);
    setValue('item_nama_dokumen', data.nama_dokumen);
    setValue('item_kata_kunci', data.kata_kunci);
    setValue('item_ringkasan', data.ringkasan);
    setValue('item_unit_penguasa', data.unit_penguasa);
    setValue('item_publikasi', data.publikasi);
    setValue('item_favorit', data.favorit);
    setValue('item_jenis_pemilu_id', data.jenis_pemilu_ids || []);
    setValue('item_penanggung_jawab', data.penanggung_jawab);
    setValue('item_waktu_tempat', data.waktu_tempat);
    setValue('item_jenis_informasi', data.jenis_informasi);
    setValue('item_sumber_url', data.sumber_url);
    setValue('item_retensi_aktif_tahun', data.retensi_aktif_tahun);
    setValue('item_retensi_inaktif_tahun', data.retensi_inaktif_tahun);
    setValue('item_retensi_mulai_dari', data.retensi_mulai_dari);
    setValue('item_retensi_tanggal_referensi', data.retensi_tanggal_referensi);
    setValue('item_nasib_akhir', data.nasib_akhir);
    setValue('item_retensi_keterangan_manual', data.retensi_keterangan_manual);
    setValue('item_catatan', data.catatan);
    applyBentukInformasi(data.bentuk_informasi);
    toggleRetensiManual();

    ['item_bentuk_softcopy', 'item_bentuk_hardcopy', 'item_bentuk_manual_check'].forEach(function(id) {
      const el = document.getElementById(id);
      if (el) el.addEventListener('change', syncBentukInformasi);
    });
    const txt = document.getElementById('item_bentuk_manual_text');
    if (txt) txt.addEventListener('input', syncBentukInformasi);

    const retensiMulai = document.getElementById('item_retensi_mulai_dari');
    if (retensiMulai) retensiMulai.addEventListener('change', toggleRetensiManual);
    bindCoverPreview();
    bindReloadOptions();
    if (window.jQuery) {
      window.jQuery(function() {
        bindJraLookup();
        // Guard: beberapa halaman me-reinit select setelah render awal.
        setTimeout(bindJraLookup, 250);
      });
    } else {
      bindJraLookup();
    }
    syncBentukInformasi();

    const formEl = document.querySelector('form[action="<?= esc($formAction) ?>"]');
    if (formEl) {
      formEl.addEventListener('submit', function() {
        syncBentukInformasi();
      });
    }
  })();
</script>

<?= $this->endSection() ?>
