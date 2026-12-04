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

// Opened directly in the address bar? Pretend it does not exist (section 15).
if (basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === basename(__FILE__)) { http_response_code(404); exit('Page Not Found'); }

// ---- One clock rule: everything is stored and compared in UTC ----
// PHP and MySQL each have their own idea of "now" and their own time
// zone. If one writes a time and the other compares it, they can
// disagree by hours (this broke the OTP resend limiter once). So PHP
// runs in UTC, the database session is forced to UTC below, and times
// are only converted to Philippine time when shown to a person.
date_default_timezone_set('UTC');

// ---- Protection 12: security headers on every page ----
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');

// After Log-out the browser's Back button must not show a protected page
// (8.4). "no-store" tells the browser never to keep a copy, so Back has to
// ask the server again — and the server, seeing no session, refuses.
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

// ---- Secrets (outside the web root) + non-secret seed constants ----
require_once __DIR__ . '/../../secure/config.php';
require_once __DIR__ . '/seed.php';

// ---- Protection 10: users never see PHP or SQL errors ----
// Errors are switched OFF on screen and written to the log file in
// secure/ (outside the web root). The three handlers below catch the
// rest: an uncaught exception, a warning or notice, and a fatal error.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', ERROR_LOG_PATH);

function show_generic_error(): void
{
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=UTF-8');
    }
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Something went wrong</title></head>'
       . '<body><h1>Something went wrong</h1><p>Please try again later.</p></body></html>';
}

set_exception_handler(function (Throwable $e): void {
    error_log('[' . date('Y-m-d H:i:s') . '] Uncaught ' . get_class($e) . ': ' . $e->getMessage()
        . ' in ' . $e->getFile() . ':' . $e->getLine() . PHP_EOL, 3, ERROR_LOG_PATH);
    show_generic_error();
});

set_error_handler(function (int $severity, string $message, string $file, int $line): bool {
    error_log('[' . date('Y-m-d H:i:s') . "] PHP error {$severity}: {$message} in {$file}:{$line}" . PHP_EOL, 3, ERROR_LOG_PATH);
    return true; // handled: nothing is printed to the visitor
});

register_shutdown_function(function (): void {
    $err = error_get_last();
    if ($err !== null && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        error_log('[' . date('Y-m-d H:i:s') . "] Fatal: {$err['message']} in {$err['file']}:{$err['line']}" . PHP_EOL, 3, ERROR_LOG_PATH);
        show_generic_error();
    }
});

// ---- Protection 6: hardened session cookie ----
// HttpOnly: JavaScript cannot read the cookie (limits what XSS can steal).
// SameSite=Lax: the browser will not send it on cross-site POSTs (helps vs CSRF).
// Secure: only over HTTPS — switched on automatically when the site is served over HTTPS.
// Strict mode: PHP refuses a session ID that it did not create itself.
function session_options(): array
{
    return [
        'cookie_httponly'  => true,
        'cookie_samesite'  => 'Lax',
        'cookie_secure'    => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'use_strict_mode'  => true,
        'use_only_cookies' => true,
    ];
}

if (session_status() === PHP_SESSION_NONE) {
    session_start(session_options());
}

/**
 * Log-out and idle time-out both end here: wipe the session data, delete
 * the cookie in the browser, destroy the session on the server, then start
 * a clean one (so CSRF tokens and flash messages keep working).
 */
function destroy_session(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], (bool) $p['secure'], (bool) $p['httponly']);
    }
    session_destroy();
    session_start(session_options());
    session_regenerate_id(true);
}

/**
 * URL of a static file with its last-modified time on the end, so a browser
 * that cached an older copy fetches the new one as soon as the file changes.
 */
function asset(string $path): string
{
    return h($path) . '?v=' . (int) @filemtime(__DIR__ . '/../' . $path);
}

