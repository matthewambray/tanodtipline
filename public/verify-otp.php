<?php
require_once __DIR__ . '/php/bootstrap.php';
require_once __DIR__ . '/php/mailer.php';
require_once __DIR__ . '/php/otp.php';
require_once __DIR__ . '/php/auth.php';

$page_title   = 'Enter your code';
$current_page = '';

// ---- The OTP step cannot be skipped (6.2 rule 7) ----
// The only way onto this page is through register, log-in or forgot-password,
// each of which stores "this browser is waiting for a code" in the SERVER-side
// session. Typing the URL directly has no such note, so the visitor is sent away.
$pending = $_SESSION['otp_pending'] ?? null;
$purpose = is_array($pending) ? (string) ($pending['purpose'] ?? '') : '';

if (!is_array($pending) || empty($pending['user_id']) || !in_array($purpose, OTP_PURPOSES, true)) {
    header('Location: ' . (is_logged_in() ? 'account.php' : 'login.php'));
    exit;
}

$userId = (string) $pending['user_id'];

$stmt = get_pdo()->prepare('SELECT id_number, username, email, role, is_verified, first_name FROM users WHERE id_number = :id LIMIT 1');
$stmt->execute(['id' => $userId]);
$user = $stmt->fetch();

if (!$user) {
    unset($_SESSION['otp_pending']);
    header('Location: login.php');
    exit;
}

$titles = [
    'register' => 'Verify your account',
    'login'    => 'Your log-in code',
    'reset'    => 'Password reset code',
];
$page_title = $titles[$purpose];

$error    = '';
$notice   = '';
$verified = false; // register only: show the "verified" panel

if ($purpose === 'register' && (int) $user['is_verified'] === 1) {
    unset($_SESSION['otp_pending']);
    $verified = true;
    $notice   = 'This account is already verified.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        log_activity('CSRF_REJECTED', $user['username'], $userId, 'page=verify-otp');
        $error = 'Your session expired. Please refresh the page and try again.';

    } elseif (($_POST['action'] ?? '') === 'verify') {
        $code = trim((string) ($_POST['otp_code'] ?? ''));

        if (!preg_match('/^\d{6}$/', $code)) {
            $error = 'Enter the 6-digit code from your email.';
        } else {
            $result = verify_otp($userId, $purpose, $code);

            if ($result['ok']) {
                unset($_SESSION['otp_pending']); // one code, one use

                if ($purpose === 'register') {
                    $mark = get_pdo()->prepare('UPDATE users SET is_verified = 1 WHERE id_number = :id');
                    $mark->execute(['id' => $userId]);
                    log_activity('ACCOUNT_VERIFIED', $user['username'], $userId);
                    session_regenerate_id(true);
                    $verified = true;

                } elseif ($purpose === 'login') {
                    // Password AND OTP are both correct: only now does a session exist.
                    reset_failures($userId);
                    start_login_session($user);
                    log_activity('LOGIN_SUCCESS', $user['username'], $userId);
                    header('Location: ' . ($user['role'] === 'admin' ? 'dashboard.php' : 'account.php'));
                    exit;

                } else { // reset
                    // Steps 1-5 are done: record that, on the server, for the
                    // Change Password page to check (see grant_password_reset()).
                    session_regenerate_id(true);
                    grant_password_reset($userId);
                    unset($_SESSION['reset_flow']);
                    header('Location: change-password.php');
                    exit;
                }
            } else {
                log_activity('OTP_FAILED', $user['username'], $userId, 'purpose=' . $purpose . '; reason=' . $result['reason']);

                switch ($result['reason']) {
                    case 'wrong':
                        $left  = $result['attempts_left'];
                        $error = 'Incorrect code. You have ' . $left . ' attempt' . ($left === 1 ? '' : 's') . ' left.';
                        break;
                    case 'expired':
                        $error = 'This code has expired. Request a new one.';
                        break;
                    case 'cancelled':
                        $error = 'This code can no longer be used (too many wrong entries, already used, or replaced). Request a new one.';
                        break;
                    default:
                        $error = 'There is no active code. Request a new one.';
                }
            }
        }

    } elseif (($_POST['action'] ?? '') === 'resend') {
        $status = can_resend_otp($userId, $purpose);

        if (!$status['allowed']) {
            $error = 'Please wait before requesting another code.';
        } else {
            try {
                $sent = deliver_otp($userId, $user['username'], $user['email'], $purpose);
                if ($sent) {
                    $notice = 'A new code was sent. The previous code no longer works.';
                } else {
                    $error = 'We could not send the email right now. Please try Resend again in a moment.';
                }
            } catch (Throwable $e) {
                log_error('Resend OTP failed: ' . $e->getMessage());
                $error = 'Something went wrong. Please try again.';
            }
        }
    }
}

// Seconds the Resend button must stay disabled (the server enforces this too).
$waitSeconds = $verified ? 0 : can_resend_otp($userId, $purpose)['wait_seconds'];

// j***@example.com — show where the code went without printing the whole address.
$email  = (string) $user['email'];
$at     = strrpos($email, '@');
$masked = $at === false ? '' : mb_substr($email, 0, 1) . '***' . substr($email, $at);

require __DIR__ . '/php/header.php';
?>

<h1 class="page-title"><?= h($titles[$purpose]) ?></h1>

<?php if ($verified): ?>
  <div class="card">
    <div class="general-success"><?= h($notice !== '' ? $notice : 'Your account is verified. You can now log in.') ?></div>
    <p><a href="login.php" class="btn btn-primary">Go to Log-in</a></p>
  </div>
<?php else: ?>

  <p class="page-subtitle">
    We sent a 6-digit code to <strong><?= h($masked) ?></strong>. It expires in
    <?= (int) OTP_EXPIRY_MINUTES ?> minutes.
    <?php if ($purpose === 'register'): ?>Until you enter it, the account cannot log in.<?php endif; ?>
  </p>

  <?php if ($error !== ''): ?><div class="general-error"><?= h($error) ?></div><?php endif; ?>
  <?php if ($notice !== ''): ?><div class="general-success"><?= h($notice) ?></div><?php endif; ?>

  <div class="card">
    <form method="post" action="verify-otp.php" novalidate>
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
      <input type="hidden" name="action" value="verify">

      <div class="field">
        <label for="otp_code">Verification code <span class="required-mark">*</span></label>
        <input type="text" id="otp_code" name="otp_code" class="otp-input" inputmode="numeric"
               maxlength="6" autocomplete="one-time-code" placeholder="000000" required>
        <div class="hint">Three wrong entries cancel the code, and you will need to request a new one.</div>
      </div>

      <button type="submit" class="btn btn-primary">Verify</button>
    </form>
  </div>

  <div class="card">
    <h2>Didn't get the code?</h2>
    <p>You can request a new one every <?= (int) OTP_RESEND_COOLDOWN_SECONDS ?> seconds, up to <?= (int) OTP_MAX_RESENDS ?> times per
       <?= (int) OTP_RESEND_WINDOW_MINUTES ?> minutes. A new code cancels the old one.</p>
    <form method="post" action="verify-otp.php">
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
      <input type="hidden" name="action" value="resend">
      <button type="submit" id="resend-btn" class="btn btn-secondary"
              data-wait-seconds="<?= (int) $waitSeconds ?>" <?= $waitSeconds > 0 ? 'disabled' : '' ?>>Resend OTP</button>
    </form>
  </div>

<?php endif; ?>

<script src="<?= asset('js/otp.js') ?>"></script>
<?php require __DIR__ . '/php/footer.php'; ?>
