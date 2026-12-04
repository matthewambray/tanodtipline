<?php
/**
 * public/php/otp.php
 * ------------------------------------------------------------------
 * One-time passwords (handout section 6). One table (`otps`) serves
 * all three flows — register, login, reset — through its `purpose`
 * column, so the rules below are enforced in exactly one place.
 *
 * Rules implemented here (6.2):
 *   1. 6 digits from random_int (never rand)
 *   2. stored HASHED, with purpose, expiry and an attempt counter
 *   3. expires after OTP_EXPIRY_MINUTES
 *   4. 3 wrong entries cancel the OTP — even the right code then fails
 *   5. single use; a new OTP cancels the previous one
 *   6. resend: 60 s cooldown and at most 3 resends per 15 minutes
 *
 * Time: every time value is created and compared by PHP in UTC. The
 * database only stores it. That way PHP and MySQL can never disagree
 * about "now" (see the one-clock rule in bootstrap.php).
 * ------------------------------------------------------------------
 */

declare(strict_types=1);

// Opened directly in the address bar? Pretend it does not exist (section 15).
if (basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === basename(__FILE__)) { http_response_code(404); exit('Page Not Found'); }

const OTP_PURPOSES = ['register', 'login', 'reset'];

/**
 * Rule 1: six digits, secure random, leading zeros kept ("004821").
 */
function generate_otp_code(): string
{
    return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
}

/**
 * Create a fresh OTP for a user and purpose. Rule 5: every earlier
 * still-active OTP for the same user and purpose is cancelled first,
 * so only the newest code can ever work.
 *
 * Returns the PLAIN code so the caller can email it. The plain code is
 * never stored anywhere — only its hash goes into the database.
 */
function issue_otp(string $userId, string $purpose): string
{
    if (!in_array($purpose, OTP_PURPOSES, true)) {
        throw new InvalidArgumentException('Unknown OTP purpose.');
    }

    $pdo  = get_pdo();
    $code = generate_otp_code();
    $now  = time();

    $pdo->beginTransaction();
    try {
        $cancel = $pdo->prepare(
            'UPDATE otps SET is_cancelled = 1
              WHERE user_id = :uid AND purpose = :purpose AND is_used = 0 AND is_cancelled = 0'
        );
        $cancel->execute(['uid' => $userId, 'purpose' => $purpose]);

        $insert = $pdo->prepare(
            'INSERT INTO otps (user_id, purpose, otp_hash, expires_at, attempt_count, is_used, is_cancelled, created_at)
             VALUES (:uid, :purpose, :hash, :expires, 0, 0, 0, :created)'
        );
        $insert->execute([
            'uid'     => $userId,
            'purpose' => $purpose,
            'hash'    => password_hash($code, PASSWORD_DEFAULT),
            'expires' => utc_datetime($now + OTP_EXPIRY_MINUTES * 60),
            'created' => utc_datetime($now),
        ]);

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }

    return $code;
}

/**
 * Check a code the user typed.
 *
 * Returns ['ok' => bool, 'reason' => string, 'attempts_left' => int]
 *   reason: 'ok' | 'wrong' | 'expired' | 'cancelled' | 'none'
 *
 * 'cancelled' covers "already used", "replaced by a newer code" and
 * "cancelled after 3 wrong entries" — to the user they all mean the
 * same thing: ask for a new code.
 */
