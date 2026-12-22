(function () {
  var MQ = '(max-width: 1150px)';

  function setOpen(open) {
    var btn = document.querySelector('.warm-preview-header-menu');
    document.body.classList.toggle('lsv7-open', open);
    if (btn) {
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      btn.textContent = open ? '✕ Закрыть' : '☰ Меню';
    }
    var veil = document.querySelector('.lsv7-veil');
    if (veil) {
      veil.hidden = !open;
    }
  }

  function wireWarmPreviewMenu() {
    var subnav = document.querySelector('#lireate-home-light-v4 .lh4-subnav-in');
    if (!subnav) {
      return;
    }

    var btn = subnav.querySelector('.warm-preview-header-menu');
    if (!btn) {
      btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'warm-preview-header-menu';
      btn.setAttribute('aria-controls', 'leftSideBar');
      btn.setAttribute('aria-expanded', 'false');
      btn.textContent = '☰ Меню';
      subnav.insertBefore(btn, subnav.firstChild);
      btn.addEventListener('click', function () {
        setOpen(!document.body.classList.contains('lsv7-open'));
      });
    }

    function syncVisibility() {
      if (!window.matchMedia(MQ).matches) {
        setOpen(false);
      }
    }

    syncVisibility();
    window.matchMedia(MQ).addEventListener('change', syncVisibility);

    var sidebar = document.getElementById('leftSideBar');
    if (sidebar) {
      sidebar.addEventListener('click', function (ev) {
        if (ev.target.closest('a') && window.matchMedia(MQ).matches) {
          setOpen(false);
        }
      });
    }

    document.addEventListener('keydown', function (ev) {
      if (ev.key === 'Escape') {
        setOpen(false);
      }
    });

    document.querySelectorAll('#lireate-home-light-v4 .team-card img').forEach(function (img) {
      img.loading = 'eager';
      if (img.dataset && img.dataset.src && !img.src) {
        img.src = img.dataset.src;
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', wireWarmPreviewMenu, { once: true });
  } else {
    wireWarmPreviewMenu();
  }
})();