document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.alert-ok, .alert-err').forEach(el => {
    setTimeout(() => el.style.transition = 'opacity .5s', 50);
    setTimeout(() => el.style.opacity = '0', 5000);
    setTimeout(() => el.remove(), 5600);
  });
});