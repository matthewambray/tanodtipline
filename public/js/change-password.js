/**
 * public/js/change-password.js
 * ------------------------------------------------------------------
 * Change Password page: Show/Hide, the Weak / Medium / Strong meter
 * (same thresholds as registration and validation.php), live match
 * check, and blocking a Weak or mismatched submit in the browser.
 * The server repeats every one of these checks.
 * ------------------------------------------------------------------
 */

document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('form-change');
  if (!form) return;

  const minPassword = parseInt(form.dataset.minPassword, 10);
  const maxPassword = parseInt(form.dataset.maxPassword, 10);
  const pwd = document.getElementById('password');
  const confirm = document.getElementById('confirm_password');
  const bars = document.querySelectorAll('#strength-meter .strength-bar');
  const label = document.getElementById('strength-label');

  function setError(input, message) {
    const el = input.closest('.field').querySelector('.error-msg');
    input.classList.toggle('field-invalid', message !== '');
    el.textContent = message;
    el.classList.toggle('show', message !== '');
  }

  function passwordRequirementError(value) {
    if (value.length < minPassword || value.length > maxPassword) {
      return `Password must be between ${minPassword} and ${maxPassword} characters.`;
    }
    if (!/\p{Lu}/u.test(value)) return 'Password must include at least one capital letter.';
    if (!/[0-9]/.test(value)) return 'Password must include at least one number.';
    if (!/[^\p{L}\p{N}\s]/u.test(value)) return 'Password must include at least one special character, such as ! @ # $ %.';
    return '';
  }

  function classify(value) {
    if (value.length === 0) return null;
    if (passwordRequirementError(value) !== '') return 'weak';
    return value.length >= 12 && /\p{Ll}/u.test(value) ? 'strong' : 'medium';
  }

  function render(level) {
    bars.forEach((b) => { b.className = 'strength-bar'; });
    if (!level) { label.textContent = ''; label.className = 'strength-label'; return; }
    const fill = level === 'weak' ? 1 : level === 'medium' ? 2 : 3;
    for (let i = 0; i < fill; i++) bars[i].classList.add(`active-${level}`);
    label.textContent = level.charAt(0).toUpperCase() + level.slice(1);
    label.className = `strength-label ${level}`;
  }

  function passwordError() {
    return passwordRequirementError(pwd.value);
  }

  function matchError() {
    return confirm.value !== '' && confirm.value === pwd.value ? '' : 'Mismatch Password.';
  }

  pwd.addEventListener('input', () => {
    render(classify(pwd.value));
    if (pwd.classList.contains('field-invalid')) setError(pwd, passwordError());
    if (confirm.value !== '') setError(confirm, matchError());
  });
  pwd.addEventListener('blur', () => setError(pwd, passwordError()));
  confirm.addEventListener('input', () => setError(confirm, matchError()));

  document.querySelectorAll('.toggle-password').forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = document.getElementById(btn.dataset.target);
      const showing = target.type === 'text';
      target.type = showing ? 'password' : 'text';
      btn.textContent = showing ? 'Show' : 'Hide';
    });
  });

  form.addEventListener('submit', (e) => {
    const m = matchError();
    const p = passwordError();
    setError(pwd, p);
    setError(confirm, m);
    if (p || m) {
      e.preventDefault();
      (p ? pwd : confirm).focus();
    }
  });
});
