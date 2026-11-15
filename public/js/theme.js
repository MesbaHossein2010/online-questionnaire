/**
 * Theme toggle logic — dark/light persistence via localStorage('fm-theme').
 * Applied synchronously on DOMContentLoaded BEFORE first paint to avoid flash.
 */
(function () {
  var THEME_KEY = 'fm-theme';
  var root = document.documentElement;

  // Apply stored theme immediately
  var stored = localStorage.getItem(THEME_KEY);
  if (stored === 'light') {
    root.setAttribute('data-theme', 'light');
  } else {
    root.removeAttribute('data-theme'); // default = dark
  }

  document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.querySelector('[data-theme-toggle]');
    if (!toggle) return;

    toggle.addEventListener('click', function () {
      var isLight = root.getAttribute('data-theme') === 'light';
      if (isLight) {
        root.removeAttribute('data-theme');
        localStorage.setItem(THEME_KEY, 'dark');
      } else {
        root.setAttribute('data-theme', 'light');
        localStorage.setItem(THEME_KEY, 'light');
      }
      toggle.setAttribute('aria-label', isLight ? 'تم روشن' : 'تم تیره');
    });

    // Set initial aria-label
    toggle.setAttribute('aria-label', root.getAttribute('data-theme') === 'light' ? 'تم تیره' : 'تم روشن');
  });
})();
