(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    // 1. Kinetic rotating hero text
    var kineticEl = document.getElementById('rgu-kinetic-word');
    if (kineticEl) {
      var words = ['EXPERIENTIAL LEARNING', 'INDUSTRY IMMERSION', 'GLOBAL CAREERS', 'TECH LEADERSHIP'];
      var idx = 0;
      setInterval(function () {
        kineticEl.classList.add('is-switching');
        setTimeout(function () {
          idx = (idx + 1) % words.length;
          kineticEl.textContent = words[idx];
          kineticEl.classList.remove('is-switching');
        }, 380);
      }, 3200);
    }

    // 2. Scroll reveal observer
    var reveals = document.querySelectorAll('.rgu-reveal');
    if ('IntersectionObserver' in window && reveals.length) {
      var revealObs = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            revealObs.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12 });
      reveals.forEach(function (el) { revealObs.observe(el); });
    } else {
      reveals.forEach(function (el) { el.classList.add('is-visible'); });
    }

    // 3. Animated stat counters + placement bar fills
    var counters = document.querySelectorAll('[data-count]');
    if ('IntersectionObserver' in window && counters.length) {
      var countObs = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          var el = entry.target;
          var target = parseFloat(el.getAttribute('data-count'));
          var prefix = el.getAttribute('data-prefix') || '';
          var suffix = el.getAttribute('data-suffix') || '';
          var decimals = (el.getAttribute('data-decimals') || '0') * 1;
          var duration = 1300;
          var startTime = null;

          function step(ts) {
            if (!startTime) startTime = ts;
            var progress = Math.min((ts - startTime) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = prefix + (target * eased).toFixed(decimals) + suffix;
            if (progress < 1) {
              requestAnimationFrame(step);
            } else {
              el.textContent = prefix + target.toFixed(decimals) + suffix;
            }
          }
          requestAnimationFrame(step);
          countObs.unobserve(el);
        });
      }, { threshold: 0.3 });
      counters.forEach(function (c) { countObs.observe(c); });
    }

    var bars = document.querySelectorAll('.rgu-bar-fill[data-width]');
    if ('IntersectionObserver' in window && bars.length) {
      var barObs = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          entry.target.style.width = entry.target.getAttribute('data-width');
          barObs.unobserve(entry.target);
        });
      }, { threshold: 0.25 });
      bars.forEach(function (b) { barObs.observe(b); });
    }

    // 4. Cursor-follow spotlight & 3D tilt
    if (window.matchMedia('(pointer: fine)').matches) {
      document.querySelectorAll('.rgu-spotlight').forEach(function (panel) {
        panel.addEventListener('mousemove', function (e) {
          var rect = panel.getBoundingClientRect();
          panel.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
          panel.style.setProperty('--my', (e.clientY - rect.top) + 'px');
        });
      });

      document.querySelectorAll('[data-tilt]').forEach(function (card) {
        card.addEventListener('mousemove', function (e) {
          var rect = card.getBoundingClientRect();
          var x = (e.clientX - rect.left) / rect.width - 0.5;
          var y = (e.clientY - rect.top) / rect.height - 0.5;
          card.style.transform = 'perspective(900px) rotateX(' + (-y * 5) + 'deg) rotateY(' + (x * 5) + 'deg) translateY(-6px)';
        });
        card.addEventListener('mouseleave', function () {
          card.style.transform = '';
        });
      });
    }

    // 5. Programme Filter Tabs
    var tabBtns = document.querySelectorAll('.rgu-tab-btn[data-filter]');
    var progCards = document.querySelectorAll('.rgu-prog-card[data-level]');
    tabBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var filter = btn.getAttribute('data-filter');
        tabBtns.forEach(function (b) { b.classList.remove('is-active'); });
        btn.classList.add('is-active');
        progCards.forEach(function (card) {
          var level = card.getAttribute('data-level');
          if (filter === 'all' || filter === level) {
            card.classList.remove('is-hidden');
          } else {
            card.classList.add('is-hidden');
          }
        });
      });
    });

    // 6. Interactive "R-Smart Way" Switcher
    var wayItems = document.querySelectorAll('.rgu-way-item');
    var stageImg = document.getElementById('rgu-way-img');
    var stageTitle = document.getElementById('rgu-way-title');
    var stageDesc = document.getElementById('rgu-way-desc');
    if (wayItems.length && stageImg) {
      var wayTimer = null;
      var wayIdx = 0;

      function activateWay(item) {
        wayItems.forEach(function (w) { w.classList.remove('is-active'); });
        item.classList.add('is-active');
        stageImg.style.opacity = '0.45';
        setTimeout(function () {
          stageImg.src = item.getAttribute('data-img');
          stageTitle.textContent = item.getAttribute('data-title');
          stageDesc.textContent = item.getAttribute('data-desc');
          stageImg.style.opacity = '1';
        }, 160);
      }

      wayItems.forEach(function (item, i) {
        item.addEventListener('click', function () {
          wayIdx = i;
          activateWay(item);
          if (wayTimer) clearInterval(wayTimer);
        });
      });

      wayTimer = setInterval(function () {
        wayIdx = (wayIdx + 1) % wayItems.length;
        activateWay(wayItems[wayIdx]);
      }, 4500);
    }

    // 7. Placement Posters Lightbox
    var lightbox = document.getElementById('rgu-lightbox');
    var lightboxImg = document.getElementById('rgu-lightbox-img');
    var lightboxClose = document.getElementById('rgu-lightbox-close');
    if (lightbox && lightboxImg) {
      document.querySelectorAll('.rgu-poster-card img').forEach(function (img) {
        img.addEventListener('click', function () {
          lightboxImg.src = img.src;
          lightbox.hidden = false;
        });
      });
      function closeLb() { lightbox.hidden = true; }
      if (lightboxClose) lightboxClose.addEventListener('click', closeLb);
      lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox) closeLb();
      });
    }

    // 8. FAQ Accordion
    document.querySelectorAll('.rgu-faq-q').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var item = btn.closest('.rgu-faq-item');
        var isOpen = item.classList.contains('is-open');
        document.querySelectorAll('.rgu-faq-item.is-open').forEach(function (openItem) {
          openItem.classList.remove('is-open');
          var q = openItem.querySelector('.rgu-faq-q');
          if (q) q.setAttribute('aria-expanded', 'false');
        });
        if (!isOpen) {
          item.classList.add('is-open');
          btn.setAttribute('aria-expanded', 'true');
        }
      });
    });

    // 9. Interactive Stacked Photo Card Deck
    var stackDeck = document.getElementById('rgu-stack-deck');
    if (stackDeck) {
      var cards = Array.prototype.slice.call(stackDeck.querySelectorAll('.rgu-stack-card'));
      var countEl = document.getElementById('rgu-stack-count');
      var titleEl = document.getElementById('rgu-stack-title');
      var subEl = document.getElementById('rgu-stack-sub');
      var prevBtn = document.getElementById('rgu-stack-prev');
      var nextBtn = document.getElementById('rgu-stack-next');
      var active = 0;

      function updateStack() {
        var n = cards.length;
        cards.forEach(function (card, i) {
          var pos = (i - active + n) % n;
          card.setAttribute('data-pos', String(pos));
        });
        var cur = cards[active];
        if (countEl) countEl.textContent = (active + 1) + '/' + n;
        if (titleEl) titleEl.textContent = cur.getAttribute('data-title') || '';
        if (subEl) subEl.textContent = cur.getAttribute('data-sub') || '';
      }

      if (prevBtn) prevBtn.addEventListener('click', function () {
        active = (active - 1 + cards.length) % cards.length;
        updateStack();
      });
      if (nextBtn) nextBtn.addEventListener('click', function () {
        active = (active + 1) % cards.length;
        updateStack();
      });
      cards.forEach(function (c) {
        c.addEventListener('click', function () {
          active = (active + 1) % cards.length;
          updateStack();
        });
      });
    }

    // 9. Responsive Table Labels for Mobile Card Layout
    document.querySelectorAll('.rgu-table').forEach(function (table) {
      var headers = Array.prototype.map.call(table.querySelectorAll('thead th'), function (th) {
        return th.textContent.trim();
      });
      table.querySelectorAll('tbody tr').forEach(function (tr) {
        Array.prototype.forEach.call(tr.children, function (td, i) {
          if (headers[i] && !td.getAttribute('data-label')) {
            td.setAttribute('data-label', headers[i]);
          }
        });
      });
    });
  });
})();
