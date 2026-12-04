<?php
/**
 * public/php/seed.php
 * ------------------------------------------------------------------
 * Security settings for the whole project. The instructor replaced
 * the student-number formulas (handout section 2.2) with one fixed
 * table that everybody uses (section 2.3), so there is no D1 / D2
 * any more. These are NOT secrets, so this file is committed.
 *
 * Every limit, timer and length in the project reads from here —
 * never hardcode these numbers anywhere else.
 * ------------------------------------------------------------------
 */

declare(strict_types=1);

// Opened directly in the address bar? Pretend it does not exist (section 15).
if (basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === basename(__FILE__)) { http_response_code(404); exit('Page Not Found'); }

const MIN_USERNAME_LEN   = 6;
const MAX_USERNAME_LEN   = 20;
const MIN_PASSWORD_LEN   = 8;
const MAX_NAME_FIELD_LEN = 50;
const MAX_PASSWORD_LEN   = 64;   // fixed by the handout (4.9)

const FAILS_BEFORE_FORGOT_LINK = 2;

const LOCKOUT_TIER_1_SECONDS = 15;   // after 3 consecutive failures
const LOCKOUT_TIER_2_SECONDS = 30;   // after 6
const LOCKOUT_TIER_3_SECONDS = 60;   // after 9

const OTP_EXPIRY_MINUTES = 5;

// Idle log-out, in seconds. The handout seed value is 15 minutes (15 * 60).
// For a live demo you can lower it (for example 10) and put it back after.
const IDLE_TIMEOUT_SECONDS = 10;   // DEMO: back to 15 * 60 after the demo

const IP_BLOCK_THRESHOLD = 10;       // failures in 10 minutes, any account

// OTP rules that are fixed by handout section 6.2 (not seeded).
const OTP_MAX_ATTEMPTS           = 3;    // wrong entries before the code is cancelled
const OTP_RESEND_COOLDOWN_SECONDS = 60;  // wait between sends
const OTP_MAX_RESENDS            = 3;    // resends allowed ...
const OTP_RESEND_WINDOW_MINUTES  = 15;   // ... inside this window

// Service Barangay dropdown (system field) — Magallanes, Agusan del Norte's
// 8 official barangays. The server checks every submission against this
// exact list — never trust a value just because it came from a <select>.
const SERVICE_BARANGAYS = [
    'Buhang', 'Caloc-an', 'Guiasan', 'Marcos',
    'Poblacion', 'Santo Niño', 'Santo Rosario', 'Taod-oy',
];

// Security question bank (handout section 5) — the array key is the Q number.
// Each user now picks 3 DIFFERENT questions from this bank at registration.
const SECURITY_QUESTION_BANK = [
    1 => "What was the name of your first pet?",
    2 => "Who was your best friend in elementary school?",
    3 => "Who was your favorite teacher in high school?",
    4 => "What is your mother's maiden first name?",
    5 => "What street did you live on in Grade 1?",
    6 => "What was the first song you learned by heart?",
    7 => "What was the name of your elementary school?",
    8 => "What dish did you cook for the first time?",
];
