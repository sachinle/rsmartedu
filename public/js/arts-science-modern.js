(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    // Semester tabs
    var semBtns = document.querySelectorAll('[data-sem-tab]');
    var semPanels = document.querySelectorAll('[data-sem-panel]');
    semBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var target = btn.getAttribute('data-sem-tab');
        semBtns.forEach(function (b) { b.classList.remove('is-active'); });
        semPanels.forEach(function (p) { p.classList.remove('is-active'); });
        btn.classList.add('is-active');
        var panel = document.querySelector('[data-sem-panel="' + target + '"]');
        if (panel) panel.classList.add('is-active');
      });
    });

    // Gallery lightbox
    var lb = document.getElementById('rgu-as-lightbox');
    var lbImg = document.getElementById('rgu-as-lightbox-img');
    var lbClose = document.getElementById('rgu-as-lightbox-close');
    if (lb && lbImg) {
      document.querySelectorAll('.rgu-as-gal-item').forEach(function (item) {
        item.addEventListener('click', function () {
          var img = item.querySelector('img');
          if (!img) return;
          lbImg.src = img.src;
          lb.hidden = false;
        });
      });
      function closeLb() { lb.hidden = true; }
      if (lbClose) lbClose.addEventListener('click', closeLb);
      lb.addEventListener('click', function (e) { if (e.target === lb) closeLb(); });
    }
  });
})();
