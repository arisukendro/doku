<!-- _script.php -->
<script>
  // Modal delete logic
  document.querySelectorAll('[data-bs-target="#modalDelete"]').forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('delete-judul').textContent = btn.dataset.judul;
      document.getElementById('formDelete').action =
        '<?= site_url('produkhukum/delete/') ?>' + btn.dataset.id;
    });
  });

  // Cetak katalog + canvas tanda tangan
  const formCetak = document.getElementById('formCetak');
  const printKategoriSelect = document.getElementById('printKategoriSelect');
  const printTahunSelect = document.getElementById('printTahunSelect');
  const tahunByKategori = <?= json_encode(($tahunByKategori ?? []), JSON_UNESCAPED_UNICODE) ?>;
  const radioFile = document.getElementById('ttdFileProduk');
  const radioCanvas = document.getElementById('ttdCanvasProduk');
  const canvasWrap = document.getElementById('ttdCanvasWrapProduk');
  const canvas = document.getElementById('ttdCanvasAreaProduk');
  const clearBtn = document.getElementById('btnClearTtdCanvasProduk');
  const canvasDataInput = document.getElementById('ttdCanvasDataProduk');
  const canvasFilledInput = document.getElementById('ttdCanvasFilledProduk');

  if (formCetak && radioFile && radioCanvas && canvasWrap && canvas && canvasDataInput && canvasFilledInput) {
    const ctx = canvas.getContext('2d');
    let drawing = false;
    let hasInk = false;

    const resizeCanvas = () => {
      const ratio = window.devicePixelRatio || 1;
      const width = canvas.clientWidth || canvas.parentElement.clientWidth;
      const height = 170;
      canvas.width = Math.floor(width * ratio);
      canvas.height = Math.floor(height * ratio);
      ctx.setTransform(1, 0, 0, 1, 0, 0);
      ctx.scale(ratio, ratio);
      ctx.lineWidth = 2.4;
      ctx.lineCap = 'round';
      ctx.lineJoin = 'round';
      ctx.strokeStyle = '#2f79ff';
      ctx.fillStyle = '#ffffff';
      ctx.fillRect(0, 0, width, height);
      hasInk = false;
      canvasFilledInput.value = '0';
      canvasDataInput.value = '';
    };

    const pointFromEvent = (e) => {
      const rect = canvas.getBoundingClientRect();
      const touch = e.touches && e.touches[0] ? e.touches[0] : null;
      const x = touch ? touch.clientX : e.clientX;
      const y = touch ? touch.clientY : e.clientY;
      return { x: x - rect.left, y: y - rect.top };
    };

    const startDraw = (e) => {
      drawing = true;
      const p = pointFromEvent(e);
      ctx.beginPath();
      ctx.moveTo(p.x, p.y);
      e.preventDefault();
    };

    const moveDraw = (e) => {
      if (!drawing) return;
      const p = pointFromEvent(e);
      ctx.lineTo(p.x, p.y);
      ctx.stroke();
      hasInk = true;
      canvasFilledInput.value = '1';
      e.preventDefault();
    };

    const endDraw = () => {
      drawing = false;
    };

    const syncMode = () => {
      if (radioCanvas.checked) {
        canvasWrap.classList.remove('d-none');
        resizeCanvas();
      } else {
        canvasWrap.classList.add('d-none');
        canvasFilledInput.value = '0';
        canvasDataInput.value = '';
      }
    };

    canvas.addEventListener('mousedown', startDraw);
    canvas.addEventListener('mousemove', moveDraw);
    canvas.addEventListener('mouseup', endDraw);
    canvas.addEventListener('mouseleave', endDraw);
    canvas.addEventListener('touchstart', startDraw, { passive: false });
    canvas.addEventListener('touchmove', moveDraw, { passive: false });
    canvas.addEventListener('touchend', endDraw);
    canvas.addEventListener('touchcancel', endDraw);
    clearBtn?.addEventListener('click', () => resizeCanvas());

    radioFile.addEventListener('change', syncMode);
    radioCanvas.addEventListener('change', syncMode);
    window.addEventListener('resize', () => {
      if (radioCanvas.checked) resizeCanvas();
    });

    formCetak.addEventListener('submit', function (e) {
      if (radioCanvas.checked) {
        if (!hasInk || canvasFilledInput.value !== '1') {
          e.preventDefault();
          alert('Tanda tangan canvas wajib diisi.');
          return;
        }
        canvasDataInput.value = canvas.toDataURL('image/png');
      }

      const modalEl = document.getElementById('modalPrint');
      const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
      setTimeout(() => modal.hide(), 100);
    });

    syncMode();
  }

  if (printKategoriSelect && printTahunSelect) {
    const refillTahunOptions = () => {
      const kategoriId = String(printKategoriSelect.value || '');
      const prevValue = String(printTahunSelect.value || '');

      let years = Array.isArray(tahunByKategori[kategoriId]) ? [...tahunByKategori[kategoriId]] : [];
      if (!years.length) {
        years = [String(new Date().getFullYear())];
      }

      printTahunSelect.innerHTML = '';
      years.forEach((year) => {
        const opt = document.createElement('option');
        opt.value = String(year);
        opt.textContent = String(year);
        printTahunSelect.appendChild(opt);
      });

      if (years.includes(prevValue)) {
        printTahunSelect.value = prevValue;
      }
    };

    printKategoriSelect.addEventListener('change', refillTahunOptions);
    refillTahunOptions();
  }

  $(document).ready(function () {
    function refreshCsrfToken(res) {
      if (!res || !res.csrfToken || !res.csrfHash) {
        return;
      }

      const $form = $('#formProduk');
      let $tokenInput = $form.find(`input[name="${res.csrfToken}"]`);
      if (!$tokenInput.length) {
        $tokenInput = $('<input>', { type: 'hidden', name: res.csrfToken }).appendTo($form);
      }
      $tokenInput.val(res.csrfHash);
    }

    // Submit form tambah / edit produk hukum via AJAX
    $('#formProduk').on('submit', function (e) {
      e.preventDefault(); // cegah submit normal

      const formData = new FormData(this);
      $('#ajaxError').addClass('d-none').empty();
      $('#btnSubmit').prop('disabled', true).text('Menyimpan...');

      $.ajax({
        url: this.action,
        method: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function (res) {
          refreshCsrfToken(res);

          // balikin tombol
          $('#btnSubmit').prop('disabled', false).text('Simpan');

          if (res.redirect) {
            window.location.href = res.redirect;
          } else if (res.message) {
            // kalau ada pesan tapi tanpa redirect
            $('#ajaxError').html('<div class="alert alert-success">' + res.message + '</div>').removeClass('d-none');
          }
        },
        error: function (xhr) {
          $('#btnSubmit').prop('disabled', false).text('Simpan');

          let res = xhr.responseJSON;
          if (!res && xhr.responseText) {
            try {
              res = JSON.parse(xhr.responseText);
            } catch (e) {
              res = null;
            }
          }
          refreshCsrfToken(res);
          let errorMsg = '<ul>';
          if (res && res.errors && Array.isArray(res.errors)) {
            res.errors.forEach(err => {
              errorMsg += `<li>${err}</li>`;
            });
          } else if (res && res.message && typeof res.message === 'string') {
            errorMsg += `<li>${res.message}</li>`;
          } else if (res && res.errors && typeof res.errors === 'string') {
            errorMsg += `<li>${res.errors}</li>`;
          } else {
            const statusInfo = xhr.status ? ` (HTTP ${xhr.status})` : '';
            if (xhr.status === 403) {
              errorMsg += `<li>Aksi ditolak (CSRF tidak valid/expired)${statusInfo}. Silakan muat ulang halaman lalu coba lagi.</li>`;
            } else {
              errorMsg += `<li>Terjadi kesalahan saat menyimpan${statusInfo}.</li>`;
            }
          }
          errorMsg += '</ul>';

          $('#ajaxError').html(errorMsg).removeClass('d-none');
        }
      });
    });

    // Tambah baris file baru
    $('#btnAddRow').on('click', function () {
      const newRow = `
        <div class="row g-2 mb-2 file-row">
          <div class="col-md-6">
            <input type="text" name="nama_file[]" class="form-control" placeholder="Nama File (contoh: SK Penetapan)">
          </div>
          <div class="col-md-5">
            <input type="file" name="berkas[]" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
          </div>
          <div class="col-md-1">
            <button type="button" class="btn btn-danger btnRemove"><i class="bi bi-x"></i></button>
          </div>
        </div>
      `;
      $('#file-container').append(newRow);
    });

    // Hapus baris file
    $('#file-container').on('click', '.btnRemove', function () {
      $(this).closest('.file-row').remove();
    });
  });

  (function () {
    const modalEl = document.getElementById('modalDipesanProduk');
    const tbody = document.getElementById('phDipesanTbody');
    const infoEl = document.getElementById('phDipesanInfo');
    const pagerEl = document.getElementById('phDipesanPager');
    if (!modalEl || !tbody || !infoEl || !pagerEl) return;

    function escHtml(str) {
      return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function renderPager(page, totalPages) {
      pagerEl.innerHTML = '';
      if (totalPages <= 1) return;

      const addItem = (label, targetPage, disabled, active) => {
        const li = document.createElement('li');
        li.className = 'page-item' + (disabled ? ' disabled' : '') + (active ? ' active' : '');
        const a = document.createElement('a');
        a.className = 'page-link';
        a.href = '#';
        a.textContent = label;
        if (!disabled && !active) {
          a.addEventListener('click', (e) => {
            e.preventDefault();
            loadDipesanProduk(targetPage);
          });
        } else {
          a.addEventListener('click', (e) => e.preventDefault());
        }
        li.appendChild(a);
        pagerEl.appendChild(li);
      };

      addItem('Prev', Math.max(1, page - 1), page <= 1, false);

      let start = Math.max(1, page - 4);
      let end = Math.min(totalPages, start + 9);
      if (end - start < 9) {
        start = Math.max(1, end - 9);
      }
      for (let p = start; p <= end; p++) {
        addItem(String(p), p, false, p === page);
      }

      addItem('Next', Math.min(totalPages, page + 1), page >= totalPages, false);
    }

    function loadDipesanProduk(page) {
      tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-3">Memuat data...</td></tr>';
      const url = '<?= site_url('produkhukum/dipesan-list') ?>?kategori=<?= urlencode((string) ($kategoriId ?? 'all')) ?>&page=' + encodeURIComponent(page);

      fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then((res) => res.json())
        .then((res) => {
          const items = Array.isArray(res.items) ? res.items : [];
          const curPage = Number(res.page || 1);
          const perPage = Number(res.per_page || 10);
          const total = Number(res.total || 0);
          const totalPages = Number(res.total_pages || 1);

          infoEl.textContent = 'Total: ' + total + ' produk berstatus dipesan (Hal. ' + curPage + ' dari ' + totalPages + ')';
          renderPager(curPage, totalPages);

          if (!items.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-3">Tidak ada produk hukum berstatus dipesan.</td></tr>';
            return;
          }

          tbody.innerHTML = items.map((it, idx) => {
            const no = ((curPage - 1) * perPage) + idx + 1;
            return '<tr>' +
              '<td>' + no + '</td>' +
              '<td>' + escHtml(it.no_register) + '</td>' +
              '<td>' + escHtml(it.nomor) + '</td>' +
              '<td>' + escHtml(it.judul) + '</td>' +
              '<td>' + escHtml(it.tanggal_fmt) + '</td>' +
              '<td class="text-center"><a href="' + escHtml(it.detil_url) + '" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye me-1"></i>Detil</a></td>' +
            '</tr>';
          }).join('');
        })
        .catch(() => {
          tbody.innerHTML = '<tr><td colspan="6" class="text-center text-danger py-3">Gagal memuat data.</td></tr>';
        });
    }

    modalEl.addEventListener('show.bs.modal', function () {
      loadDipesanProduk(1);
    });
  })();
</script>
