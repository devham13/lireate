(function () {
  'use strict';

  var prose = document.getElementById('lireate-blog-prose');
  if (!prose) return;

  var links = document.querySelectorAll('[data-lx-toc-href], .lireate-blog-toc-mobile .lireate-blog-toc-list a');
  if (!links.length) return;

  var headings = [];
  links.forEach(function (a) {
    var id = (a.getAttribute('href') || '').replace(/^#/, '');
    if (!id) return;
    var el = document.getElementById(id);
    if (el) headings.push({ id: id, el: el, links: [] });
  });

  links.forEach(function (a) {
    var id = (a.getAttribute('href') || '').replace(/^#/, '');
    headings.forEach(function (h) {
      if (h.id === id) h.links.push(a);
    });
  });

  if (!headings.length) return;

  function setActive(id) {
    links.forEach(function (a) {
      a.classList.toggle('is-active', (a.getAttribute('href') || '') === '#' + id);
    });
  }

  var observer = new IntersectionObserver(
    function (entries) {
      var visible = entries
        .filter(function (e) {
          return e.isIntersecting;
        })
        .sort(function (a, b) {
          return a.boundingClientRect.top - b.boundingClientRect.top;
        });
      if (visible.length) {
        setActive(visible[0].target.id);
      }
    },
    { root: null, rootMargin: '-20% 0px -55% 0px', threshold: 0 }
  );

  headings.forEach(function (h) {
    observer.observe(h.el);
  });

  setActive(headings[0].id);
})();

(function () {
  'use strict';

  var MAX_BLOB =
    'M50.76 0.26c27.54 0 49.13 22.34 49.13 49.89S77.61 99.49 51.02 99.49c-9.44 0-14.01-1.33-21.37-6.54-.51-.36-1.2-.27-1.63.19-5.66 6.04-20.17 10.28-20.83 2.03 0-14.39-7.19-23.73-7.19-45.3C0 21.55 23.22 0.26 50.76 0.26zm.77 24.55c-13.06-.69-23.26 8.39-25.51 22.57-1.86 11.75 1.44 26.07 4.27 26.79 1.2.31 4.08-1.88 6.18-3.86.39-.37 1-.44 1.46-.15 3.27 2 6.97 3.5 11.05 3.71 13.41.7 25.3-9.8 26.01-23.21.7-13.41-10.02-25.14-23.43-25.84z';

  var ICONS = {
    telegram:
      '<svg class="lx-svg-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' +
      '<path fill="currentColor" d="M9.78 18.65l.28-4.23 7.68-6.92c.34-.31-.07-.46-.52-.19L7.74 13.3 3.64 12c-.88-.25-.89-.86.2-1.3l15.97-6.16c.73-.33 1.43.18 1.15 1.3l-2.72 12.81c-.19.91-.74 1.13-1.5.71L12.6 16.3l-1.99 1.93c-.23.23-.42.42-.83.42z"/></svg>',
    whatsapp:
      '<svg class="lx-svg-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' +
      '<path fill="currentColor" d="M12 2C6.5 2 2 6.2 2 11.4c0 1.9.5 3.7 1.5 5.3L2 22l5.6-1.5c1.5.8 3.2 1.3 4.9 1.3 5.5 0 10-4.2 10-9.4S17.5 2 12 2zm5.8 13.5c-.2.6-1.2 1.1-1.7 1.1-.4 0-1.1.2-3.6-.9-3-1.3-5-4.4-5.1-4.6-.2-.3-1.2-1.6-1.2-3.1 0-1.5.8-2.2 1.1-2.5.3-.3.6-.4.8-.4.2 0 .4 0 .6.1.2 0 .4.2.5.5.2.5.6 1.7.7 1.8.1.1.1.3 0 .4 0 .1-.1.2-.2.3l-.3.3c-.1.1-.2.2-.1.4.1.2.5 1 1.1 1.6.8.7 1.5 1 1.7 1.1.2.1.3 0 .4-.1l.6-.7c.1-.2.3-.2.5-.1.8.3 2.8 1.3 3.2 1.5.3.2.5.3.6.4.1.2.1.7-.1 1.3z"/></svg>',
    phone:
      '<svg class="lx-svg-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' +
      '<path fill="currentColor" d="M6.6 10.8c1.5 2.9 3.7 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V21c0 .6-.4 1-1 1C10.3 22 2 13.7 2 3c0-.6.4-1 1-1h3.8c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1L6.6 10.8z"/></svg>',
    max: function (uid) {
      return (
        '<svg class="lx-svg-icon lx-svg-icon--max" viewBox="0 0 100 100" aria-hidden="true" focusable="false">' +
        '<defs><linearGradient id="' +
        uid +
        '" x1="8" y1="92" x2="92" y2="8" gradientUnits="userSpaceOnUse">' +
        '<stop stop-color="#4F46E5"/><stop offset=".45" stop-color="#A855F7"/><stop offset="1" stop-color="#EC4899"/></linearGradient></defs>' +
        '<path fill="url(#' +
        uid +
        ')" d="' +
        MAX_BLOB +
        '"/></svg>'
      );
    }
  };

  function iconHtml(name) {
    if (name === 'max') {
      return ICONS.max('lxMaxG' + Math.random().toString(36).slice(2, 9));
    }
    return ICONS[name] || '';
  }

  function initMessengerIcons() {
    document.querySelectorAll('.lireate-blog-page [data-lx-icon]').forEach(function (el) {
      var name = el.getAttribute('data-lx-icon');
      if (!name || el.querySelector('.lx-svg-icon')) {
        return;
      }
      var html = iconHtml(name);
      if (html) {
        el.insertAdjacentHTML('afterbegin', html);
      }
    });
  }

  window.lireateBlogInitMessengerIcons = initMessengerIcons;
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMessengerIcons);
  } else {
    initMessengerIcons();
  }
})();
