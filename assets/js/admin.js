/**
 * Admin Panel Interactions
 */
(function () {
  'use strict';

  const sidebar = document.getElementById('adminSidebar');
  const backdrop = document.getElementById('sidebarBackdrop');
  const toggleBtn = document.getElementById('adminMenuToggle');

  function closeSidebar() {
    if (sidebar) sidebar.classList.remove('is-open');
    if (backdrop) backdrop.classList.remove('is-open');
  }

  if (toggleBtn && sidebar) {
    toggleBtn.addEventListener('click', function () {
      sidebar.classList.toggle('is-open');
      if (backdrop) backdrop.classList.toggle('is-open');
    });
  }
  if (backdrop) {
    backdrop.addEventListener('click', closeSidebar);
  }

  // Confirm delete actions
  document.querySelectorAll('[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      const msg = form.getAttribute('data-confirm') || 'Haqiqatan ham o\'chirmoqchimisiz?';
      if (!window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });

  // Live image preview for file inputs
  document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
    input.addEventListener('change', function () {
      const targetId = input.getAttribute('data-preview');
      const img = document.getElementById(targetId);
      if (!img || !input.files || !input.files[0]) return;
      const reader = new FileReader();
      reader.onload = function (ev) {
        img.src = ev.target.result;
        img.style.display = 'block';
      };
      reader.readAsDataURL(input.files[0]);
    });
  });
})();
