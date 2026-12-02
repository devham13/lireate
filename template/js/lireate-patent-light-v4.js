/* Lightweight sticky section highlight. No tracking, no form replacements. */
(function () {
  'use strict';
  var root = document.getElementById('lireate-patent-v4');
  if (!root) return;
  var links = Array.prototype.slice.call(root.querySelectorAll('.lp4-nav-link'));
  var sections = links.map(function (a) { return { a: a, section: root.querySelector(a.getAttribute('href')) }; }).filter(function (e) { return !!e.section; });
  if (!sections.length) return;
  var scheduled = false;
  var sync = function () {
    scheduled = false;
    var chosen = sections[0], best = Infinity;
    sections.forEach(function (v) {
      var r = v.section.getBoundingClientRect();
      if (r.bottom < 130) return;
      var score = Math.abs(r.top - 180);
      if (score < best) { best = score; chosen = v; }
    });
    sections.forEach(function (v) {
      var active = v === chosen;
      v.a.classList.toggle('is-active', active);
      if (active) v.a.setAttribute('aria-current', 'location');
      else v.a.removeAttribute('aria-current');
    });
  };
  var request = function () { if (!scheduled) { scheduled = true; requestAnimationFrame(sync); } };
  window.addEventListener('scroll', request, { passive: true });
  window.addEventListener('resize', request, { passive: true });
  sync();
})();

/** Legacy ajax_form inside patent v4: main.js may strip old checkbox but not inject lx-consent. */
(function () {
  'use strict';
  function ensurePatentFormConsents() {
    var root = document.getElementById('lireate-patent-v4');
    if (!root) {
      return;
    }
    var forms = root.querySelectorAll('form.ajax_form');
    for (var i = 0; i < forms.length; i++) {
      var form = forms[i];
      if (form.getAttribute('data-lireate-consent-managed') === '1') {
        continue;
      }
      if (form.querySelector('input[name="consent_request"]')) {
        form.setAttribute('data-lireate-consent-managed', '1');
        continue;
      }
      var submit = form.querySelector('button[type="submit"], button[id="submit"]');
      if (!submit) {
        continue;
      }
      var pdId = 'lp4-consent-pd-' + i;
      var mktId = 'lp4-consent-mkt-' + i;
      var wrap = document.createElement('div');
      wrap.className = 'lp4-form-consents lx-consent-stack';
      wrap.innerHTML =
        '<label class="lx-consent" for="' + pdId + '">' +
        '<input type="checkbox" id="' + pdId + '" name="consent_request" value="1" required>' +
        '<span class="lx-consent-text">Согласен на <a href="/private_data" target="_blank" rel="noopener noreferrer">обработку персональных данных</a> и с <a href="/politika_konfidencialnosti" target="_blank" rel="noopener noreferrer">политикой конфиденциальности</a>.</span></label>' +
        '<label class="lx-consent lx-consent--marketing" for="' + mktId + '">' +
        '<input type="checkbox" class="lireate-consent-marketing-combined" id="' + mktId + '" value="1">' +
        '<span class="lx-consent-text">Я согласен(-на) на <a href="/marketing-data-consent.html" target="_blank" rel="noopener noreferrer">обработку контактных данных для рекламы</a> и <a href="/advertising-consent.html" target="_blank" rel="noopener noreferrer">получение рекламы ЛИРЕЙТ</a> по телефону и, если указан, email.</span></label>' +
        '<input type="hidden" name="consent_marketing_data" value="" disabled="disabled">' +
        '<input type="hidden" name="consent_ads" value="" disabled="disabled">';
      form.insertBefore(wrap, submit);
      form.setAttribute('data-lireate-consent-managed', '1');
      form.setAttribute('data-lireate-skip-legacy-consent', '1');
      if (typeof window.lireateBindMarketingConsent === 'function') {
        window.lireateBindMarketingConsent(form);
      }
    }
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      ensurePatentFormConsents();
      setTimeout(ensurePatentFormConsents, 0);
    });
  } else {
    ensurePatentFormConsents();
    setTimeout(ensurePatentFormConsents, 0);
  }
})();
