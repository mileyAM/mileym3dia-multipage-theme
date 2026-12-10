/**
 * MILEYM3DIA Royal Studio — Mobile Navigation, Light-Mode Logo Sync & Category Filters
 */
(function () {
  'use strict';

  var pal = document.documentElement.getAttribute('data-palette') || '';
  if (pal.indexOf('light-') === 0) {
    document.querySelectorAll('img[data-dark-src][data-light-src]').forEach(function (img) {
      img.src = img.getAttribute('data-light-src');
    });
  }

  // Mobile Menu Drawer
  var toggle = document.querySelector('[data-rs-nav-toggle]');
  var nav = document.querySelector('[data-rs-nav]');

  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var exp = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!exp));
      nav.classList.toggle('is-open', !exp);
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
      }
    });
  }

  // Instant Category Filter Tabs
  document.querySelectorAll('[data-rs-filters]').forEach(function (bar) {
    var grid = document.querySelector(bar.getAttribute('data-rs-filters'));
    if (!grid) {
      return;
    }
    var btns = bar.querySelectorAll('[data-filter]');
    var cards = grid.querySelectorAll('[data-category]');

    btns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var slug = btn.getAttribute('data-filter') || 'all';
        btns.forEach(function (b) {
          var match = b === btn;
          b.classList.toggle('is-active', match);
          b.setAttribute('aria-pressed', String(match));
        });
        cards.forEach(function (c) {
          var cats = (c.getAttribute('data-category') || '').split(/\s+/);
          c.style.display = (slug === 'all' || cats.indexOf(slug) !== -1) ? '' : 'none';
        });
      });
    });
  });
})();
