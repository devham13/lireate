(function () {
  'use strict';

  var EASE = 'cubic-bezier(0.22, 1, 0.36, 1)';
  var REDUCED = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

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

  function initReveal() {
    var items = selectAll('.sk-reveal');
    if (!items.length) {
      return;
    }
    if (REDUCED || !('IntersectionObserver' in window)) {
      items.forEach(function (el) {
        el.classList.add('sk-reveal--in');
      });
      return;
    }
    var delayStep = 0;
    items.forEach(function (el, i) {
      if (!el.style.transitionDelay) {
        el.style.transitionDelay = Math.min(i * 0.06, 0.36) + 's';
      }
    });
    var obs = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('sk-reveal--in');
            obs.unobserve(entry.target);
          }
        });
      },
      { root: null, rootMargin: '0px 0px -8% 0px', threshold: 0.12 }
    );
    items.forEach(function (el) {
      obs.observe(el);
    });
  }

  function initFaq() {
    selectAll('.sk-faq-item').forEach(function (item) {
      var btn = selectOne('.sk-faq-q', item);
      var panel = selectOne('.sk-faq-a', item);
      if (!btn || !panel) {
        return;
      }
      panel.style.overflow = 'hidden';
      if (!item.classList.contains('is-open')) {
        panel.style.maxHeight = '0';
      }
      btn.addEventListener('click', function () {
        var open = !item.classList.contains('is-open');
        selectAll('.sk-faq-item.is-open').forEach(function (other) {
          if (other === item) {
            return;
          }
          other.classList.remove('is-open');
          var oBtn = selectOne('.sk-faq-q', other);
          var oPanel = selectOne('.sk-faq-a', other);
          if (oBtn) {
            oBtn.setAttribute('aria-expanded', 'false');
          }
          if (oPanel) {
            oPanel.style.maxHeight = '0';
          }
        });
        item.classList.toggle('is-open', open);
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (REDUCED) {
          panel.style.maxHeight = open ? 'none' : '0';
          return;
        }
        if (open) {
          panel.style.maxHeight = panel.scrollHeight + 'px';
        } else {
          panel.style.maxHeight = '0';
        }
      });
    });
  }

  function scrollToContact() {
    var el = document.getElementById('contact');
    if (el && el.scrollIntoView) {
      try {
        el.scrollIntoView({ behavior: REDUCED ? 'auto' : 'smooth', block: 'start' });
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
    document.documentElement.style.setProperty('--sk-ease-out', EASE);
    initPotterNav();
    initReveal();
    initFaq();
    initCtaPresets();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();