(function () {
  'use strict';
  document.documentElement.classList.add('js');

  // Sticky navbar shadow
  var navbar = document.querySelector('.navbar');
  var onScroll = function () { if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 8); };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Mobile menu
  var toggle = document.querySelector('.nav-toggle');
  if (toggle && navbar) {
    toggle.addEventListener('click', function () {
      var open = navbar.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
  document.querySelectorAll('.has-dropdown > button').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var li = btn.parentElement;
      var open = li.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });

  // Pricing tabs
  document.querySelectorAll('[data-tabs]').forEach(function (root) {
    var buttons = root.querySelectorAll('[data-tab]');
    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        buttons.forEach(function (b) { b.classList.toggle('active', b === btn); b.setAttribute('aria-selected', b === btn ? 'true' : 'false'); });
        root.querySelectorAll('[data-panel]').forEach(function (panel) {
          panel.hidden = panel.getAttribute('data-panel') !== btn.getAttribute('data-tab');
        });
      });
    });
  });

  // Pricing slider: arrows appear only when more plans are off-screen
  document.querySelectorAll('[data-slider]').forEach(function (slider) {
    var track = slider.querySelector('[data-slider-track]');
    var prev = slider.querySelector('[data-slide="-1"]');
    var next = slider.querySelector('[data-slide="1"]');
    if (!track) return;
    // data-slider-disable: keep both arrows visible and fade the inactive one (instead of hiding it)
    var disableMode = slider.hasAttribute('data-slider-disable');
    var setState = function (btn, off) {
      if (!btn) return;
      if (disableMode) btn.disabled = off; else btn.hidden = off;
    };
    var update = function () {
      var max = track.scrollWidth - track.clientWidth;
      slider.classList.toggle('no-overflow', max <= 4);
      setState(prev, track.scrollLeft <= 4);
      setState(next, track.scrollLeft >= max - 4);
    };
    var step = function (dir) {
      var card = track.firstElementChild;
      var gap = parseFloat(getComputedStyle(track).columnGap) || 0;
      track.scrollBy({ left: dir * (card ? card.getBoundingClientRect().width + gap : track.clientWidth * 0.8), behavior: 'smooth' });
    };
    [prev, next].forEach(function (btn) {
      if (btn) btn.addEventListener('click', function () { step(parseInt(btn.getAttribute('data-slide'), 10)); });
    });
    track.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    if ('ResizeObserver' in window) new ResizeObserver(update).observe(track); // re-check when its tab is shown
    update();
  });

  // Account type: business name + GSTIN become required only while "Business" is selected
  document.querySelectorAll('input[name="account_type"]').forEach(function (radio) {
    var form = radio.form;
    if (!form || form.hasAttribute('data-biz-bound')) return;
    form.setAttribute('data-biz-bound', '1');
    var sync = function () {
      var picked = form.querySelector('input[name="account_type"]:checked');
      var biz = picked && picked.value === 'business';
      form.querySelectorAll('[data-biz-required]').forEach(function (el) { el.required = biz; });
    };
    form.querySelectorAll('input[name="account_type"]').forEach(function (r) { r.addEventListener('change', sync); });
    sync();
  });

  // Monthly / yearly toggle
  document.querySelectorAll('[data-cycle-toggle]').forEach(function (sw) {
    sw.addEventListener('click', function () {
      var yearly = sw.getAttribute('aria-checked') !== 'true';
      sw.setAttribute('aria-checked', yearly ? 'true' : 'false');
      var scope = document.querySelector(sw.getAttribute('data-cycle-toggle')) || document;
      scope.querySelectorAll('.plans').forEach(function (p) { p.setAttribute('data-cycle', yearly ? 'yearly' : 'monthly'); });
      scope.querySelectorAll('[data-buy]').forEach(function (a) {
        var hasYearly = a.getAttribute('data-has-yearly') === '1';
        var url = new URL(a.href, window.location.origin);
        url.searchParams.set('cycle', yearly && hasYearly ? 'yearly' : (a.getAttribute('data-default-cycle') || 'monthly'));
        a.href = url.pathname + url.search;
      });
    });
  });

  // Reveal on scroll
  var items = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('in'); });
  }

  // Checkout: totals follow the payment method (wallet = no tax at checkout)
  var checkout = document.querySelector('[data-checkout-pay]');
  if (checkout) {
    var cur = checkout.getAttribute('data-currency');
    var fmt = function (v) {
      return (cur === 'INR' ? '₹' : '$') + v.toLocaleString(checkout.getAttribute('data-locale'), { minimumFractionDigits: v % 1 ? 2 : 0, maximumFractionDigits: 2 });
    };
    var update = function () {
      var picked = checkout.querySelector('input[name="payment_method"]:checked');
      var noTax = picked && picked.hasAttribute('data-no-tax');
      var tax = noTax ? 0 : parseFloat(checkout.getAttribute('data-tax'));
      var total = noTax ? parseFloat(checkout.getAttribute('data-subtotal')) : parseFloat(checkout.getAttribute('data-total'));
      checkout.querySelector('[data-co="tax"]').textContent = fmt(tax);
      checkout.querySelector('[data-co="total"]').textContent = fmt(total);
      if (picked) { checkout.querySelector('[data-co="button"]').textContent = 'Pay ' + fmt(total); }
      var note = checkout.querySelector('[data-co="wallet-note"]');
      if (note) { note.hidden = !noTax; }
    };
    checkout.querySelectorAll('input[name="payment_method"]').forEach(function (r) { r.addEventListener('change', update); });
    checkout.addEventListener('submit', function () {
      var b = checkout.querySelector('button[type="submit"]');
      setTimeout(function () { b.disabled = true; b.classList.add('loading'); }, 0);
    });
    update();
  }

  // Cart: changing monthly/yearly saves immediately
  document.querySelectorAll('[data-autosubmit]').forEach(function (f) {
    f.addEventListener('change', function () { f.submit(); });
  });
})();

// Show / hide password
document.querySelectorAll('[data-pw-toggle]').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var input = btn.parentElement.querySelector('input');
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
  });
});
