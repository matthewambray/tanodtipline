<?php
require_once __DIR__ . '/php/bootstrap.php';
require_once __DIR__ . '/php/validation.php';
require_once __DIR__ . '/php/captcha.php';
require_once __DIR__ . '/php/mailer.php';
require_once __DIR__ . '/php/otp.php';
require_once __DIR__ . '/php/auth.php';

$page_title   = 'Forgot password';
$current_page = 'forgot';

if (is_logged_in()) {
    header('Location: account.php');
    exit;
}

// "Start over" clears the flow and returns to step 1.
if (isset($_GET['restart'])) {
    unset($_SESSION['reset_flow']);
    header('Location: forgot-password.php');
    exit;
}

$error  = '';
$errors = ['question' => '', 'answer' => '', 'answer2' => ''];
$flow   = $_SESSION['reset_flow'] ?? null;
$old    = ['username' => '', 'question' => '', 'answer' => '', 'answer2' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');

    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        log_activity('CSRF_REJECTED', null, null, 'page=forgot-password');
        $error = 'Your session expired. Please refresh the page and try again.';

    } elseif (ip_block_remaining() > 0) {
        $error = 'Too many failed attempts from your network. Please try again later.';

    // ---------------- Step 1: identify the account ----------------
    } elseif ($action === 'identify') {
        $old['username'] = mb_substr(trim((string) ($_POST['username'] ?? '')), 0, 100);

        if (!verify_captcha($_POST['g-recaptcha-response'] ?? null)) {
            log_activity('CAPTCHA_FAILED', $old['username'], null, 'page=forgot-password');
            $error = 'Please complete the CAPTCHA ("I\'m not a robot") and try again.';
        } elseif ($old['username'] === '') {
            $error = 'Please enter your username.';
        } else {
            $user = find_user_by_username($old['username']);

            // Real account -> its own three questions. No such account ->
            // three made-up ones, so the next screen looks exactly the same
            // (we never say "no such user").
            $questions = $user !== null
                ? array_keys(user_question_hashes($user['id_number']))
                : [];
            if (count($questions) !== 3) {
                $questions = fake_question_ids($old['username']);
            }

            log_activity('RESET_REQUESTED', $old['username'], $user['id_number'] ?? null);

            $_SESSION['reset_flow'] = [
                'username'  => $old['username'],
                'questions' => array_map('intval', $questions),
            ];
            header('Location: forgot-password.php');
            exit;
        }

    // ---------------- Step 2: the security answer ----------------
    } elseif ($action === 'answer' && is_array($flow)) {
        $old['question'] = trim((string) ($_POST['question'] ?? ''));
        $old['answer']   = trim((string) ($_POST['answer'] ?? ''));
        $old['answer2']  = trim((string) ($_POST['answer2'] ?? ''));

        $qid = ctype_digit($old['question']) ? (int) $old['question'] : 0;

        if (!in_array($qid, $flow['questions'], true)) {
            $errors['question'] = 'Please choose one of the questions shown.';
        }
        $errors['answer'] = validate_security_answer($old['answer']) ?? '';
        if ($errors['answer'] === '' && $old['answer'] !== $old['answer2']) {
            // They must match BEFORE anything is checked (10, step 2).
            $errors['answer2'] = 'Answers do not match.';
        }

        if ($errors['question'] === '' && $errors['answer'] === '' && $errors['answer2'] === '') {
            $state = get_lock_state($flow['username']);

            if ($state['remaining'] > 0) {
                $error = 'Too many failed attempts. Please wait before trying again.';
            } else {
                $user = $state['user'];

                // Same work for a real and a made-up account.
                $hashes = $user !== null ? user_question_hashes($user['id_number']) : [];
                $hash   = $hashes[$qid] ?? DUMMY_PASSWORD_HASH;
                $ok     = password_verify(mb_strtolower($old['answer']), $hash) && $user !== null && isset($hashes[$qid]);

                if ($ok) {
                    // Step 4: reset OTP. Step 5 happens in verify-otp.php.
                    session_regenerate_id(true);
                    $_SESSION['otp_pending'] = ['user_id' => $user['id_number'], 'purpose' => 'reset'];
                    try {
                        deliver_otp($user['id_number'], $user['username'], $user['email'], 'reset');
                    } catch (Throwable $e) {
                        log_error('Could not issue reset OTP: ' . $e->getMessage());
                    }
                    header('Location: verify-otp.php');
                    exit;
                }

                // A wrong answer counts toward the SAME lockout as log-in (10, step 3).
                record_login_failure($flow['username'], $user, 'reset');
                $error = 'Incorrect answer.';
            }
        }
    }
}

