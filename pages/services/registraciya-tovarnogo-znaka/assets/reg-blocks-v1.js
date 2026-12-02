(function () {
  'use strict';

  function initBrandTabs() {
    var root = document.querySelector('[data-lx-reg-brand-tabs]');
    if (!root) {
      return;
    }
    var inputs = root.querySelectorAll('.lx-reg-brand-input');
    var tabs = root.querySelectorAll('[data-lx-reg-brand-tab]');
    if (!inputs.length || !tabs.length) {
      return;
    }

    function syncAria() {
      var activeKey = 'mp';
      inputs.forEach(function (inp) {
        if (inp.checked) {
          activeKey = inp.getAttribute('id').replace('lx-reg-brand-tab-', '');
        }
      });
      tabs.forEach(function (tab) {
        var on = tab.getAttribute('data-lx-reg-brand-tab') === activeKey;
        tab.setAttribute('aria-selected', on ? 'true' : 'false');
        tab.setAttribute('tabindex', on ? '0' : '-1');
      });
      root.querySelectorAll('[data-lx-reg-brand-panel]').forEach(function (panel) {
        var on = panel.getAttribute('data-lx-reg-brand-panel') === activeKey;
        panel.toggleAttribute('hidden', !on);
      });
    }

    inputs.forEach(function (inp) {
      inp.addEventListener('change', syncAria);
    });

    root.addEventListener('keydown', function (ev) {
      if (ev.key !== 'ArrowLeft' && ev.key !== 'ArrowRight' && ev.key !== 'Home' && ev.key !== 'End') {
        return;
      }
      var list = Array.prototype.slice.call(tabs);
      var idx = list.findIndex(function (t) {
        return t.getAttribute('aria-selected') === 'true';
      });
      if (idx < 0) {
        idx = 0;
      }
      if (ev.key === 'ArrowRight') {
        idx = (idx + 1) % list.length;
      } else if (ev.key === 'ArrowLeft') {
        idx = (idx - 1 + list.length) % list.length;
      } else if (ev.key === 'Home') {
        idx = 0;
      } else if (ev.key === 'End') {
        idx = list.length - 1;
      }
      ev.preventDefault();
      var targetFor = list[idx].getAttribute('for');
      var targetInput = targetFor ? document.getElementById(targetFor) : null;
      if (targetInput) {
        targetInput.checked = true;
        targetInput.dispatchEvent(new Event('change', { bubbles: true }));
        list[idx].focus();
      }
    });

    syncAria();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initBrandTabs);
  } else {
    initBrandTabs();
  }
})();