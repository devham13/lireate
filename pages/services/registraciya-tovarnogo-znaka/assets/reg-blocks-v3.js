(function () {
  'use strict';

  var reduceMotion = false;
  try {
    reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  } catch (e) {
    reduceMotion = false;
  }

  function pulsePanel(panel) {
    if (!panel || reduceMotion) {
      return;
    }
    panel.classList.remove('lx-reg-panel-enter');
    void panel.offsetWidth;
    panel.classList.add('lx-reg-panel-enter');
  }

  function initBrandTabsV3() {
    var root = document.querySelector('[data-lx-reg-brand-tabs]');
    if (!root) {
      return;
    }
    var inputs = root.querySelectorAll('.lx-reg-brand-input');
    inputs.forEach(function (inp) {
      inp.addEventListener('change', function () {
        var id = inp.getAttribute('id') || '';
        var key = id.replace('lx-reg-brand-tab-', '');
        var panel = root.querySelector('[data-lx-reg-brand-panel="' + key + '"]');
        pulsePanel(panel);
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initBrandTabsV3);
  } else {
    initBrandTabsV3();
  }
})();