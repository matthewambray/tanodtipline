<?php
// The dashboard's 60-second refresh. It must not count as user activity,
// or an admin who walks away would never be timed out.
define('SKIP_ACTIVITY_TOUCH', true);

require_once __DIR__ . '/php/bootstrap.php';
require_once __DIR__ . '/php/dashboard_data.php';

// Admin only (13.3). Anyone else — logged out, or a normal user — gets an
// EMPTY response: no JSON, no hint of what this address is.
if (!is_logged_in()) {
    http_response_code(401);
    exit;
}
if (!current_user_is_admin()) {
    log_activity('ADMIN_ACCESS_DENIED', $_SESSION['username'] ?? null, current_user_id(), 'page=dashboard-data');
    http_response_code(403);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode(
    dashboard_snapshot(get_pdo(), time(), dashboard_parse_filters($_GET)),
    JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
);
