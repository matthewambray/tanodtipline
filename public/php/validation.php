<?php
/**
 * public/php/validation.php
 * ------------------------------------------------------------------
 * Every validation rule in the handout, as a reusable function.
 * Each validator returns null when the value is valid, or the exact
 * error message to show when it isn't — so register.php (and later,
 * login/forgot/change-password) just calls these and drops the
 * result straight into $errors[field].
 *
 * These run server-side and are the ones that actually count
 * (protection/criterion S3): the JavaScript in register.js enforces
 * the same rules for a smooth UX, but a request with JavaScript
 * disabled — or edited with browser tools — must be caught here.
 * ------------------------------------------------------------------
 */

declare(strict_types=1);

// Opened directly in the address bar? Pretend it does not exist (section 15).
if (basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === basename(__FILE__)) { http_response_code(404); exit('Page Not Found'); }

/**
 * Section 4.5 — Name rules, applied to First/Middle/Family Name.
 * Checked in an order that matches the handout's own example
 * messages (4.10): digits, then special characters, then spacing,
 * then repetition, then capitalization, then length.
 */
function validate_name(string $value, string $label, int $maxLen, bool $required): ?string
{
    $value = trim($value);

    if ($value === '') {
        return $required ? "{$label} is required." : null;
    }

    if (preg_match('/\d/u', $value)) {
        return "Numbers are not allowed in {$label}.";
    }

    // \p{L} matches any Unicode letter — including ñ, é, etc., which are
    // letters, not "special characters," and are common in Filipino names
    // (Niño, Peña, Muñoz). Only true symbols/punctuation are rejected here.
    if (preg_match('/[^\p{L}\s]/u', $value)) {
        return "Special characters are not allowed in {$label}.";
    }

    if (strpos($value, '  ') !== false) {
        return "Double space is not allowed.";
    }

    if (preg_match('/(.)\1\1/iu', $value)) {
        return "Three consecutive identical letters are not allowed.";
    }

    // mb_strtoupper, not strtoupper — plain strtoupper() only touches
    // ASCII A-Z and silently leaves ñ/é etc. unchanged, which would make
    // "NIñO" pass as "all caps" when it isn't really.
    if ($value === mb_strtoupper($value, 'UTF-8') && preg_match('/\p{Lu}/u', $value)) {
        return "Do not use all capital letters.";
    }

    foreach (preg_split('/\s+/u', $value) as $word) {
        if (!preg_match('/^\p{Lu}\p{Ll}*$/u', $word)) {
            return "First letter of your name must be capital.";
        }
    }

    if (mb_strlen($value) < 2 || mb_strlen($value) > $maxLen) {
        return "{$label} must be between 2 and {$maxLen} characters.";
    }

    return null;
}

/**
 * Name Extension's "Other" value (e.g. II, III, IV, IX, X) is saved
 * exactly as typed (4.5) — it is NOT put through validate_name(),
 * because legitimate Roman numerals are all capital letters, which
 * validate_name() would wrongly reject.
 */
function validate_name_extension_other(string $value): ?string
{
    $value = trim($value);
    if ($value === '') {
        return "Please specify your name extension, or choose None.";
    }
    if (!preg_match('/^[A-Za-z.]{1,10}$/', $value)) {
        return "Name extension may contain letters and a period only.";
    }
    return null;
}

/**
 * Purok/Street (4.7) — letters, digits and spaces; no double spaces; 3–50 chars.
 */
function validate_purok_street(string $value): ?string
{
    $value = trim($value);
    if ($value === '') {
        return "Purok / Street is required.";
    }
    if (preg_match('/[^\p{L}0-9\s]/u', $value)) {
        return "Purok / Street may contain letters, numbers and spaces only.";
    }
    if (strpos($value, '  ') !== false) {
        return "Double space is not allowed.";
    }
    if (mb_strlen($value) < 3 || mb_strlen($value) > 50) {
        return "Purok / Street must be between 3 and 50 characters.";
    }
    return null;
}

/**
 * Barangay / Municipality-City / Province / Country (4.7) — letters
 * and spaces, Title Case, 2–50 characters.
 */
function validate_title_case_place(string $value, string $label): ?string
{
    $value = trim($value);
    if ($value === '') {
        return "{$label} is required.";
    }
    if (preg_match('/[^\p{L}\s]/u', $value)) {
        return "{$label} may contain letters and spaces only.";
    }
    if (strpos($value, '  ') !== false) {
        return "Double space is not allowed.";
    }
    foreach (preg_split('/\s+/u', $value) as $word) {
        if (!preg_match('/^\p{Lu}\p{Ll}*$/u', $word)) {
            return "{$label} must be in Title Case (e.g. Magallanes).";
        }
    }
    if (mb_strlen($value) < 2 || mb_strlen($value) > 50) {
        return "{$label} must be between 2 and 50 characters.";
    }
    return null;
}

/**
 * ZIP Code (4.7) — exactly 4 digits.
 */
