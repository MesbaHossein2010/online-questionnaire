/**
 * Shared UI interactions — theme toggle, modal, toast, confirm.
 * Loaded after tokens.css on both layouts.
 */
(function () {
  var THEME_KEY = 'fm-theme';
  var root = document.documentElement;

  /* ── Theme ── */
  var stored = localStorage.getItem(THEME_KEY);
  var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  if (stored === 'light') {
    root.setAttribute('data-theme', 'light');
  } else if (stored === 'dark' || (stored === null && prefersDark)) {
    root.setAttribute('data-theme', 'dark');
  } else {
    root.removeAttribute('data-theme');
  }

  document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.querySelector('[data-theme-toggle]');
    if (toggle) {
      toggle.setAttribute('aria-label', root.getAttribute('data-theme') === 'light' ? 'تغییر به حالت تیره' : 'تغییر به حالت روشن');
      toggle.addEventListener('click', function () {
        var isLight = root.getAttribute('data-theme') === 'light';
        if (isLight) {
          root.removeAttribute('data-theme');
          localStorage.setItem(THEME_KEY, 'dark');
        } else {
          root.setAttribute('data-theme', 'light');
          localStorage.setItem(THEME_KEY, 'light');
        }
        toggle.setAttribute('aria-label', isLight ? 'تغییر به حالت روشن' : 'تغییر به حالت تیره');
        // Redraw charts if present
        if (typeof window.__redrawCharts === 'function') window.__redrawCharts();
      });
    }

    /* ── Modal ── */
    var modal = document.getElementById('question-modal');
    if (modal) {
      var lastFocused = null;
      function openModal() {
        lastFocused = document.activeElement;
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
        var focusable = modal.querySelectorAll('input, select, button, textarea, [tabindex]');
        if (focusable.length) focusable[0].focus();
      }
      function closeModal() {
        modal.classList.remove('open');
        document.body.style.overflow = '';
        if (lastFocused) lastFocused.focus();
      }
      modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('open')) {
          closeModal();
        }
        // Focus trap
        if (e.key === 'Tab' && modal.classList.contains('open')) {
          var focusable = Array.from(modal.querySelectorAll('input, select, button, textarea, [tabindex]:not([tabindex="-1"])'));
          if (!focusable.length) return;
          var first = focusable[0];
          var last = focusable[focusable.length - 1];
          if (e.shiftKey && document.activeElement === first) {
            e.preventDefault();
            last.focus();
          } else if (!e.shiftKey && document.activeElement === last) {
            e.preventDefault();
            first.focus();
          }
        }
      });
      // Expose for question-modal.js
      window.__modalOpen = openModal;
      window.__modalClose = closeModal;
    }

    /* ── Toast ── */
    window.__toast = function (message, type) {
      type = type || 'info';
      var t = document.createElement('div');
      t.className = 'toast toast-' + type;
      t.setAttribute('role', 'alert');
      t.textContent = message;
      var container = document.querySelector('.toast-container');
      if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
      }
      container.appendChild(t);
      setTimeout(function () {
        t.classList.add('toast-hide');
        setTimeout(function () { t.remove(); }, 300);
      }, 3000);
    };

    /* ── Confirm dialog ── */
    window.__confirm = function (message, onConfirm) {
      var overlay = document.createElement('div');
      overlay.className = 'confirm-overlay';
      overlay.setAttribute('role', 'dialog');
      overlay.setAttribute('aria-modal', 'true');
      overlay.innerHTML =
        '<div class="confirm-box">' +
        '<p>' + message + '</p>' +
        '<div class="confirm-actions">' +
        '<button data-confirm-cancel class="btn">لغو</button>' +
        '<button data-confirm-ok class="btn btn-primary">تأیید</button>' +
        '</div></div>';
      document.body.appendChild(overlay);
      overlay.querySelector('[data-confirm-cancel]').addEventListener('click', function () {
        overlay.remove();
      });
      overlay.querySelector('[data-confirm-ok]').addEventListener('click', function () {
        overlay.remove();
        onConfirm();
      });
      overlay.addEventListener('click', function (e) {
        if (e.target === overlay) overlay.remove();
      });
    };
  });
})();