/** The message shown on the log-in page after an idle log-out. */
function idle_logout_message(): string
{
    return 'Your session ended because you were inactive for '
        . (IDLE_TIMEOUT_SECONDS % 60 === 0 ? (IDLE_TIMEOUT_SECONDS / 60) . ' minutes' : IDLE_TIMEOUT_SECONDS . ' seconds')
        . '. Please log in again.';
}

// ---- Protection 6: idle time-out ----
// A logged-in session that has been silent for IDLE_TIMEOUT_SECONDS is
// ended by the SERVER on its next request. (The warning pop-up in idle.js
// is only a courtesy — the server is what actually logs the user out.)
if (!empty($_SESSION['user_id'])) {
    $lastActivity = (int) ($_SESSION['last_activity'] ?? 0);
    if ($lastActivity > 0 && (time() - $lastActivity) > IDLE_TIMEOUT_SECONDS) {
        log_activity('SESSION_TIMEOUT', $_SESSION['username'] ?? null, (string) $_SESSION['user_id'], 'reason=idle');
        destroy_session();
        $_SESSION['flash'] = idle_logout_message();
    } elseif (!defined('SKIP_ACTIVITY_TOUCH')) {
        // Background polling (e.g. the dashboard's auto-refresh) defines
        // SKIP_ACTIVITY_TOUCH so it cannot keep an idle session alive.
        $_SESSION['last_activity'] = time();
    }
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
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '+00:00'", // same clock as PHP (UTC)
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

/**
 * Time helpers. Store UTC ('Y-m-d H:i:s'), show Philippine time.
 */
function utc_datetime(?int $timestamp = null): string
{
    return gmdate('Y-m-d H:i:s', $timestamp ?? time());
}

function utc_to_timestamp(string $utcDatetime): int
{
    return (int) strtotime($utcDatetime . ' UTC');
}

function format_pht(int $timestamp): string
{
    $dt = new DateTime('@' . $timestamp);
    $dt->setTimezone(new DateTimeZone('Asia/Manila'));
    return $dt->format('M j, Y g:i A') . ' PHT';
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
 * Admin-only pages call this (section 13.1). The role is read from the
 * DATABASE on every request, not trusted from the session alone, so an
 * account that stops being an admin loses access immediately.
 *
 * A logged-in non-admin gets "Access denied" and the attempt is logged
 * as ADMIN_ACCESS_DENIED. Someone not logged in is sent to log in.
 */
function current_user_is_admin(): bool
{
    if (!is_logged_in()) {
        return false;
    }
    $stmt = get_pdo()->prepare('SELECT role FROM users WHERE id_number = :id LIMIT 1');
    $stmt->execute(['id' => current_user_id()]);
    return $stmt->fetchColumn() === 'admin';
}

function require_admin(): void
{
    require_login();

    if (!current_user_is_admin()) {
        log_activity('ADMIN_ACCESS_DENIED', $_SESSION['username'] ?? null, current_user_id(), 'page=' . basename($_SERVER['SCRIPT_NAME'] ?? ''));
        http_response_code(403);
        header('Content-Type: text/plain; charset=UTF-8');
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
            'INSERT INTO activity_log (event_type, username_typed, user_id, ip_address, user_agent, details, created_at)
             VALUES (:event_type, :username_typed, :user_id, :ip, :ua, :details, :created_at)'
        );
        $stmt->execute([
            'event_type'     => $eventType,
            // Stored exactly as typed (13.4) — it is attacker-controlled text,
            // so it is escaped with h() wherever it is displayed. Only cut to
            // the column size so a very long input cannot make the insert fail.
            'username_typed' => $usernameTyped === null ? null : mb_substr($usernameTyped, 0, 100),
            'user_id'        => $userId,
            'ip'             => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'ua'             => substr($_SERVER['HTTP_USER_AGENT'] ?? 'unknown', 0, 255),
            'details'        => $details,
            'created_at'     => utc_datetime(),
        ]);
    } catch (PDOException $e) {
        // Logging must never crash the page that triggered it.
        log_error('Activity log insert failed: ' . $e->getMessage());
    }
}
