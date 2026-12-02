(function () {
  'use strict';
  var root = document.querySelector('.lireate-legal-page');
  if (!root) {
    return;
  }

  var tocHost = root.querySelector('[data-lireate-legal-toc]');
  var headings = root.querySelectorAll('.lireate-legal-docbody .lireate-legal-section-title, .lireate-legal-docbody h2');
  if (tocHost && headings.length) {
    var html = '';
    for (var i = 0; i < headings.length; i++) {
      var h = headings[i];
      var id = h.getAttribute('id');
      if (!id) {
        id = 'lireate-legal-section-' + (i + 1);
        h.setAttribute('id', id);
      }
      var label = (h.textContent || '').replace(/\s+/g, ' ').trim();
      if (!label) {
        continue;
      }
      html += '<a href="#' + id + '">' + label + '</a>';
    }
    tocHost.innerHTML = html;
  } else if (tocHost) {
    var tocNav = tocHost.closest('.lireate-legal-toc');
    if (tocNav) {
      tocNav.hidden = true;
    }
  }

  root.querySelectorAll('[data-lx-ym-goal]').forEach(function (el) {
    el.addEventListener('click', function () {
      var goal = el.getAttribute('data-lx-ym-goal');
      if (goal && typeof window.ym === 'function') {
        var id = document.documentElement.getAttribute('data-lireate-metrika-id');
        if (id) {
          window.ym(Number(id), 'reachGoal', goal);
        }
      }
    });
  });
})();