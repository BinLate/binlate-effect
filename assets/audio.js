/**
 * Binlate Effects — audio play-on-gesture + mute control.
 */
(function () {
  'use strict';

  var cfg = window.BINLATE_AUDIO || {};
  var started = false;
  var muted = false;

  function getAudios() {
    var list = [];
    if (cfg.firework) {
      var fw = document.getElementById('fwAudio');
      if (fw) list.push(fw);
    }
    if (cfg.tet) {
      var tet = document.getElementById('tetAudio');
      if (tet) list.push(tet);
    }
    return list;
  }

  function setMuted(next) {
    muted = !!next;
    getAudios().forEach(function (a) {
      a.muted = muted;
      if (muted) {
        a.pause();
      } else if (started) {
        a.play().catch(function () {});
      }
    });
    var btn = document.getElementById('binlate-audio-mute');
    if (!btn) return;
    btn.setAttribute('aria-pressed', muted ? 'true' : 'false');
    btn.textContent = muted
      ? (cfg.unmuteLabel || 'Unmute')
      : (cfg.muteLabel || 'Mute');
  }

  function startAudio() {
    if (started) return;
    started = true;
    getAudios().forEach(function (a) {
      a.play().catch(function () {});
    });
    var btn = document.getElementById('binlate-audio-mute');
    if (btn) {
      btn.hidden = false;
      setMuted(false);
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    if (!cfg.firework && !cfg.tet) return;

    document.addEventListener('click', startAudio, { once: true });
    document.addEventListener('keydown', function onKey(e) {
      if (e.key !== 'Enter' && e.key !== ' ') return;
      // S5: ignore keystrokes aimed at form fields (typing space, etc.)
      var t = e.target;
      if (t && t.tagName && /^(INPUT|TEXTAREA|SELECT|BUTTON)$/.test(t.tagName)) return;
      if (t && t.isContentEditable) return;
      startAudio();
      document.removeEventListener('keydown', onKey);
    });

    var btn = document.getElementById('binlate-audio-mute');
    if (btn) {
      btn.addEventListener('click', function (e) {
        e.stopPropagation();
        if (!started) startAudio();
        setMuted(!muted);
      });
    }
  });
})();
