// ========================================================
// 📦 UI-GLOBAL.JS (Safe Version)
// - Select2 auto-init (modal-safe)
// - Toggle password universal (tanpa risiko conflict)
// ========================================================

document.addEventListener('DOMContentLoaded', function () {

  // ======================================================
  // 1️⃣ SELECT2 GLOBAL INIT
  // ======================================================
  if (window.jQuery && $.fn.select2) {

    // Perbaiki bug fokus di modal Bootstrap 5
    document.addEventListener('focusin', function (e) {
      if ($(e.target).closest('.select2-container').length) {
        e.stopPropagation();
      }
    });

    $('select.select2').each(function () {
      const $el = $(this);

      const parentModal = $el.closest('.modal');
      const dropdownParent = parentModal.length ? parentModal : $(document.body);

      $el.select2({
        dropdownParent: dropdownParent,
        width: '100%',
        theme: 'bootstrap-5',
        placeholder: $el.attr('placeholder') || '-- Pilih --',
        allowClear: true
      });
    });
  }

  // ======================================================
  // 2️⃣ TOGGLE PASSWORD UNIVERSAL (versi aman)
  // ======================================================
  const pwInputs = document.querySelectorAll('input[type="password"]');

  pwInputs.forEach(function (input) {

    // Sudah ada toggle → jangan buat baru
    if (input.parentElement.querySelector('.btn-toggle-password')) return;

    // Pastikan ter-wrapping
    if (!input.parentElement.classList.contains('password-wrapper')) {
      const wrapper = document.createElement('div');
      wrapper.classList.add('position-relative', 'password-wrapper');

      input.parentNode.insertBefore(wrapper, input);
      wrapper.appendChild(input);
    }

    const wrapper = input.parentElement;

    // Buat tombol toggle
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.classList.add(
      'btn', 'btn-sm', 'btn-outline-secondary',
      'position-absolute', 'top-50', 'end-0',
      'translate-middle-y', 'me-2', 'btn-toggle-password'
    );
    btn.innerHTML = '<i class="bi bi-eye"></i>';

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

  });

});

