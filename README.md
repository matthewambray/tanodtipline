# TanodTipLine

Confidential Community Crime Tip System — IT 107 Final Laboratory Project
(Information Assurance and Security 1, Caraga State University)

Built for Magallanes, Agusan del Norte. Registered barangay residents
confidentially report crimes or suspicious activity. Investigator/admin
accounts review the tips. An informant's identity is kept separate from how
a report is displayed, so a compromised investigator account can't be used
to unmask who filed a report.

## Features

**Residents**
- Register in five steps (Personal, Address, TanodTipLine, Account, Security). Each step must pass its checks before the next opens.
- Email OTP to verify the account, then OTP again on every login.
- Submit a tip (category, barangay, date, location, description) and get a reference code.
- Track your tips and their status (received, under review, resolved) on **My tips**.
- Forgot password: username, then a security answer, then an emailed OTP, then a new password.
- Change password. The last 3 passwords cannot be reused.

**Admins / investigators**
- **Review tips** with filters. The tip detail never shows who filed it.
- **Monitoring dashboard** with live status, recent events and security flags.
- `scripts/monitor.php` scans the activity log from the command line.

## Security protections

- Passwords: 8 to 64 characters with a capital letter, a number and a special character. Stored hashed. Registration, reset and change-password use the same rule.
- Login lockouts: 3, 6 and 9 consecutive failures lock the account for 15, 30 and 60 seconds. The login page shows the attempts left.
- IP block after 10 failures in 10 minutes. Uniform responses so usernames and emails cannot be enumerated.
- Email OTP with 5-minute expiry, 3 attempts, resend cooldown and a resend limit.
- Google reCAPTCHA on registration and login, plus a honeypot field.
- CSRF token on every form. PDO prepared statements everywhere. All output escaped.
- Tip location and description, and the relationship field, are encrypted in the database (AES-256-GCM).
- Security answers are stored hashed.
- Idle session timeout with automatic logout (`IDLE_TIMEOUT_SECONDS` in `seed.php`). Session ID is regenerated on login.
- Append-only `activity_log` for audit. Admin role is re-checked on every admin request.
- Secrets live in `secure/config.php`, outside the web root and never committed.
- Branded HTML emails (OTP, lockout alert, password-changed alert).

## Seed

The instructor replaced the student-number formulas with one fixed settings
table (handout section 2.3). See `public/php/seed.php` for every value.

> **Demo note:** `IDLE_TIMEOUT_SECONDS` is set to 10 seconds so the auto
> logout is visible in a demo. The handout value is `15 * 60`. Restore it
> after the demo.

## Project structure

```
tanodtipline/
├── public/              → web root (point XAMPP/Apache here, never at the repo root)
│   ├── css/, js/, img/
│   ├── php/              includes: bootstrap, auth, otp, mailer, captcha, crypto,
│   │                      validation, tips, dashboard_data, header/footer,
│   │                      seed.php (safe to commit — no secrets)
│   └── *.php              pages: index, register, verify-otp, login, logout, account,
│                          tip, my-tips, forgot-password, change-password, privacy,
│                          review-tips, dashboard, plus small JSON endpoints
│                          (check-username, dashboard-data, keepalive)
├── secure/               → OUTSIDE the web root — never served, never committed
│   ├── config.php         real DB/SMTP/CAPTCHA/encryption secrets (gitignored)
│   └── error.log          gitignored
├── scripts/
│   ├── monitor.php        CLI-only log scanner (section 14) — not web-reachable
│   └── test_email.php     one-off mail check
├── migration.sql          database changes, run in order (see Setup)
├── migration2.sql
├── migration3.sql
├── config.sample.php      fake values, safe to commit — copy to secure/config.php
├── .gitignore
└── composer.json
```

## Setup

Requires XAMPP (PHP 8.3, MariaDB/MySQL, Apache) and Composer.

1. `composer install` (pulls in PHPMailer).
2. Copy `config.sample.php` to `secure/config.php` and fill in real values:
   database login, Gmail address and app password, reCAPTCHA keys, and a
   64-hex-character `ENCRYPTION_KEY_HEX`. Keep the same key when moving to
   another machine, or saved tips can no longer be decrypted.
3. Create the `tanodtipline` database (`utf8mb4`) in phpMyAdmin and import the
   SQL dump. Starting from an older database, run `migration.sql`,
   `migration2.sql` and `migration3.sql` once each, in order.
4. Point Apache at `public/`. On Windows, as Administrator:
   `mklink /J C:\xampp\htdocs\tanodtipline <repo>\public`
5. Open http://localhost/tanodtipline/.
6. Check email delivery: `php scripts/test_email.php you@example.com`.

reCAPTCHA keys are tied to the domains you register. `localhost` works. For a
demo over an IP address or hotspot, use Google's public test keys.