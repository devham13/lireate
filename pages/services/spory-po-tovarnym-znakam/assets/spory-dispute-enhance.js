(function () {
  'use strict';

  var prefersReduced =
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function initStepsWalkHighlight() {
    var wrap = document.querySelector('.lx-spory-steps-walk[data-lx-steps-walk]');
    if (!wrap || prefersReduced) {
      return;
    }
    var steps = wrap.querySelectorAll('.lx-steps-walk-step');
    if (!steps.length) {
      return;
    }
    steps.forEach(function (step, idx) {
      step.style.setProperty('--lx-spory-step-i', String(idx));
    });
  }

  function initDuoPulse() {
    if (prefersReduced) {
      return;
    }
    var chart = document.querySelector('.lx-spory-duo-chart');
    if (!chart) {
      return;
    }
    chart.setAttribute('data-lx-spory-duo-ready', '1');
  }

  function initHeadingMenuClearance() {
    var page = document.body;
    if (!page || !page.classList.contains('spory-po-tovarnym-znakam-page')) {
      return;
    }
    var mq = window.matchMedia('(max-width: 1150px)');
    var headings = document.querySelectorAll(
      '.lireate-svc-page .lx-section > h2, .lireate-svc-page .lx-section > .lx-section-label'
    );
    if (!headings.length) {
      return;
    }

    var fab = null;
    var fabAttempts = 0;
    var ticking = false;
    var bound = false;

    function rectsOverlap(a, b) {
      return a.left < b.right && a.right > b.left && a.top < b.bottom && a.bottom > b.top;
    }

    function update() {
      ticking = false;
      if (!fab) {
        return;
      }
      if (!mq.matches) {
        for (var i = 0; i < headings.length; i++) {
          headings[i].classList.remove('lx-spory-heading-fab-clear');
        }
        return;
      }
      var fabRect = fab.getBoundingClientRect();
      for (var j = 0; j < headings.length; j++) {
        var el = headings[j];
        if (rectsOverlap(el.getBoundingClientRect(), fabRect)) {
          el.classList.add('lx-spory-heading-fab-clear');
        } else {
          el.classList.remove('lx-spory-heading-fab-clear');
        }
      }
    }

    function schedule() {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(update);
      }
    }

    function bind() {
      if (bound) {
        schedule();
        return;
      }
      fab = document.querySelector('.lsv7-mobile-toggle');
      if (!fab) {
        fabAttempts += 1;
        if (fabAttempts < 40) {
          window.setTimeout(bind, 120);
        }
        return;
      }
      bound = true;
      if (mq.addEventListener) {
        mq.addEventListener('change', schedule);
      } else if (mq.addListener) {
        mq.addListener(schedule);
      }
      window.addEventListener('scroll', schedule, false);
      window.addEventListener('resize', schedule);
      schedule();
    }

    bind();
  }

  function initHeroTeamSlider() {
    var teamSlider = document.querySelector('[data-lx-spory-hero-team-slider]');
    if (!teamSlider) {
      return;
    }
    var track = teamSlider.querySelector('.lx-spory-hero-team-track');
    if (!track) {
      return;
    }
    var slides = track.querySelectorAll('.lx-spory-hero-team-slide');
    if (slides.length < 2) {
      return;
    }

    function scrollByDir(dir) {
      var slide = slides[0];
      var step = slide ? slide.getBoundingClientRect().width : track.clientWidth;
      var left = track.scrollLeft + dir * step;
      if (dir > 0 && track.scrollLeft + track.clientWidth >= track.scrollWidth - 4) {
        left = 0;
      }
      if (dir < 0 && track.scrollLeft <= 4) {
        left = track.scrollWidth;
      }
      if (typeof track.scrollTo === 'function') {
        track.scrollTo({ left: left, behavior: prefersReduced ? 'auto' : 'smooth' });
      } else {
        track.scrollLeft = left;
      }
    }

    var prev = teamSlider.querySelector('[data-lx-spory-hero-team-prev]');
    var next = teamSlider.querySelector('[data-lx-spory-hero-team-next]');
    if (prev) {
      prev.addEventListener('click', function () {
        scrollByDir(-1);
      });
    }
    if (next) {
      next.addEventListener('click', function () {
        scrollByDir(1);
      });
    }
    track.setAttribute('role', 'region');
    track.setAttribute('aria-label', 'Слайдер команды LIREATE');
  }

  function initTeamCarousel() {
    var grid = document.querySelector('#team .lx-team-grid');
    if (!grid || grid.classList.contains('lx-spory-team-track') || grid.children.length < 2) {
      return;
    }

    var shell = document.createElement('div');
    shell.className = 'lx-spory-team-shell';
    var tools = document.createElement('div');
    tools.className = 'lx-spory-team-tools';

    function scrollByDir(dir) {
      var card = grid.querySelector('.lx-team-card');
      var step = card ? card.getBoundingClientRect().width + 18 : 254;
      var left = grid.scrollLeft + dir * step;
      if (dir > 0 && grid.scrollLeft + grid.clientWidth >= grid.scrollWidth - 4) {
        left = 0;
      }
      if (dir < 0 && grid.scrollLeft <= 4) {
        left = grid.scrollWidth;
      }
      if (typeof grid.scrollTo === 'function') {
        grid.scrollTo({ left: left, behavior: prefersReduced ? 'auto' : 'smooth' });
      } else {
        grid.scrollLeft = left;
      }
    }

    function mk(label, glyph, dir) {
      var b = document.createElement('button');
      b.type = 'button';
      b.className = 'lx-spory-team-arrow';
      b.setAttribute('aria-label', label);
      b.textContent = glyph;
      b.addEventListener('click', function () {
        scrollByDir(dir);
      });
      return b;
    }

    tools.appendChild(mk('Предыдущие сотрудники', '\u2190', -1));
    tools.appendChild(mk('Следующие сотрудники', '\u2192', 1));
    grid.parentNode.insertBefore(shell, grid);
    shell.appendChild(tools);
    shell.appendChild(grid);
    grid.id = grid.id || 'lx-spory-team-track';
    grid.classList.add('lx-spory-team-track');
    grid.setAttribute('tabindex', '0');
    grid.setAttribute('role', 'region');
    grid.setAttribute('aria-label', 'Команда LIREATE, прокрутка');
  }

  initStepsWalkHighlight();
  initDuoPulse();
  initHeadingMenuClearance();
  initHeroTeamSlider();
  initTeamCarousel();
})();