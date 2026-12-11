(function () {
  var btn = document.getElementById('m3HudMenuBtn');
  var nav = document.getElementById('m3HudNav');
  if (btn && nav) {
    btn.addEventListener('click', function () {
      var open = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', String(!open));
      nav.classList.toggle('is-open');
    });
  }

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
})();
