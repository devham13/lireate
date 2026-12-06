/* LIREATE 2026-11-09: JS-event goals for counter 83377726 only */
(function () {
  'use strict';
  var COUNTER = 83377726;

  function reach(id) {
    try {
      if (typeof ym === 'function') {
        ym(COUNTER, 'reachGoal', id);
      }
    } catch (e) {}
  }

  function hrefGoal(href, el) {
    if (!href) return;
    var h = href.toLowerCase();
    if (el.id === 'max_icon' || el.classList.contains('max-icon') || h.indexOf('max.ru/') !== -1) {
      reach('click_max');
      return;
    }
    if (el.classList.contains('teleg-icon') || el.id === 'telegram_icon' || h.indexOf('t.me/') !== -1) {
      reach('click_telegram');
      return;
    }
    if (el.classList.contains('whatsapp-icon') || el.id === 'whatsapp_icon' || h.indexOf('wa.me') !== -1 || h.indexOf('whatsapp') !== -1) {
      reach('click_whatsapp');
      return;
    }
    if (h.indexOf('tel:') === 0 || el.classList.contains('phone-icon') || el.classList.contains('footer-phone') || el.classList.contains('topBar-phone')) {
      reach('click_phone');
    }
  }

  document.addEventListener(
    'click',
    function (ev) {
      var el = ev.target.closest('a');
      if (el) {
        hrefGoal(el.getAttribute('href') || el.href || '', el);
      }
    },
    true
  );

  window.lireateMetrikaReach = reach;
})();
