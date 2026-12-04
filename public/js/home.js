/**
 * public/js/home.js
 * ------------------------------------------------------------------
 * The one moving thing on the home page: the "database" line settles
 * from random characters into the real encrypted sample, left to right.
 * Decoration only. Without JavaScript, or with "reduce motion" turned on,
 * the finished text is simply shown. The sample is a real AES-256-GCM
 * result for the sentence above it, made once with a throwaway key.
 * ------------------------------------------------------------------
 */
(function () {
  'use strict';
  var cipher = document.getElementById('slip-cipher');
  var replay = document.getElementById('slip-replay');
  if (!cipher || !replay) return;

  var finalText = cipher.dataset.final || cipher.textContent;
  var alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/';
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var timer = null;

  function run() {
    if (timer) clearInterval(timer);
    if (reduce) { cipher.textContent = finalText; return; }

    var started = Date.now();
    var duration = 2200;
    var length = finalText.length;

    timer = setInterval(function () {
      var progress = Math.min(1, (Date.now() - started) / duration);
      var locked = Math.floor(progress * length);
      var out = finalText.slice(0, locked);
      for (var i = locked; i < length; i++) {
        out += alphabet.charAt(Math.floor(Math.random() * alphabet.length));
      }
      cipher.textContent = out;
      if (progress >= 1) {
        clearInterval(timer);
        timer = null;
        cipher.textContent = finalText;
      }
    }, 45);
  }

  replay.addEventListener('click', run);
  run();
})();
