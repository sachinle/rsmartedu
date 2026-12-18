(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    // Dashboard / Semester Tabs (Engineering)
    var dashBtns = document.querySelectorAll('[data-dash-tab]');
    var dashPanels = document.querySelectorAll('[data-dash-panel]');
    dashBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var target = btn.getAttribute('data-dash-tab');
        dashBtns.forEach(function (b) { b.classList.remove('is-active'); });
        dashPanels.forEach(function (p) { p.classList.remove('is-active'); });
        btn.classList.add('is-active');
        var panel = document.querySelector('[data-dash-panel="' + target + '"]');
        if (panel) panel.classList.add('is-active');
      });
    });

    // Admission School Filter Tabs
    var schoolBtns = document.querySelectorAll('[data-school-filter]');
    var courseCards = document.querySelectorAll('[data-school]');
    schoolBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var filter = btn.getAttribute('data-school-filter');
        schoolBtns.forEach(function (b) { b.classList.remove('is-active'); });
        btn.classList.add('is-active');
        courseCards.forEach(function (card) {
          var school = card.getAttribute('data-school');
          if (filter === 'all' || filter === school) {
            card.classList.remove('is-hidden');
          } else {
            card.classList.add('is-hidden');
          }
        });
      });
    });
  });
})();
