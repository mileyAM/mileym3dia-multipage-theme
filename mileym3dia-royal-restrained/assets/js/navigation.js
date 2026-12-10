/**
 * MILEYM3DIA Royal Studio — Palette Switcher, Mobile Navigation & Category Filters
 */
(function () {
  'use strict';

  var htmlEl = document.documentElement;
  var paletteSelect = document.querySelector('[data-rs-palette-select]');

  function syncLogoForPalette(pal) {
    var isLight = pal.indexOf('light-') === 0;
    document.querySelectorAll('img[data-dark-src][data-light-src]').forEach(function (img) {
      img.src = isLight ? img.getAttribute('data-light-src') : img.getAttribute('data-dark-src');
    });
  }

  function applyPalette(pal, persist) {
    htmlEl.setAttribute('data-palette', pal);
    if (paletteSelect && paletteSelect.value !== pal) {
      paletteSelect.value = pal;
    }
    syncLogoForPalette(pal);
    if (persist) {
      try {
        localStorage.setItem('m3_royal_palette', pal);
      } catch (e) {}
    }
  }

  // Only restore localStorage palette if no explicit ?palette= query param is present
  if (window.location.search.indexOf('palette=') === -1) {
    try {
      var saved = localStorage.getItem('m3_royal_palette');
      if (saved) {
        applyPalette(saved, false);
      }
    } catch (e) {}
  }

  if (paletteSelect) {
    paletteSelect.addEventListener('change', function () {
      applyPalette(paletteSelect.value, true);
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
