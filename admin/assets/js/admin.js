(function () {
  const body = document.body;
  const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
  const sidebarClose = document.querySelector('[data-sidebar-close]');

  function closeSidebar() {
    body.classList.remove('admin-sidebar-open');
  }

  if (sidebarToggle) {
    sidebarToggle.addEventListener('click', function () {
      body.classList.toggle('admin-sidebar-open');
    });
  }

  if (sidebarClose) {
    sidebarClose.addEventListener('click', closeSidebar);
  }

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      closeSidebar();
    }
  });

  document.addEventListener('submit', function (event) {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) {
      return;
    }

    const message = form.getAttribute('data-confirm');
    if (message && !window.confirm(message)) {
      event.preventDefault();
    }
  });

  document.querySelectorAll('.alert-dismissible').forEach(function (alert) {
    window.setTimeout(function () {
      if (window.bootstrap && typeof window.bootstrap.Alert === 'function') {
        window.bootstrap.Alert.getOrCreateInstance(alert).close();
      }
    }, 6000);
  });
})();
