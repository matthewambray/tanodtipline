<?php
/**
 * public/php/auth.php
 * ------------------------------------------------------------------
 * Everything about "who may get in": the progressive lockout, IP
 * blocking, the security-alert emails, password history, and the
 * single-use permission to open Change Password.
 *
 * THE KEY IDEA — one rule for real and made-up usernames
 * ------------------------------------------------------------------
 * If a made-up username never got locked but a real one did, an
 * attacker could tell the two apart (username enumeration, protection
 * 4). So the lockout is worked out the same way for both:
 *   - real account  -> the counter on its users row
 *   - unknown name  -> the number of LOGIN_FAILED rows logged for that
 *                      exact typed name
 * Either way: 3, 6, 9 failures lock for the tier time, and the screen
 * the attacker sees is identical.
 * ------------------------------------------------------------------
 */

declare(strict_types=1);

// Opened directly in the address bar? Pretend it does not exist (section 15).
if (basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === basename(__FILE__)) { http_response_code(404); exit('Page Not Found'); }

// A real bcrypt hash of a throw-away string. When the username does not
// exist we still run password_verify() against this, so a wrong username
// takes about as long as a wrong password (no timing clue).
const DUMMY_PASSWORD_HASH = '$2y$10$qqd3c/eJDdhpOYxNNfZD9utWuwoJajMhpmD7xr0f0yb46ghoXyrge';

const IP_BLOCK_MINUTES        = 10;   // how long a blocked IP stays blocked
const IP_BLOCK_WINDOW_MINUTES = 10;   // failures are counted over this window
const RESET_GRANT_MINUTES     = 15;   // how long a verified reset stays usable

// ------------------------------------------------------------------
// Users
// ------------------------------------------------------------------

