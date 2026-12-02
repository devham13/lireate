(function () {
  'use strict';

  var reduceMotion = false;
  try {
    reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  } catch (e) {
    reduceMotion = false;
  }

  var html = document.documentElement;

  function formatRub(value) {
    var s = String(Math.round(value));
    var parts = [];
    while (s.length > 3) {
      parts.unshift(s.slice(-3));
      s = s.slice(0, -3);
    }
    parts.unshift(s);
    return parts.join('\u00a0');
  }

  function easeOutCubic(t) {
    return 1 - Math.pow(1 - t, 3);
  }

  function countUp(el) {
    if (!el || el.getAttribute('data-lx-reg-count-done') === '1') {
      return;
    }
    var target = parseInt(el.getAttribute('data-lx-reg-count'), 10);
    if (!target || isNaN(target)) {
      return;
    }
    var original = (el.textContent || '').trim();
    var suffix = '\u00a0₽';
    if (original.indexOf('₽') < 0) {
      suffix = '';
    }
    var motionOff = reduceMotion;
    try {
      motionOff = motionOff || window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    } catch (e) {
      motionOff = motionOff;
    }
    motionOff = motionOff || html.classList.contains('lx-no-motion');
    el.setAttribute('data-lx-reg-count-done', '1');
    if (motionOff) {
      return;
    }
    var start = null;
    var duration = 900;
    function tick(ts) {
      if (!start) {
        start = ts;
      }
      var p = Math.min(1, (ts - start) / duration);
      var val = Math.round(easeOutCubic(p) * target);
      el.textContent = formatRub(val) + suffix;
      if (p < 1) {
        window.requestAnimationFrame(tick);
      } else {
        el.textContent = original;
      }
    }
    window.requestAnimationFrame(tick);
  }

  function initScrollReveal() {
    if (reduceMotion) {
      html.classList.add('lx-reg-motion-ready', 'lx-reg-motion-off');
      document.querySelectorAll('[data-lx-reg-reveal]').forEach(function (block) {
        block.classList.add('lx-reg-reveal-visible');
      });
      document.querySelectorAll('[data-lx-reg-stagger] > *').forEach(function (child) {
        child.classList.add('lx-reg-stagger-visible');
      });
      return;
    }
    var blocks = document.querySelectorAll('[data-lx-reg-reveal]');
    if (!blocks.length) {
      html.classList.add('lx-reg-motion-ready');
      return;
    }
    blocks.forEach(function (block) {
      block.classList.add('lx-reg-reveal-armed');
    });
    window.requestAnimationFrame(function () {
      html.classList.add('lx-reg-motion-ready');
    });
    if (!('IntersectionObserver' in window)) {
      blocks.forEach(function (block) {
        block.classList.add('lx-reg-reveal-visible');
        revealStagger(block);
        runCounts(block);
      });
      return;
    }
    var io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) {
            return;
          }
          var block = entry.target;
          block.classList.add('lx-reg-reveal-visible');
          io.unobserve(block);
          revealStagger(block);
          runCounts(block);
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -6% 0px' }
    );
    blocks.forEach(function (block) {
      io.observe(block);
    });
  }

  function revealStagger(block) {
    var groups = [];
    if (block && block.getAttribute && block.getAttribute('data-lx-reg-stagger')) {
      groups.push(block);
    }
    if (block && block.querySelectorAll) {
      block.querySelectorAll('[data-lx-reg-stagger]').forEach(function (group) {
        if (groups.indexOf(group) < 0) {
          groups.push(group);
        }
      });
    }
    groups.forEach(function (group) {
      var children = group.children;
      for (var i = 0; i < children.length; i++) {
        (function (child, idx) {
          window.setTimeout(function () {
            child.classList.add('lx-reg-stagger-visible');
          }, idx * 70);
        })(children[i], i);
      }
    });
  }

  function runCounts(block) {
    block.querySelectorAll('[data-lx-reg-count]').forEach(countUp);
  }

  function measureTab(el) {
    var tablist = el.closest('.lx-reg-brand-tablist');
    if (!tablist || !el) {
      return null;
    }
    var listRect = tablist.getBoundingClientRect();
    var tabRect = el.getBoundingClientRect();
    return {
      left: tabRect.left - listRect.left,
      width: tabRect.width,
      height: tabRect.height,
      top: tabRect.top - listRect.top,
    };
  }

  function moveTabIndicator(root, indicator) {
    if (!root || !indicator) {
      return;
    }
    var activeInput = null;
    root.querySelectorAll('.lx-reg-brand-input').forEach(function (inp) {
      if (inp.checked) {
        activeInput = inp;
      }
    });
    if (!activeInput) {
      return;
    }
    var forId = activeInput.getAttribute('id');
    var tab = forId ? root.querySelector('label[for="' + forId + '"]') : null;
    if (!tab) {
      return;
    }
    var m = measureTab(tab);
    if (!m) {
      return;
    }
    indicator.style.width = m.width + 'px';
    indicator.style.height = m.height + 'px';
    indicator.style.transform = 'translate(' + m.left + 'px,' + m.top + 'px)';
  }

  function syncEnhancedPanels(root, animate) {
    if (!root || reduceMotion) {
      return;
    }
    var activeKey = 'mp';
    root.querySelectorAll('.lx-reg-brand-input').forEach(function (inp) {
      if (inp.checked) {
        activeKey = inp.getAttribute('id').replace('lx-reg-brand-tab-', '');
      }
    });
    var panelsWrap = root.querySelector('.lx-reg-brand-panels');
    var activePanel = null;
    root.querySelectorAll('[data-lx-reg-brand-panel]').forEach(function (panel) {
      var on = panel.getAttribute('data-lx-reg-brand-panel') === activeKey;
      panel.classList.toggle('lx-reg-brand-panel--active', on);
      panel.toggleAttribute('hidden', false);
      if (on) {
        activePanel = panel;
        panel.classList.remove('lx-reg-panel-leave');
        panel.classList.add('lx-reg-panel-active');
        animateAside(panel);
      } else {
        panel.classList.remove('lx-reg-panel-active');
        panel.classList.add('lx-reg-panel-leave');
      }
    });
    if (panelsWrap && activePanel) {
      panelsWrap.style.minHeight = activePanel.offsetHeight + 'px';
    }
  }

  function animateAside(panel) {
    if (!panel) {
      return;
    }
    var list = panel.querySelector('.lx-reg-brand-aside-list');
    if (!list) {
      return;
    }
    var items = list.querySelectorAll('li');
    if (reduceMotion) {
      items.forEach(function (li) {
        li.classList.remove('lx-reg-aside-queued');
        li.classList.add('lx-reg-aside-in');
      });
      return;
    }
    items.forEach(function (li, idx) {
      li.classList.remove('lx-reg-aside-in');
      li.classList.add('lx-reg-aside-queued');
      window.setTimeout(function () {
        li.classList.remove('lx-reg-aside-queued');
        li.classList.add('lx-reg-aside-in');
      }, 40 + idx * 55);
    });
  }

  function settleAsideForCapture() {
    document.querySelectorAll('.lx-reg-brand-aside-list li').forEach(function (li) {
      li.classList.remove('lx-reg-aside-queued');
      li.classList.add('lx-reg-aside-in');
    });
  }

  function initBrandMotion(root) {
    if (!root) {
      return;
    }
    if (document.body && document.body.classList.contains('lx-reg-layout-d')) {
      return;
    }
    var indicator = root.querySelector('[data-lx-reg-tab-indicator]');
    var enhanced = !reduceMotion && !!indicator;
    if (enhanced) {
      root.classList.add('lx-reg-brand-tabs-enhanced');
      root.querySelectorAll('[data-lx-reg-brand-panel]').forEach(function (panel) {
        panel.removeAttribute('hidden');
      });
      syncEnhancedPanels(root, true);
      moveTabIndicator(root, indicator);
      window.addEventListener('resize', function () {
        moveTabIndicator(root, indicator);
        syncEnhancedPanels(root, false);
      });
    }
    root.querySelectorAll('.lx-reg-brand-input').forEach(function (inp) {
      inp.addEventListener('change', function () {
        window.setTimeout(function () {
          root.querySelectorAll('[data-lx-reg-brand-panel]').forEach(function (panel) {
            panel.removeAttribute('hidden');
          });
          if (enhanced) {
            moveTabIndicator(root, indicator);
            syncEnhancedPanels(root, true);
          }
        }, 0);
      });
    });
    if (indicator) {
      window.requestAnimationFrame(function () {
        indicator.classList.add('lx-reg-brand-tab-indicator--ready');
        moveTabIndicator(root, indicator);
      });
    }
  }

  function boot() {
    initScrollReveal();
    initBrandMotion(document.querySelector('[data-lx-reg-brand-tabs]'));
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();