$flow = $_SESSION['reset_flow'] ?? null;

$lockRemaining = 0;
if (is_array($flow)) {
    $lockRemaining = get_lock_state($flow['username'])['remaining'];
}
if (ip_block_remaining() > 0 && $error === '') {
    $error = 'Too many failed attempts from your network. Please try again later.';
}
$locked = $lockRemaining > 0;

require __DIR__ . '/php/header.php';
?>

<h1 class="page-title">Forgot password</h1>

<?php if ($error !== ''): ?><div class="general-error"><?= h($error) ?></div><?php endif; ?>

<?php if ($locked): ?>
  <div class="lock-banner" id="lock-banner" data-redirect="forgot-password.php" data-lock-seconds="<?= (int) $lockRemaining ?>">
    Too many failed attempts. You can try again in
    <strong id="lock-countdown"><?= (int) $lockRemaining ?></strong> seconds.
  </div>
<?php endif; ?>

<?php if (!is_array($flow)): ?>

  <p class="page-subtitle">Enter your username. We will ask you one of your security questions, then email you a code.</p>

  <form method="post" action="forgot-password.php" novalidate class="card form-narrow">
    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
    <input type="hidden" name="action" value="identify">

    <div class="field">
      <label for="username">Username <span class="required-mark">*</span></label>
      <input type="text" id="username" name="username" maxlength="<?= (int) MAX_USERNAME_LEN ?>" autocomplete="username" placeholder="Your username"
             value="<?= h($old['username']) ?>">
    </div>

    <div class="field"><?= captcha_widget_html() ?></div>

    <button type="submit" class="btn btn-primary">Continue</button>
    <p class="alt-line"><a href="login.php">Back to Log-in</a></p>
  </form>

  <script src="https://www.google.com/recaptcha/api.js" async defer></script>

<?php else: ?>

  <p class="page-subtitle">Answer one of your security questions to continue.</p>

  <form method="post" action="forgot-password.php" novalidate class="card form-narrow">
    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
    <input type="hidden" name="action" value="answer">

    <fieldset class="field question-choice">
      <legend>Choose the following question <span class="required-mark">*</span></legend>
      <?php foreach ($flow['questions'] as $qid): ?>
        <label class="radio-row">
          <input type="radio" name="question" value="<?= (int) $qid ?>" <?= $old['question'] === (string) $qid ? 'checked' : '' ?>>
          <span><?= h(SECURITY_QUESTION_BANK[$qid] ?? '') ?></span>
        </label>
      <?php endforeach; ?>
      <span class="error-msg<?= $errors['question'] !== '' ? ' show' : '' ?>"><?= h($errors['question']) ?></span>
    </fieldset>

    <div class="field">
      <label for="answer">Your Answer <span class="required-mark">*</span></label>
      <input type="text" id="answer" name="answer" maxlength="50" autocomplete="off" placeholder="Type your answer" value="<?= h($old['answer']) ?>"
             class="<?= $errors['answer'] !== '' ? 'field-invalid' : '' ?>">
      <span class="error-msg<?= $errors['answer'] !== '' ? ' show' : '' ?>"><?= h($errors['answer']) ?></span>
    </div>

    <div class="field">
      <label for="answer2">Re-enter Answer <span class="required-mark">*</span></label>
      <input type="text" id="answer2" name="answer2" maxlength="50" autocomplete="off" placeholder="Type it again" value="<?= h($old['answer2']) ?>"
             class="<?= $errors['answer2'] !== '' ? 'field-invalid' : '' ?>">
      <span class="error-msg<?= $errors['answer2'] !== '' ? ' show' : '' ?>"><?= h($errors['answer2']) ?></span>
    </div>

    <button type="submit" class="btn btn-primary" <?= $locked ? 'disabled' : '' ?>>Continue</button>
    <p class="alt-line"><a href="forgot-password.php?restart=1">Use a different username</a></p>
  </form>

<?php endif; ?>

<script src="<?= asset('js/login.js') ?>"></script>
<?php require __DIR__ . '/php/footer.php'; ?>
