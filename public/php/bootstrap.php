<?php
/**
 * public/php/bootstrap.php
 * ------------------------------------------------------------------
 * Required at the top of EVERY page in public/. Sets security
 * headers, starts a hardened session, loads secrets + seed values,
 * and provides the shared helpers every page needs: get_pdo(),
 * h() (XSS escaping), csrf_token()/csrf_check(), log_activity(),
 * and the login/admin guards.
 * ------------------------------------------------------------------
 */

declare(strict_types=1);

// ---- Protection 12: security headers on every page ----
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');

// ---- Secrets (outside the web root) + non-secret seed constants ----
require_once __DIR__ . '/../../secure/config.php';
require_once __DIR__ . '/seed.php';

// ---- Protection 6: hardened session cookie ----
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        // 'cookie_secure' => true, // turn on once served over HTTPS
    ]);
}

/**
 * PDO connection, created once per request.
 */
function get_pdo(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // protection 1: real prepared statements, not PHP-side string building
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Protection 10: never show a real DB error to the user.
            log_error('DB connection failed: ' . $e->getMessage());
            http_response_code(500);
            exit('Service temporarily unavailable. Please try again later.');
        }
    }

    return $pdo;
}

/**
 * Protection 10: real errors go to a log file outside the web root,
 * never to the screen.
 */
function log_error(string $message): void
{
    $line = '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;
    error_log($line, 3, ERROR_LOG_PATH);
}

/**
 * Protection 2: escape everything before it touches the page.
 */
function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Protection 3: one CSRF token per session, checked on every POST.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_check(?string $submitted): bool
{
    return is_string($submitted)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $submitted);
}

function current_user_id(): ?string
{
    return $_SESSION['user_id'] ?? null;
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function is_admin(): bool
{
    return is_logged_in() && (($_SESSION['role'] ?? '') === 'admin');
}

/**
 * Every protected page calls this before showing anything.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * The dashboard (Checkpoint 4) will call this. A non-admin who is
 * logged in gets "Access denied" and the attempt is logged, per
 * section 13.1 — never a redirect that reveals the page exists.
 */
function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        log_activity('ADMIN_ACCESS_DENIED', $_SESSION['username'] ?? null, current_user_id());
        http_response_code(403);
        header('Content-Type: text/plain');
        exit('Access denied.');
    }
}

/**
 * Protection 9: append-only activity log (section 13.4). Every
 * write here is an INSERT — nothing in this codebase should ever
 * UPDATE or DELETE a row in activity_log.
 */
function log_activity(
    string $eventType,
    ?string $usernameTyped = null,
    ?string $userId = null,
    ?string $details = null
): void {
    try {
        $pdo = get_pdo();
        $stmt = $pdo->prepare(
            'INSERT INTO activity_log (event_type, username_typed, user_id, ip_address, user_agent, details)
             VALUES (:event_type, :username_typed, :user_id, :ip, :ua, :details)'
        );
        $stmt->execute([
            'event_type'     => $eventType,
            'username_typed' => $usernameTyped,
            'user_id'        => $userId,
            'ip'             => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'ua'             => substr($_SERVER['HTTP_USER_AGENT'] ?? 'unknown', 0, 255),
            'details'        => $details,
        ]);
    } catch (PDOException $e) {
        // Logging must never crash the page that triggered it.
        log_error('Activity log insert failed: ' . $e->getMessage());
    }
}