function validate_zip(string $value): ?string
{
    if (!preg_match('/^\d{4}$/', trim($value))) {
        return "ZIP Code must be exactly 4 digits.";
    }
    return null;
}

/**
 * ID Number (4.4) — format xxxx-xxxx. Uniqueness is checked
 * separately against the database (it's the primary key).
 */
function validate_id_number_format(string $value): ?string
{
    if (!preg_match('/^\d{4}-\d{4}$/', trim($value))) {
        return "ID Number must follow the format xxxx-xxxx.";
    }
    return null;
}

/**
 * Email (4.8) — valid format, no spaces, at most 100 characters.
 * Uniqueness is checked separately against the database.
 */
function validate_email_format(string $value): ?string
{
    $value = trim($value);
    if ($value === '' || strpos($value, ' ') !== false) {
        return "Please enter a valid email address.";
    }
    if (mb_strlen($value) > 100) {
        return "Email must be at most 100 characters.";
    }
    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
        return "Please enter a valid email address.";
    }
    return null;
}

/**
 * Username (4.9) — letters and digits only, starts with a letter,
 * seeded min/max length. Uniqueness is checked separately.
 */
function validate_username_format(string $value): ?string
{
    $value = trim($value);
    if ($value === '') {
        return "Username is required.";
    }
    if (!preg_match('/^[A-Za-z][A-Za-z0-9]*$/', $value)) {
        return "Username must start with a letter and contain only letters and digits.";
    }
    if (mb_strlen($value) < MIN_USERNAME_LEN || mb_strlen($value) > MAX_USERNAME_LEN) {
        return "Username must be between " . MIN_USERNAME_LEN . " and " . MAX_USERNAME_LEN . " characters.";
    }
    return null;
}

/**
 * The password standard, used by registration AND by the reset flow's
 * "choose a new password" page. Mirrored in public/js/register.js and
 * public/js/change-password.js; keep the three in sync.
 *
 * Required:  8 to 64 characters, at least one capital letter, at least
 *            one number and at least one special character.
 * Strength:  Weak   = a requirement is missing (not accepted).
 *            Medium = every requirement is met.
 *            Strong = every requirement is met, 12 or more characters,
 *                     and a lowercase letter as well.
 */
function password_requirement_error(string $password): ?string
{
    $len = mb_strlen($password);
    if ($len < MIN_PASSWORD_LEN || $len > MAX_PASSWORD_LEN) {
        return "Password must be between " . MIN_PASSWORD_LEN . " and " . MAX_PASSWORD_LEN . " characters.";
    }
    if (!preg_match('/\p{Lu}/u', $password)) {
        return 'Password must include at least one capital letter.';
    }
    if (!preg_match('/[0-9]/', $password)) {
        return 'Password must include at least one number.';
    }
    if (!preg_match('/[^\p{L}\p{N}\s]/u', $password)) {
        return 'Password must include at least one special character, such as ! @ # $ %.';
    }
    return null;
}

function classify_password_strength(string $password): string
{
    if (password_requirement_error($password) !== null) {
        return 'weak';
    }
    if (mb_strlen($password) >= 12 && preg_match('/\p{Ll}/u', $password)) {
        return 'strong';
    }
    return 'medium';
}

function validate_password(string $password): ?string
{
    return password_requirement_error($password);
}

/**
 * Security question answers (section 5) — 2–50 characters, letters
 * and spaces only, no double spaces.
 */
function validate_security_answer(string $value): ?string
{
    $value = trim($value);
    if ($value === '') {
        return "This answer is required.";
    }
    if (preg_match('/[^\p{L}\s]/u', $value)) {
        return "Answers may contain letters and spaces only.";
    }
    if (strpos($value, '  ') !== false) {
        return "Double space is not allowed.";
    }
    if (mb_strlen($value) < 2 || mb_strlen($value) > 50) {
        return "Answer must be between 2 and 50 characters.";
    }
    return null;
}

/**
 * Resident Certificate No. (system field) — format xxxx-xxxxxx,
 * digits only. Uniqueness is checked separately.
 */
function validate_resident_certificate(string $value): ?string
{
    if (!preg_match('/^\d{4}-\d{6}$/', trim($value))) {
        return "Resident Certificate Number must follow the format xxxx-xxxxxx.";
    }
    return null;
}

/**
 * Service Barangay (system field) — the dropdown value must be one
 * of the real, allowed options. Never trust a <select> just because
 * it came from a <select> — anyone can edit the DOM and submit
 * anything.
 */
function validate_service_barangay(string $value): ?string
{
    if (!in_array($value, SERVICE_BARANGAYS, true)) {
        return "Please select a valid barangay from the list.";
    }
    return null;
}

/**
 * Resident Since (system field, optional) — must not be a future date.
 */
function validate_resident_since(string $value): ?string
{
    $value = trim($value);
    if ($value === '') {
        return null; // optional
    }
    $date = DateTime::createFromFormat('Y-m-d', $value);
    if (!$date) {
        return "Resident since date is not valid.";
    }
    $today = new DateTime('today');
    if ($date > $today) {
        return "Resident since date cannot be in the future.";
    }
    return null;
}