function find_user_by_username(string $username): ?array
{
    $stmt = get_pdo()->prepare(
        'SELECT id_number, username, email, password_hash, role, is_verified,
                failed_login_count, locked_until, first_name
           FROM users WHERE username = :u LIMIT 1'
    );
    $stmt->execute(['u' => $username]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function lockout_seconds_for_tier(int $tier): int
{
    return match (true) {
        $tier <= 1 => LOCKOUT_TIER_1_SECONDS,
        $tier === 2 => LOCKOUT_TIER_2_SECONDS,
        default     => LOCKOUT_TIER_3_SECONDS,
    };
}

// ------------------------------------------------------------------
// Lockout (8.3) — lives on the server
// ------------------------------------------------------------------

/**
 * Consecutive failures and remaining lock time for a typed username.
 * Returns ['failures' => int, 'remaining' => int seconds, 'user' => ?array].
 */
function get_lock_state(string $typedUsername): array
{
    $typedUsername = mb_substr(trim($typedUsername), 0, 100);
    $user = find_user_by_username($typedUsername);
    $now  = time();

    if ($user !== null) {
        $failures  = (int) $user['failed_login_count'];
        $remaining = 0;
        if ($user['locked_until'] !== null) {
            $remaining = max(0, utc_to_timestamp((string) $user['locked_until']) - $now);
        }
        return ['failures' => $failures, 'remaining' => $remaining, 'user' => $user];
    }

    // Unknown name: the log is the counter (same 3 / 6 / 9 rule).
    $stmt = get_pdo()->prepare(
        "SELECT COUNT(*) AS n, MAX(created_at) AS last_at
           FROM activity_log WHERE event_type = 'LOGIN_FAILED' AND username_typed = :u"
    );
    $stmt->execute(['u' => $typedUsername]);
    $row      = $stmt->fetch();
    $failures = (int) ($row['n'] ?? 0);
    $remaining = 0;
    if ($failures > 0 && $failures % 3 === 0 && !empty($row['last_at'])) {
        $tier      = min(intdiv($failures, 3), 3);
        $remaining = max(0, utc_to_timestamp((string) $row['last_at']) + lockout_seconds_for_tier($tier) - $now);
    }
    return ['failures' => $failures, 'remaining' => $remaining, 'user' => null];
}

/**
 * Record one failed attempt (wrong password, or wrong reset answer).
 * Always logs LOGIN_FAILED with the username exactly as typed. For a
 * real account it also bumps the counter, applies the lock at 3 / 6 / 9,
 * and emails the owner once per tier. Then it checks the IP threshold.
 */
function record_login_failure(string $typedUsername, ?array $user, string $context = 'login'): void
{
    $pdo = get_pdo();

    log_activity('LOGIN_FAILED', $typedUsername, $user['id_number'] ?? null, $context === 'login' ? null : 'context=' . $context);

    if ($user !== null) {
        $bump = $pdo->prepare('UPDATE users SET failed_login_count = failed_login_count + 1 WHERE id_number = :id');
        $bump->execute(['id' => $user['id_number']]);

        $read = $pdo->prepare('SELECT failed_login_count FROM users WHERE id_number = :id');
        $read->execute(['id' => $user['id_number']]);
        $count = (int) $read->fetchColumn();

        if ($count % 3 === 0) {
            $tier = min(intdiv($count, 3), 3);
            $lock = $pdo->prepare('UPDATE users SET locked_until = :until WHERE id_number = :id');
            $lock->execute([
                'until' => utc_datetime(time() + lockout_seconds_for_tier($tier)),
                'id'    => $user['id_number'],
            ]);
            log_activity('LOCKOUT_TIER_' . $tier, $user['username'], $user['id_number'], 'failures=' . $count);

            // Alert once per tier (at 3, 6 and 9) — never once per attempt (9.1).
            if ($count <= 9) {
                send_lockout_alert($user, $count);
            }
        }
    }

    block_ip_if_needed();
}

/**
 * A successful log-in (password AND OTP) resets the counter (8.3).
 */
function reset_failures(string $userId): void
{
    $stmt = get_pdo()->prepare('UPDATE users SET failed_login_count = 0, locked_until = NULL WHERE id_number = :id');
    $stmt->execute(['id' => $userId]);
}

// ------------------------------------------------------------------
// IP blocking (protection 5)
// ------------------------------------------------------------------

/** Seconds left on a block for this visitor's IP; 0 when not blocked. */
function ip_block_remaining(): int
{
    $stmt = get_pdo()->prepare('SELECT blocked_until FROM ip_blocks WHERE ip_address = :ip LIMIT 1');
    $stmt->execute(['ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown']);
    $until = $stmt->fetchColumn();
    return $until === false ? 0 : max(0, utc_to_timestamp((string) $until) - time());
}

/**
 * Too many failures from ONE address, across ANY usernames, inside the
 * window -> block that address.
 */
function block_ip_if_needed(): void
{
    $pdo = get_pdo();
    $ip  = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    if (ip_block_remaining() > 0) {
        return; // already blocked; do not log it again
    }

    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM activity_log
          WHERE event_type = 'LOGIN_FAILED' AND ip_address = :ip AND created_at >= :since"
    );
    $stmt->execute([
        'ip'    => $ip,
        'since' => utc_datetime(time() - IP_BLOCK_WINDOW_MINUTES * 60),
    ]);
    $failures = (int) $stmt->fetchColumn();

    if ($failures < IP_BLOCK_THRESHOLD) {
        return;
    }

    $until  = utc_datetime(time() + IP_BLOCK_MINUTES * 60);
    $exists = $pdo->prepare('SELECT id FROM ip_blocks WHERE ip_address = :ip LIMIT 1');
    $exists->execute(['ip' => $ip]);
    if ($exists->fetch()) {
        $upd = $pdo->prepare('UPDATE ip_blocks SET blocked_until = :until, reason = :r WHERE ip_address = :ip');
        $upd->execute(['until' => $until, 'r' => 'failures=' . $failures, 'ip' => $ip]);
    } else {
        $ins = $pdo->prepare('INSERT INTO ip_blocks (ip_address, blocked_until, reason) VALUES (:ip, :until, :r)');
        $ins->execute(['ip' => $ip, 'until' => $until, 'r' => 'failures=' . $failures]);
    }
    log_activity('IP_BLOCKED', null, null, 'failures=' . $failures . ' in ' . IP_BLOCK_WINDOW_MINUTES . ' min');
}

// ------------------------------------------------------------------
// Security alert emails (section 9)
// ------------------------------------------------------------------

function app_base_url(): string
{
    return rtrim(defined('APP_BASE_URL') ? APP_BASE_URL : 'http://localhost/tanodtipline', '/');
}

/**
 * "Failed sign-in attempts on your account". Tells the owner how many
 * failures, when (Philippine time), from which IP and browser, and what
 * to do. It NEVER contains the password that was tried, or the real one.
 */
function send_lockout_alert(array $user, int $failureCount): void
{
    $body = "TanodTipLine — Failed sign-in attempts on your account\n\n"
          . "Hello {$user['first_name']},\n\n"
          . "There were {$failureCount} failed sign-in attempts on your account ({$user['username']}).\n\n"
          . 'When:    ' . format_pht(time()) . "\n"
          . 'IP:      ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "\n"
          . 'Browser: ' . substr($_SERVER['HTTP_USER_AGENT'] ?? 'unknown', 0, 200) . "\n\n"
          . "If this was not you, reset your password now:\n"
          . app_base_url() . "/forgot-password.php\n";

    $sent = send_mail($user['email'], 'TanodTipLine — Failed sign-in attempts on your account', $body);
    log_activity('ALERT_EMAIL_SENT', $user['username'], $user['id_number'],
        'type=lockout; failures=' . $failureCount . ($sent ? '' : '; delivery=failed'));
}

function send_password_changed_alert(array $user): void
{
    $body = "TanodTipLine — Your password was changed\n\n"
          . "Hello {$user['first_name']},\n\n"
          . "The password for your account ({$user['username']}) was just changed.\n\n"
          . 'When:    ' . format_pht(time()) . "\n"
          . 'IP:      ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "\n"
          . 'Browser: ' . substr($_SERVER['HTTP_USER_AGENT'] ?? 'unknown', 0, 200) . "\n\n"
          . "If this was not you, reset your password now:\n"
          . app_base_url() . "/forgot-password.php\n";

    $sent = send_mail($user['email'], 'TanodTipLine — Your password was changed', $body);
    log_activity('ALERT_EMAIL_SENT', $user['username'], $user['id_number'],
        'type=password_changed' . ($sent ? '' : '; delivery=failed'));
}

// ------------------------------------------------------------------
// Sessions
// ------------------------------------------------------------------

/**
 * The ONLY place a log-in session is created, and only after password
 * AND OTP both passed. Protection 6: a brand-new session ID is issued
 * (session fixation defence).
 */
function start_login_session(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id']       = $user['id_number'];
    $_SESSION['username']      = $user['username'];
    $_SESSION['role']          = $user['role'];
    $_SESSION['last_activity'] = time();
    unset($_SESSION['csrf_token']); // new session, new token
}

// ------------------------------------------------------------------
// Forgot Password -> Change Password hand-over (the "Your Call" in section 10)
// ------------------------------------------------------------------

/**
 * How does the server remember that steps 1-5 were completed? A grant
 * stored in the SERVER-side session, created only at the moment the reset
 * OTP is accepted. Nothing in the URL or in a form field says "allowed",
 * so nobody can type or forge their way to change-password.php. It
 * expires, and it is destroyed the moment the password is changed
 * (single use).
 */
function grant_password_reset(string $userId): void
{
    $_SESSION['reset_grant'] = ['user_id' => $userId, 'expires' => time() + RESET_GRANT_MINUTES * 60];
}

function current_reset_grant(): ?string
{
    $g = $_SESSION['reset_grant'] ?? null;
    if (!is_array($g) || empty($g['user_id']) || (int) ($g['expires'] ?? 0) < time()) {
        unset($_SESSION['reset_grant']);
        return null;
    }
    return (string) $g['user_id'];
}

function consume_reset_grant(): void
{
    unset($_SESSION['reset_grant']);
}

// ------------------------------------------------------------------
// Password history (protection 7, section 11)
// ------------------------------------------------------------------

/** True if $newPassword matches the current password or any of the last 3. */
function password_recently_used(string $userId, string $newPassword): bool
{
    $pdo = get_pdo();

    $cur = $pdo->prepare('SELECT password_hash FROM users WHERE id_number = :id');
    $cur->execute(['id' => $userId]);
    $hashes = [(string) $cur->fetchColumn()];

    $hist = $pdo->prepare('SELECT password_hash FROM password_history WHERE user_id = :id ORDER BY id DESC LIMIT 3');
    $hist->execute(['id' => $userId]);
    foreach ($hist->fetchAll(PDO::FETCH_COLUMN) as $h) {
        $hashes[] = (string) $h;
    }

    foreach ($hashes as $hash) {
        if ($hash !== '' && password_verify($newPassword, $hash)) {
            return true;
        }
    }
    return false;
}

/**
 * Save the new (hashed) password, remember it in the history, keep only
 * the latest 3 history rows, and clear any lockout.
 */
function change_user_password(string $userId, string $newPassword): void
{
    $pdo  = get_pdo();
    $hash = password_hash($newPassword, PASSWORD_DEFAULT);

    $pdo->beginTransaction();
    try {
        $upd = $pdo->prepare(
            'UPDATE users SET password_hash = :h, failed_login_count = 0, locked_until = NULL WHERE id_number = :id'
        );
        $upd->execute(['h' => $hash, 'id' => $userId]);

        $ins = $pdo->prepare('INSERT INTO password_history (user_id, password_hash, created_at) VALUES (:id, :h, :t)');
        $ins->execute(['id' => $userId, 'h' => $hash, 't' => utc_datetime()]);

        $keep = $pdo->prepare('SELECT id FROM password_history WHERE user_id = :id ORDER BY id DESC LIMIT 3');
        $keep->execute(['id' => $userId]);
        $keepIds = array_map('intval', $keep->fetchAll(PDO::FETCH_COLUMN));
        if ($keepIds !== []) {
            $marks = implode(',', array_fill(0, count($keepIds), '?'));
            $del = $pdo->prepare("DELETE FROM password_history WHERE user_id = ? AND id NOT IN ($marks)");
            $del->execute(array_merge([$userId], $keepIds));
        }

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

// ------------------------------------------------------------------
// Forgot Password helpers
// ------------------------------------------------------------------

/**
 * For a username that does not exist (or is unverified) we still show
 * three questions, so the screen looks the same. They are picked from
 * the typed name itself, so the same name always gets the same three.
 *
 * @return int[] three different question numbers, ascending
 */
function fake_question_ids(string $typedUsername): array
{
    $ids = array_keys(SECURITY_QUESTION_BANK);
    usort($ids, fn($a, $b) => strcmp(md5(strtolower($typedUsername) . '|' . $a), md5(strtolower($typedUsername) . '|' . $b)));
    $pick = array_slice($ids, 0, 3);
    sort($pick);
    return $pick;
}

/** @return array<int,string> question_id => answer_hash for a real user */
function user_question_hashes(string $userId): array
{
    $stmt = get_pdo()->prepare('SELECT question_id, answer_hash FROM security_answers WHERE user_id = :id ORDER BY question_id');
    $stmt->execute(['id' => $userId]);
    $out = [];
    foreach ($stmt->fetchAll() as $row) {
        $out[(int) $row['question_id']] = (string) $row['answer_hash'];
    }
    return $out;
}
