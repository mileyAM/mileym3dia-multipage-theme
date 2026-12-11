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

  document.querySelectorAll('[data-m3-filters]').forEach(function (bar) {
    var grid = document.getElementById(bar.getAttribute('data-m3-filters'));
    if (!grid) return;
    var buttons = bar.querySelectorAll('.m3-filter-btn');
    var cards = grid.querySelectorAll('[data-cat]');

    buttons.forEach(function (b) {
      b.addEventListener('click', function () {
        buttons.forEach(function (x) {
          x.classList.remove('is-active');
          x.setAttribute('aria-pressed', 'false');
        });
        b.classList.add('is-active');
        b.setAttribute('aria-pressed', 'true');
        var f = b.getAttribute('data-filter') || 'all';
        cards.forEach(function (c) {
          var list = (c.getAttribute('data-cat') || '').split(' ');
          c.style.display = (f === 'all' || list.indexOf(f) !== -1) ? '' : 'none';
        });
      });
    });
  });
})();
