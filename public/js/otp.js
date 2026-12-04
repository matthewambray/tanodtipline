/**
 * public/js/otp.js
 * ------------------------------------------------------------------
 * OTP page behaviour: digits only in the code box, and a visible
 * countdown on the Resend button. The countdown is a convenience —
 * the SERVER refuses a resend that comes too early no matter what
 * this script does (re-enabling the button in the browser tools
 * gets nothing).
 * ------------------------------------------------------------------
 */

document.addEventListener('DOMContentLoaded', () => {
  const code = document.getElementById('otp_code');
  if (code) {
    code.addEventListener('input', () => {
      code.value = code.value.replace(/\D/g, '').slice(0, 6);
    });
    code.focus();
  }

  const btn = document.getElementById('resend-btn');
  if (!btn) return;

  const waitSeconds = parseInt(btn.dataset.waitSeconds, 10) || 0;
  const endsAt = Date.now() + waitSeconds * 1000;

  function format(secs) {
    const m = Math.floor(secs / 60);
    const s = String(secs % 60).padStart(2, '0');
    return `${m}:${s}`;
  }

  function tick() {
    const remaining = Math.ceil((endsAt - Date.now()) / 1000);
    if (remaining > 0) {
      btn.disabled = true;
      btn.textContent = `Resend OTP (${format(remaining)})`;
      setTimeout(tick, 250);
    } else {
      btn.disabled = false;
      btn.textContent = 'Resend OTP';
    }
  }

  if (waitSeconds > 0) tick();
});
