<?php
/**
 * config.sample.php
 * ------------------------------------------------------------------
 * This file IS committed to Git. Every value below is fake.
 *
 * To use it: copy this file to secure/config.php (outside the web
 * root — see the project structure in section 15 of the handout),
 * then replace every value with your real ones. secure/config.php
 * itself is listed in .gitignore and must never be committed.
 * ------------------------------------------------------------------
 */

declare(strict_types=1);

// ---- Database ----
const DB_HOST = 'localhost';
const DB_NAME = 'tanodtipline';
const DB_USER = 'root';
const DB_PASS = '';              // XAMPP default is blank locally; use a real
                                  // password if your MySQL user has one.
const DB_CHARSET = 'utf8mb4';

// ---- SMTP (PHPMailer) ----
// Gmail: turn on 2-Step Verification, then create an App Password at
// myaccount.google.com/apppasswords — your normal Gmail password will
// NOT work here.
const SMTP_HOST       = 'smtp.gmail.com';
const SMTP_PORT       = 587;
const SMTP_USERNAME   = 'your-address@gmail.com';
const SMTP_APP_PASSWORD = 'xxxx xxxx xxxx xxxx';   // 16-char App Password
const SMTP_FROM_EMAIL = 'your-address@gmail.com';
const SMTP_FROM_NAME  = 'TanodTipLine';

// ---- CAPTCHA ----
// If you go with Google reCAPTCHA v2, put your SECRET key here (never in
// JavaScript — the site key is public and goes in your HTML, the secret
// key stays server-side only).
const RECAPTCHA_SECRET_KEY = 'your-recaptcha-secret-key-here';

// ---- Encryption (protection 13 — AES-256 for the Crime Report Description) ----
// Generate a real one locally with: php -r "echo bin2hex(random_bytes(32));"
// Treat this like a password. If it's ever lost, previously-encrypted
// report descriptions can never be decrypted again.
const ENCRYPTION_KEY_HEX = '0000000000000000000000000000000000000000000000000000000000000000';

// ---- Error logging ----
// Outside the web root, so a mistyped URL can never display it.
const ERROR_LOG_PATH = __DIR__ . '/error.log';