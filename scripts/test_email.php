<?php
/**
 * scripts/test_email.php
 * ------------------------------------------------------------------
 * One-off check for Checkpoint 1: confirms your SMTP credentials in
 * secure/config.php actually work, before any registration/OTP code
 * depends on them. Run from the command line:
 *
 *     php scripts/test_email.php you@example.com
 *
 * This script is NOT part of the running system — it's a setup check,
 * same as the monitoring script, never reachable from a browser.
 * ------------------------------------------------------------------
 */

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../secure/config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$to = $argv[1] ?? (defined('SMTP_FROM_EMAIL') ? SMTP_FROM_EMAIL : 'test@example.com');

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->CharSet = 'UTF-8';
    $mail->Host = SMTP_HOST;
    $mail->Port = SMTP_PORT;
    if (SMTP_USERNAME !== '') {
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_APP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    } else {
        // Mailpit: plain SMTP, no login, no encryption.
        $mail->SMTPAuth    = false;
        $mail->SMTPSecure  = '';
        $mail->SMTPAutoTLS = false;
    }

    $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
    $mail->addAddress($to);

    $mail->Subject = 'TanodTipLine — SMTP test (Checkpoint 1)';
    $mail->Body    = "This is a test email from TanodTipLine.\n\n"
                    . "If you're reading this, your SMTP configuration in "
                    . "secure/config.php works. This script does not touch "
                    . "any application table — it only proves mail delivery.\n\n"
                    . "Sent at: " . gmdate('Y-m-d H:i:s') . ' UTC';

    $mail->send();
    echo "OK — test email sent to {$to}\n";
} catch (Exception $e) {
    fwrite(STDERR, "FAILED — {$mail->ErrorInfo}\n");
    exit(1);
}