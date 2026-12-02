(function () {
  'use strict';

  var modal = document.getElementById('lx-svc-request-modal');
  if (!modal) {
    return;
  }

  var form = document.getElementById('lx-svc-request-modal-form');
  var phoneEl = document.getElementById('lx-modal-phone');
  var nameEl = document.getElementById('lx-modal-name');
  var consent = document.getElementById('lx-modal-consent');
  var okEl = document.getElementById('lx-modal-success');
  var errEl = document.getElementById('lx-modal-error');
  var submitBtn = form && form.querySelector('.lx-form-submit');
  var mailApi = window.lireateLeadMail;
  var lastFocus = null;

  function setOpen(open) {
    if (open) {
      modal.removeAttribute('hidden');
      modal.classList.add('is-open');
      document.body.classList.add('lx-svc-request-modal-open');
      if (phoneEl && typeof phoneEl.focus === 'function') {
        phoneEl.focus();
      }
    } else {
      modal.setAttribute('hidden', '');
      modal.classList.remove('is-open');
      document.body.classList.remove('lx-svc-request-modal-open');
      if (lastFocus && typeof lastFocus.focus === 'function') {
        lastFocus.focus();
      }
    }
  }

  function openModal() {
    lastFocus = document.activeElement;
    setOpen(true);
  }

  function showError(msg) {
    if (!errEl) return;
    errEl.textContent = msg || 'Не удалось отправить заявку.';
    errEl.hidden = false;
  }

  function clearError() {
    if (!errEl) return;
    errEl.hidden = true;
    errEl.textContent = '';
  }

  modal.querySelectorAll('[data-lx-svc-request-close]').forEach(function (el) {
    el.addEventListener('click', function () {
      setOpen(false);
    });
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && modal.classList.contains('is-open')) {
      setOpen(false);
    }
  });

  var triggerSelector =
    '.lx-dock-lead, [data-lx-svc-request-modal="1"], .lx-mobile-bar-btn--primary[data-lx-svc-lead="1"]';
  document.querySelectorAll(triggerSelector).forEach(function (el) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      openModal();
    });
  });

  if (!form || form.getAttribute('data-lx-lead-handler') !== 'request-modal') {
    return;
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    clearError();
    if (form.classList.contains('is-busy')) {
      return;
    }
    if (!mailApi || typeof mailApi.submitMailLead !== 'function') {
      showError('Отправка временно недоступна. Обновите страницу или напишите в мессенджер.');
      return;
    }
    var phoneNorm = mailApi.normalizePhoneRu(phoneEl ? phoneEl.value : '');
    if (!phoneNorm) {
      showError('Укажите корректный номер телефона России (+7 …).');
      if (phoneEl) phoneEl.focus();
      return;
    }
    if (consent && !consent.checked) {
      showError('Нужно согласие на обработку персональных данных.');
      if (consent) consent.focus();
      return;
    }
    form.classList.add('is-busy');
    if (submitBtn) submitBtn.disabled = true;
    var name = nameEl && nameEl.value ? nameEl.value.trim() : '';
    mailApi
      .submitMailLead(form, { phoneDigits: phoneNorm, nameOptional: name })
      .then(function (result) {
        if (result && result.ok) {
          var successText =
            form.getAttribute('data-lx-success-text') ||
            'Заявка принята. Специалист свяжется с вами в ближайшее время.';
          if (okEl) {
            okEl.textContent = successText;
            okEl.classList.add('is-visible');
          }
          clearError();
        } else {
          showError((result && result.message) || 'Не удалось отправить заявку. Попробуйте ещё раз.');
        }
      })
      .catch(function () {
        showError('Сеть недоступна. Проверьте подключение и отправьте заявку снова.');
      })
      .then(function () {
        form.classList.remove('is-busy');
        if (submitBtn) submitBtn.disabled = false;
      });
  });
})();