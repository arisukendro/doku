<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<?php
  $isEdit = !empty($isEdit);
  $item = is_array($item ?? null) ? $item : [];
  $images = is_array($images ?? null) ? $images : [];

  $formAction = $isEdit
    ? site_url('website-tools/update/' . (int) ($item['id'] ?? 0))
    : site_url('website-tools/store');
?>

<style>
  .wt-editor-wrap textarea {
    min-height: 430px;
  }
  .tox-tinymce {
    border-radius: .5rem !important;
    border-color: #d5dde7 !important;
  }
  .tox .tox-edit-area__iframe {
    background: #fff;
  }
  .wt-image-item {
    border: 1px solid #dde5ef;
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
  }
  .wt-image-item img {
    width: 100%;
    height: 130px;
    object-fit: cover;
    display: block;
    background: #f7f9fb;
  }
  .wt-image-actions {
    display: flex;
    flex-wrap: wrap;
    gap: .4rem;
    padding: .5rem;
  }
  .wt-image-actions .btn {
    font-size: .75rem;
    padding: .25rem .45rem;
  }
  .wt-dropzone {
    border: 2px dashed #b8c9df;
    border-radius: 12px;
    background: #f9fbff;
    min-height: 100px;
  }
  .wt-dropzone .dz-message {
    margin: 1.2rem 0;
    color: #4f6785;
  }
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h5 class="mb-0"><?= $isEdit ? 'Edit Artikel' : 'Tambah Artikel' ?></h5>
    <small class="text-muted">Gunakan editor untuk menulis konten panjang dan sisipkan gambar di titik mana pun.</small>
  </div>
  <a href="<?= site_url('website-tools') ?>" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali
  </a>
</div>

