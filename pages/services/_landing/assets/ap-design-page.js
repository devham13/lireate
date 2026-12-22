(function () {
  'use strict';

  var EASE = 'cubic-bezier(0.22, 1, 0.36, 1)';
  var REDUCED = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var REVEAL_FAILSAFE_MS = 2500;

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

  function revealEl(el, immediate) {
    if (!el || !el.classList || el.classList.contains('sk-reveal--in')) {
      return;
    }
    if (immediate) {
      el.style.transitionDelay = '0s';
    }
    el.classList.add('sk-reveal--in');
  }

  function revealAll(items) {
    items.forEach(function (el) {
      revealEl(el, true);
    });
  }

  function isRoughlyVisible(el) {
    var r = el.getBoundingClientRect();
    var vh = window.innerHeight || document.documentElement.clientHeight || 0;
    var margin = Math.min(120, vh * 0.12);
    return r.bottom > -margin && r.top < vh + margin;
  }

  function revealVisibleNow(items) {
    items.forEach(function (el) {
      if (isRoughlyVisible(el)) {
        revealEl(el, true);
      }
    });
  }

  function revealThroughHash(items) {
    var raw = (window.location.hash || '').replace(/^#/, '');
    if (!raw) {
      return;
    }
    var target = document.getElementById(raw);
    if (!target) {
      return;
    }
    revealEl(target, true);
    var node = target;
    while (node && node !== document.body) {
      if (node.classList && node.classList.contains('sk-reveal')) {
        revealEl(node, true);
      }
      node = node.parentElement;
    }
    var passed = false;
    items.forEach(function (el) {
      if (el === target || el.contains(target) || target.contains(el)) {
        passed = true;
        revealEl(el, true);
        return;
      }
      if (!passed) {
        revealEl(el, true);
      }
    });
  }

  function startRevealFailsafe(items) {
    window.setTimeout(function () {
      revealAll(items);
    }, REVEAL_FAILSAFE_MS);
  }

  function initReveal() {
    var items = selectAll('.sk-reveal');
    if (!items.length) {
      return;
    }

    var html = document.documentElement;

    if (REDUCED || !('IntersectionObserver' in window)) {
      revealAll(items);
      return;
    }

    html.classList.add('sk-reveal-io');

    items.forEach(function (el, i) {
      if (!el.style.transitionDelay) {
        el.style.transitionDelay = Math.min(i * 0.06, 0.36) + 's';
      }
    });

    revealVisibleNow(items);
    revealThroughHash(items);

    var obs = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            revealEl(entry.target, false);
            obs.unobserve(entry.target);
          }
        });
      },
      { root: null, rootMargin: '0px 0px -2% 0px', threshold: 0.08 } // pragma: allowlist secret
    );

    items.forEach(function (el) {
      if (!el.classList.contains('sk-reveal--in')) {
        obs.observe(el);
      }
    });

    var onReflow = function () {
      items.forEach(function (el) {
        if (!el.classList.contains('sk-reveal--in') && isRoughlyVisible(el)) {
          revealEl(el, true);
          try {
            obs.unobserve(el);
          } catch (e) {}
        }
      });
    };

    window.addEventListener('hashchange', function () {
      revealThroughHash(items);
      onReflow();
    });
    window.addEventListener('scroll', onReflow, { passive: true });
    window.addEventListener('resize', onReflow, { passive: true });
    window.addEventListener('load', onReflow);
    window.requestAnimationFrame(function () {
      window.requestAnimationFrame(onReflow);
    });

    startRevealFailsafe(items);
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
