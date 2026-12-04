<?php
require_once __DIR__ . '/php/bootstrap.php';

// Log-out ends the session on the SERVER (not just in the browser):
// the session data is wiped, the cookie is deleted, and the session
// is destroyed. The Back button then finds nothing — protected pages
// are sent with "no-store", so the browser must ask the server again,
// and the server no longer knows this visitor.
// idle.js sends ?reason=idle when its countdown reaches zero. That only changes
// the message shown on the home page; you are logged out either way.
$idle = (($_GET['reason'] ?? '') === 'idle');

if (is_logged_in()) {
    if ($idle) {
        log_activity('SESSION_TIMEOUT', $_SESSION['username'] ?? null, current_user_id(), 'reason=idle');
    } else {
        log_activity('LOGOUT', $_SESSION['username'] ?? null, current_user_id());
    }
}
destroy_session();

if ($idle) {
    $_SESSION['flash'] = idle_logout_message();
    header('Location: index.php');
} else {
    header('Location: index.php');
}
exit;
