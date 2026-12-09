/**
 * MILEYM3DIA Pro — Accessible Mobile Navigation & Instant Category Filter Tabs
 */
(function () {
  'use strict';

  // 1. Mobile Navigation Drawer Toggle
  var toggle = document.querySelector('[data-m3-nav-toggle]');
  var nav = document.querySelector('[data-m3-nav]');

  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var expanded = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!expanded));
      nav.classList.toggle('is-open', !expanded);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && nav.classList.contains('is-open')) {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
      }
    });
  }

  // 2. Instant Portfolio & Resource Filter Tabs
  var filterGroups = document.querySelectorAll('[data-m3-filters]');
  filterGroups.forEach(function (group) {
    var targetSelector = group.getAttribute('data-m3-filters');
    var grid = targetSelector ? document.querySelector(targetSelector) : null;
    if (!grid) {
      return;
    }

    var buttons = group.querySelectorAll('[data-filter]');
    var cards = grid.querySelectorAll('[data-category]');

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var activeSlug = btn.getAttribute('data-filter') || 'all';

        buttons.forEach(function (b) {
          var isMatch = b === btn;
          b.classList.toggle('is-active', isMatch);
          b.setAttribute('aria-pressed', String(isMatch));
        });

        cards.forEach(function (card) {
          var cats = (card.getAttribute('data-category') || '').split(/\s+/);
          var visible = activeSlug === 'all' || cats.indexOf(activeSlug) !== -1;
          card.style.display = visible ? '' : 'none';
        });
      });
    });
  });
})();
