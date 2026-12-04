<?php
require_once __DIR__ . '/php/bootstrap.php';

// Called by the "Stay logged in" button. bootstrap.php has already
// refreshed last_activity for this request (that is what keeps the
// session alive); a visitor with no session simply gets a 401.
header('Content-Type: application/json; charset=utf-8');

if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(['ok' => false]);
    exit;
}

echo json_encode(['ok' => true, 'remaining' => IDLE_TIMEOUT_SECONDS]);
