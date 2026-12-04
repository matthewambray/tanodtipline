<?php
require_once __DIR__ . '/php/bootstrap.php';
require_once __DIR__ . '/php/validation.php';
require_once __DIR__ . '/php/mailer.php';
require_once __DIR__ . '/php/auth.php';

$page_title   = 'Change password';
$current_page = 'change';

// ---- Nobody opens this page by typing its URL (section 10 "Your Call") ----
// The ONLY thing that opens it is a grant the server wrote into its own
// session at the instant the reset OTP was accepted (verify-otp.php).
// There is no token in the URL and no hidden field to forge. The grant
// expires after RESET_GRANT_MINUTES and is destroyed on success, so the
// page cannot be reused by reloading or pressing Back.
$userId = current_reset_grant();
if ($userId === null) {
    header('Location: login.php');
    exit;
}

$error   = '';
$errors  = ['password' => '', 'confirm_password' => ''];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['confirm_password'] ?? '');

    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        log_activity('CSRF_REJECTED', null, $userId, 'page=change-password');
        $error = 'Your session expired. Please refresh the page and try again.';

    } elseif ($password !== $confirm) {
        $errors['confirm_password'] = 'Mismatch Password.';

    } elseif (($msg = validate_password($password)) !== null) {
        $errors['password'] = $msg; // length and Weak are refused here, on the server

    } elseif (password_recently_used($userId, $password)) {
        $errors['password'] = 'You cannot reuse a recent password.';

    } else {
        try {
            change_user_password($userId, $password);

            $stmt = get_pdo()->prepare('SELECT id_number, username, email, first_name FROM users WHERE id_number = :id');
            $stmt->execute(['id' => $userId]);
            $user = $stmt->fetch();

            log_activity('PASSWORD_CHANGED', $user['username'] ?? null, $userId);
            if ($user) {
                send_password_changed_alert($user);
            }

            consume_reset_grant();       // used up: reload / Back cannot use it again
            session_regenerate_id(true);
            $success = true;
        } catch (Throwable $e) {
            log_error('Password change failed: ' . $e->getMessage());
            $error = 'Something went wrong. Please try again.';
        }
    }
}

require __DIR__ . '/php/header.php';
?>

<h1 class="page-title">Change password</h1>

<?php if ($success): ?>
  <div class="card">
    <div class="general-success">Successfully Change Password.</div>
    <p><a href="login.php" class="btn btn-primary">Go to Log-in</a></p>
  </div>
<?php else: ?>

  <p class="page-subtitle">Choose a new password. It needs at least 8 characters, a capital letter, a number and a special character, and it cannot be one of your last 3 passwords.</p>

  <?php if ($error !== ''): ?><div class="general-error"><?= h($error) ?></div><?php endif; ?>

  <form id="form-change" method="post" action="change-password.php" novalidate class="card form-narrow"
        data-min-password="<?= (int) MIN_PASSWORD_LEN ?>" data-max-password="<?= (int) MAX_PASSWORD_LEN ?>">
    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">

    <div class="field">
      <label for="password">Enter Password <span class="required-mark">*</span></label>
      <div class="password-wrap">
        <input type="password" id="password" name="password" maxlength="<?= (int) MAX_PASSWORD_LEN ?>" autocomplete="new-password" placeholder="Create a new password"
               class="<?= $errors['password'] !== '' ? 'field-invalid' : '' ?>">
        <button type="button" class="toggle-password" data-target="password">Show</button>
      </div>
      <span class="error-msg<?= $errors['password'] !== '' ? ' show' : '' ?>"><?= h($errors['password']) ?></span>
      <div class="hint">At least <?= (int) MIN_PASSWORD_LEN ?> characters, with a capital letter, a number and a special character.</div>
      <div class="strength-meter" id="strength-meter">
        <div class="strength-bar"></div><div class="strength-bar"></div><div class="strength-bar"></div>
      </div>
      <div class="strength-label" id="strength-label"></div>
    </div>

    <div class="field">
      <label for="confirm_password">Re-enter Password <span class="required-mark">*</span></label>
      <div class="password-wrap">
        <input type="password" id="confirm_password" name="confirm_password" maxlength="<?= (int) MAX_PASSWORD_LEN ?>" autocomplete="new-password" placeholder="Type it again"
               class="<?= $errors['confirm_password'] !== '' ? 'field-invalid' : '' ?>">
        <button type="button" class="toggle-password" data-target="confirm_password">Show</button>
      </div>
      <span class="error-msg<?= $errors['confirm_password'] !== '' ? ' show' : '' ?>"><?= h($errors['confirm_password']) ?></span>
    </div>

    <button type="submit" class="btn btn-primary">Change password</button>
  </form>

  <script src="<?= asset('js/change-password.js') ?>"></script>
<?php endif; ?>

<?php require __DIR__ . '/php/footer.php'; ?>
