/**
 * MILEYM3DIA Editorial Noir — Accessible Navigation, Noir/Paper Mode Toggle & Instant Filter/Search
 */
(function () {
  'use strict';

  var htmlEl = document.documentElement;

  // 1. Editorial Noir (Dark) <-> Editorial Paper (Light) Contrast Switcher
  var modeBtn = document.querySelector('[data-en-mode-toggle]');
  var modeLabel = document.querySelector('[data-en-mode-label]');

  function syncLogoForMode(mode) {
    document.querySelectorAll('img[data-dark-src][data-light-src]').forEach(function (img) {
      img.src = mode === 'paper' ? img.getAttribute('data-light-src') : img.getAttribute('data-dark-src');
    });
  }

  function applyMode(mode, persist) {
    htmlEl.setAttribute('data-theme', mode);
    if (modeLabel) {
      modeLabel.textContent = mode === 'paper' ? 'Paper' : 'Noir';
    }
    syncLogoForMode(mode);
    if (persist) {
      try {
        localStorage.setItem('m3_noir_theme_mode', mode);
      } catch (e) {}
    }
  }

  try {
    var savedMode = localStorage.getItem('m3_noir_theme_mode');
    if (savedMode === 'noir' || savedMode === 'paper') {
      applyMode(savedMode, false);
    }
  } catch (e) {}

  if (modeBtn) {
    modeBtn.addEventListener('click', function () {
      var current = htmlEl.getAttribute('data-theme') === 'paper' ? 'paper' : 'noir';
      applyMode(current === 'paper' ? 'noir' : 'paper', true);
    });
  }

  // 2. Mobile Navigation Drawer
  var navToggle = document.querySelector('[data-en-nav-toggle]');
  var nav = document.querySelector('[data-en-nav]');

  if (navToggle && nav) {
    navToggle.addEventListener('click', function () {
      var expanded = navToggle.getAttribute('aria-expanded') === 'true';
      navToggle.setAttribute('aria-expanded', String(!expanded));
      nav.classList.toggle('is-open', !expanded);
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        nav.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
        navToggle.focus();
      }
    });
  }

  // 3. Instant Taxonomy Filter Pills + Optional Live Text Filter
  document.querySelectorAll('[data-en-filters]').forEach(function (bar) {
    var gridSelector = bar.getAttribute('data-en-filters');
    var grid = gridSelector ? document.querySelector(gridSelector) : null;
    if (!grid) {
      return;
    }

    var buttons = bar.querySelectorAll('[data-filter]');
    var cards = grid.querySelectorAll('[data-category]');
    var searchInputSelector = bar.getAttribute('data-en-search');
    var searchInput = searchInputSelector ? document.querySelector(searchInputSelector) : null;
    var activeCat = 'all';

    function updateCards() {
      var query = searchInput ? searchInput.value.trim().toLowerCase() : '';
      cards.forEach(function (card) {
        var cats = (card.getAttribute('data-category') || '').split(/\s+/);
        var catMatch = activeCat === 'all' || cats.indexOf(activeCat) !== -1;
        var textMatch = !query || card.textContent.toLowerCase().indexOf(query) !== -1;
        card.style.display = (catMatch && textMatch) ? '' : 'none';
      });
    }

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        activeCat = btn.getAttribute('data-filter') || 'all';
        buttons.forEach(function (b) {
          var isMatch = b === btn;
          b.classList.toggle('is-active', isMatch);
          b.setAttribute('aria-pressed', String(isMatch));
        });
        updateCards();
      });
    });

    if (searchInput) {
      searchInput.addEventListener('input', updateCards);
    }
  });
})();
