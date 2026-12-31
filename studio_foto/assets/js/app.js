// Konfirmasi sebelum aksi berbahaya: <form data-confirm="Pesan konfirmasi">
document.querySelectorAll('form[data-confirm]').forEach(function (form) {
  form.addEventListener('submit', function (ev) {
    if (!window.confirm(form.dataset.confirm)) {
      ev.preventDefault();
    }
  });
});
