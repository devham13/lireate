(function () {
  'use strict';

  function selectAll(sel, scope) {
    return Array.prototype.slice.call((scope || document).querySelectorAll(sel));
  }

  function initLazyVideoEmbeds() {
    selectAll('[data-sk-video-play]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var wrap = btn.closest('[data-sk-video-card]');
        if (!wrap || wrap.getAttribute('data-sk-video-loaded') === '1') {
          return;
        }
        var host = btn.closest('.sk-ap-review-player');
        var embedUrl = host ? host.getAttribute('data-embed-url') : '';
        var slot = host ? host.querySelector('.sk-ap-review-iframe-slot') : null;
        if (!embedUrl || !slot) {
          return;
        }
        var iframe = document.createElement('iframe');
        iframe.setAttribute('src', embedUrl);
        iframe.setAttribute('title', btn.getAttribute('aria-label') || 'Видеоотзыв');
        iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
        iframe.setAttribute('allowfullscreen', '');
        iframe.setAttribute('loading', 'lazy');
        slot.appendChild(iframe);
        slot.setAttribute('aria-hidden', 'false');
        btn.classList.add('is-hidden');
        wrap.setAttribute('data-sk-video-loaded', '1');
      });
    });
  }

  function init() {
    initLazyVideoEmbeds();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();