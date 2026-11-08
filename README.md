# TanodTipLine

Confidential Community Crime Tip System — IT 107 Final Laboratory Project
(Information Assurance and Security 1, Caraga State University)

Registered barangay residents confidentially report crimes or suspicious
activity. Investigator/admin accounts review tips. An informant's identity
is kept separate from how a report is displayed, so a compromised
investigator account can't be used to unmask who filed a report.

## Seed

Student number `241-01040` → D1 = 4, D2 = 0. See `public/php/seed.php` for
every derived constant, and `docs/` for the full seed table.

## Project structure

```
tanodtipline/
├── public/              → web root (point XAMPP/Apache here, never at the repo root)
│   ├── css/
│   ├── js/
│   ├── php/              includes: db.php, validation.php, session.php, email.php,
│   │                      dashboard_data.php, seed.php (safe to commit — no secrets)
│   ├── images/
│   └── *.php              entry pages (index, register, login, dashboard, ...)
├── secure/               → OUTSIDE the web root — never served, never committed
│   ├── config.php         real DB/SMTP/CAPTCHA/encryption secrets (gitignored)
│   └── error.log          gitignored
├── scripts/
│   ├── monitor.php        CLI-only log scanner (section 14) — not web-reachable
│   └── test_email.php     one-off SMTP check (this file)
├── config.sample.php      fake values, safe to commit — copy to secure/config.php
├── .gitignore
└── composer.json
```

## Setup

1. `composer install` (pulls in PHPMailer)
2. `cp config.sample.php secure/config.php` and fill in real values
3. Import the SQL schema (added at Checkpoint 2) into MySQL
4. Symlink `public/` into `htdocs` — see setup notes in the dev journal
5. `php scripts/test_email.php you@example.com` to confirm SMTP works

## Status

- [x] Checkpoint 1 — proposal approved, seed table, repo + `.gitignore`, test email
- [ ] Checkpoint 2 — registration, privacy consent, registration OTP, CAPTCHA
- [ ] Checkpoint 3 — login + OTP, lockout, alerts, forgot/change password
- [ ] Checkpoint 4 — all 13 protections, monitoring dashboard, monitoring script