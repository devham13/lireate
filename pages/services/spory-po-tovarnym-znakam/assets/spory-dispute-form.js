(function () {
  'use strict';

  var SIDE_LABELS = {
    defendant: 'Ответчик (получил требования)',
    holder: 'Правообладатель (защита знака)',
    marketplace: 'Маркетплейс'
  };
  var STAGE_LABELS = {
    pretension: 'Претензия',
    lawsuit: 'Иск',
    use: 'Использование знака',
    other: 'Другое'
  };
  var CHANNEL_LABELS = {
    phone: 'Телефон',
    telegram: 'Telegram',
    whatsapp: 'WhatsApp',
    max: 'MAX'
  };

  function label(map, key) {
    return map[key] || key || '—';
  }

  function scrollToEl(id) {
    var el = document.getElementById(id);
    if (el && el.scrollIntoView) {
      el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }

  function presetScenario(side, stage, anchorId) {
    var sideEl = document.getElementById('lf-side');
    var stageEl = document.getElementById('lf-stage');
    if (sideEl && side) {
      sideEl.value = side;
    }
    if (stageEl && stage) {
      stageEl.value = stage;
    }
    if (anchorId) {
      scrollToEl(anchorId);
    }
    setTimeout(function () {
      scrollToEl('contact');
      var phone = document.getElementById('lf-phone');
      if (phone) {
        phone.focus();
      }
    }, 400);
  }

  function buildTomailExtra(base, side, stage, channel, desc) {
    var parts = [base];
    parts.push('Сторона: ' + label(SIDE_LABELS, side));
    parts.push('Стадия: ' + label(STAGE_LABELS, stage));
    parts.push('Связь: ' + label(CHANNEL_LABELS, channel));
    if (desc) {
      parts.push('Описание: ' + desc.replace(/\s+/g, ' ').slice(0, 1200));
    }
    return parts.join(' | ');
  }

  function initHeroScenario() {
    document.querySelectorAll('[data-lx-spory-scenario]').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        var href = btn.getAttribute('href') || '';
        if (href.indexOf('#') === 0) {
          e.preventDefault();
        }
        presetScenario(
          btn.getAttribute('data-lx-spory-side') || '',
          btn.getAttribute('data-lx-spory-stage') || '',
          href.replace('#', '') || ''
        );
      });
    });
  }

  function bindPhoneMask(input) {
    if (!input || input.getAttribute('data-lx-phone-mask') === '1') {
      return;
    }
    input.setAttribute('data-lx-phone-mask', '1');
    input.addEventListener('input', function () {
      var digits = (input.value || '').replace(/\D/g, '');
      if (digits.charAt(0) === '8') {
        digits = '7' + digits.slice(1);
      }
      if (digits && digits.charAt(0) !== '7') {
        digits = '7' + digits;
      }
      digits = digits.slice(0, 11);
      var out = '';
      if (digits.length > 0) {
        out = '+7';
      }
      if (digits.length > 1) {
        out += ' (' + digits.slice(1, 4);
      }
      if (digits.length >= 4) {
        out += ') ' + digits.slice(4, 7);
      }
      if (digits.length >= 7) {
        out += '-' + digits.slice(7, 9);
      }
      if (digits.length >= 9) {
        out += '-' + digits.slice(9, 11);
      }
      input.value = out;
    });
  }

  function validateContact(mailApi, raw) {
    var digits = mailApi.normalizePhoneRu(raw || '');
    if (!digits) {
      return { ok: false, message: 'Укажите корректный номер телефона России (+7 …).' };
    }
    return { ok: true, phoneDigits: digits };
  }

  function initDisputeLeadForm() {
    var form = document.getElementById('lireate-lead-form');
    if (!form || form.getAttribute('data-lx-lead-handler') !== 'spory-dispute') {
      return;
    }
    var mailApi = window.lireateLeadMail;
    var sideEl = document.getElementById('lf-side');
    var stageEl = document.getElementById('lf-stage');
    var descEl = document.getElementById('lf-desc');
    var channelEl = document.getElementById('lf-channel');
    var phoneEl = document.getElementById('lf-phone');
    var nameEl = document.getElementById('lf-name');
    var tomailEl = document.getElementById('lf-tomail');
    var consent = form.querySelector('input[name="consent_request"]');
    var okEl = document.getElementById('lf-success');
    var errEl = document.getElementById('lf-error');
    var submitBtn = form.querySelector('.lx-form-submit');
    var baseTomail = tomailEl ? tomailEl.value : '';
    var successText = form.getAttribute('data-lx-success-text') || 'Заявка принята.';
    var sent = false;

    function showError(msg, withFallback) {
      if (!errEl) {
        return;
      }
      var text = msg || 'Не удалось отправить заявку.';
      if (withFallback && mailApi && typeof mailApi.leadFallbackHint === 'function') {
        text += ' ' + mailApi.leadFallbackHint();
      }
      errEl.textContent = text;
      errEl.hidden = false;
      try {
        errEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      } catch (scrollErr) {
        /* ignore */
      }
      var alt = form.querySelector('.lx-form-alt');
      if (withFallback && alt) {
        alt.classList.add('is-visible');
      }
    }

    function clearError() {
      if (errEl) {
        errEl.hidden = true;
        errEl.textContent = '';
      }
    }

    bindPhoneMask(phoneEl);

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
      var side = sideEl ? sideEl.value : '';
      var stage = stageEl ? stageEl.value : '';
      var desc = descEl ? descEl.value.trim() : '';
      var channel = channelEl ? channelEl.value : 'phone';
      if (!side) {
        showError('Выберите сторону конфликта.');
        if (sideEl) {
          sideEl.focus();
        }
        return;
      }
      if (!stage) {
        showError('Укажите стадию спора.');
        if (stageEl) {
          stageEl.focus();
        }
        return;
      }
      if (!desc) {
        showError('Кратко опишите ситуацию.');
        if (descEl) {
          descEl.focus();
        }
        return;
      }
      var contactCheck = validateContact(mailApi, phoneEl ? phoneEl.value : '');
      if (!contactCheck.ok) {
        showError(contactCheck.message);
        if (phoneEl) {
          phoneEl.focus();
        }
        return;
      }
      if (consent && !consent.checked) {
        showError('Нужно согласие на обработку персональных данных.');
        if (consent.focus) {
          consent.focus();
        }
        return;
      }
      if (tomailEl) {
        tomailEl.value = buildTomailExtra(baseTomail, side, stage, channel, desc);
      }
      form.classList.add('is-busy');
      if (submitBtn) {
        submitBtn.disabled = true;
      }
      var name = nameEl && nameEl.value ? nameEl.value.trim() : '';
      var mock = form.getAttribute('data-lx-mail-mock') === '1';
      mailApi
        .submitMailLead(form, {
          phoneDigits: contactCheck.phoneDigits,
          nameOptional: name,
          mock: mock
        })
        .then(function (result) {
          if (result && result.ok) {
            if (okEl) {
              okEl.textContent = successText;
              okEl.classList.add('is-visible');
            }
            if (!sent) {
              sent = true;
              if (typeof window.ym === 'function') {
                try {
                  var counter = parseInt(document.documentElement.getAttribute('data-lireate-metrika-id') || '0', 10);
                  if (counter) {
                    window.ym(counter, 'reachGoal', 'zayavka');
                  }
                } catch (err) {
                  /* ignore */
                }
              }
            }
            clearError();
          } else {
            if (tomailEl) {
              tomailEl.value = baseTomail;
            }
            showError(
              (result && result.message) || 'Не удалось отправить заявку. Попробуйте ещё раз.',
              !!(result && result.showFallback)
            );
          }
        })
        .catch(function () {
          if (tomailEl) {
            tomailEl.value = baseTomail;
          }
          showError('Сеть недоступна. Проверьте подключение и отправьте заявку снова.', true);
        })
        .then(function () {
          form.classList.remove('is-busy');
          if (submitBtn) {
            submitBtn.disabled = false;
          }
        });
    });
  }

  function initSectionCtas() {
    document.querySelectorAll('[data-lx-spory-form-preset]').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        var href = btn.getAttribute('href') || '#contact';
        if (href.indexOf('#') === 0) {
          e.preventDefault();
        }
        presetScenario(
          btn.getAttribute('data-lx-spory-side') || '',
          btn.getAttribute('data-lx-spory-stage') || '',
          ''
        );
      });
    });
  }

  initHeroScenario();
  initDisputeLeadForm();
  initSectionCtas();
})();