/**
 * Relationship to Reported Incidents (system field, optional) —
 * letters, commas and spaces only, at most 100 characters.
 */
function validate_relationship_text(string $value): ?string
{
    $value = trim($value);
    if ($value === '') {
        return null; // optional
    }
    if (preg_match('/[^\p{L},\s]/u', $value)) {
        return "This field may contain letters, commas and spaces only.";
    }
    if (mb_strlen($value) > 100) {
        return "This field may be at most 100 characters.";
    }
    return null;
}

/**
 * Birthdate (4.6) — required, not in the future, at least 18 years
 * old. The server recalculates age itself; it never trusts a value
 * the browser sent.
 */
function validate_birthdate(string $value): ?string
{
    $date = DateTime::createFromFormat('Y-m-d', trim($value));
    if (!$date) {
        return "Please enter a valid birthdate.";
    }
    $today = new DateTime('today');
    if ($date > $today) {
        return "Birthdate cannot be in the future.";
    }
    if (calculate_age($value) < 18) {
        return "You must be at least 18 years old to register.";
    }
    return null;
}

function calculate_age(string $birthdateStr): int
{
    $dob = new DateTime($birthdateStr);
    $today = new DateTime('today');
    return (int) $dob->diff($today)->y;
}
/**
 * Security question choices (section 5) — the user picks 3 questions
 * from the bank. Each choice must be a real question number (a <select>
 * can be edited with browser tools), and the three must all differ.
 *
 * @param array<string,string> $choices keys 'a','b','c' => submitted value
 * @return array<string,?string> error message (or null) per key
 */
function validate_security_questions(array $choices): array
{
    $errors = ['a' => null, 'b' => null, 'c' => null];
    $valid  = [];

    foreach ($choices as $key => $raw) {
        $raw = trim($raw);
        if (!preg_match('/^[1-9]\d*$/', $raw) || !isset(SECURITY_QUESTION_BANK[(int) $raw])) {
            $errors[$key] = "Please choose a security question from the list.";
            continue;
        }
        $valid[$key] = (int) $raw;
    }

    // Each question may be chosen only once.
    $seen = [];
    foreach ($valid as $key => $id) {
        if (isset($seen[$id])) {
            $errors[$key] = "Choose three different questions — this one is already selected.";
        } else {
            $seen[$id] = true;
        }
    }

    return $errors;
}

// ------------------------------------------------------------------
// Tip form (Submit a Tip)
// ------------------------------------------------------------------

const TIP_CATEGORIES = [
    'Theft', 'Drugs', 'Violence or threats', 'Vandalism',
    'Noise or disturbance', 'Suspicious activity', 'Other',
];
const TIP_DESCRIPTION_MIN = 20;
const TIP_DESCRIPTION_MAX = 1000;
const TIP_LOCATION_MIN    = 3;
const TIP_LOCATION_MAX    = 100;
const TIP_MAX_PER_HOUR    = 5;

function validate_tip_category(string $value): ?string
{
    // The server checks the dropdown value: the browser tools can send anything.
    if (!in_array($value, TIP_CATEGORIES, true)) {
        return "Please select a valid category.";
    }
    return null;
}

function validate_tip_date(string $value): ?string
{
    $d = DateTime::createFromFormat('!Y-m-d', $value, new DateTimeZone('Asia/Manila'));
    if (!$d || $d->format('Y-m-d') !== $value) {
        return "Incident date is not valid.";
    }
    $today = new DateTime('today', new DateTimeZone('Asia/Manila'));
    if ($d > $today) {
        return "Incident date cannot be in the future.";
    }
    if ($d < (clone $today)->modify('-1 year')) {
        return "Incident date cannot be more than 1 year ago.";
    }
    return null;
}

function validate_tip_location(string $value): ?string
{
    $value = trim($value);
    if ($value === '') {
        return "Location details are required.";
    }
    if (!preg_match('/^[\p{L}\p{N} ,.\-\'#\/]+$/u', $value)) {
        return "Location details may contain letters, numbers, spaces and , . - ' # / only.";
    }
    $len = mb_strlen($value);
    if ($len < TIP_LOCATION_MIN || $len > TIP_LOCATION_MAX) {
        return "Location details must be between " . TIP_LOCATION_MIN . " and " . TIP_LOCATION_MAX . " characters.";
    }
    return null;
}

function validate_tip_description(string $value): ?string
{
    $value = trim($value);
    if ($value === '') {
        return "Please describe what happened.";
    }
    // Control characters (other than a new line) never belong in a description.
    if (preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $value)) {
        return "Description contains characters that are not allowed.";
    }
    $len = mb_strlen($value);
    if ($len < TIP_DESCRIPTION_MIN || $len > TIP_DESCRIPTION_MAX) {
        return "Description must be between " . TIP_DESCRIPTION_MIN . " and " . TIP_DESCRIPTION_MAX . " characters.";
    }
    return null;
}
