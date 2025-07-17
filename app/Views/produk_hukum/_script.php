<!-- _script.php -->

<script>
  // Modal delete logic
  document.querySelectorAll('[data-bs-target="#modalDelete"]').forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('delete-judul').textContent = btn.dataset.judul;
      document.getElementById('formDelete').action = '<?= site_url('produkhukum/delete/') ?>' + btn.dataset.id;
    });
  });

  // Tutup modal setelah form dikirim ke tab baru (Cetak Katalog)
  document.getElementById('formCetak').addEventListener('submit', function () {
    const modalEl = document.getElementById('modalPrint');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    setTimeout(() => modal.hide(), 100);
  });

  $(document).ready(function () {
    // Submit form tambah produk hukum via AJAX
    $('#formProduk').on('submit', function (e) {
      e.preventDefault(); // Cegah submit biasa

      const formData = new FormData(this);
      $('#btnSubmit').prop('disabled', true).text('Menyimpan...');

      $.ajax({
        url: this.action,
        method: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function (res) {
          window.location.href = res.redirect;
        },
        error: function (xhr) {
          $('#btnSubmit').prop('disabled', false).text('Simpan');

          const res = xhr.responseJSON;
          let errorMsg = '<ul>';
          if (res.errors && Array.isArray(res.errors)) {
            res.errors.forEach(err => {
              errorMsg += `<li>${err}</li>`;
            });
          } else {
            errorMsg += '<li>Terjadi kesalahan saat menyimpan.</li>';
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
            <input type="file" name="berkas[]" class="form-control">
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
</script>