function verify_otp(string $userId, string $purpose, string $submittedCode): array
{
    $pdo = get_pdo();
    $now = time();

    $find = $pdo->prepare(
        'SELECT id, otp_hash, expires_at FROM otps
          WHERE user_id = :uid AND purpose = :purpose AND is_used = 0 AND is_cancelled = 0
          ORDER BY id DESC LIMIT 1'
    );
    $find->execute(['uid' => $userId, 'purpose' => $purpose]);
    $row = $find->fetch();

    if (!$row) {
        return ['ok' => false, 'reason' => 'none', 'attempts_left' => 0];
    }

    $otpId = (int) $row['id'];

    // Rule 3: expired codes are dead, whatever is typed.
    if (utc_to_timestamp((string) $row['expires_at']) <= $now) {
        $expire = $pdo->prepare('UPDATE otps SET is_cancelled = 1 WHERE id = :id');
        $expire->execute(['id' => $otpId]);
        return ['ok' => false, 'reason' => 'expired', 'attempts_left' => 0];
    }

    // Rule 4: take one attempt BEFORE checking the code, in a single
    // atomic UPDATE. If someone fires many guesses at once, each guess
    // still has to win a slot here, so they cannot get more than 3.
    $take = $pdo->prepare(
        'UPDATE otps SET attempt_count = attempt_count + 1
          WHERE id = :id AND is_used = 0 AND is_cancelled = 0 AND attempt_count < :max'
    );
    $take->execute(['id' => $otpId, 'max' => OTP_MAX_ATTEMPTS]);
    if ($take->rowCount() !== 1) {
        return ['ok' => false, 'reason' => 'cancelled', 'attempts_left' => 0];
    }

    $count = $pdo->prepare('SELECT attempt_count FROM otps WHERE id = :id');
    $count->execute(['id' => $otpId]);
    $attempts = (int) $count->fetchColumn();

    if (password_verify($submittedCode, (string) $row['otp_hash'])) {
        // Rule 5: single use. The WHERE makes "mark used" win only once,
        // even if the same correct code is submitted twice at the same time.
        $use = $pdo->prepare(
            'UPDATE otps SET is_used = 1 WHERE id = :id AND is_used = 0 AND is_cancelled = 0'
        );
        $use->execute(['id' => $otpId]);
        if ($use->rowCount() === 1) {
            return ['ok' => true, 'reason' => 'ok', 'attempts_left' => OTP_MAX_ATTEMPTS - $attempts];
        }
        return ['ok' => false, 'reason' => 'cancelled', 'attempts_left' => 0];
    }

    // Wrong code. Third wrong entry cancels the OTP for good.
    if ($attempts >= OTP_MAX_ATTEMPTS) {
        $cancel = $pdo->prepare('UPDATE otps SET is_cancelled = 1 WHERE id = :id');
        $cancel->execute(['id' => $otpId]);
        return ['ok' => false, 'reason' => 'cancelled', 'attempts_left' => 0];
    }

    return ['ok' => false, 'reason' => 'wrong', 'attempts_left' => OTP_MAX_ATTEMPTS - $attempts];
}

/**
 * Rule 6: may a NEW code be sent right now?
 *
 * Counts every code created for this user and purpose in the last
 * 15 minutes (the first send counts too). The first send plus 3 resends
 * is 4 codes, so a 5th inside the window is refused. Separately, at
 * least 60 seconds must pass since the latest code.
 *
 * Returns ['allowed' => bool, 'wait_seconds' => int].
 */
function can_resend_otp(string $userId, string $purpose): array
{
    $pdo = get_pdo();
    $now = time();

    $windowStart = $now - OTP_RESEND_WINDOW_MINUTES * 60;
    $stmt = $pdo->prepare(
        'SELECT created_at FROM otps
          WHERE user_id = :uid AND purpose = :purpose AND created_at >= :since
          ORDER BY id DESC'
    );
    $stmt->execute([
        'uid'     => $userId,
        'purpose' => $purpose,
        'since'   => utc_datetime($windowStart),
    ]);
    $times = array_map('utc_to_timestamp', $stmt->fetchAll(PDO::FETCH_COLUMN));

    if ($times === []) {
        return ['allowed' => true, 'wait_seconds' => 0];
    }

    $wait = 0;

    // 60-second cooldown since the newest code.
    $cooldownEnds = $times[0] + OTP_RESEND_COOLDOWN_SECONDS;
    if ($cooldownEnds > $now) {
        $wait = $cooldownEnds - $now;
    }

    // Max resends per window: wait until the oldest code leaves the window.
    if (count($times) >= 1 + OTP_MAX_RESENDS) {
        $oldest = $times[count($times) - 1];
        $wait = max($wait, ($oldest + OTP_RESEND_WINDOW_MINUTES * 60) - $now);
    }

    return ['allowed' => $wait <= 0, 'wait_seconds' => max(0, $wait)];
}

/**
 * Issue a new OTP, email it, and log it. Used by registration, resend,
 * and (later) log-in and forgot-password, so the "issue + mail + log"
 * sequence is written once.
 *
 * Returns true when the email was handed to the mail server. When it
 * wasn't, the OTP still exists (so the user can press Resend), and the
 * log row says the delivery failed.
 */
function deliver_otp(string $userId, string $username, string $email, string $purpose): bool
{
    $code = issue_otp($userId, $purpose);

    $sent = send_otp_email($email, $purpose, $code, time() + OTP_EXPIRY_MINUTES * 60);

    log_activity(
        'OTP_SENT',
        $username,
        $userId,
        'purpose=' . $purpose . ($sent ? '' : '; delivery=failed')
    );

    return $sent;
}
