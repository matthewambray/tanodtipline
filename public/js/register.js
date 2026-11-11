/**
 * public/js/register.js
 * ------------------------------------------------------------------
 * Step 1 of registration interactivity: page behaviors that don't
 * depend on a server round-trip (toggles, age calculation, password
 * strength). Full field-by-field validation rules (names, address,
 * ID Number, live username availability) are added in the next
 * build step, once the matching server-side checks exist.
 * ------------------------------------------------------------------
 */

document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('form-register');
  if (!form) return;

  const minPassword = parseInt(form.dataset.minPassword, 10) || 8;

  // ---- Name Extension: reveal the "specify" field only for "Other" ----
  const extensionSelect = document.getElementById('name_extension_select');
  const extensionOtherWrap = document.getElementById('name_extension_other_wrap');
  const extensionOtherInput = document.getElementById('name_extension_other');

  if (extensionSelect && extensionOtherWrap) {
    extensionSelect.addEventListener('change', () => {
      const isOther = extensionSelect.value === 'Other';
      extensionOtherWrap.hidden = !isOther;
      if (!isOther) extensionOtherInput.value = '';
    });
  }

  // ---- Age: calculated from Birthdate, read-only, server re-checks it ----
  const birthdateInput = document.getElementById('birthdate');
  const ageInput = document.getElementById('age');

  function calculateAge(birthdateStr) {
    const today = new Date();
    const dob = new Date(birthdateStr);
    if (isNaN(dob.getTime())) return '';
    let age = today.getFullYear() - dob.getFullYear();
    const hasHadBirthdayThisYear =
      today.getMonth() > dob.getMonth() ||
      (today.getMonth() === dob.getMonth() && today.getDate() >= dob.getDate());
    if (!hasHadBirthdayThisYear) age -= 1;
    return age;
  }

  if (birthdateInput && ageInput) {
    birthdateInput.addEventListener('change', () => {
      const age = calculateAge(birthdateInput.value);
      ageInput.value = age === '' ? '' : String(age);
    });
  }

  // ---- Show / Hide password toggles ----
  document.querySelectorAll('.toggle-password').forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = document.getElementById(btn.dataset.target);
      if (!target) return;
      const showing = target.type === 'text';
      target.type = showing ? 'password' : 'text';
      btn.textContent = showing ? 'Show' : 'Hide';
    });
  });

  // ---- Password strength meter ----
  // Strong: length >= 12 AND all four character types present.
  // Medium: length >= seeded minimum AND at least 3 of the four types.
  // Weak:   anything else. Weak cannot be submitted.
  const passwordInput = document.getElementById('password');
  const confirmInput = document.getElementById('confirm_password');
  const strengthBars = document.querySelectorAll('#strength-meter .strength-bar');
  const strengthLabel = document.getElementById('strength-label');

  function classifyStrength(pwd) {
    if (pwd.length === 0) return null;

    let classes = 0;
    if (/[a-z]/.test(pwd)) classes++;
    if (/[A-Z]/.test(pwd)) classes++;
    if (/[0-9]/.test(pwd)) classes++;
    if (/[^A-Za-z0-9]/.test(pwd)) classes++;

    if (pwd.length >= 12 && classes === 4) return 'strong';
    if (pwd.length >= minPassword && classes >= 3) return 'medium';
    return 'weak';
  }

  function renderStrength(level) {
    strengthBars.forEach((bar) => {
      bar.className = 'strength-bar';
    });
    if (!level) {
      strengthLabel.textContent = '';
      strengthLabel.className = 'strength-label';
      return;
    }

    const fillCount = level === 'weak' ? 1 : level === 'medium' ? 2 : 3;
    for (let i = 0; i < fillCount; i++) {
      strengthBars[i].classList.add(`active-${level}`);
    }
    strengthLabel.textContent = level.charAt(0).toUpperCase() + level.slice(1);
    strengthLabel.className = `strength-label ${level}`;
  }

  if (passwordInput) {
    passwordInput.addEventListener('input', () => {
      renderStrength(classifyStrength(passwordInput.value));
    });
  }

  // ---- Re-enter Password: live match feedback ----
  function checkPasswordsMatch() {
    if (!confirmInput.value) {
      confirmInput.closest('.field').querySelector('.error-msg').classList.remove('show');
      return;
    }
    const matches = passwordInput.value === confirmInput.value;
    const errorEl = confirmInput.closest('.field').querySelector('.error-msg');
    confirmInput.classList.toggle('field-invalid', !matches);
    errorEl.classList.toggle('show', !matches);
  }

  if (confirmInput) {
    confirmInput.addEventListener('input', checkPasswordsMatch);
    passwordInput.addEventListener('input', checkPasswordsMatch);
  }

  // ---- Block submit on a Weak password (full validation suite is next) ----
  form.addEventListener('submit', (e) => {
    const level = classifyStrength(passwordInput.value);
    if (level === 'weak') {
      e.preventDefault();
      const errorEl = passwordInput.closest('.field').querySelector('.error-msg');
      passwordInput.classList.add('field-invalid');
      errorEl.textContent = 'This password is too weak. Add more character types or length.';
      errorEl.classList.add('show');
      passwordInput.focus();
    }
  });
});