// ========================================================
// 📦 UI-GLOBAL.JS
// Versi gabungan untuk semua komponen UI umum aplikasi
// - Select2 auto-init (dengan dukungan modal Bootstrap 5)
// - Toggle Password universal
// ========================================================

document.addEventListener('DOMContentLoaded', function () {

  // ======================================================
  // 🔍 1️⃣ SELECT2 GLOBAL INIT
  // ======================================================
  if (typeof $ !== 'undefined' && $.fn.select2) {

    // Perbaiki bug focus di modal Bootstrap
    document.addEventListener('focusin', function (e) {
      if ($(e.target).closest('.select2-container').length) {
        e.stopPropagation();
      }
    });

    // Inisialisasi semua elemen select2
    $('select.select2').each(function () {
      const $this = $(this);

      // Cek apakah ada di dalam modal
      const $modalParent = $this.closest('.modal');
      const dropdownParent = $modalParent.length ? $modalParent : $(document.body);

      $this.select2({
        dropdownParent: dropdownParent,
        width: '100%',
        theme: 'bootstrap-5', // jika pakai tema Select2 Bootstrap
        placeholder: $this.attr('placeholder') || '-- Pilih --',
        allowClear: true
      });
    });
  }

  // ======================================================
    // 🔐 2️⃣ TOGGLE PASSWORD UNIVERSAL (versi fix duplikasi)
    // ======================================================
    document.querySelectorAll('input[type="password"]').forEach(function (input) {
    // Cek apakah sudah punya tombol toggle manual dari HTML
    const existingToggle = input.parentElement.querySelector('.toggle-password');
    if (existingToggle) return; // Jangan tambahkan lagi

    // Bungkus input jika belum terbungkus
    if (!input.parentElement.classList.contains('password-wrapper')) {
        const wrapper = document.createElement('div');
        wrapper.classList.add('position-relative', 'password-wrapper');
        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(input);
    }

    const wrapper = input.parentElement;

    // Buat tombol toggle baru hanya jika belum ada
    if (!wrapper.querySelector('.btn-toggle-password')) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.classList.add(
        'btn',
        'btn-sm',
        'btn-outline-secondary',
        'position-absolute',
        'top-50',
        'end-0',
        'translate-middle-y',
        'me-2',
        'btn-toggle-password'
        );
        btn.innerHTML = '<i class="bi bi-eye"></i>'; // pakai Bootstrap Icon 👁

        wrapper.appendChild(btn);

        btn.addEventListener('click', function () {
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            btn.classList.replace('btn-outline-secondary', 'btn-outline-primary');
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            btn.classList.replace('btn-outline-primary', 'btn-outline-secondary');
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
        });
    }
    });


});
