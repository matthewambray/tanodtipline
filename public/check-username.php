<?php
/**
 * public/check-username.php
 * ------------------------------------------------------------------
 * Live "is this username taken?" check for the registration form
 * (handout 4.9). Returns JSON: {"status":"available"|"taken"|"invalid"}.
 *
 * It only ever reads one yes/no fact, uses a prepared statement, and
 * checks the format first so junk never reaches the database. The
 * register page runs the same uniqueness check again on submit — this
 * endpoint is a convenience for the user, not a security control.
 * ------------------------------------------------------------------
 */

require_once __DIR__ . '/php/bootstrap.php';
require_once __DIR__ . '/php/validation.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$username = trim((string) ($_GET['u'] ?? ''));

if (validate_username_format($username) !== null) {
    echo json_encode(['status' => 'invalid']);
    exit;
}

try {
    $stmt = get_pdo()->prepare('SELECT 1 FROM users WHERE username = :u LIMIT 1');
    $stmt->execute(['u' => $username]);
    echo json_encode(['status' => $stmt->fetch() ? 'taken' : 'available']);
} catch (PDOException $e) {
    log_error('Username check failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error']);
}
