<?php
require_once __DIR__ . '/php/bootstrap.php';
require_once __DIR__ . '/php/validation.php';
require_once __DIR__ . '/php/captcha.php';
require_once __DIR__ . '/php/mailer.php';
require_once __DIR__ . '/php/otp.php';
require_once __DIR__ . '/php/crypto.php';

$page_title   = 'Create account';
$current_page = 'register';

$fields = [
    'id_number', 'first_name', 'middle_name', 'family_name',
    'name_extension_select', 'name_extension_other', 'birthdate',
    'purok_street', 'barangay', 'municipality_city', 'province', 'country', 'zip_code',
    'resident_certificate_no', 'service_barangay', 'resident_since', 'relationship_to_incidents',
    'email', 'username',
    'question_a', 'question_b', 'question_c',
    'answer_a', 'answer_b', 'answer_c',
];
$errors  = array_fill_keys(array_merge($fields, ['password', 'confirm_password', 'privacy_consent', 'captcha', 'general']), '');
$old     = array_fill_keys($fields, '');
$old['country'] = 'Philippines';

/**
 * One text/email/date input with its label above, required/optional mark,
 * and its error message directly underneath (handout 3.3).
 */
function render_field(string $name, string $label, bool $required, array $old, array $errors, array $attrs = []): void
{
    $type = $attrs['type'] ?? 'text';
    unset($attrs['type']);
    $hint = $attrs['hint'] ?? '';
    unset($attrs['hint']);

    $hasError = !empty($errors[$name]);
    $extra = '';
    foreach ($attrs as $k => $v) {
        $extra .= ' ' . h((string) $k) . '="' . h((string) $v) . '"';
    }
    ?>
    <div class="field">
      <label for="<?= h($name) ?>"><?= h($label) ?> <?= $required
          ? '<span class="required-mark">*</span>'
          : '<span class="optional-mark">optional</span>' ?></label>
      <input type="<?= h($type) ?>" id="<?= h($name) ?>" name="<?= h($name) ?>"<?= $extra ?>
             value="<?= h($old[$name] ?? '') ?>"
             class="<?= $hasError ? 'field-invalid' : '' ?>">
      <span class="error-msg<?= $hasError ? ' show' : '' ?>"><?= h($errors[$name] ?? '') ?></span>
      <?php if ($hint !== ''): ?><div class="hint"><?= h($hint) ?></div><?php endif; ?>
    </div>
    <?php
}

/**
 * One security question: a dropdown of the 8 bank questions plus the answer box.
 */
