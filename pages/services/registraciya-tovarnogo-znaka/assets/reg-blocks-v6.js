(function () {
  'use strict';

  var reduceMotion = false;
  try {
    reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  } catch (e) {
    reduceMotion = false;
  }

  function initParallax() {
    if (reduceMotion) {
      return;
    }
    var imgs = document.querySelectorAll('[data-lx-reg-parallax] img');
    if (!imgs.length) {
      return;
    }
    var ticking = false;
    function apply() {
      ticking = false;
      var vh = window.innerHeight || 800;
      imgs.forEach(function (img) {
        var rect = img.getBoundingClientRect();
        if (rect.bottom < 0 || rect.top > vh) {
          return;
        }
        var mid = (rect.top + rect.height * 0.5) / vh - 0.5;
        var shift = Math.max(-8, Math.min(8, mid * -14));
        img.style.transform = 'translate3d(0,' + shift.toFixed(2) + 'px,0) scale(1.02)';
      });
    }
    function onScroll() {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(apply);
      }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    apply();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initParallax);
  } else {
    initParallax();
  }
})();