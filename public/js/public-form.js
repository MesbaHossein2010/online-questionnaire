/**
 * Public form: question-by-question slide, progress bar, metadata capture.
 */
document.addEventListener('DOMContentLoaded', function () {
  var slides = Array.prototype.slice.call(document.querySelectorAll('.question-slide'));
  if (!slides.length) return;

  var form = document.getElementById('submission-form');
  var link = form ? form.dataset.uniqueLink : null;

  var progressContainer = document.querySelector('.progress-bar-container');
  var progressBar = progressContainer ? progressContainer.querySelector('.progress-bar') : null;
  var progressText = document.getElementById('progress-text');
  var totalQ = slides.length;
  var current = 0;

  // Navigation buttons
  var prevBtn = document.getElementById('q-prev');
  var nextBtn = document.getElementById('q-next');
  var submitBtn = document.getElementById('q-submit');

  // Persian digits helper
  function faDigits(n) {
    var fa = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
    return String(n).split('').map(function(d){ return isNaN(d) ? d : fa[+d]; }).join('');
  }

  function updateProgress() {
    if (progressBar) {
      var pct = totalQ > 1 ? Math.round((current / (totalQ - 1)) * 100) : 100;
      progressBar.style.width = pct + '%';
    }
    if (progressContainer) {
      progressContainer.setAttribute('aria-valuenow', String(totalQ > 1 ? Math.round((current / (totalQ - 1)) * 100) : 100));
    }
    if (progressText) {
      progressText.textContent = 'سوال ' + faDigits(current + 1) + ' از ' + faDigits(totalQ);
    }
  }

  function showSlide(idx) {
    slides.forEach(function (s, i) {
      s.classList.toggle('active', i === idx);
    });
    current = idx;

    // Buttons: prev visible from slide 1; next hidden on last slide; submit visible on last
    if (prevBtn) prevBtn.style.visibility = idx > 0 ? 'visible' : 'hidden';
    if (nextBtn) nextBtn.style.visibility = idx < totalQ - 1 ? 'visible' : 'hidden';
    if (submitBtn) submitBtn.style.display = idx === totalQ - 1 ? 'inline-flex' : 'none';

    updateProgress();

    // Scroll to top of card
    var card = slides[idx].closest('.public-card');
    if (card) card.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  function next() { if (current < totalQ - 1) showSlide(current + 1); }
  function prev() { if (current > 0) showSlide(current - 1); }

  if (nextBtn) nextBtn.addEventListener('click', next);
  if (prevBtn) prevBtn.addEventListener('click', prev);

  // Keyboard navigation
  document.addEventListener('keydown', function (e) {
    // Ignore if typing in a field
    if (e.target.matches('input, textarea, select')) return;
    if (e.key === 'ArrowLeft') { // RTL: left = next
      e.preventDefault(); next();
    } else if (e.key === 'ArrowRight') { // RTL: right = prev
      e.preventDefault(); prev();
    }
  });

  // Submit handler: validate current slide before allowing form submission
  if (submitBtn) {
    submitBtn.addEventListener('click', function (e) {
      // Let native form submission happen; browser validation will catch required fields
      e.preventDefault();
      if (form.checkValidity()) {
        form.submit();
      } else {
        // Show validation errors on current slide
        form.reportValidity();
      }
    });
  }

  // Progress bar: smooth CSS transition handles it. Set initial state.
  showSlide(0);

  // Capture metadata on page load
  if (link) {
    fetch('/forms/' + link + '/capture-meta', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': form ? (form.querySelector('input[name=_token]') ? form.querySelector('input[name=_token]').value : '') : ''
      },
      body: JSON.stringify({
        referrer: document.referrer,
        ua: navigator.userAgent,
        lang: navigator.language || navigator.userLanguage,
        screen_w: screen.width,
        screen_h: screen.height
      }),
      keepalive: true
    }).catch(function(){});
  }

  // Drag-and-drop for priority_rearrange
  var lists = document.querySelectorAll('.rearrange-list');
  lists.forEach(function (list) {
    var items = Array.prototype.slice.call(list.querySelectorAll('.rearrange-item'));
    var dragSrc = null;

    items.forEach(function (item) {
      item.setAttribute('draggable', 'true');
      item.addEventListener('dragstart', function (e) {
        dragSrc = item;
        item.classList.add('dragging');
        e.dataTransfer.effectAllowed = 'move';
      });
      item.addEventListener('dragend', function () {
        item.classList.remove('dragging');
        reindex();
      });
      item.addEventListener('dragover', function (e) {
        e.preventDefault();
        var target = e.target.closest('.rearrange-item');
        if (target && target !== dragSrc) {
          var mid = target.offsetTop + target.offsetHeight / 2;
          if (e.clientY < mid) list.insertBefore(dragSrc, target);
          else list.insertBefore(dragSrc, target.nextSibling);
        }
      });
    });

    function reindex() {
      items = Array.prototype.slice.call(list.querySelectorAll('.rearrange-item'));
      items.forEach(function (item, i) {
        var rankEl = item.querySelector('.rearrange-rank');
        if (rankEl) rankEl.textContent = faDigits(i + 1);
        var hidden = item.querySelector('input[type=hidden]');
        if (hidden) hidden.name = hidden.name.replace(/\[\d+\]/, '[' + i + ']');
      });
    }
  });

  // Star rating hover preview
  document.querySelectorAll('.star-rating').forEach(function (group) {
    var labels = group.querySelectorAll('label');
    var inputs = group.querySelectorAll('input[type=radio]');

    labels.forEach(function (label) {
      label.addEventListener('mouseenter', function () {
        var idx = Array.from(labels).indexOf(label);
        inputs.forEach(function (inp, i) {
          var svg = inp.nextElementSibling;
          if (svg) {
            svg.style.fill = i <= idx ? 'var(--warning)' : '';
            svg.style.stroke = i <= idx ? 'var(--warning)' : '';
          }
        });
      });
      label.addEventListener('mouseleave', function () {
        var checked = inputs.filter(function(i){ return i.checked; })[0];
        var checkedIdx = checked ? Array.from(inputs).indexOf(checked) : -1;
        inputs.forEach(function (inp, i) {
          var svg = inp.nextElementSibling;
          if (svg) {
            svg.style.fill = i <= checkedIdx ? 'var(--warning)' : '';
            svg.style.stroke = i <= checkedIdx ? 'var(--warning)' : '';
          }
        });
      });
    });

    // Mark checked stars on load
    inputs.forEach(function (inp, i) {
      if (inp.checked) {
        var svg = inp.nextElementSibling;
        if (svg) {
          svg.style.fill = 'var(--warning)';
          svg.style.stroke = 'var(--warning)';
        }
      }
    });

    // Sync visual state on change
    inputs.forEach(function (inp) {
      inp.addEventListener('change', function () {
        inputs.forEach(function (other, i) {
          var svg = other.nextElementSibling;
          if (!svg) return;
          if (i <= Array.from(inputs).indexOf(inp)) {
            svg.style.fill = 'var(--warning)';
            svg.style.stroke = 'var(--warning)';
          } else {
            svg.style.fill = '';
            svg.style.stroke = '';
          }
        });
      });
    });
  });
});
