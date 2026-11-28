(function () {
  // Mobile Navigation Drawer Toggle
  var toggleBtn = document.getElementById('m3MobileToggle');
  var primaryNav = document.getElementById('m3PrimaryNav');

  if (toggleBtn && primaryNav) {
    toggleBtn.addEventListener('click', function () {
      var expanded = toggleBtn.getAttribute('aria-expanded') === 'true';
      toggleBtn.setAttribute('aria-expanded', String(!expanded));
      primaryNav.classList.toggle('is-open');
    });
  }

  // Interactive Category Filter Tabs (Portfolio & Resources Templates)
  document.querySelectorAll('[data-m3-filter-group]').forEach(function (group) {
    var targetId = group.getAttribute('data-m3-filter-group');
    var grid = document.getElementById(targetId);
    if (!grid) return;

    var buttons = group.querySelectorAll('.filter-btn');
    var items = grid.querySelectorAll('[data-m3-cat]');

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        buttons.forEach(function (b) { b.classList.remove('is-active'); });
        btn.classList.add('is-active');
        var cat = btn.getAttribute('data-filter') || 'all';

        items.forEach(function (item) {
          var itemCats = (item.getAttribute('data-m3-cat') || '').split(' ');
          item.style.display = (cat === 'all' || itemCats.indexOf(cat) !== -1) ? 'flex' : 'none';
        });
      });
    });
  });
})();
