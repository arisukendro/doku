document.addEventListener('DOMContentLoaded', function () {
  const toggles = document.querySelectorAll('.toggle-password');

  toggles.forEach(function (toggle) {
    toggle.addEventListener('click', function () {
      const input = document.querySelector(toggle.getAttribute('data-target'));
      if (input.type === 'password') {
        input.type = 'text';
        toggle.textContent = '🙈';
      } else {
        input.type = 'password';
        toggle.textContent = '👁️';
      }
    });
  });
});
