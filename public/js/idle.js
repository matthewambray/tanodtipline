/**
 * public/js/idle.js
 * ------------------------------------------------------------------
 * Idle timeout warning (8.4). One minute before the session ends (less for a very short demo timeout), a
 * banner appears: "Stay logged in" keeps it alive, otherwise the user
 * is logged out.
 *
 * This is a courtesy. The SERVER is what actually ends an idle session
 * (bootstrap.php compares last_activity on every request) — so even a
 * browser that never ran this file is logged out.
 * ------------------------------------------------------------------
 */

(function () {
  const tag = document.currentScript;
  if (!tag) return;

  const timeout = parseInt(tag.dataset.timeoutSeconds, 10);
  if (!timeout || timeout < 3) return;
  // Warn one minute before the end; for a very short timeout (a demo) warn for the last half.
  const warnAt = Math.min(60, Math.floor(timeout / 2));

  let endsAt = Date.now() + timeout * 1000;
  let banner = null;

  function show() {
    if (banner) return;
    banner = document.createElement('div');
    banner.className = 'idle-banner';
    banner.setAttribute('role', 'alert');
    banner.innerHTML =
      '<span>You will be logged out in <strong id="idle-count">' + warnAt + '</strong> seconds because you have been inactive.</span>' +
      '<button type="button" class="btn btn-secondary" id="idle-stay">Stay logged in</button>';
    document.body.appendChild(banner);
    document.getElementById('idle-stay').addEventListener('click', stay);
  }

  function hide() {
    if (banner) { banner.remove(); banner = null; }
  }

  async function stay() {
    try {
      const res = await fetch('keepalive.php', { credentials: 'same-origin' });
      if (res.ok) {
        endsAt = Date.now() + timeout * 1000;
        hide();
        return;
      }
    } catch (e) { /* fall through to log-out check below */ }
    window.location.href = 'logout.php';
  }

  setInterval(() => {
    const left = Math.ceil((endsAt - Date.now()) / 1000);
    if (left <= 0) {
      // Time is up: end the session now and land on the log-in page with the reason.
      window.location.href = 'logout.php?reason=idle';
    } else if (left <= warnAt) {
      show();
      const el = document.getElementById('idle-count');
      if (el) el.textContent = String(left);
    }
  }, 500);
})();
