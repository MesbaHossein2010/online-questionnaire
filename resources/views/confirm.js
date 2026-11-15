document.addEventListener('DOMContentLoaded', function() {
  // Confirm handlers
  document.querySelectorAll('form[data-confirm]').forEach(function(f) {
    f.addEventListener('submit', function(e) {
      if (!confirm(f.dataset.confirm)) e.preventDefault();
    });
  });
  document.querySelectorAll('[data-confirm-click]').forEach(function(b) {
    b.addEventListener('click', function(e) {
      if (!confirm(b.dataset.confirmClick)) { e.preventDefault(); e.stopPropagation(); }
    });
  });
});
