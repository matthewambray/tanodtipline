<?php
/**
 * public/php/mailer.php
 * ------------------------------------------------------------------
 * Sends email through PHPMailer. In development this talks to Mailpit,
 * a local inbox that catches every message (SMTP on localhost:1025,
 * no login, no encryption; read the mail at http://localhost:8025).
 * Nothing is delivered to the real internet.
 *
 * The SMTP_* constants live in secure/config.php. If SMTP_USERNAME is
 * empty, no login or TLS is attempted (Mailpit). If it is filled in
 * (for example a real Gmail App Password later), STARTTLS + login are
 * used instead — the same code works for both.
 *
 * Sending never throws at the caller: a failure is written to the
 * error log and false is returned, so a dead mail server cannot
 * crash the page.
 * ------------------------------------------------------------------
 */

declare(strict_types=1);

// Opened directly in the address bar? Pretend it does not exist (section 15).
if (basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === basename(__FILE__)) { http_response_code(404); exit('Page Not Found'); }

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

/**
 * Low-level send. Plain-text body only (no HTML = nothing to inject into).
 */
function send_mail(string $toEmail, string $subject, string $body): bool
{
    $autoload = __DIR__ . '/../../vendor/autoload.php';
    if (!is_file($autoload)) {
        log_error('Mail not sent: vendor/autoload.php missing. Run "composer install".');
        return false;
    }
    require_once $autoload;

    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host    = SMTP_HOST;
        $mail->Port    = SMTP_PORT;
        $mail->CharSet = 'UTF-8';
        $mail->Timeout = 10;

        if (SMTP_USERNAME !== '') {
            $mail->SMTPAuth   = true;
            $mail->Username   = SMTP_USERNAME;
            $mail->Password   = SMTP_APP_PASSWORD;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } else {
            // Mailpit: plain SMTP, no login.
            $mail->SMTPAuth    = false;
            $mail->SMTPSecure  = '';
            $mail->SMTPAutoTLS = false;
        }

        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($toEmail);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->isHTML(false);

        $mail->send();
        return true;
    } catch (MailException $e) {
        log_error('Mail send failed: ' . $e->getMessage());
        return false;
    } catch (Throwable $e) {
        log_error('Mail send error: ' . $e->getMessage());
        return false;
    }
}

/**
 * The OTP email (section 6.3): system name and purpose, the 6-digit
 * code, the time it expires, and the "if you did not request this"
 * line. Never the password and never a log-in link.
 */
function send_otp_email(string $toEmail, string $purpose, string $code, int $expiresAt): bool
{
    $titles = [
        'register' => 'Verify your account',
        'login'    => 'Your log-in code',
        'reset'    => 'Password reset code',
    ];
    $title = $titles[$purpose] ?? 'Your verification code';

    $body = "TanodTipLine — {$title}\n\n"
          . "Your code is: {$code}\n\n"
          . 'This code expires at ' . format_pht($expiresAt)
          . ' (in ' . OTP_EXPIRY_MINUTES . " minutes) and can be used once.\n\n"
          . "If you did not request this code, ignore this email and consider changing your password.\n";

    return send_mail($toEmail, 'TanodTipLine — ' . $title, $body);
}
