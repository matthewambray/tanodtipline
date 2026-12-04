/**
 * public/js/login.js
 * ------------------------------------------------------------------
 * Log-in page: the Show Password toggle and the lock countdown.
 *
 * The countdown is only what the person SEES. The lock itself lives
 * on the server (users.locked_until) and is checked on every attempt,
 * so re-enabling the button in the browser tools, reloading, or
 * clearing cookies gets nobody in.
 * ------------------------------------------------------------------
 */

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.toggle-password').forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = document.getElementById(btn.dataset.target);
      if (!target) return;
      const showing = target.type === 'text';
      target.type = showing ? 'password' : 'text';
      btn.textContent = showing ? 'Show' : 'Hide';
    });
  });

  const banner = document.getElementById('lock-banner');
  if (!banner) return;

  const total = parseInt(banner.dataset.lockSeconds, 10) || 0;
  const endsAt = Date.now() + total * 1000;
  const countdown = document.getElementById('lock-countdown');

  function tick() {
    const remaining = Math.ceil((endsAt - Date.now()) / 1000);
    if (remaining > 0) {
      countdown.textContent = String(remaining);
      setTimeout(tick, 250);
    } else {
      // Lock is over: reload a fresh page. (Not a reload of the POST.)
      window.location.href = banner.dataset.redirect || 'login.php';
    }
  }
  tick();
});
