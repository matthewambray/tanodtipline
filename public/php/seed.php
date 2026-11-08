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