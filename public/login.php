<?php
require_once __DIR__ . '/php/bootstrap.php';
require_once __DIR__ . '/php/validation.php';
require_once __DIR__ . '/php/captcha.php';
require_once __DIR__ . '/php/mailer.php';
require_once __DIR__ . '/php/otp.php';
require_once __DIR__ . '/php/auth.php';

$page_title   = 'Log-in';
$current_page = 'login';

if (is_logged_in()) {
    header('Location: account.php');
    exit;
}

$GENERIC_ERROR = 'Invalid username or password.';

$error    = '';
$username = '';
$notice   = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

// The username typed last time lets the page keep showing the lock
// countdown and the Forgot Password link after a reload. It is only a
// convenience for the screen: the server re-checks the real lock state
// on every attempt, so deleting it (or the cookie) gains nothing.
$hint = (string) ($_SESSION['login_hint'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mb_substr(trim((string) ($_POST['username'] ?? '')), 0, 100);
    $password = (string) ($_POST['password'] ?? '');
    $hint     = $username;

    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        log_activity('CSRF_REJECTED', null, null, 'page=login');
        $error = 'Your session expired. Please refresh the page and try again.';

    } elseif (ip_block_remaining() > 0) {
        // Protection 5: this address has failed too often, on any account.
        $error = 'Too many failed attempts from your network. Please try again later.';

    } elseif (!verify_captcha($_POST['g-recaptcha-response'] ?? null)) {
        // YOUR CALL (section 7): a failed CAPTCHA does NOT count as a failed
        // log-in. No password was ever tested, so counting it would let anyone
        // lock a victim's account just by submitting their name without
        // solving the CAPTCHA. It is logged, so the dashboard still sees it.
        log_activity('CAPTCHA_FAILED', $username, null, 'page=login');
        $error = 'Please complete the CAPTCHA ("I\'m not a robot") and try again.';

    } elseif ($username === '' || $password === '') {
        $error = 'Username and password are required.';

    } else {
        $state = get_lock_state($username);

        if ($state['remaining'] > 0) {
            // Locked: do not even look at the password. Attempts during a
            // lock are not counted, so a lock cannot be stretched forever.
            $error = 'Too many failed attempts. Please wait before trying again.';

        } else {
            $user = $state['user'];

            // Same work whether or not the username exists (no timing clue).
            // Over-long passwords are never hashed — the form caps them at 64.
            $hashToCheck = $user['password_hash'] ?? DUMMY_PASSWORD_HASH;
            $passwordOk  = mb_strlen($password) <= MAX_PASSWORD_LEN && password_verify($password, $hashToCheck);

            if ($user !== null && $passwordOk) {
                if ((int) $user['is_verified'] !== 1) {
                    // Right password, but the registration OTP was never entered.
                    // Send them back to that step with a fresh code (if allowed).
                    $_SESSION['otp_pending'] = ['user_id' => $user['id_number'], 'purpose' => 'register'];
                    if (can_resend_otp($user['id_number'], 'register')['allowed']) {
                        try {
                            deliver_otp($user['id_number'], $user['username'], $user['email'], 'register');
                        } catch (Throwable $e) {
                            log_error('Could not send verification OTP at log-in: ' . $e->getMessage());
                        }
                    }
                    header('Location: verify-otp.php');
                    exit;
                }

                // Step 2 of log-in: the OTP. NO session exists yet (8.1 step 2) —
                // only a note that this browser has passed the password check.
                session_regenerate_id(true);
                $_SESSION['otp_pending'] = ['user_id' => $user['id_number'], 'purpose' => 'login'];
                unset($_SESSION['login_hint']);

                try {
                    deliver_otp($user['id_number'], $user['username'], $user['email'], 'login');
                } catch (Throwable $e) {
                    log_error('Could not issue log-in OTP: ' . $e->getMessage());
                }
                header('Location: verify-otp.php');
                exit;
            }

            // Anything wrong -> one message, same for unknown name and wrong password.
            record_login_failure($username, $user);
            $error = $GENERIC_ERROR;
        }
    }

    $_SESSION['login_hint'] = $hint;
}

