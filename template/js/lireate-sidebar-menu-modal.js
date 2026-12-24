/* menu-01: «Оставить заявку» in #leftSideBar — delegation for late/injected markup. */
(function () {
  "use strict";

  function qs(sel, scope) {
    return (scope || document).querySelector(sel);
  }

  function applyLegacyModalFields(trigger) {
    var tomail = trigger.getAttribute("data-tomail") || "";
    var mtitle = trigger.getAttribute("data-mtitle") || "";
    var msuccess = trigger.getAttribute("data-success") || "";
    var btn = trigger.getAttribute("data-btn") || "Отправить заявку";
    var frm = (trigger.getAttribute("data-frm") || "name,tel").split(",");

    document.querySelectorAll(".frm-input").forEach(function (row) {
      row.classList.add("hidden");
      row.querySelectorAll("input,textarea").forEach(function (el) {
        el.setAttribute("disabled", "disabled");
      });
    });
    frm.forEach(function (key) {
      var part = document.querySelector('[data-frm="' + key + '"]');
      if (!part) {
        return;
      }
      part.classList.remove("hidden");
      part.querySelectorAll("input,textarea").forEach(function (el) {
        el.removeAttribute("disabled");
      });
    });

    var tomailInput = document.querySelector(".js-ap-tomail");
    if (tomailInput) {
      tomailInput.value = tomail;
    }
    var titleNode = document.querySelector(".js-ap-mtitle");
    if (titleNode) {
      titleNode.textContent = mtitle;
    }
    var successNode = document.querySelector(".m_success");
    if (successNode) {
      successNode.textContent = msuccess;
    }
    var btnNode = document.querySelector(".js-ap-btn");
    if (btnNode) {
      btnNode.textContent = btn;
    }
  }

  function openBootstrapModal() {
    if (window.jQuery && jQuery.fn && jQuery.fn.modal) {
      jQuery(".modal-mail").modal("show");
      return true;
    }
    return false;
  }

  function isExcludedInlineLeadForm(form) {
    if (!form) {
      return true;
    }
    if (
      form.id === "lr01-sidebar-lead-form" ||
      form.closest("#lr01-sidebar-lead-modal") ||
      form.closest(".modal-mail")
    ) {
      return true;
    }
    return false;
  }

  function isVisibleLeadForm(form) {
    if (!form || isExcludedInlineLeadForm(form)) {
      return false;
    }
    if (form.hidden) {
      return false;
    }
    if (form.offsetParent === null) {
      return false;
    }
    return true;
  }

  function findVisibleInlineLeadForm() {
    var byId =
      document.getElementById("lireate-lead-form") ||
      document.getElementById("lh4-lead-form");
    if (byId && isVisibleLeadForm(byId)) {
      return byId;
    }
    var all = document.querySelectorAll("form.lx-mail-lead-form");
    for (var i = 0; i < all.length; i++) {
      if (isVisibleLeadForm(all[i])) {
        return all[i];
      }
    }
    var anchor = document.getElementById("contact");
    if (anchor) {
      var contactForms = anchor.querySelectorAll("form");
      for (var j = 0; j < contactForms.length; j++) {
        if (isVisibleLeadForm(contactForms[j])) {
          return contactForms[j];
        }
      }
    }
    return null;
  }

  function scrollToInlineLead(trigger) {
    var form = findVisibleInlineLeadForm();
    if (!form) {
      return false;
    }
    var tomail = trigger.getAttribute("data-tomail") || "";
    var tomailField = form.querySelector('input[name="tomail"]');
    if (tomailField && tomail) {
      tomailField.value = tomail;
    }
    var topic = form.getAttribute("data-lead-topic");
    if (topic && tomail) {
      form.setAttribute("data-lead-topic", tomail);
    }
    form.scrollIntoView({ behavior: "smooth", block: "center" });
    var focus = form.querySelector('input[name="tel"],input[name="name"]');
    if (focus) {
      window.setTimeout(function () {
        focus.focus();
      }, 400);
    }
    if (document.body.classList.contains("lsv7-open")) {
      document.body.classList.remove("lsv7-open");
    }
    if (document.body.classList.contains("lxq-sidebar-open")) {
      document.body.classList.remove("lxq-sidebar-open");
    }
    return true;
  }

  function openFallbackModal(trigger) {
    var modalEl = document.getElementById("lr01-sidebar-lead-modal");
    if (!modalEl) {
      return false;
    }
    var title = trigger.getAttribute("data-mtitle") || "Оставьте заявку";
    var submit = trigger.getAttribute("data-btn") || "Отправить заявку";
    var tomail = trigger.getAttribute("data-tomail") || "Заказать обратный звонок";
    var success = trigger.getAttribute("data-success") || "";
    var titleEl = document.getElementById("lr01-sidebar-lead-title");
    var form = document.getElementById("lr01-sidebar-lead-form");
    if (titleEl) {
      titleEl.textContent = title;
    }
    if (form) {
      var tomailInput = form.querySelector('input[name="tomail"]');
      if (tomailInput) {
        tomailInput.value = tomail;
      }
      form.setAttribute("data-lead-topic", tomail);
      if (success) {
        form.setAttribute("data-lx-success-text", success);
      }
      var submitBtn = form.querySelector(".lr01-sidebar-lead-modal__submit");
      if (submitBtn) {
        submitBtn.textContent = submit;
      }
    }
    modalEl.hidden = false;
    modalEl.setAttribute("aria-hidden", "false");
    modalEl.classList.add("is-open");
    document.body.classList.add("lr01-sidebar-lead-modal-open");
    var phone = document.getElementById("lr01-lf-phone");
    if (phone) {
      window.setTimeout(function () {
        phone.focus();
      }, 150);
    }
    return true;
  }

  function closeFallbackModal() {
    var modalEl = document.getElementById("lr01-sidebar-lead-modal");
    if (!modalEl) {
      return;
    }
    modalEl.hidden = true;
    modalEl.setAttribute("aria-hidden", "true");
    modalEl.classList.remove("is-open");
    document.body.classList.remove("lr01-sidebar-lead-modal-open");
  }

  function onSidebarLeadClick(ev) {
    var trigger = ev.target.closest("#leftSideBar .js-modal-form");
    if (!trigger) {
      return;
    }
    ev.preventDefault();
    ev.stopPropagation();
    if (typeof ev.stopImmediatePropagation === "function") {
      ev.stopImmediatePropagation();
    }

    var legacyModal = document.querySelector(".modal-mail");
    if (legacyModal && window.jQuery) {
      applyLegacyModalFields(trigger);
      if (openBootstrapModal()) {
        return;
      }
    }
    if (scrollToInlineLead(trigger)) {
      return;
    }
    if (openFallbackModal(trigger)) {
      return;
    }
  }

  function bindCloseHandlers() {
    document.addEventListener("click", function (ev) {
      if (ev.target.closest("[data-lr01-modal-close]")) {
        closeFallbackModal();
      }
    });
    document.addEventListener("keydown", function (ev) {
      if (ev.key === "Escape") {
        closeFallbackModal();
      }
    });
  }

  function bindFallbackLeadForm() {
    var form = document.getElementById("lr01-sidebar-lead-form");
    if (!form || form.getAttribute("data-lr01-bound") === "1") {
      return;
    }
    form.setAttribute("data-lr01-bound", "1");
    var mailApi = window.lireateLeadMail;
    var nameEl = document.getElementById("lr01-lf-name");
    var phoneEl = document.getElementById("lr01-lf-phone");
    var okEl = form.querySelector(".lr01-sidebar-lead-modal__success");
    var errEl = form.querySelector(".lr01-sidebar-lead-modal__error");
    var submitBtn = form.querySelector(".lr01-sidebar-lead-modal__submit");
    var successText =
      form.getAttribute("data-lx-success-text") ||
      "Мы перезвоним Вам в ближайшее время.";

    form.addEventListener("submit", function (ev) {
      ev.preventDefault();
      if (!mailApi || typeof mailApi.submitMailLead !== "function") {
        if (errEl) {
          errEl.textContent = "Отправка недоступна. Обновите страницу или напишите в мессенджер.";
          errEl.hidden = false;
        }
        return;
      }
      var name = nameEl && nameEl.value ? nameEl.value.trim() : "";
      var phoneNorm = mailApi.normalizePhoneRu(phoneEl ? phoneEl.value : "");
      var consent = form.querySelector('input[name="consent_request"]');
      if (!phoneNorm) {
        if (errEl) {
          errEl.textContent = "Укажите корректный номер телефона России (+7 …).";
          errEl.hidden = false;
        }
        return;
      }
      if (consent && !consent.checked) {
        if (errEl) {
          errEl.textContent = "Нужно согласие на обработку персональных данных.";
          errEl.hidden = false;
        }
        return;
      }
      if (errEl) {
        errEl.hidden = true;
      }
      form.classList.add("is-busy");
      if (submitBtn) {
        submitBtn.disabled = true;
      }
      mailApi
        .submitMailLead(form, { phoneDigits: phoneNorm, nameOptional: name })
        .then(function (result) {
          if (result && result.ok) {
            if (okEl) {
              okEl.textContent = successText;
              okEl.hidden = false;
            }
          } else if (errEl) {
            errEl.textContent =
              (result && result.message) || "Не удалось отправить заявку.";
            errEl.hidden = false;
          }
        })
        .catch(function () {
          if (errEl) {
            errEl.textContent = "Сеть недоступна. Попробуйте ещё раз.";
            errEl.hidden = false;
          }
        })
        .then(function () {
          form.classList.remove("is-busy");
          if (submitBtn) {
            submitBtn.disabled = false;
          }
        });
    });
  }

  function init() {
    bindFallbackLeadForm();
  }

  document.addEventListener("click", onSidebarLeadClick, true);
  bindCloseHandlers();
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init, { once: true });
  } else {
    init();
  }
})();