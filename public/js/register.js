/**
 * public/js/register.js
 * ------------------------------------------------------------------
 * Browser-side behaviour for the registration form: toggles, age,
 * password strength, live username check, three-different-questions,
 * and field-by-field validation.
 *
 * IMPORTANT: this file is for a smooth experience only. Every rule
 * here is checked AGAIN on the server (public/php/validation.php),
 * because anyone can turn JavaScript off or edit the page with the
 * browser tools. The messages below match the server's word for word.
 * ------------------------------------------------------------------
 */

document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('form-register');
  if (!form) return;

  const minPassword = parseInt(form.dataset.minPassword, 10);
  const maxPassword = parseInt(form.dataset.maxPassword, 10);
  const minUsername = parseInt(form.dataset.minUsername, 10);
  const maxUsername = parseInt(form.dataset.maxUsername, 10);
  const maxName = parseInt(form.dataset.maxName, 10);

  const $ = (id) => document.getElementById(id);

  // ---------------------------------------------------------------
  // Error display: message goes directly under its own field (3.3)
  // ---------------------------------------------------------------
  function showError(input, message) {
    const wrap = input.closest('.field');
    if (!wrap) return;
    const el = wrap.querySelector('.error-msg');
    input.classList.toggle('field-invalid', message !== '');
    if (!el) return;
    el.textContent = message;
    el.classList.toggle('show', message !== '');
  }

  // ---------------------------------------------------------------
  // Rules (same order and wording as validation.php)
  // ---------------------------------------------------------------
  function nameError(raw, label, required) {
    const v = raw.trim();
    if (v === '') return required ? `${label} is required.` : '';
    if (/\d/u.test(v)) return `Numbers are not allowed in ${label}.`;
    if (/[^\p{L}\s]/u.test(v)) return `Special characters are not allowed in ${label}.`;
    if (v.includes('  ')) return 'Double space is not allowed.';
    if (/(.)\1\1/iu.test(v)) return 'Three consecutive identical letters are not allowed.';
    if (v === v.toUpperCase() && /\p{Lu}/u.test(v)) return 'Do not use all capital letters.';
    if (v.split(/\s+/u).some((w) => !/^\p{Lu}\p{Ll}*$/u.test(w))) {
      return 'First letter of your name must be capital.';
    }
    if (v.length < 2 || v.length > maxName) {
      return `${label} must be between 2 and ${maxName} characters.`;
    }
    return '';
  }

  function placeError(raw, label) {
    const v = raw.trim();
    if (v === '') return `${label} is required.`;
    if (/[^\p{L}\s]/u.test(v)) return `${label} may contain letters and spaces only.`;
    if (v.includes('  ')) return 'Double space is not allowed.';
    if (v.split(/\s+/u).some((w) => !/^\p{Lu}\p{Ll}*$/u.test(w))) {
      return `${label} must be in Title Case (e.g. Magallanes).`;
    }
    if (v.length < 2 || v.length > 50) return `${label} must be between 2 and 50 characters.`;
    return '';
  }

  function parseDate(str) {
    const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(str);
    if (!m) return null;
    const d = new Date(Number(m[1]), Number(m[2]) - 1, Number(m[3]));
    if (d.getFullYear() !== Number(m[1]) || d.getMonth() !== Number(m[2]) - 1 || d.getDate() !== Number(m[3])) {
      return null;
    }
    return d;
  }

  function startOfToday() {
    const t = new Date();
    return new Date(t.getFullYear(), t.getMonth(), t.getDate());
  }

  function calculateAge(str) {
    const dob = parseDate(str);
    if (!dob) return null;
    const today = startOfToday();
    let age = today.getFullYear() - dob.getFullYear();
    if (today.getMonth() < dob.getMonth() ||
        (today.getMonth() === dob.getMonth() && today.getDate() < dob.getDate())) {
      age -= 1;
    }
    return age;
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

  function classifyStrength(pwd) {
    if (pwd.length === 0) return null;
    if (passwordRequirementError(pwd) !== '') return 'weak';
    return pwd.length >= 12 && /\p{Ll}/u.test(pwd) ? 'strong' : 'medium';
  }

  let usernameStatus = ''; // '', 'available', 'taken'

  // field id -> function returning an error message ('' = fine)
  const rules = {
    id_number: (v) => (/^\d{4}-\d{4}$/.test(v.trim()) ? '' : 'ID Number must follow the format xxxx-xxxx.'),
    first_name: (v) => nameError(v, 'First Name', true),
    middle_name: (v) => nameError(v, 'Middle Name', false),
    family_name: (v) => nameError(v, 'Family Name', true),
    name_extension_other: (v) => {
      if ($('name_extension_select').value !== 'Other') return '';
      const t = v.trim();
      if (t === '') return 'Please specify your name extension, or choose None.';
      return /^[A-Za-z.]{1,10}$/.test(t) ? '' : 'Name extension may contain letters and a period only.';
    },
    birthdate: (v) => {
      const d = parseDate(v.trim());
      if (!d) return 'Please enter a valid birthdate.';
      if (d > startOfToday()) return 'Birthdate cannot be in the future.';
      if (calculateAge(v.trim()) < 18) return 'You must be at least 18 years old to register.';
      return '';
    },
    purok_street: (v) => {
      const t = v.trim();
      if (t === '') return 'Purok / Street is required.';
      if (/[^\p{L}0-9\s]/u.test(t)) return 'Purok / Street may contain letters, numbers and spaces only.';
      if (t.includes('  ')) return 'Double space is not allowed.';
      if (t.length < 3 || t.length > 50) return 'Purok / Street must be between 3 and 50 characters.';
      return '';
    },
    barangay: (v) => placeError(v, 'Barangay'),
    municipality_city: (v) => placeError(v, 'Municipality / City'),
    province: (v) => placeError(v, 'Province'),
    country: (v) => placeError(v, 'Country'),
    zip_code: (v) => (/^\d{4}$/.test(v.trim()) ? '' : 'ZIP Code must be exactly 4 digits.'),
    resident_certificate_no: (v) => (
      /^\d{4}-\d{6}$/.test(v.trim()) ? '' : 'Resident Certificate Number must follow the format xxxx-xxxxxx.'
    ),
    service_barangay: (v) => (v === '' ? 'Please select a valid barangay from the list.' : ''),
    resident_since: (v) => {
      const t = v.trim();
      if (t === '') return '';
      const d = parseDate(t);
      if (!d) return 'Resident since date is not valid.';
      return d > startOfToday() ? 'Resident since date cannot be in the future.' : '';
    },
    relationship_to_incidents: (v) => {
      const t = v.trim();
      if (t === '') return '';
      if (/[^\p{L},\s]/u.test(t)) return 'This field may contain letters, commas and spaces only.';
      return t.length > 100 ? 'This field may be at most 100 characters.' : '';
    },
    email: (v) => {
      const t = v.trim();
      if (t === '' || t.includes(' ')) return 'Please enter a valid email address.';
      if (t.length > 100) return 'Email must be at most 100 characters.';
      return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(t) ? '' : 'Please enter a valid email address.';
    },
    username: (v) => {
      const t = v.trim();
      if (t === '') return 'Username is required.';
      if (!/^[A-Za-z][A-Za-z0-9]*$/.test(t)) return 'Username must start with a letter and contain only letters and digits.';
      if (t.length < minUsername || t.length > maxUsername) {
        return `Username must be between ${minUsername} and ${maxUsername} characters.`;
      }
      return usernameStatus === 'taken' ? 'This username is already taken.' : '';
    },
    password: (v) => passwordRequirementError(v),
    confirm_password: (v) => (v !== '' && v === $('password').value ? '' : 'Passwords do not match.'),
  };

  ['a', 'b', 'c'].forEach((slot) => {
    rules[`question_${slot}`] = (v) => {
      if (v === '') return 'Please choose a security question from the list.';
      const others = ['a', 'b', 'c'].filter((s) => s !== slot).map((s) => $(`question_${s}`).value);
      return others.includes(v) ? 'Choose three different questions — this one is already selected.' : '';
    };
    rules[`answer_${slot}`] = (v) => {
      const t = v.trim();
      if (t === '') return 'This answer is required.';
      if (/[^\p{L}\s]/u.test(t)) return 'Answers may contain letters and spaces only.';
      if (t.includes('  ')) return 'Double space is not allowed.';
      return t.length < 2 || t.length > 50 ? 'Answer must be between 2 and 50 characters.' : '';
    };
  });

  function validateField(id) {
    const input = $(id);
    if (!input || !rules[id]) return '';
    const message = rules[id](input.value);
    showError(input, message);
    return message;
  }

  // Validate when the user leaves a field; once a field shows an error,
  // re-check on every keystroke so the message clears as soon as it is fixed.
  Object.keys(rules).forEach((id) => {
    const input = $(id);
    if (!input) return;
    const evt = input.tagName === 'SELECT' || input.type === 'date' ? 'change' : 'blur';
    input.addEventListener(evt, () => validateField(id));
    input.addEventListener('input', () => {
      if (input.classList.contains('field-invalid')) validateField(id);
    });
  });

  // ---------------------------------------------------------------
  // Name Extension: reveal the "specify" field only for "Other"
  // ---------------------------------------------------------------
  const extensionSelect = $('name_extension_select');
  const extensionOtherWrap = $('name_extension_other_wrap');
  const extensionOtherInput = $('name_extension_other');
  if (extensionSelect && extensionOtherWrap) {
    extensionSelect.addEventListener('change', () => {
      const isOther = extensionSelect.value === 'Other';
      extensionOtherWrap.hidden = !isOther;
      if (!isOther) {
        extensionOtherInput.value = '';
        showError(extensionOtherInput, '');
      }
    });
  }

  // ---------------------------------------------------------------
  // Age: calculated from Birthdate, read-only. The server recalculates it.
  // ---------------------------------------------------------------
  const birthdateInput = $('birthdate');
  const ageInput = $('age');
  function refreshAge() {
    const age = calculateAge(birthdateInput.value);
    ageInput.value = age === null || age < 0 ? '' : String(age);
  }
  if (birthdateInput && ageInput) {
    birthdateInput.addEventListener('change', refreshAge);
    refreshAge();
  }

  // ---------------------------------------------------------------
  // Show / Hide password
  // ---------------------------------------------------------------
  document.querySelectorAll('.toggle-password').forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = $(btn.dataset.target);
      if (!target) return;
      const showing = target.type === 'text';
      target.type = showing ? 'password' : 'text';
      btn.textContent = showing ? 'Show' : 'Hide';
    });
  });

  // ---------------------------------------------------------------
  // Password strength meter
  // ---------------------------------------------------------------
  const passwordInput = $('password');
  const confirmInput = $('confirm_password');
  const strengthBars = document.querySelectorAll('#strength-meter .strength-bar');
  const strengthLabel = $('strength-label');

  function renderStrength(level) {
    strengthBars.forEach((bar) => { bar.className = 'strength-bar'; });
    if (!level) {
      strengthLabel.textContent = '';
      strengthLabel.className = 'strength-label';
      return;
    }
    const fillCount = level === 'weak' ? 1 : level === 'medium' ? 2 : 3;
    for (let i = 0; i < fillCount; i++) strengthBars[i].classList.add(`active-${level}`);
    strengthLabel.textContent = level.charAt(0).toUpperCase() + level.slice(1);
    strengthLabel.className = `strength-label ${level}`;
  }

  passwordInput.addEventListener('input', () => {
    renderStrength(classifyStrength(passwordInput.value));
    if (confirmInput.value !== '') validateField('confirm_password');
  });
  confirmInput.addEventListener('input', () => validateField('confirm_password'));

  // ---------------------------------------------------------------
  // Live username check (4.9): ask the server while the user types
  // ---------------------------------------------------------------
  const usernameInput = $('username');
  const usernameFeedback = $('username-feedback');
  let usernameTimer = null;
  let usernameRequest = 0;

  function setFeedback(text, cls) {
    usernameFeedback.textContent = text;
    usernameFeedback.className = `field-feedback ${cls}`.trim();
  }

  usernameInput.addEventListener('input', () => {
    clearTimeout(usernameTimer);
    usernameStatus = '';
    const value = usernameInput.value.trim();

    // Only ask the server once the format is already valid.
    if (rules.username(value) !== '') {
      setFeedback('', '');
      return;
    }

    setFeedback('Checking availability…', 'checking');
    const myRequest = ++usernameRequest;
    usernameTimer = setTimeout(async () => {
      try {
        const res = await fetch(`check-username.php?u=${encodeURIComponent(value)}`, { headers: { Accept: 'application/json' } });
        const data = await res.json();
        if (myRequest !== usernameRequest) return; // a newer keystroke replaced this one
        if (data.status === 'available') {
          usernameStatus = 'available';
          setFeedback('Username is available.', 'ok');
        } else if (data.status === 'taken') {
          usernameStatus = 'taken';
          setFeedback('This username is already taken.', 'bad');
        } else {
          setFeedback('', '');
        }
      } catch (err) {
        if (myRequest === usernameRequest) setFeedback('', '');
      }
    }, 400);
  });

  // ---------------------------------------------------------------
  // Security questions: each question can be picked only once
  // ---------------------------------------------------------------
  const questionSelects = ['a', 'b', 'c'].map((s) => $(`question_${s}`));
  function refreshQuestionOptions() {
    const chosen = questionSelects.map((s) => s.value).filter((v) => v !== '');
    questionSelects.forEach((select) => {
      Array.from(select.options).forEach((opt) => {
        opt.disabled = opt.value !== '' && chosen.includes(opt.value) && select.value !== opt.value;
      });
    });
  }
  questionSelects.forEach((select) => {
    select.addEventListener('change', () => {
      refreshQuestionOptions();
      // Re-check the others: picking a question may clear or cause a duplicate error.
      ['a', 'b', 'c'].forEach((s) => {
        if ($(`question_${s}`).classList.contains('field-invalid')) validateField(`question_${s}`);
      });
    });
  });
  refreshQuestionOptions();

  // ---------------------------------------------------------------
  // Step-by-step form: a step must pass every rule before the next opens
  // ---------------------------------------------------------------
  const sections = Array.from(form.querySelectorAll('.form-section[data-step]'));
  const stepTitles = {};
  sections.forEach((sec) => { if (sec.dataset.stepTitle) stepTitles[sec.dataset.step] = sec.dataset.stepTitle; });
  const lastStep = Math.max(...sections.map((sec) => Number(sec.dataset.step)));
  const stepper = $('stepper');
  const backBtn = $('wizard-back');
  const nextBtn = $('wizard-next');
  const submitBtn = $('wizard-submit');
  let currentStep = 1;

  function fieldIdsInStep(step) {
    const ids = [];
    sections.filter((sec) => Number(sec.dataset.step) === step).forEach((sec) => {
      sec.querySelectorAll('input[id], select[id]').forEach((el) => { if (rules[el.id]) ids.push(el.id); });
    });
    return ids;
  }

  function validateStep(step) {
    let firstBad = null;
    fieldIdsInStep(step).forEach((id) => {
      if (id === 'name_extension_other' && extensionSelect.value !== 'Other') return;
      if (validateField(id) !== '' && !firstBad) firstBad = $(id);
    });
    if (step === lastStep) {
      const consent = $('privacy_consent');
      const consentError = consent.checked ? '' : 'You must agree to the Privacy Notice to register.';
      showError(consent, consentError);
      if (consentError && !firstBad) firstBad = consent;
    }
    return firstBad;
  }

  function renderStepper() {
    stepper.innerHTML = '';
    for (let i = 1; i <= lastStep; i++) {
      const li = document.createElement('li');
      li.className = 'stepper-item' + (i === currentStep ? ' is-current' : i < currentStep ? ' is-done' : '');
      if (i === currentStep) li.setAttribute('aria-current', 'step');
      const dot = document.createElement('span');
      dot.className = 'stepper-dot';
      dot.textContent = i < currentStep ? '\u2713' : String(i);
      const label = document.createElement('span');
      label.className = 'stepper-label';
      label.textContent = stepTitles[i] || '';
      li.append(dot, label);
      stepper.appendChild(li);
    }
  }

  function showStep(step, focus) {
    currentStep = step;
    sections.forEach((sec) => { sec.hidden = Number(sec.dataset.step) !== step; });
    backBtn.hidden = step === 1;
    nextBtn.hidden = step === lastStep;
    submitBtn.hidden = step !== lastStep;
    renderStepper();
    if (focus) {
      const visible = sections.find((sec) => Number(sec.dataset.step) === step);
      const first = visible && visible.querySelector('input:not([type=hidden]):not([readonly]), select');
      if (first) first.focus({ preventScroll: true });
      stepper.scrollIntoView({ block: 'start', behavior: 'smooth' });
    }
  }

  stepper.hidden = false;
  form.classList.add('is-wizard');

  // Pressing a step button must not blur the focused box first: that would show
  // an error message, shift the layout, and make the click miss the button.
  [backBtn, nextBtn].forEach((btn) => btn.addEventListener('mousedown', (e) => e.preventDefault()));

  nextBtn.addEventListener('click', () => {
    const bad = validateStep(currentStep);
    if (bad) { bad.focus(); return; }
    showStep(currentStep + 1, true);
  });
  backBtn.addEventListener('click', () => showStep(currentStep - 1, true));

  // Enter inside a text box means "Next" until the last step.
  form.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && currentStep < lastStep && e.target.tagName === 'INPUT' && e.target.type !== 'checkbox') {
      e.preventDefault();
      nextBtn.click();
    }
  });

  // After a server-side error, open the first step that has one.
  let startStep = 1;
  const errorSection = sections.find((sec) => sec.querySelector('.error-msg.show, .field-invalid'));
  if (errorSection) startStep = Number(errorSection.dataset.step);
  else if (document.querySelector('.general-error')) startStep = lastStep;
  showStep(startStep, false);

  // ---------------------------------------------------------------
  // Submit: check every field; stop at the first mistake
  // ---------------------------------------------------------------
  form.addEventListener('submit', (e) => {
    for (let step = 1; step <= lastStep; step++) {
      const bad = validateStep(step);
      if (bad) {
        e.preventDefault();
        if (step !== currentStep) showStep(step, false);
        bad.focus();
        return;
      }
    }
  });
});
