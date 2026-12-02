/**
 * v8: story cards (D) + journey reveal (E). Прогрессивно; тексты блоков без изменений.
 */
(function () {
  'use strict';
  var body = document.body;
  if (!body) return;
  var layout = '';
  var m = body.className.match(/\blx-reg-layout-([cde])\b/);
  if (m) layout = m[1];

  if (layout === 'd') {
    var cards = document.querySelectorAll('[data-lx-reg-d-card]');
    cards.forEach(function (card, idx) {
      var btn = card.querySelector('[data-lx-reg-d-toggle]');
      var bodyEl = card.querySelector('.lx-reg-d-card-body');
      if (!btn || !bodyEl) return;

      var setOpen = function (open) {
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
          bodyEl.removeAttribute('hidden');
          card.classList.add('lx-reg-d-card--open');
        } else {
          bodyEl.setAttribute('hidden', '');
          card.classList.remove('lx-reg-d-card--open');
        }
        var lis = bodyEl.querySelectorAll('.lx-reg-brand-aside-list li');
        lis.forEach(function (li) {
          li.classList.remove('lx-reg-aside-queued');
          li.classList.add('lx-reg-aside-in');
        });
      };

      if (idx === 0) {
        setOpen(true);
      }

      btn.addEventListener('click', function () {
        var open = btn.getAttribute('aria-expanded') !== 'true';
        cards.forEach(function (other) {
          if (other === card) return;
          var ob = other.querySelector('[data-lx-reg-d-toggle]');
          var oBody = other.querySelector('.lx-reg-d-card-body');
          if (ob && oBody) {
            ob.setAttribute('aria-expanded', 'false');
            oBody.setAttribute('hidden', '');
            other.classList.remove('lx-reg-d-card--open');
          }
        });
        setOpen(open);
      });
    });
  }

  if (layout === 'e') {
    var journey = document.querySelector('[data-lx-reg-e-journey]');
    if (journey && 'IntersectionObserver' in window) {
      var mark = function () {
        journey.classList.add('lx-reg-e-journey--visible');
      };
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        mark();
      } else {
        var io = new IntersectionObserver(
          function (entries) {
            entries.forEach(function (entry) {
              if (entry.isIntersecting) {
                mark();
                io.disconnect();
              }
            });
          },
          { root: null, threshold: 0.2 }
        );
        io.observe(journey);
      }
    } else if (journey) {
      journey.classList.add('lx-reg-e-journey--visible');
    }
  }
})();