// ---- What the screen shows (computed fresh from the server's own state) ----
$lockRemaining = 0;
$showForgot    = false;
$failures      = 0;
if ($hint !== '') {
    $state         = get_lock_state($hint);
    $lockRemaining = $state['remaining'];
    $failures      = (int) $state['failures'];
    $showForgot    = $failures >= FAILS_BEFORE_FORGOT_LINK;
}
// Attempt tracker: the same maths for a real or an unknown username, so it
// tells an attacker nothing about which usernames exist. Failures come in rounds
// of three; each completed round locks the account a little longer (15, 30, 60 s).
$usedInRound   = $failures % 3;
$attemptsLeft  = 3 - $usedInRound;
$nextLockSecs  = lockout_seconds_for_tier(min(intdiv($failures, 3) + 1, 3));
$thisLockSecs  = lockout_seconds_for_tier(min(max(intdiv($failures, 3), 1), 3));
if (ip_block_remaining() > 0 && $error === '') {
    $error = 'Too many failed attempts from your network. Please try again later.';
}
$locked = $lockRemaining > 0;

require __DIR__ . '/php/header.php';
?>

<h1 class="page-title">Log in</h1>
<p class="page-subtitle">Enter your username and password. We will then email you a one-time code to finish signing in.</p>

<?php if ($notice !== ''): ?><div class="general-success"><?= h($notice) ?></div><?php endif; ?>
<?php if ($error !== ''): ?><div class="general-error"><?= h($error) ?></div><?php endif; ?>

<?php if ($locked): ?>
  <div class="lock-banner" id="lock-banner" data-redirect="login.php" data-lock-seconds="<?= (int) $lockRemaining ?>">
    Too many failed attempts. You can try again in
    <strong id="lock-countdown"><?= (int) $lockRemaining ?></strong> seconds.
  </div>
<?php endif; ?>

<div class="auth-grid">
<form id="form-login" method="post" action="login.php" novalidate class="card form-narrow">
  <?php if ($failures > 0): ?>
    <div class="attempts <?= $locked ? 'attempts-locked' : '' ?>" role="status">
      <span class="pips" aria-hidden="true">
        <?php for ($i = 1; $i <= 3; $i++): ?>
          <span class="pip <?= ($locked || $i <= $usedInRound) ? 'pip-on' : '' ?>"></span>
        <?php endfor; ?>
      </span>
      <span class="attempts-text">
        <?php if ($locked): ?>
          <strong>Locked for <?= (int) $thisLockSecs ?> seconds.</strong>
          Fail 3 more times after this and the next lock lasts <?= (int) $nextLockSecs ?> seconds.
        <?php elseif ($usedInRound === 0): ?>
          <strong>Lock ended. You have 3 attempts.</strong>
          Fail all 3 and the next lock lasts <?= (int) $nextLockSecs ?> seconds.
        <?php else: ?>
          <strong>Wrong attempt <?= (int) $usedInRound ?> of 3.</strong>
          <?= (int) $attemptsLeft ?> <?= $attemptsLeft === 1 ? 'attempt' : 'attempts' ?> left before a <?= (int) $nextLockSecs ?>-second lock.
        <?php endif; ?>
      </span>
    </div>
  <?php endif; ?>
  <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">

  <div class="field">
    <label for="username">Username <span class="required-mark">*</span></label>
    <input type="text" id="username" name="username" maxlength="<?= (int) MAX_USERNAME_LEN ?>" autocomplete="username" placeholder="Your username"
           value="<?= h($username) ?>">
  </div>

  <div class="field">
    <label for="password">Password <span class="required-mark">*</span></label>
    <div class="password-wrap">
      <input type="password" id="password" name="password" maxlength="<?= (int) MAX_PASSWORD_LEN ?>" autocomplete="current-password" placeholder="Your password">
      <button type="button" class="toggle-password" data-target="password">Show</button>
    </div>
  </div>

  <?php if ($showForgot): ?>
    <p class="forgot-line">Forgot Password? <a href="forgot-password.php">Reset Here</a></p>
  <?php endif; ?>

  <div class="field">
    <?= captcha_widget_html() ?>
  </div>

  <button type="submit" id="login-btn" class="btn btn-primary" <?= $locked ? 'disabled' : '' ?>>Log-in</button>

  <p class="alt-line">
    No account yet?
    <?php if ($locked): ?>
      <span class="disabled-link" id="register-link-disabled" aria-disabled="true">Please register here</span>
    <?php else: ?>
      <a href="register.php" id="register-link">Please register here</a>
    <?php endif; ?>
  </p>
</form>

<aside class="auth-aside" aria-label="Why we ask for a code">
  <h2>Two steps keep your tips yours</h2>
  <p>Your password shows who you are. The code we email you shows it is really you, and not someone who learned your password.</p>
  <ul>
    <li>Each code works once and expires quickly.</li>
    <li>Investigators who read a tip never see your name.</li>
    <li>Have not registered yet? Residents of Magallanes can <a href="register.php">create an account</a>.</li>
  </ul>
</aside>
</div>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script src="<?= asset('js/login.js') ?>"></script>
<?php require __DIR__ . '/php/footer.php'; ?>