<div class="row g-3">
  <div class="col-12">
    <form method="post" action="<?= $formAction ?>" id="formWebsiteTools">
      <?= csrf_field() ?>
      <div class="card">
        <div class="card-body">
          <div class="mb-3">
            <label class="form-label">Judul Artikel</label>
            <input
              type="text"
              name="judul"
              class="form-control"
              maxlength="255"
              required
              value="<?= esc(old('judul', (string) ($item['judul'] ?? ''))) ?>">
          </div>

          <div class="mb-2 wt-editor-wrap">
            <label class="form-label">Isi Artikel</label>
            <textarea name="isi_teks" id="isi_teks" class="form-control wt-rich-editor"><?= esc(old('isi_teks', (string) ($item['isi_teks'] ?? ''))) ?></textarea>
          </div>

          <div class="mt-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-save me-1"></i> Simpan Artikel
            </button>
            <?php if (!$isEdit): ?>
              <small class="text-muted align-self-center">Setelah disimpan, Anda bisa upload banyak gambar di halaman edit.</small>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </form>
  </div>

  <?php if ($isEdit): ?>
    <div class="col-12">
      <div class="card mb-3">
        <div class="card-header fw-semibold">Upload Multi Image</div>
        <div class="card-body">
          <form
            action="<?= site_url('website-tools/upload-image/' . (int) ($item['id'] ?? 0)) ?>"
            class="dropzone wt-dropzone"
            id="articleImageDropzone">
            <?= csrf_field() ?>
          </form>
          <small class="text-muted d-block mt-2">Format: JPG, PNG, WEBP, GIF. Maksimal 5MB per file.</small>
        </div>
      </div>

      <div class="card">
        <div class="card-header fw-semibold">Galeri Gambar Artikel</div>
        <div class="card-body">
          <div class="row g-2" id="imageLibrary">
            <?php if (!empty($images)): ?>
              <?php foreach ($images as $img): ?>
                <?php $imgUrl = base_url(ltrim((string) ($img['file_path'] ?? ''), '/\\')); ?>
                <div class="col-12 wt-image-col" data-image-id="<?= (int) ($img['id'] ?? 0) ?>">
                  <div class="wt-image-item">
                    <img src="<?= esc($imgUrl) ?>" alt="<?= esc($img['original_name'] ?? 'image') ?>" loading="lazy" decoding="async">
                    <div class="wt-image-actions">
                      <button type="button" class="btn btn-sm btn-outline-primary btn-insert-image" data-image-url="<?= esc($imgUrl, 'attr') ?>" data-align="center">
                        <i class="bi bi-box-arrow-in-down"></i> Tengah
                      </button>
                      <button type="button" class="btn btn-sm btn-outline-secondary btn-insert-image" data-image-url="<?= esc($imgUrl, 'attr') ?>" data-align="left">
                        <i class="bi bi-layout-text-sidebar-reverse"></i> Kiri
                      </button>
                      <button type="button" class="btn btn-sm btn-outline-secondary btn-insert-image" data-image-url="<?= esc($imgUrl, 'attr') ?>" data-align="right">
                        <i class="bi bi-layout-text-sidebar"></i> Kanan
                      </button>
                      <button type="button" class="btn btn-sm btn-outline-danger btn-delete-image" data-image-id="<?= (int) ($img['id'] ?? 0) ?>">
                        <i class="bi bi-trash"></i> Hapus
                      </button>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="col-12 text-muted small" id="emptyImageText">Belum ada gambar di artikel ini.</div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  (function () {
    const loadScript = (src) => new Promise((resolve, reject) => {
      const s = document.createElement('script');
      s.src = src;
      s.referrerPolicy = 'origin';
      s.onload = resolve;
      s.onerror = reject;
      document.head.appendChild(s);
    });

    const ensureTinyMce = async () => {
      if (typeof tinymce !== 'undefined') return true;
      try {
        await loadScript('https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js');
        return typeof tinymce !== 'undefined';
      } catch (e) {
        try {
          await loadScript('https://cdnjs.cloudflare.com/ajax/libs/tinymce/7.9.1/tinymce.min.js');
          return typeof tinymce !== 'undefined';
        } catch (e2) {
          return false;
        }
      }
    };

    const initEditor = async () => {
      const editorTextarea = document.getElementById('isi_teks');
      if (!editorTextarea) return;

      const loaded = await ensureTinyMce();
      if (!loaded || typeof tinymce === 'undefined') {
        console.warn('TinyMCE tidak termuat. Textarea fallback aktif.');
        return;
      }

      if (tinymce.get('isi_teks')) {
        tinymce.get('isi_teks').remove();
      }

      tinymce.init({
        selector: '#isi_teks',
        height: 520,
        menubar: 'file edit view insert format tools table help',
        plugins: 'advlist autolink lists link image media table charmap anchor searchreplace visualblocks code fullscreen insertdatetime wordcount help',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | table image media link | removeformat | fullscreen code',
        content_style: 'body{font-family:Arial,sans-serif;font-size:14px;line-height:1.6;} img{max-width:100%;height:auto;}',
        browser_spellcheck: true,
        contextmenu: false,
        convert_urls: false,
        relative_urls: false
      });
    };

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initEditor);
    } else {
      initEditor();
    }

    const formEl = document.getElementById('formWebsiteTools');
    if (formEl) {
      formEl.addEventListener('submit', function () {
        if (typeof tinymce !== 'undefined') {
          tinymce.triggerSave();
        }
      });
    }

    const isEdit = <?= $isEdit ? 'true' : 'false' ?>;
    if (!isEdit || typeof Dropzone === 'undefined') {
      return;
    }

    const imageLibrary = document.getElementById('imageLibrary');
    const dropzoneForm = document.getElementById('articleImageDropzone');
    if (!dropzoneForm || !imageLibrary) {
      return;
    }

    const updateCsrfFields = (csrfName, csrfHash) => {
      if (!csrfName || !csrfHash) return;
      document.querySelectorAll('input[type="hidden"][name^="csrf"]').forEach((el) => {
        el.name = csrfName;
        el.value = csrfHash;
      });
    };

    const getCsrfInput = () => {
      return document.querySelector('#formWebsiteTools input[type="hidden"][name^="csrf"]');
    };

    const escapeHtml = (unsafe) => {
      return String(unsafe || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    };

    const addImageCard = (image) => {
      const emptyEl = document.getElementById('emptyImageText');
      if (emptyEl) {
        emptyEl.remove();
      }

      const col = document.createElement('div');
      col.className = 'col-12 wt-image-col';
      col.setAttribute('data-image-id', String(image.id));
      col.innerHTML = `
        <div class="wt-image-item">
          <img src="${escapeHtml(image.url)}" alt="${escapeHtml(image.original_name || 'image')}">
          <div class="wt-image-actions">
            <button type="button" class="btn btn-sm btn-outline-primary btn-insert-image" data-image-url="${escapeHtml(image.url)}" data-align="center">
              <i class="bi bi-box-arrow-in-down"></i> Tengah
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary btn-insert-image" data-image-url="${escapeHtml(image.url)}" data-align="left">
              <i class="bi bi-layout-text-sidebar-reverse"></i> Kiri
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary btn-insert-image" data-image-url="${escapeHtml(image.url)}" data-align="right">
              <i class="bi bi-layout-text-sidebar"></i> Kanan
            </button>
            <button type="button" class="btn btn-sm btn-outline-danger btn-delete-image" data-image-id="${escapeHtml(image.id)}">
              <i class="bi bi-trash"></i> Hapus
            </button>
          </div>
        </div>
      `;
      imageLibrary.prepend(col);
    };

    Dropzone.autoDiscover = false;
    new Dropzone('#articleImageDropzone', {
      paramName: 'file',
      maxFilesize: 5,
      acceptedFiles: 'image/jpeg,image/png,image/webp,image/gif',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      timeout: 180000,
      sending: function (file, xhr, formData) {
        const csrfInput = getCsrfInput();
        if (csrfInput) {
          formData.append(csrfInput.name, csrfInput.value);
        }
      },
      success: function (file, response) {
        if (!response || response.success !== true || !response.image) {
          this.emit('error', file, (response && response.message) ? response.message : 'Upload gagal.');
          return;
        }
        updateCsrfFields(response.csrf_name, response.csrf_hash);
        addImageCard(response.image);
      },
      error: function (file, message, xhr) {
        let text = typeof message === 'string' ? message : 'Upload gagal.';
        if (xhr && xhr.responseText) {
          try {
            const data = JSON.parse(xhr.responseText);
            if (data && data.message) {
              text = data.message;
            }
            updateCsrfFields(data.csrf_name, data.csrf_hash);
          } catch (e) {}
        }
        alert(text);
      }
    });

    imageLibrary.addEventListener('click', async function (event) {
      const buildImageTemplate = (imageUrl, align) => {
        if (align === 'left') {
          return '<img src="' + imageUrl + '" alt="" style="float:left; width:42%; max-width:360px; height:auto; margin:0 16px 10px 0; border-radius:8px;">';
        }
        if (align === 'right') {
          return '<img src="' + imageUrl + '" alt="" style="float:right; width:42%; max-width:360px; height:auto; margin:0 0 10px 16px; border-radius:8px;">';
        }
        return '<p style="text-align:center; margin:10px 0;"><img src="' + imageUrl + '" alt="" style="width:70%; max-width:620px; height:auto; border-radius:8px;"></p>';
      };

      const insertBtn = event.target.closest('.btn-insert-image');
      if (insertBtn) {
        const imageUrl = insertBtn.getAttribute('data-image-url') || '';
        const align = insertBtn.getAttribute('data-align') || 'center';
        const editor = (typeof tinymce !== 'undefined') ? tinymce.get('isi_teks') : null;
        if (imageUrl !== '' && editor) {
          editor.focus();
          editor.insertContent(buildImageTemplate(imageUrl, align) + '<p><br></p>');
        }
        return;
      }

      const deleteBtn = event.target.closest('.btn-delete-image');
      if (!deleteBtn) return;

      const imageId = deleteBtn.getAttribute('data-image-id');
      if (!imageId) return;
      if (!confirm('Hapus gambar ini?')) return;

      const csrfInput = getCsrfInput();
      if (!csrfInput) {
        alert('Token CSRF tidak ditemukan.');
        return;
      }

      const formData = new FormData();
      formData.append(csrfInput.name, csrfInput.value);

      try {
        const res = await fetch(`<?= site_url('website-tools/delete-image') ?>/${imageId}`, {
          method: 'POST',
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          body: formData
        });
        const data = await res.json();
        updateCsrfFields(data.csrf_name, data.csrf_hash);
        if (!res.ok || !data.success) {
          alert((data && data.message) ? data.message : 'Gagal menghapus gambar.');
          return;
        }

        const col = imageLibrary.querySelector('.wt-image-col[data-image-id="' + String(imageId) + '"]');
        if (col) col.remove();
        if (!imageLibrary.querySelector('.wt-image-col')) {
          const empty = document.createElement('div');
          empty.className = 'col-12 text-muted small';
          empty.id = 'emptyImageText';
          empty.textContent = 'Belum ada gambar di artikel ini.';
          imageLibrary.appendChild(empty);
        }
      } catch (e) {
        alert('Terjadi kesalahan saat menghapus gambar.');
      }
    });
  })();
</script>
<?= $this->endSection() ?>
