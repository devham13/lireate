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
      var wrap = document.createElement('div');
      wrap.className = 'lp4-form-consents lx-consent-stack';
      wrap.innerHTML =
        '<label class="lx-consent" for="' + pdId + '">' +
        '<input type="checkbox" id="' + pdId + '" name="consent_request" value="1" required>' +
        '<span class="lx-consent-text">Согласен на <a href="/private_data" target="_blank" rel="noopener noreferrer">обработку персональных данных</a> и с <a href="/politika_konfidencialnosti" target="_blank" rel="noopener noreferrer">политикой конфиденциальности</a>.</span></label>' +
        '<input type="hidden" name="consent_marketing_data" value="" disabled="disabled">' +
        '<input type="hidden" name="consent_ads" value="" disabled="disabled">';
      form.insertBefore(wrap, submit);
      form.setAttribute('data-lireate-consent-managed', '1');
      form.setAttribute('data-lireate-skip-legacy-consent', '1');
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

/** /patent, /patent_prom_obr: legacy .modal-mail gets second checkbox from global main.js — drop marketing only here. */
(function () {
  'use strict';
  var path = (location.pathname || '/').replace(/\/+$/, '') || '/';
  if (path !== '/patent' && path !== '/patent_prom_obr') {
    return;
  }

  function marketingOff(form) {
    var m = form.querySelector('input[name="consent_marketing_data"]');
    var a = form.querySelector('input[name="consent_ads"]');
    if (m) {
      m.disabled = true;
      m.value = '';
    }
    if (a) {
      a.disabled = true;
      a.value = '';
    }
  }

  function stripMarketingInModalForm(form) {
    if (!form) {
      return;
    }
    if (form.getAttribute('data-lireate-patent-modal-consent') === '1'
        && !form.querySelector('input.lireate-consent-marketing-combined')) {
      return;
    }
    var marketingInputs = form.querySelectorAll('input.lireate-consent-marketing-combined');
    var i;
    for (i = 0; i < marketingInputs.length; i++) {
      var lab = marketingInputs[i].closest('label');
      if (lab) {
        lab.parentNode.removeChild(lab);
      }
    }
    var labels = form.querySelectorAll('label');
    var l;
    for (l = 0; l < labels.length; l++) {
      var lab = labels[l];
      if (lab.querySelector && lab.querySelector('input.lireate-consent-marketing-combined') && lab.parentNode) {
        lab.parentNode.removeChild(lab);
      }
    }
    if (!form.querySelector('input[name="consent_marketing_data"]')) {
      var hm = document.createElement('input');
      hm.type = 'hidden';
      hm.name = 'consent_marketing_data';
      hm.value = '';
      hm.disabled = true;
      form.appendChild(hm);
    }
    if (!form.querySelector('input[name="consent_ads"]')) {
      var ha = document.createElement('input');
      ha.type = 'hidden';
      ha.name = 'consent_ads';
      ha.value = '';
      ha.disabled = true;
      form.appendChild(ha);
    }
    marketingOff(form);
    form.setAttribute('data-lireate-patent-modal-consent', '1');
  }

  function scanModal() {
    var modal = document.querySelector('.modal-mail');
    if (!modal) {
      return;
    }
    var forms = modal.querySelectorAll('form.ajax_form');
    for (var f = 0; f < forms.length; f++) {
      stripMarketingInModalForm(forms[f]);
    }
  }

  function schedule() {
    scanModal();
    window.setTimeout(scanModal, 0);
    window.setTimeout(scanModal, 400);
    window.setTimeout(scanModal, 1200);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', schedule);
  } else {
    schedule();
  }

  var modalRoot = document.querySelector('.modal-mail');
  if (modalRoot && typeof MutationObserver !== 'undefined') {
    var obs = new MutationObserver(function () {
      scanModal();
    });
    obs.observe(modalRoot, { childList: true, subtree: true });
  }
})();
