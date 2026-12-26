(function () {
  'use strict';

  var sliders = Array.prototype.slice.call(document.querySelectorAll('.epc-slider'));
  if (!sliders.length) {
    return;
  }

  var strings = window.epuSliderL10n || {};
  var reduceQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
  var AUTOPLAY_DELAY = 8000;

  function motionAllowed() {
    return !document.documentElement.classList.contains('epu-reduce-motion') && !(reduceQuery && reduceQuery.matches);
  }

  function format(template, values) {
    var queue = values.slice();
    return String(template).replace(/%(d+$)?d/g, function () {
      return queue.length ? queue.shift() : '';
    });
  }

  sliders.forEach(function (slider) {
    var slides = Array.prototype.slice.call(slider.children).filter(function (node) {
      return node.nodeType === 1 && node.classList.contains('epc-slide');
    });
    if (slides.length < 2) {
      return;
    }

    var index = 0;
    var timer = null;
    var paused = false;
    var autoplay = motionAllowed();

    slider.classList.add('is-enhanced');
    slider.setAttribute('role', 'region');
    slider.setAttribute('aria-roledescription', 'carousel');
    if (strings.region) {
      slider.setAttribute('aria-label', strings.region);
    }

    var status = document.createElement('p');
    status.className = 'epc-slider__status epu-sr-only';
    status.setAttribute('aria-live', 'polite');
    status.setAttribute('aria-atomic', 'true');
    slider.appendChild(status);

    var controls = document.createElement('div');
    controls.className = 'epc-slider__controls';

    var prev = document.createElement('button');
    prev.type = 'button';
    prev.className = 'epc-slider__arrow epc-slider__arrow--prev';
    prev.setAttribute('aria-label', strings.prev || 'Previous slide');
    prev.innerHTML = '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg>';

    var next = document.createElement('button');
    next.type = 'button';
    next.className = 'epc-slider__arrow epc-slider__arrow--next';
    next.setAttribute('aria-label', strings.next || 'Next slide');
    next.innerHTML = '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg>';

    var dotsWrap = document.createElement('div');
    dotsWrap.className = 'epc-slider__dots';
    var dots = slides.map(function (slide, i) {
      var dot = document.createElement('button');
      dot.type = 'button';
      dot.className = 'epc-slider__dot';
      dot.setAttribute('aria-label', format(strings.goTo || 'Go to slide %d', [i + 1]));
      dot.addEventListener('click', function () {
        go(i, true);
      });
      dotsWrap.appendChild(dot);
      return dot;
    });

    var pauseButton = null;

    function updatePauseButton() {
      if (!pauseButton) {
        return;
      }
      pauseButton.setAttribute('aria-label', paused ? (strings.play || 'Play slideshow') : (strings.pause || 'Pause slideshow'));
      pauseButton.setAttribute('aria-pressed', paused ? 'true' : 'false');
      pauseButton.innerHTML = paused
        ? '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M8 5.5v13l11-6.5z" fill="currentColor"></path></svg>'
        : '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M8 5v14M16 5v14" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"></path></svg>';
    }

    if (autoplay) {
      pauseButton = document.createElement('button');
      pauseButton.type = 'button';
      pauseButton.className = 'epc-slider__pause';
      pauseButton.addEventListener('click', function () {
        paused = !paused;
        updatePauseButton();
        restartTimer();
      });
      updatePauseButton();
    }

    function stopTimer() {
      if (timer) {
        window.clearInterval(timer);
        timer = null;
      }
    }

    function restartTimer() {
      stopTimer();
      if (!autoplay || paused || document.hidden) {
        return;
      }
      timer = window.setInterval(function () {
        show(index + 1, false);
      }, AUTOPLAY_DELAY);
    }

    function go(target, announce) {
      show(target, announce);
      restartTimer();
    }

    function show(target, announce) {
      index = (target + slides.length) % slides.length;
      slides.forEach(function (slide, i) {
        var active = i === index;
        slide.classList.toggle('is-active', active);
        if (active) {
          slide.removeAttribute('aria-hidden');
        } else {
          slide.setAttribute('aria-hidden', 'true');
        }
        if ('inert' in slide) {
          slide.inert = !active;
        }
      });
      dots.forEach(function (dot, i) {
        if (i === index) {
          dot.setAttribute('aria-current', 'true');
        } else {
          dot.removeAttribute('aria-current');
        }
      });
      if (announce) {
        var heading = slides[index].querySelector('.epc-slide__title, h1, h2, h3');
        var label = format(strings.slide || 'Slide %1$d of %2$d', [index + 1, slides.length]);
        status.textContent = heading ? label + ' \u2014 ' + heading.textContent.trim() : label;
      }
    }

    prev.addEventListener('click', function () {
      go(index - 1, true);
    });
    next.addEventListener('click', function () {
      go(index + 1, true);
    });

    slider.addEventListener('keydown', function (event) {
      if (event.defaultPrevented) {
        return;
      }
      var tag = event.target && event.target.tagName ? event.target.tagName : '';
      if (/^(INPUT|TEXTAREA|SELECT)$/.test(tag)) {
        return;
      }
      if (event.key === 'ArrowLeft') {
        go(index - 1, true);
        event.preventDefault();
      } else if (event.key === 'ArrowRight') {
        go(index + 1, true);
        event.preventDefault();
      }
    });

    slider.addEventListener('mouseenter', stopTimer);
    slider.addEventListener('mouseleave', restartTimer);
    slider.addEventListener('focusin', stopTimer);
    slider.addEventListener('focusout', function () {
      window.setTimeout(restartTimer, 0);
    });
    document.addEventListener('visibilitychange', restartTimer);

    var startX = null;
    var startY = null;
    slider.addEventListener('touchstart', function (event) {
      if (event.touches.length !== 1) {
        startX = null;
        return;
      }
      startX = event.touches[0].clientX;
      startY = event.touches[0].clientY;
    }, { passive: true });
    slider.addEventListener('touchend', function (event) {
      if (startX === null) {
        return;
      }
      var dx = event.changedTouches[0].clientX - startX;
      var dy = event.changedTouches[0].clientY - startY;
      startX = null;
      if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) {
        go(index + (dx < 0 ? 1 : -1), true);
      }
    }, { passive: true });

    controls.appendChild(prev);
    controls.appendChild(dotsWrap);
    controls.appendChild(next);
    if (pauseButton) {
      controls.appendChild(pauseButton);
    }
    slider.appendChild(controls);

    show(0, false);
    restartTimer();
  });
})();
