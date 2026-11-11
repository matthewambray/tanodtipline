<?php
require_once __DIR__ . '/php/bootstrap.php';

// Server-side handling comes in the next step. For now this page only
// renders the form — submitting it does nothing yet.

$page_title   = 'Create account';
$current_page = 'register';
require __DIR__ . '/php/header.php';
?>

<h1 class="page-title">Create your account</h1>
<p class="page-subtitle">
  Registering confirms you as a verified resident so your tips can be
  routed to the right barangay investigators. All fields marked
  <span class="required-mark">*</span> are required.
</p>

<form id="form-register" method="post" action="register.php" novalidate
      data-min-username="<?= (int) MIN_USERNAME_LEN ?>"
      data-max-username="<?= (int) MAX_USERNAME_LEN ?>"
      data-min-password="<?= (int) MIN_PASSWORD_LEN ?>"
      data-max-name="<?= (int) MAX_NAME_FIELD_LEN ?>">
  <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">

  <!-- Honeypot (protection 8) — real users never see or fill this in. -->
  <div class="hp-field" aria-hidden="true">
    <label for="website">Website</label>
    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
  </div>

  <!-- ---------------- Personal information ---------------- -->
  <section class="form-section card">
    <h2>Personal information</h2>

    <div class="field">
      <label for="id_number">ID Number <span class="required-mark">*</span></label>
      <input type="text" id="id_number" name="id_number" placeholder="xxxx-xxxx" maxlength="9" required>
      <span class="error-msg">ID Number must follow the format xxxx-xxxx.</span>
    </div>

    <div class="field-row">
      <div class="field">
        <label for="first_name">First Name <span class="required-mark">*</span></label>
        <input type="text" id="first_name" name="first_name" maxlength="20" required>
        <span class="error-msg"></span>
      </div>
      <div class="field">
        <label for="middle_name">Middle Name <span class="optional-mark">optional</span></label>
        <input type="text" id="middle_name" name="middle_name" maxlength="20">
        <span class="error-msg"></span>
      </div>
    </div>

    <div class="field-row">
      <div class="field">
        <label for="family_name">Family Name <span class="required-mark">*</span></label>
        <input type="text" id="family_name" name="family_name" maxlength="20" required>
        <span class="error-msg"></span>
      </div>
      <div class="field">
        <label for="name_extension_select">Name Extension <span class="optional-mark">optional</span></label>
        <select id="name_extension_select" name="name_extension_select">
          <option value="">None</option>
          <option value="Jr.">Jr.</option>
          <option value="Sr.">Sr.</option>
          <option value="Other">Other</option>
        </select>
        <div class="hint">Choosing "Other" lets you type a value such as II, III or IV.</div>
      </div>
    </div>

    <div class="field" id="name_extension_other_wrap" hidden>
      <label for="name_extension_other">Specify extension</label>
      <input type="text" id="name_extension_other" name="name_extension_other" maxlength="10" placeholder="e.g. III">
      <span class="error-msg"></span>
    </div>

    <div class="field-row">
      <div class="field">
        <label for="birthdate">Birthdate <span class="required-mark">*</span></label>
        <input type="date" id="birthdate" name="birthdate" required>
        <span class="error-msg"></span>
      </div>
      <div class="field">
        <label for="age">Age</label>
        <input type="text" id="age" name="age" readonly placeholder="Calculated automatically">
        <div class="hint">Calculated from your birthdate. You must be at least 18.</div>
      </div>
    </div>
  </section>

  <!-- ---------------- Address ---------------- -->
  <section class="form-section card">
    <h2>Address</h2>

    <div class="field">
      <label for="purok_street">Purok / Street <span class="required-mark">*</span></label>
      <input type="text" id="purok_street" name="purok_street" maxlength="50" required>
      <span class="error-msg"></span>
    </div>

    <div class="field-row">
      <div class="field">
        <label for="barangay">Barangay <span class="required-mark">*</span></label>
        <input type="text" id="barangay" name="barangay" maxlength="50" required>
        <span class="error-msg"></span>
      </div>
      <div class="field">
        <label for="municipality_city">Municipality / City <span class="required-mark">*</span></label>
        <input type="text" id="municipality_city" name="municipality_city" maxlength="50" required>
        <span class="error-msg"></span>
      </div>
    </div>

    <div class="field-row">
      <div class="field">
        <label for="province">Province <span class="required-mark">*</span></label>
        <input type="text" id="province" name="province" maxlength="50" required>
        <span class="error-msg"></span>
      </div>
      <div class="field">
        <label for="country">Country <span class="required-mark">*</span></label>
        <input type="text" id="country" name="country" maxlength="50" required value="Philippines">
        <span class="error-msg"></span>
      </div>
    </div>

    <div class="field">
      <label for="zip_code">ZIP Code <span class="required-mark">*</span></label>
      <input type="text" id="zip_code" name="zip_code" maxlength="4" inputmode="numeric" required>
      <span class="error-msg">ZIP Code must be exactly 4 digits.</span>
    </div>
  </section>

  <!-- ---------------- TanodTipLine details ---------------- -->
  <section class="form-section card">
    <h2>TanodTipLine details</h2>
    <p class="form-section-sub">These fields are specific to TanodTipLine and help route your reports correctly.</p>

    <div class="field">
      <label for="resident_certificate_no">Resident Certificate No. <span class="required-mark">*</span></label>
      <input type="text" id="resident_certificate_no" name="resident_certificate_no" placeholder="xxxx-xxxxxx" maxlength="11" required>
      <span class="error-msg">Resident Certificate Number must follow the format xxxx-xxxxxx.</span>
    </div>

    <div class="field">
      <label for="service_barangay">Service Barangay <span class="required-mark">*</span></label>
      <select id="service_barangay" name="service_barangay" required>
        <option value="">Select the barangay you're reporting through</option>
        <?php foreach (SERVICE_BARANGAYS as $brgy): ?>
          <option value="<?= h($brgy) ?>">Brgy. <?= h($brgy) ?></option>
        <?php endforeach; ?>
      </select>
      <div class="hint">Which barangay's TanodTipLine your reports will be routed through — may differ from your home barangay above.</div>
      <span class="error-msg">Please select a valid barangay from the list.</span>
    </div>

    <div class="field-row">
      <div class="field">
        <label for="resident_since">Resident Since <span class="optional-mark">optional</span></label>
        <input type="date" id="resident_since" name="resident_since">
        <span class="error-msg">Resident since date cannot be in the future.</span>
      </div>
      <div class="field">
        <label for="relationship_to_incidents">Relationship to Reported Incidents <span class="optional-mark">optional</span></label>
        <input type="text" id="relationship_to_incidents" name="relationship_to_incidents" maxlength="100" placeholder="e.g. Witness, Concerned citizen">
        <span class="error-msg">This field may contain letters, commas and spaces only.</span>
      </div>
    </div>
  </section>

  <!-- ---------------- Account ---------------- -->
  <section class="form-section card">
    <h2>Account</h2>

    <div class="field">
      <label for="email">Email <span class="required-mark">*</span></label>
      <input type="email" id="email" name="email" maxlength="100" required>
      <span class="error-msg">Please enter a valid email address.</span>
      <div class="hint">Must be a real inbox you can open — your OTPs and alerts go here.</div>
    </div>

    <div class="field">
      <label for="username">Username <span class="required-mark">*</span></label>
      <input type="text" id="username" name="username" minlength="7" maxlength="16" required autocomplete="off">
      <span class="error-msg"></span>
      <div class="field-feedback" id="username-feedback"></div>
    </div>

    <div class="field">
      <label for="password">Password <span class="required-mark">*</span></label>
      <div class="password-wrap">
        <input type="password" id="password" name="password" minlength="8" maxlength="64" required autocomplete="new-password">
        <button type="button" class="toggle-password" data-target="password">Show</button>
      </div>
      <span class="error-msg"></span>
      <div class="strength-meter" id="strength-meter">
        <div class="strength-bar"></div>
        <div class="strength-bar"></div>
        <div class="strength-bar"></div>
      </div>
      <div class="strength-label" id="strength-label"></div>
    </div>

    <div class="field">
      <label for="confirm_password">Re-enter Password <span class="required-mark">*</span></label>
      <div class="password-wrap">
        <input type="password" id="confirm_password" name="confirm_password" minlength="8" maxlength="64" required autocomplete="new-password">
        <button type="button" class="toggle-password" data-target="confirm_password">Show</button>
      </div>
      <span class="error-msg">Passwords do not match.</span>
    </div>
  </section>

  <!-- ---------------- Security questions ---------------- -->
  <section class="form-section card">
    <h2>Security questions</h2>
    <p class="form-section-sub">Used only to verify it's you if you ever need to reset your password.</p>

    <div class="field">
      <label for="answer_a"><?= h(SECURITY_QUESTION_BANK[AUTH_QUESTION_A]) ?> <span class="required-mark">*</span></label>
      <input type="text" id="answer_a" name="answer_a" minlength="2" maxlength="50" required>
      <span class="error-msg"></span>
    </div>

    <div class="field">
      <label for="answer_b"><?= h(SECURITY_QUESTION_BANK[AUTH_QUESTION_B]) ?> <span class="required-mark">*</span></label>
      <input type="text" id="answer_b" name="answer_b" minlength="2" maxlength="50" required>
      <span class="error-msg"></span>
    </div>

    <div class="field">
      <label for="answer_c"><?= h(SECURITY_QUESTION_BANK[AUTH_QUESTION_C]) ?> <span class="required-mark">*</span></label>
      <input type="text" id="answer_c" name="answer_c" minlength="2" maxlength="50" required>
      <span class="error-msg"></span>
    </div>
  </section>

  <!-- ---------------- Privacy consent ---------------- -->
  <section class="form-section card">
    <h2>Privacy consent</h2>

    <div class="field consent-field">
      <label for="privacy_consent">
        <input type="checkbox" id="privacy_consent" name="privacy_consent" required>
        I have read the <a href="privacy.php" target="_blank" rel="noopener">Privacy Notice</a> and agree to the
        collection and processing of my personal data in accordance with the Data Privacy Act of 2012 (RA 10173).
      </label>
      <span class="error-msg">You must agree to the Privacy Notice to register.</span>
    </div>
  </section>

  <!-- CAPTCHA goes here — added once reCAPTCHA keys are set up (next sub-step). -->

  <button type="submit" class="btn btn-primary">Create account</button>
</form>

<script src="js/register.js"></script>
<?php require __DIR__ . '/php/footer.php'; ?>