/**
 * Binlate Effects — fireworks canvas (extracted from inline footer).
 */
(function () {
  'use strict';

  function prefersReducedMotion() {
    return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  }

  function isNarrow() {
    return window.innerWidth < 768;
  }

  document.addEventListener('DOMContentLoaded', function () {
    var canvas = document.getElementById('fireworksCanvas');
    if (!canvas || !canvas.getContext) return;
    if (prefersReducedMotion()) {
      canvas.remove();
      return;
    }

    var ctx = canvas.getContext('2d');
    var w = (canvas.width = window.innerWidth);
    var h = (canvas.height = window.innerHeight);
    var particles = [];
    var running = true;
    var spawnChance = isNarrow() ? 0.012 : 0.03;
    var burstSize = isNarrow() ? 28 : 50;

    window.addEventListener('resize', function () {
      w = canvas.width = window.innerWidth;
      h = canvas.height = window.innerHeight;
      spawnChance = isNarrow() ? 0.012 : 0.03;
      burstSize = isNarrow() ? 28 : 50;
    });

    document.addEventListener('visibilitychange', function () {
      running = !document.hidden;
    });

    function Particle(x, y, color) {
      this.x = x;
      this.y = y;
      this.color = color;
      this.radius = Math.random() * 2 + 1;
      this.velocity = { x: (Math.random() - 0.5) * 6, y: (Math.random() - 0.5) * 6 };
      this.alpha = 1;
      this.decay = Math.random() * 0.015 + 0.015;
    }
    Particle.prototype.draw = function () {
      ctx.save();
      ctx.globalAlpha = this.alpha;
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
      ctx.fillStyle = this.color;
      ctx.fill();
      ctx.restore();
    };
    Particle.prototype.update = function () {
      this.x += this.velocity.x;
      this.y += this.velocity.y;
      this.velocity.y += 0.05;
      this.alpha -= this.decay;
    };

    function createFirework() {
      var color = 'hsl(' + Math.random() * 360 + ', 50%, 50%)';
      var ex = Math.random() * w;
      var ey = Math.random() * (h * 0.6);
      for (var i = 0; i < burstSize; i++) {
        particles.push(new Particle(ex, ey, color));
      }
    }

    function loop() {
      requestAnimationFrame(loop);
      if (!running) return;

      ctx.globalCompositeOperation = 'destination-out';
      ctx.fillStyle = 'rgba(0, 0, 0, 0.1)';
      ctx.fillRect(0, 0, w, h);
      ctx.globalCompositeOperation = 'lighter';

      if (Math.random() < spawnChance) createFirework();

      for (var i = particles.length - 1; i >= 0; i--) {
        particles[i].update();
        particles[i].draw();
        if (particles[i].alpha <= 0) particles.splice(i, 1);
      }
    }
    loop();
  });
})();
