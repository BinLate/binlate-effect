/**
 * Binlate Effects — Snow 1 / Rain / Flower particles.
 *
 * W4 refactor: single shared requestAnimationFrame loop for wind drift
 * (instead of one rAF per particle), timers cleaned up on particle removal.
 */
(function () {
  'use strict';

  if (!window.ANN_EFFECT) return;

  function prefersReducedMotion() {
    return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  }

  if (prefersReducedMotion()) return;

  var config = ANN_EFFECT;
  var container = document.getElementById('snow');
  if (!container) return;

  var count = Math.max(20, Math.min(200, parseInt(config.count, 10) || 120));
  if (window.innerWidth < 768) {
    count = Math.min(count, 60);
  }

  var effect = config.effect;
  var enableWind = config.wind === true || String(config.wind) === '1';
  var windX = 0;
  var paused = document.hidden;
  var windParticles = []; // elements with a wind offset to apply
  var rafId = null;
  var spawnTimer = null;

  document.addEventListener('visibilitychange', function () {
    paused = document.hidden;
    if (paused) {
      clearInterval(spawnTimer);
      spawnTimer = null;
    } else if (spawnTimer === null) {
      spawnTimer = setInterval(createParticle, 10000 / count);
    }
    if (enableWind) {
      if (paused && rafId !== null) {
        cancelAnimationFrame(rafId);
        rafId = null;
      } else if (!paused && rafId === null) {
        rafId = requestAnimationFrame(driftLoop);
      }
    }
  });

  if (enableWind) {
    document.addEventListener('mousemove', function (e) {
      windX = (e.clientX / window.innerWidth - 0.5) * 2;
    });
  }

  /**
   * One shared loop updates horizontal wind drift for every particle,
   * so 200 particles cost one rAF callback per frame, not 200.
   */
  function driftLoop() {
    rafId = null;
    if (paused) return;
    for (var i = windParticles.length - 1; i >= 0; i--) {
      var el = windParticles[i];
      if (!el.isConnected) {
        windParticles.splice(i, 1);
        continue;
      }
      var offset = (parseFloat(el.getAttribute('data-wx')) || 0) + windX * 0.5;
      el.setAttribute('data-wx', offset);
      el.style.marginLeft = offset + 'px';
    }
    rafId = requestAnimationFrame(driftLoop);
  }

  function createParticle() {
    if (paused || container.children.length >= count) return;

    var el = document.createElement('div');
    el.className = 'particle ' + effect;

    if (effect === 'flower') {
      var flowers = ['dao', 'mai'];
      el.classList.add(flowers[Math.floor(Math.random() * flowers.length)]);
    }

    el.style.left = Math.random() * 100 + 'vw';
    var duration = 5 + Math.random() * 10;
    el.style.animationDuration = duration + 's';
    el.style.opacity = String(Math.random());

    container.appendChild(el);

    if (enableWind) {
      el.setAttribute('data-wx', '0');
      windParticles.push(el);
      if (rafId === null && !paused) {
        rafId = requestAnimationFrame(driftLoop);
      }
    }

    setTimeout(function () {
      var idx = windParticles.indexOf(el);
      if (idx !== -1) windParticles.splice(idx, 1);
      el.remove();
    }, duration * 1000);
  }

  for (var i = 0; i < count; i++) {
    setTimeout(createParticle, Math.random() * 5000);
  }

  if (!paused) spawnTimer = setInterval(createParticle, 10000 / count);
})();