function render_question(string $slot, int $number, array $old, array $errors): void
{
    $qKey = 'question_' . $slot;
    $aKey = 'answer_' . $slot;
    ?>
    <div class="field-qa">
      <div class="field">
        <label for="<?= h($qKey) ?>">Question <?= $number ?> <span class="required-mark">*</span></label>
        <select id="<?= h($qKey) ?>" name="<?= h($qKey) ?>" class="question-select<?= !empty($errors[$qKey]) ? ' field-invalid' : '' ?>">
          <option value="">Choose a question</option>
          <?php foreach (SECURITY_QUESTION_BANK as $id => $text): ?>
            <option value="<?= (int) $id ?>" <?= $old[$qKey] === (string) $id ? 'selected' : '' ?>><?= h($text) ?></option>
          <?php endforeach; ?>
        </select>
        <span class="error-msg<?= !empty($errors[$qKey]) ? ' show' : '' ?>"><?= h($errors[$qKey] ?? '') ?></span>
      </div>
      <?php render_field($aKey, 'Your Answer ' . $number, true, $old, $errors, ['minlength' => 2, 'maxlength' => 50, 'placeholder' => 'Type your answer']); ?>
    </div>
    <?php
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $honeypotFilled = trim($_POST['website'] ?? '') !== '';

    if ($honeypotFilled) {
        // Protection 8: refuse silently. Don't validate, don't save,
        // don't hint to whatever filled the hidden field that anything
        // was noticed — just fall through to a fresh, empty form.
        log_error('Honeypot triggered on registration from IP ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    } elseif (!csrf_check($_POST['csrf_token'] ?? null)) {
        log_activity('CSRF_REJECTED', null, null, 'page=register');
        $errors['general'] = 'Your session expired. Please refresh the page and try again.';
    } else {
        foreach ($fields as $f) {
            $old[$f] = trim((string) ($_POST[$f] ?? ''));
        }
        if ($old['country'] === '') {
            $old['country'] = 'Philippines';
        }

        // ---- CAPTCHA (section 7): checked on the server, before anything is saved ----
        if (!verify_captcha($_POST['g-recaptcha-response'] ?? null)) {
            log_activity('CAPTCHA_FAILED', $old['username'] !== '' ? $old['username'] : null, null, 'page=register');
            $errors['captcha'] = 'Please complete the CAPTCHA ("I\'m not a robot") and try again.';
        } else {

        $password        = (string) ($_POST['password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');
        $consentGiven    = isset($_POST['privacy_consent']);

        // ---- Personal information ----
        $errors['id_number']  = validate_id_number_format($old['id_number']);
        $errors['first_name'] = validate_name($old['first_name'], 'First Name', MAX_NAME_FIELD_LEN, true);
        $errors['middle_name'] = $old['middle_name'] !== ''
            ? validate_name($old['middle_name'], 'Middle Name', MAX_NAME_FIELD_LEN, false)
            : null;
        $errors['family_name'] = validate_name($old['family_name'], 'Family Name', MAX_NAME_FIELD_LEN, true);

        // Name Extension — dropdown must be one of the real options (tamper check).
        $finalNameExtension = null;
        if (!in_array($old['name_extension_select'], ['', 'Jr.', 'Sr.', 'Other'], true)) {
            $errors['name_extension_select'] = 'Please choose a valid name extension option.';
        } elseif ($old['name_extension_select'] === 'Other') {
            $errors['name_extension_other'] = validate_name_extension_other($old['name_extension_other']);
            $finalNameExtension = $errors['name_extension_other'] ? null : $old['name_extension_other'];
        } elseif ($old['name_extension_select'] !== '') {
            $finalNameExtension = $old['name_extension_select'];
        }

        $errors['birthdate'] = validate_birthdate($old['birthdate']);

        // ---- Address ----
        $errors['purok_street']      = validate_purok_street($old['purok_street']);
        $errors['barangay']          = validate_title_case_place($old['barangay'], 'Barangay');
        $errors['municipality_city'] = validate_title_case_place($old['municipality_city'], 'Municipality / City');
        $errors['province']          = validate_title_case_place($old['province'], 'Province');
        $errors['country']           = validate_title_case_place($old['country'], 'Country');
        $errors['zip_code']          = validate_zip($old['zip_code']);

        // ---- TanodTipLine system fields ----
        $errors['resident_certificate_no'] = validate_resident_certificate($old['resident_certificate_no']);
        $errors['service_barangay']        = validate_service_barangay($old['service_barangay']);
        $errors['resident_since']          = validate_resident_since($old['resident_since']);
        $errors['relationship_to_incidents'] = validate_relationship_text($old['relationship_to_incidents']);

        // ---- Account ----
        $errors['email']    = validate_email_format($old['email']);
        $errors['username'] = validate_username_format($old['username']);
        $errors['password'] = validate_password($password);
        if ($confirmPassword === '' || $confirmPassword !== $password) {
            $errors['confirm_password'] = 'Passwords do not match.';
        }

        // ---- Security questions (3 different ones, each answered) ----
        $qErrors = validate_security_questions([
            'a' => $old['question_a'], 'b' => $old['question_b'], 'c' => $old['question_c'],
        ]);
        foreach (['a', 'b', 'c'] as $slot) {
            $errors['question_' . $slot] = $qErrors[$slot];
            $errors['answer_' . $slot]   = validate_security_answer($old['answer_' . $slot]);
        }

        // ---- Privacy consent ----
        if (!$consentGiven) {
            $errors['privacy_consent'] = 'You must agree to the Privacy Notice to register.';
        }

        $errors = array_filter($errors, fn($v) => $v !== null && $v !== '');

        // ---- Uniqueness checks (only for fields that already pass format checks) ----
        $pdo = get_pdo();
        $uniqueChecks = [
            'id_number'               => ['id_number', $old['id_number'], 'This ID Number is already registered.'],
            'email'                   => ['email', mb_strtolower($old['email']), 'This email is already registered.'],
            'username'                => ['username', $old['username'], 'This username is already taken.'],
            'resident_certificate_no' => ['resident_certificate_no', $old['resident_certificate_no'], 'This Resident Certificate Number is already registered.'],
        ];
        foreach ($uniqueChecks as $field => [$column, $value, $message]) {
            if (empty($errors[$field])) {
                // $column comes from the fixed list above, never from user input.
                $stmt = $pdo->prepare("SELECT 1 FROM users WHERE {$column} = :v LIMIT 1");
                $stmt->execute(['v' => $value]);
                if ($stmt->fetch()) {
                    $errors[$field] = $message;
                }
            }
        }

        // ---- Save, if everything passed ----
        if (empty($errors)) {
            try {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $pdo->beginTransaction();

                $insertUser = $pdo->prepare(
                    'INSERT INTO users (
                        id_number, first_name, middle_name, family_name, name_extension,
                        birthdate, purok_street, barangay, municipality_city, province, country, zip_code,
                        email, username, password_hash,
                        resident_certificate_no, service_barangay, resident_since, relationship_to_incidents,
                        role, privacy_consent_at, is_verified
                    ) VALUES (
                        :id_number, :first_name, :middle_name, :family_name, :name_extension,
                        :birthdate, :purok_street, :barangay, :municipality_city, :province, :country, :zip_code,
                        :email, :username, :password_hash,
                        :resident_certificate_no, :service_barangay, :resident_since, :relationship_to_incidents,
                        \'resident\', :consent_at, 0
                    )'
                );
                $insertUser->execute([
                    'id_number'   => $old['id_number'],
                    'first_name'  => $old['first_name'],
                    'middle_name' => $old['middle_name'] !== '' ? $old['middle_name'] : null,
                    'family_name' => $old['family_name'],
                    'name_extension' => $finalNameExtension,
                    'birthdate'   => $old['birthdate'],
                    'purok_street' => $old['purok_street'],
                    'barangay'    => $old['barangay'],
                    'municipality_city' => $old['municipality_city'],
                    'province'    => $old['province'],
                    'country'     => $old['country'],
                    'zip_code'    => $old['zip_code'],
                    'email'       => mb_strtolower($old['email']),
                    'username'    => $old['username'],
                    'password_hash' => $passwordHash,
                    'resident_certificate_no' => $old['resident_certificate_no'],
                    'service_barangay' => $old['service_barangay'],
                    'resident_since' => $old['resident_since'] !== '' ? $old['resident_since'] : null,
                    // Protection 13: encrypted (AES-256-GCM, random IV) before it reaches the database.
                    'relationship_to_incidents' => $old['relationship_to_incidents'] !== '' ? encrypt_field($old['relationship_to_incidents']) : null,
                    'consent_at'  => utc_datetime(),
                ]);

                // First entry in the password history (section 11: "none of the last 3").
                $pdo->prepare(
                    'INSERT INTO password_history (user_id, password_hash, created_at) VALUES (:uid, :hash, :t)'
                )->execute([
                    'uid'  => $old['id_number'],
                    'hash' => $passwordHash,
                    't'    => utc_datetime(),
                ]);

                $insertAnswer = $pdo->prepare(
                    'INSERT INTO security_answers (user_id, question_id, answer_hash) VALUES (:uid, :qid, :hash)'
                );
                foreach (['a', 'b', 'c'] as $slot) {
                    $insertAnswer->execute([
                        'uid'  => $old['id_number'],
                        'qid'  => (int) $old['question_' . $slot],
                        // Lowercase before hashing so "Bantay" and "bantay" match later (section 5).
                        'hash' => password_hash(mb_strtolower($old['answer_' . $slot]), PASSWORD_DEFAULT),
                    ]);
                }

                $pdo->commit();
            } catch (PDOException $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                log_error('Registration insert failed: ' . $e->getMessage());
                // 23000 = a unique key was hit at the same moment by someone else.
                $errors['general'] = $e->getCode() === '23000'
                    ? 'That ID Number, email, username or certificate number was just registered by someone else. Please check your details.'
                    : 'Something went wrong while saving your account. Please try again.';
            }

            if (empty($errors)) {
                log_activity('REGISTERED', $old['username'], $old['id_number']);

                // Registration OTP (6.1): the account stays unverified until the code is accepted.
                // New session ID, then remember — on the SERVER — which account is waiting for
                // its code. verify-otp.php refuses anyone who does not have this.
                session_regenerate_id(true);
                $_SESSION['otp_pending'] = ['user_id' => $old['id_number'], 'purpose' => 'register'];

                try {
                    deliver_otp($old['id_number'], $old['username'], mb_strtolower($old['email']), 'register');
                } catch (Throwable $e) {
                    // The account exists; the user can press Resend on the next page.
                    log_error('Registration OTP could not be issued: ' . $e->getMessage());
                }

                header('Location: verify-otp.php');
                exit;
            }
        }

        } // end CAPTCHA passed
    }
}

require __DIR__ . '/php/header.php';
?>

<h1 class="page-title">Create your account</h1>
<p class="page-subtitle">
  Registering confirms you as a verified resident so your tips can be
  routed to the right barangay investigators. All fields marked
  <span class="required-mark">*</span> are required.
</p>

<?php if (!empty($errors['general'])): ?>
  <div class="general-error"><?= h($errors['general']) ?></div>
<?php endif; ?>

<form id="form-register" method="post" action="register.php" novalidate
      data-min-username="<?= (int) MIN_USERNAME_LEN ?>"
      data-max-username="<?= (int) MAX_USERNAME_LEN ?>"
      data-min-password="<?= (int) MIN_PASSWORD_LEN ?>"
      data-max-password="<?= (int) MAX_PASSWORD_LEN ?>"
      data-max-name="<?= (int) MAX_NAME_FIELD_LEN ?>">
  <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">

  <!-- Honeypot (protection 8) — real users never see or fill this in. -->
  <div class="hp-field" aria-hidden="true">
    <label for="website">Website</label>
    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
  </div>

  <!-- Step indicator: shown by register.js. Without JavaScript the whole form
       simply appears as one long page and the server still checks everything. -->
  <ol class="stepper" id="stepper" hidden aria-label="Registration steps"></ol>

  <!-- ---------------- Personal details ---------------- -->
  <section class="form-section card" data-step="1" data-step-title="Personal">
    <h2>Personal details</h2>

    <?php render_field('id_number', 'ID Number', true, $old, $errors, ['placeholder' => 'xxxx-xxxx', 'maxlength' => 9]); ?>

    <div class="field-row">
      <?php render_field('first_name', 'First Name', true, $old, $errors, ['maxlength' => MAX_NAME_FIELD_LEN, 'placeholder' => 'e.g. Juan']); ?>
      <?php render_field('middle_name', 'Middle Name', false, $old, $errors, ['maxlength' => MAX_NAME_FIELD_LEN, 'placeholder' => 'Leave blank if none']); ?>
    </div>

    <div class="field-row">
      <?php render_field('family_name', 'Family Name', true, $old, $errors, ['maxlength' => MAX_NAME_FIELD_LEN, 'placeholder' => 'e.g. Dela Cruz']); ?>
      <div class="field">
        <label for="name_extension_select">Name Extension <span class="optional-mark">optional</span></label>
        <select id="name_extension_select" name="name_extension_select">
          <option value="" <?= $old['name_extension_select'] === '' ? 'selected' : '' ?>>None</option>
          <option value="Jr." <?= $old['name_extension_select'] === 'Jr.' ? 'selected' : '' ?>>Jr.</option>
          <option value="Sr." <?= $old['name_extension_select'] === 'Sr.' ? 'selected' : '' ?>>Sr.</option>
          <option value="Other" <?= $old['name_extension_select'] === 'Other' ? 'selected' : '' ?>>Other</option>
        </select>
        <div class="hint">Choosing "Other" lets you type a value such as II, III or IV.</div>
        <span class="error-msg<?= !empty($errors['name_extension_select']) ? ' show' : '' ?>"><?= h($errors['name_extension_select'] ?? '') ?></span>
      </div>
    </div>

    <div id="name_extension_other_wrap" <?= $old['name_extension_select'] !== 'Other' ? 'hidden' : '' ?>>
      <?php render_field('name_extension_other', 'Specify extension', true, $old, $errors, ['maxlength' => 10, 'placeholder' => 'e.g. III']); ?>
    </div>

    <div class="field-row">
      <?php render_field('birthdate', 'Birthdate', true, $old, $errors, ['type' => 'date']); ?>
      <div class="field">
        <label for="age">Age</label>
        <input type="text" id="age" name="age" readonly placeholder="Calculated automatically">
        <div class="hint">Calculated from your birthdate. You must be at least 18.</div>
      </div>
    </div>
  </section>

  <!-- ---------------- Address ---------------- -->
  <section class="form-section card" data-step="2" data-step-title="Address">
    <h2>Address</h2>

    <?php render_field('purok_street', 'Purok / Street', true, $old, $errors, ['maxlength' => 50, 'placeholder' => 'e.g. Purok 3, Rizal Street']); ?>

    <div class="field-row">
      <?php render_field('barangay', 'Barangay', true, $old, $errors, ['maxlength' => 50, 'placeholder' => 'e.g. Caloc-an']); ?>
      <?php render_field('municipality_city', 'Municipality / City', true, $old, $errors, ['maxlength' => 50, 'placeholder' => 'e.g. Magallanes']); ?>
    </div>

    <div class="field-row">
      <?php render_field('province', 'Province', true, $old, $errors, ['maxlength' => 50, 'placeholder' => 'e.g. Agusan del Norte']); ?>
      <?php render_field('country', 'Country', true, $old, $errors, ['maxlength' => 50, 'placeholder' => 'e.g. Philippines']); ?>
    </div>

    <?php render_field('zip_code', 'ZIP Code', true, $old, $errors, ['maxlength' => 4, 'inputmode' => 'numeric', 'placeholder' => '4 digits']); ?>
  </section>

  <!-- ---------------- TanodTipLine details ---------------- -->
  <section class="form-section card" data-step="3" data-step-title="TanodTipLine">
    <h2>TanodTipLine details</h2>
    <p class="form-section-sub">These fields are specific to TanodTipLine and help route your reports correctly.</p>

    <?php render_field('resident_certificate_no', 'Resident Certificate No.', true, $old, $errors, ['placeholder' => 'xxxx-xxxxxx', 'maxlength' => 11]); ?>

    <div class="field">
      <label for="service_barangay">Service Barangay <span class="required-mark">*</span></label>
      <select id="service_barangay" name="service_barangay"
              class="<?= !empty($errors['service_barangay']) ? 'field-invalid' : '' ?>">
        <option value="">Select the barangay you're reporting through</option>
        <?php foreach (SERVICE_BARANGAYS as $brgy): ?>
          <option value="<?= h($brgy) ?>" <?= $old['service_barangay'] === $brgy ? 'selected' : '' ?>>Brgy. <?= h($brgy) ?></option>
        <?php endforeach; ?>
      </select>
      <div class="hint">Which barangay's TanodTipLine your reports will be routed through — may differ from your home barangay above.</div>
      <span class="error-msg<?= !empty($errors['service_barangay']) ? ' show' : '' ?>"><?= h($errors['service_barangay'] ?? '') ?></span>
    </div>

    <div class="field-row">
      <?php render_field('resident_since', 'Resident Since', false, $old, $errors, ['type' => 'date']); ?>
      <?php render_field('relationship_to_incidents', 'Relationship to Reported Incidents', false, $old, $errors, ['maxlength' => 100, 'placeholder' => 'e.g. Witness, Concerned citizen']); ?>
    </div>
  </section>

  <!-- ---------------- Account ---------------- -->
  <section class="form-section card" data-step="4" data-step-title="Account">
    <h2>Account</h2>

    <?php render_field('email', 'Email', true, $old, $errors, ['type' => 'email', 'maxlength' => 100, 'placeholder' => 'name@example.com', 'hint' => 'Must be a real inbox you can open — your OTPs and alerts go here.']); ?>

    <div class="field">
      <label for="username">Username <span class="required-mark">*</span></label>
      <input type="text" id="username" name="username" maxlength="<?= (int) MAX_USERNAME_LEN ?>" autocomplete="off" placeholder="Choose a username"
             value="<?= h($old['username']) ?>"
             class="<?= !empty($errors['username']) ? 'field-invalid' : '' ?>">
      <span class="error-msg<?= !empty($errors['username']) ? ' show' : '' ?>"><?= h($errors['username'] ?? '') ?></span>
      <div class="field-feedback" id="username-feedback"></div>
      <div class="hint"><?= (int) MIN_USERNAME_LEN ?>–<?= (int) MAX_USERNAME_LEN ?> characters: letters and digits only, starting with a letter.</div>
    </div>

    <div class="field">
      <label for="password">Password <span class="required-mark">*</span></label>
      <div class="password-wrap">
        <input type="password" id="password" name="password" maxlength="<?= (int) MAX_PASSWORD_LEN ?>" autocomplete="new-password" placeholder="Create a password"
               class="<?= !empty($errors['password']) ? 'field-invalid' : '' ?>">
        <button type="button" class="toggle-password" data-target="password">Show</button>
      </div>
      <span class="error-msg<?= !empty($errors['password']) ? ' show' : '' ?>"><?= h($errors['password'] ?? '') ?></span>
      <div class="hint">At least <?= (int) MIN_PASSWORD_LEN ?> characters, with a capital letter, a number and a special character.</div>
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
        <input type="password" id="confirm_password" name="confirm_password" maxlength="<?= (int) MAX_PASSWORD_LEN ?>" autocomplete="new-password" placeholder="Type it again"
               class="<?= !empty($errors['confirm_password']) ? 'field-invalid' : '' ?>">
        <button type="button" class="toggle-password" data-target="confirm_password">Show</button>
      </div>
      <span class="error-msg<?= !empty($errors['confirm_password']) ? ' show' : '' ?>"><?= h($errors['confirm_password'] ?? '') ?></span>
    </div>
  </section>

  <!-- ---------------- Security questions ---------------- -->
  <section class="form-section card" data-step="5" data-step-title="Security">
    <h2>Security questions</h2>
    <p class="form-section-sub">Pick three different questions and answer each one. They are used only to verify it's you if you ever need to reset your password. Answers are stored hashed, so nobody — including us — can read them back.</p>

    <?php render_question('a', 1, $old, $errors); ?>
    <?php render_question('b', 2, $old, $errors); ?>
    <?php render_question('c', 3, $old, $errors); ?>
  </section>

  <!-- ---------------- Privacy consent ---------------- -->
  <section class="form-section card" data-step="5">
    <h2>Privacy consent</h2>

    <div class="field consent-field">
      <label for="privacy_consent">
        <input type="checkbox" id="privacy_consent" name="privacy_consent">
        <span>I have read the <a href="privacy.php" target="_blank" rel="noopener">Privacy Notice</a> and agree to the
        collection and processing of my personal data in accordance with the Data Privacy Act of 2012 (RA 10173).</span>
      </label>
      <span class="error-msg<?= !empty($errors['privacy_consent']) ? ' show' : '' ?>"><?= h($errors['privacy_consent'] ?? '') ?></span>
    </div>
  </section>

  <!-- ---------------- CAPTCHA (section 7) ---------------- -->
  <section class="form-section card" data-step="5">
    <div class="field">
      <?= captcha_widget_html() ?>
      <span class="error-msg<?= !empty($errors['captcha']) ? ' show' : '' ?>"><?= h($errors['captcha'] ?? '') ?></span>
    </div>
  </section>

  <div class="wizard-controls" id="wizard-controls">
    <button type="button" class="btn btn-secondary" id="wizard-back" hidden>Back</button>
    <button type="button" class="btn btn-primary" id="wizard-next" hidden>Next</button>
    <button type="submit" class="btn btn-primary" id="wizard-submit">Create account</button>
  </div>
</form>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script src="<?= asset('js/register.js') ?>"></script>
<?php require __DIR__ . '/php/footer.php'; ?>
