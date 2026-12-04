<?php
/**
 * public/php/captcha.php
 * ------------------------------------------------------------------
 * Google reCAPTCHA v2 ("I'm not a robot" checkbox), handout section 7.
 *
 *  - The SITE key is public: it goes in the page HTML.
 *  - The SECRET key stays in secure/config.php and is used only here,
 *    on the server. It never appears in any HTML or JavaScript.
 *
 * The check that counts is verify_captcha(): the browser only gives us
 * a token, and this function asks Google's server whether the token is
 * genuine. A form with the widget deleted sends no token, so it fails
 * here — hiding or disabling the widget in the browser gets nobody in.
 *
 * It fails CLOSED: if the keys are missing, or Google cannot be
 * reached, the answer is "not verified", never "let them through".
 * ------------------------------------------------------------------
 */

declare(strict_types=1);

// Opened directly in the address bar? Pretend it does not exist (section 15).
if (basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === basename(__FILE__)) { http_response_code(404); exit('Page Not Found'); }

function captcha_configured(): bool
{
    return defined('RECAPTCHA_SITE_KEY') && defined('RECAPTCHA_SECRET_KEY')
        && RECAPTCHA_SITE_KEY !== '' && RECAPTCHA_SECRET_KEY !== '';
}

/**
 * The widget markup. Needs Google's api.js loaded once on the page
 * (an external script tag — no inline JavaScript).
 */
function captcha_widget_html(): string
{
    if (!captcha_configured()) {
        return '<div class="general-error">CAPTCHA is not configured. Add RECAPTCHA_SITE_KEY and '
             . 'RECAPTCHA_SECRET_KEY to secure/config.php.</div>';
    }
    return '<div class="g-recaptcha" data-sitekey="' . h(RECAPTCHA_SITE_KEY) . '"></div>';
}

/**
 * Ask Google whether this token is real. Returns true only on an
 * explicit "success": true.
 */
function verify_captcha(?string $token): bool
{
    if (!captcha_configured()) {
        log_error('CAPTCHA keys missing in secure/config.php — refusing the request.');
        return false;
    }

    $token = trim((string) $token);
    if ($token === '' || strlen($token) > 4096) {
        return false; // widget removed, unsolved, or junk
    }

    $post = http_build_query([
        'secret'   => RECAPTCHA_SECRET_KEY,
        'response' => $token,
        'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
    ]);

    $raw = false;

    if (function_exists('curl_init')) {
        $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $post,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT        => 8,
            // Certificate checking stays ON. If XAMPP complains about a
            // certificate, fix curl.cainfo in php.ini — do not turn this off.
        ]);
        $raw = curl_exec($ch);
        if ($raw === false) {
            log_error('reCAPTCHA request failed: ' . curl_error($ch));
        }
        curl_close($ch);
    } else {
        $context = stream_context_create(['http' => [
            'method'  => 'POST',
            'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => $post,
            'timeout' => 8,
        ]]);
        $raw = @file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, $context);
        if ($raw === false) {
            log_error('reCAPTCHA request failed (file_get_contents).');
        }
    }

    if ($raw === false) {
        return false;
    }

    $data = json_decode((string) $raw, true);
    return is_array($data) && ($data['success'] ?? false) === true;
}
