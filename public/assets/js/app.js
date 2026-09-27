// Progressive enhancements. Every page works without JavaScript; this only makes it nicer.
(function () {
  'use strict';

  var $ = function (selector, root) { return (root || document).querySelector(selector); };
  var $$ = function (selector, root) { return Array.prototype.slice.call((root || document).querySelectorAll(selector)); };

  // Dark mode toggle
  $$('[data-theme-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
      var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', next);
      try { localStorage.setItem('theme', next); } catch (e) { /* storage blocked */ }
    });
  });

  // Mobile navigation drawer
  var toggle = $('[data-nav-toggle]');
  var backdrop = $('[data-nav-close]');
  function setNav(open) {
    document.body.classList.toggle('nav-open', open);
    if (toggle) toggle.setAttribute('aria-expanded', String(open));
    if (backdrop) backdrop.hidden = !open;
  }
  if (toggle) toggle.addEventListener('click', function () { setNav(!document.body.classList.contains('nav-open')); });
  if (backdrop) backdrop.addEventListener('click', function () { setNav(false); });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') setNav(false);
  });

  // "/" focuses the search box
  var search = $('[data-search-shortcut]');
  document.addEventListener('keydown', function (event) {
    var tag = (event.target.tagName || '').toLowerCase();
    if (event.key === '/' && search && tag !== 'input' && tag !== 'textarea' && tag !== 'select' && !event.target.isContentEditable) {
      event.preventDefault();
      search.focus();
    }
  });

  // Dismissible alerts; success messages fade on their own
  $$('[data-dismiss]').forEach(function (button) {
    button.addEventListener('click', function () { button.closest('.alert').remove(); });
  });
  $$('.flashes .alert--success').forEach(function (alert) {
    setTimeout(function () { if (alert.isConnected) alert.remove(); }, 6000);
  });

  // Confirm before destructive actions
  $$('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!window.confirm(form.getAttribute('data-confirm'))) event.preventDefault();
    });
  });

  // Filter selects apply immediately
  $$('select[data-autosubmit]').forEach(function (select) {
    select.addEventListener('change', function () { select.form.submit(); });
  });

  // Show/hide password
  $$('[data-toggle-password]').forEach(function (button) {
    var input = document.getElementById(button.getAttribute('data-toggle-password'));
    button.addEventListener('click', function () {
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      button.textContent = show ? 'Hide' : 'Show';
      button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
  });

  // Character counter for long text fields
  $$('textarea[data-counter]').forEach(function (area) {
    var hint = $('[data-counter-for="' + area.id + '"]');
    if (!hint) return;
    var max = area.getAttribute('maxlength');
    var update = function () { hint.textContent = area.value.length + ' / ' + max + ' characters'; };
    area.addEventListener('input', update);
    update();
  });

  var money = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' });
  var percent = new Intl.NumberFormat('en-US', { style: 'percent', minimumFractionDigits: 1, maximumFractionDigits: 1 });

  // Live margin preview on the product form
  $$('[data-margin-preview]').forEach(function (box) {
    var cost = $('[data-cost]', box);
    var price = $('[data-price]', box);
    var value = $('[data-margin-value]', box);
    var profit = $('[data-margin-profit]', box);
    var parse = function (input) { return parseFloat(String(input.value).replace(/[$,\s]/g, '')); };
    var update = function () {
      var c = parse(cost);
      var p = parse(price);
      value.classList.remove('is-negative', 'is-positive');
      if (isNaN(c) || isNaN(p) || p <= 0) {
        value.textContent = '—';
        profit.textContent = 'Enter both prices';
        return;
      }
      var m = (p - c) / p;
      value.textContent = percent.format(m);
      value.classList.add(m < 0 ? 'is-negative' : 'is-positive');
      profit.textContent = money.format(p - c) + ' profit per unit';
    };
    cost.addEventListener('input', update);
    price.addEventListener('input', update);
    update();
  });

  // Live dashboard totals (the "real-time inventory" panel), refreshed every 10 seconds
  var live = $('[data-live-stats]');
  if (live && window.fetch) {
    var endpoint = live.getAttribute('data-live-stats');
    var updated = $('[data-live-updated]');
    var dot = $('.live-dot');
    var format = function (el, raw) {
      var kind = el.getAttribute('data-format');
      if (kind === 'money') return money.format(raw);
      if (kind === 'percent') return percent.format(raw);
      return Number(raw).toLocaleString('en-US');
    };
    var refresh = function () {
      if (document.hidden) return;
      fetch(endpoint, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        .then(function (response) {
          if (response.status === 401) { window.location.reload(); throw new Error('signed out'); }
          if (!response.ok) throw new Error('HTTP ' + response.status);
          return response.json();
        })
        .then(function (stats) {
          $$('[data-stat]', live).forEach(function (el) {
            var key = el.getAttribute('data-stat');
            if (!(key in stats)) return;
            var text = format(el, stats[key]);
            if (el.textContent !== text) {
              el.textContent = text;
              el.classList.add('is-updated');
              setTimeout(function () { el.classList.remove('is-updated'); }, 1200);
            }
          });
          if (updated) updated.textContent = 'updated ' + new Date().toLocaleTimeString('en-US');
          if (dot) dot.classList.remove('is-offline');
        })
        .catch(function () {
          if (updated) updated.textContent = 'reconnecting…';
          if (dot) dot.classList.add('is-offline');
        });
    };
    setInterval(refresh, 10000);
    document.addEventListener('visibilitychange', refresh);
  }
})();
