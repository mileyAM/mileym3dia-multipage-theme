(function () {
  /* 1. Mobile Menu Drawer Toggle */
  var btn = document.getElementById('m3HudMenuBtn');
  var nav = document.getElementById('m3HudNav');
  if (btn && nav) {
    btn.addEventListener('click', function () {
      var open = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', String(!open));
      nav.classList.toggle('is-open');
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        nav.classList.remove('is-open');
        btn.setAttribute('aria-expanded', 'false');
      }
    });
  }

  /* 2. Portfolio & Resources Combined Live Search + Category Filter */
  document.querySelectorAll('[data-m3-filter-toolbar]').forEach(function (toolbar) {
    var targetId = toolbar.getAttribute('data-m3-filter-toolbar');
    var scope = document.getElementById(targetId);
    if (!scope) return;

    var buttons = toolbar.querySelectorAll('.m3-filter-btn');
    var searchInput = toolbar.querySelector('.m3-filter-search');
    var cards = scope.querySelectorAll('[data-cat]');
    var spotlight = scope.querySelector('[data-m3-spotlight]');
    var emptyState = scope.querySelector('.m3-filter-empty');
    var activeFilter = 'all';

    function applyFilter() {
      var query = searchInput ? (searchInput.value || '').trim().toLowerCase() : '';
      var visibleCount = 0;

      if (spotlight) {
        spotlight.style.display = (activeFilter === 'all' && query === '') ? '' : 'none';
      }

      cards.forEach(function (card) {
        if (spotlight && card.getAttribute('data-spotlight-item') === '1' && activeFilter === 'all' && query === '') {
          card.style.display = 'none';
          return;
        }
        var catList = (card.getAttribute('data-cat') || '').split(/\s+/);
        var catMatch = (activeFilter === 'all' || catList.indexOf(activeFilter) !== -1);
        var textHay = (card.textContent || '').toLowerCase();
        var queryMatch = (query === '' || textHay.indexOf(query) !== -1);

        if (catMatch && queryMatch) {
          card.style.display = '';
          visibleCount++;
        } else {
          card.style.display = 'none';
        }
      });

      if (emptyState) {
        emptyState.style.display = (visibleCount === 0) ? 'block' : 'none';
      }
    }

    buttons.forEach(function (b) {
      b.addEventListener('click', function () {
        buttons.forEach(function (x) {
          x.classList.remove('is-active');
          x.setAttribute('aria-pressed', 'false');
        });
        b.classList.add('is-active');
        b.setAttribute('aria-pressed', 'true');
        activeFilter = b.getAttribute('data-filter') || 'all';
        applyFilter();
      });
    });

    if (searchInput) {
      searchInput.addEventListener('input', applyFilter);
    }
  });

  /* 3. Front-Page Hero 3-Image Interactive Slider Engine */
  document.querySelectorAll('[data-m3-hero-slider]').forEach(function (stage) {
    var slides = stage.querySelectorAll('.m3-hero-slide');
    if (slides.length <= 1) return;

    var heroSec = stage.closest('section') || stage.parentElement;
    var dots = heroSec ? heroSec.querySelectorAll('[data-hero-dot]') : [];
    var prevBtn = heroSec ? heroSec.querySelector('[data-hero-prev]') : null;
    var nextBtn = heroSec ? heroSec.querySelector('[data-hero-next]') : null;
    var autoplay = stage.getAttribute('data-autoplay') === '1';
    var intervalMs = parseInt(stage.getAttribute('data-interval') || '6000', 10) || 6000;
    var current = 0;
    var timer = null;

    function goToSlide(idx) {
      current = (idx + slides.length) % slides.length;
      slides.forEach(function (sl, i) {
        sl.classList.toggle('is-active', i === current);
      });
      dots.forEach(function (dt, i) {
        dt.classList.toggle('is-active', i === current);
      });
    }

    function restartTimer() {
      if (timer) clearInterval(timer);
      if (autoplay) {
        timer = setInterval(function () {
          goToSlide(current + 1);
        }, intervalMs);
      }
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        goToSlide(current - 1);
        restartTimer();
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        goToSlide(current + 1);
        restartTimer();
      });
    }
    dots.forEach(function (dt) {
      dt.addEventListener('click', function () {
        var idx = parseInt(dt.getAttribute('data-hero-dot') || '0', 10);
        goToSlide(idx);
        restartTimer();
      });
    });

    if (heroSec) {
      heroSec.addEventListener('mouseenter', function () {
        if (timer) clearInterval(timer);
      });
      heroSec.addEventListener('mouseleave', restartTimer);
    }

    restartTimer();
  });

  /* 4. Branded Member Login / Register Portal Smooth Tab Switcher */
  document.querySelectorAll('[data-m3-auth-tabs]').forEach(function (box) {
    var tabs = box.querySelectorAll('[data-auth-tab]');
    var panes = box.querySelectorAll('[data-auth-pane]');
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var key = tab.getAttribute('data-auth-tab');
        tabs.forEach(function (t) {
          var active = t.getAttribute('data-auth-tab') === key;
          t.classList.toggle('is-active', active);
          t.setAttribute('aria-selected', String(active));
        });
        panes.forEach(function (p) {
          p.classList.toggle('is-active', p.getAttribute('data-auth-pane') === key);
        });
      });
    });
  });
})();
