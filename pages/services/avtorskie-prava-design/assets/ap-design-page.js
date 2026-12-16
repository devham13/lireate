(function () {
  'use strict';

  function selectOne(sel, scope) {
    return (scope || document).querySelector(sel);
  }
  function selectAll(sel, scope) {
    return Array.prototype.slice.call((scope || document).querySelectorAll(sel));
  }

  function initPotterNav() {
    var toggle = selectOne('[data-sk-nav-toggle]');
    var panel = selectOne('[data-sk-nav-panel]');
    if (!toggle || !panel) {
      return;
    }
    toggle.addEventListener('click', function () {
      var open = panel.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    selectAll('a[href^="#"]', panel).forEach(function (link) {
      link.addEventListener('click', function () {
        panel.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  function initHeroTeam() {
    var heroWrap = selectOne('[data-sk-hero-team]');
    if (!heroWrap) {
      return;
    }
    var slides = [];
    try {
      slides = JSON.parse(heroWrap.getAttribute('data-sk-hero-slides') || '[]');
    } catch (e) {
      slides = [];
    }
    if (!slides.length) {
      return;
    }
    var img = selectOne('[data-sk-hero-img]', heroWrap);
    var nameEl = selectOne('[data-sk-hero-name]', heroWrap);
    var roleEl = selectOne('[data-sk-hero-role]', heroWrap);
    var idx = 0;
    function show(i) {
      idx = (i + slides.length) % slides.length;
      var s = slides[idx];
      if (img && s.photo) {
        img.src = s.photo;
        img.alt = s.name;
      }
      if (nameEl) {
        nameEl.textContent = s.name;
      }
      if (roleEl) {
        roleEl.textContent = s.role || '';
      }
    }
  var prev = selectOne('[data-sk-hero-prev]', heroWrap);
    var next = selectOne('[data-sk-hero-next]', heroWrap);
    if (prev) {
      prev.addEventListener('click', function () { show(idx - 1); });
    }
    if (next) {
      next.addEventListener('click', function () { show(idx + 1); });
    }
    show(0);
  }

  function initFaq() {
    selectAll('.sk-faq-item').forEach(function (item) {
      var btn = selectOne('.sk-faq-q', item);
      if (!btn) {
        return;
      }
      btn.addEventListener('click', function () {
        var open = item.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    });
  }

  function scrollToContact() {
    var el = document.getElementById('contact');
    if (el && el.scrollIntoView) {
      try {
        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
      } catch (err) {
        el.scrollIntoView(true);
      }
    }
  }

  function initCtaPresets() {
    selectAll('[data-sk-scroll-contact]').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        var href = btn.getAttribute('href') || '';
        if (href === '#contact') {
          e.preventDefault();
          scrollToContact();
        }
      });
    });
  }

  function init() {
    initPotterNav();
    initHeroTeam();
    initFaq();
    initCtaPresets();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();