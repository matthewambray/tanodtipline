<?php
/**
 * public/php/seed.php
 * ------------------------------------------------------------------
 * Derived from student number 241-01040 → D1 = 4, D2 = 0 (handout
 * section 2.2). These are NOT secrets, so this file is committed.
 * Every lockout timer, length limit and auth-question choice in the
 * whole project reads from here — never hardcode these numbers
 * anywhere else.
 * ------------------------------------------------------------------
 */

declare(strict_types=1);

const SEED_D1 = 4;
const SEED_D2 = 0;

const MIN_USERNAME_LEN   = 7;    // 6 + (D1 mod 3)
const MAX_USERNAME_LEN   = 16;   // 16 + (D2 mod 5)
const MIN_PASSWORD_LEN   = 8;    // 8 + (D2 mod 4)
const MAX_NAME_FIELD_LEN = 20;   // 20 + D2
const MAX_PASSWORD_LEN   = 64;   // fixed by the handout, not seeded

const FAILS_BEFORE_FORGOT_LINK = 2;   // 2 + (D1 mod 2)

const LOCKOUT_TIER_1_SECONDS = 19;    // 15 + D1
const LOCKOUT_TIER_2_SECONDS = 38;    // 30 + (2 * D1)
const LOCKOUT_TIER_3_SECONDS = 76;    // 60 + (4 * D1)

const OTP_EXPIRY_MINUTES = 3;         // 3 + (D2 mod 3)

const IDLE_TIMEOUT_MINUTES = 9;       // 5 + (D1 mod 5)

const IP_BLOCK_THRESHOLD = 8;         // 8 + D2 (failures in 10 minutes, any account)

// Auth question numbers refer to the bank in handout section 5.
const AUTH_QUESTION_A = 1; // Q1 — What was the name of your first pet?
const AUTH_QUESTION_B = 4; // Q4 — What is your mother's maiden first name?
const AUTH_QUESTION_C = 6; // Q6 — What was the first song you learned by heart?

// Service Barangay dropdown (system field) — Magallanes, Agusan del Norte's
// 8 official barangays. The server checks every submission against this
// exact list — never trust a value just because it came from a <select>.
const SERVICE_BARANGAYS = [
    'Buhang', 'Caloc-an', 'Guiasan', 'Marcos',
    'Poblacion', 'Santo Niño', 'Santo Rosario', 'Taod-oy',
];

// Security question bank (handout section 5) — index matches Q number.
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