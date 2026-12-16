(function () {
  'use strict';

  var prefersReduced =
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function initStepsWalkHighlight() {
    var wrap = document.querySelector('.lx-spory-steps-walk[data-lx-steps-walk]');
    if (!wrap || prefersReduced) {
      return;
    }
    var steps = wrap.querySelectorAll('.lx-steps-walk-step');
    if (!steps.length) {
      return;
    }
    steps.forEach(function (step, idx) {
      step.style.setProperty('--lx-spory-step-i', String(idx));
    });
  }

  function initDuoPulse() {
    if (prefersReduced) {
      return;
    }
    var chart = document.querySelector('.lx-spory-duo-chart');
    if (!chart) {
      return;
    }
    chart.setAttribute('data-lx-spory-duo-ready', '1');
  }

  initStepsWalkHighlight();
  initDuoPulse();
})();