(function () {
  'use strict';
  var counters = Array.prototype.slice.call(document.querySelectorAll('.epc-counter__value'));
  if (!counters.length) return;
  var motionQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
  function motionAllowed() {
    return !document.documentElement.classList.contains('epu-reduce-motion') && !(motionQuery && motionQuery.matches);
  }
  function parseValue(text) {
    var raw = (text || '').trim();
    var match = raw.match(/^([0-9][0-9\s.,]*)(.*)$/);
    if (!match) return null;
    var numberText = match[1].replace(/\s+/g, '').replace(',', '.');
    var target = parseFloat(numberText);
    if (isNaN(target)) return null;
    var decimals = (numberText.split('.')[1] || '').length;
    return { target: target, suffix: match[2] || '', decimals: decimals, raw: raw };
  }
  function formatNumber(value, info) {
    var rendered = info.decimals ? value.toFixed(info.decimals) : String(Math.round(value));
    return rendered + info.suffix;
  }
  function animate(el, info) {
    if (!motionAllowed()) return;
    var original = info.raw;
    el.setAttribute('aria-hidden', 'true');
    var sr = document.createElement('span');
    sr.className = 'screen-reader-text';
    sr.textContent = original;
    el.parentNode.insertBefore(sr, el.nextSibling);
    var startedAt = null;
    var duration = 1200;
    function finish() {
      el.textContent = original;
      el.removeAttribute('aria-hidden');
      if (sr.parentNode) sr.parentNode.removeChild(sr);
    }
    function step(timestamp) {
      if (!motionAllowed()) { finish(); return; }
      if (startedAt === null) startedAt = timestamp;
      var progress = Math.min(1, (timestamp - startedAt) / duration);
      if (progress < 1) {
        var eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = formatNumber(info.target * eased, info);
        window.requestAnimationFrame(step);
      } else {
        finish();
      }
    }
    el.textContent = formatNumber(0, info);
    window.requestAnimationFrame(step);
  }
  if (!('IntersectionObserver' in window) || !motionAllowed()) return;
  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        observer.unobserve(entry.target);
        animate(entry.target, entry.target._epcCounterInfo);
      }
    });
  }, { threshold: 0.35 });
  counters.forEach(function (el) {
    var info = parseValue(el.textContent);
    if (!info) return;
    el._epcCounterInfo = info;
    observer.observe(el);
  });
})();
