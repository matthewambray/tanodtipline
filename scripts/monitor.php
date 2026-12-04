<?php
/**
 * scripts/monitor.php
 * ------------------------------------------------------------------
 * Monitoring script (handout section 14).
 *
 *   php scripts/monitor.php
 *
 * Reads the last 24 hours of the activity log, looks for four attack
 * patterns, writes each finding to the security_flags table (at most one
 * per pattern + target + day) and prints a summary.
 *
 * It is NOT reachable from a browser, for two separate reasons:
 *   1. It lives in scripts/, which is outside the web root (public/).
 *   2. Even if someone copied it into public/, the first lines below
 *      stop anything that is not the command line and answer
 *      "Page Not Found".
 *
 * Every query is a prepared statement. The script only READS the
 * activity log (it never updates or deletes a log row); the only table
 * it writes to is security_flags.
 * ------------------------------------------------------------------
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit('Page Not Found');
}

require_once __DIR__ . '/../secure/config.php';
require_once __DIR__ . '/../public/php/seed.php';

const MONITOR_WINDOW_HOURS     = 24;
const MONITOR_OTP_FAIL_LIMIT   = 5;    // OTP_FAILED count that means "guessing" ...
const MONITOR_OTP_WINDOW_MIN   = 10;   // ... inside this many minutes
const MONITOR_TARGETED_IPS     = 3;    // distinct IPs failing against one username
const MONITOR_OFF_HOURS_START  = 0;    // 12:00 AM Philippine time
const MONITOR_OFF_HOURS_END    = 5;    // up to (not including) 5:00 AM

function monitor_connect(): PDO
{
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
    return new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '+00:00'",
    ]);
}

function monitor_utc(int $ts): string
{
    return gmdate('Y-m-d H:i:s', $ts);
}

function monitor_ts(string $utc): int
{
    return (int) strtotime($utc . ' UTC');
}

/** Philippine-time view of a timestamp. */
function monitor_pht(int $ts): DateTime
{
    $dt = new DateTime('@' . $ts);
    $dt->setTimezone(new DateTimeZone('Asia/Manila'));
    return $dt;
}

/**
 * Find the four patterns in a list of log rows.
 *
 * @param array<int,array<string,mixed>> $events rows from activity_log
 * @return array<int,array{pattern:string,label:string,target:string,severity:string,details:string}>
 */
function monitor_detect(array $events): array
{
    $findings = [];

    // ---- 1. IP over threshold: one IP, failures >= seeded threshold, any usernames ----
    $byIp = [];
    foreach ($events as $e) {
        if ($e['event_type'] !== 'LOGIN_FAILED') {
            continue;
        }
        $ip = (string) $e['ip_address'];
        $byIp[$ip]['count'] = ($byIp[$ip]['count'] ?? 0) + 1;
        $name = mb_strtolower((string) ($e['username_typed'] ?? ''));
        if ($name !== '') {
            $byIp[$ip]['names'][$name] = true;
        }
    }
    foreach ($byIp as $ip => $info) {
        if ($info['count'] >= IP_BLOCK_THRESHOLD) {
            $names = count($info['names'] ?? []);
            $findings[] = [
                'pattern'  => 'ip_over_threshold',
                'label'    => 'IP over threshold',
                'target'   => (string) $ip,
                'severity' => 'HIGH',
                'details'  => $info['count'] . ' failures, ' . $names . ' username' . ($names === 1 ? '' : 's'),
            ];
        }
    }

    // ---- 2. Account targeted: one username, failures from 3 or more different IPs ----
    $byName = [];
    foreach ($events as $e) {
        if ($e['event_type'] !== 'LOGIN_FAILED' || (string) ($e['username_typed'] ?? '') === '') {
            continue;
        }
        $key = mb_strtolower((string) $e['username_typed']);
        $byName[$key]['shown'] = $byName[$key]['shown'] ?? (string) $e['username_typed'];
        $byName[$key]['ips'][(string) $e['ip_address']] = true;
    }
    foreach ($byName as $info) {
        $ips = count($info['ips']);
        if ($ips >= MONITOR_TARGETED_IPS) {
            $findings[] = [
                'pattern'  => 'account_targeted',
                'label'    => 'Account targeted',
                'target'   => $info['shown'],
                'severity' => 'MED',
                'details'  => 'failures from ' . $ips . ' IPs',
            ];
        }
    }

    // ---- 3. OTP guessing: 5+ OTP_FAILED for one account inside 10 minutes ----
    $otp = [];
    foreach ($events as $e) {
        if ($e['event_type'] === 'OTP_FAILED' && (string) ($e['user_id'] ?? '') !== '') {
            $otp[(string) $e['user_id']]['times'][] = monitor_ts((string) $e['created_at']);
            $otp[(string) $e['user_id']]['shown'] = (string) ($e['username_typed'] ?? $e['user_id']);
        }
    }
    foreach ($otp as $info) {
        $times = $info['times'];
        sort($times);
        $best = 0;
        $left = 0;
        foreach ($times as $right => $t) {
            while ($t - $times[$left] > MONITOR_OTP_WINDOW_MIN * 60) {
                $left++;
            }
            $best = max($best, $right - $left + 1);
        }
        if ($best >= MONITOR_OTP_FAIL_LIMIT) {
            $findings[] = [
                'pattern'  => 'otp_guessing',
                'label'    => 'OTP guessing',
                'target'   => $info['shown'],
                'severity' => 'MED',
                'details'  => $best . ' wrong OTPs in ' . MONITOR_OTP_WINDOW_MIN . ' min',
            ];
        }
    }

    // ---- 4. Off-hours log-in: LOGIN_SUCCESS between 12:00 AM and 5:00 AM Philippine time ----
    $off = [];
    foreach ($events as $e) {
        if ($e['event_type'] !== 'LOGIN_SUCCESS') {
            continue;
        }
        $pht  = monitor_pht(monitor_ts((string) $e['created_at']));
        $hour = (int) $pht->format('G');
        if ($hour >= MONITOR_OFF_HOURS_START && $hour < MONITOR_OFF_HOURS_END) {
            $name = (string) ($e['username_typed'] ?? $e['user_id'] ?? '');
            $off[$name]['count'] = ($off[$name]['count'] ?? 0) + 1;
            $off[$name]['first'] = $off[$name]['first'] ?? $pht->format('g:i A') . ' PHT from ' . $e['ip_address'];
        }
    }
    foreach ($off as $name => $info) {
        $findings[] = [
            'pattern'  => 'off_hours_login',
            'label'    => 'Off-hours log-in',
            'target'   => (string) $name,
            'severity' => 'LOW',
            'details'  => 'log-in at ' . $info['first'] . ($info['count'] > 1 ? ' (+' . ($info['count'] - 1) . ' more)' : ''),
        ];
    }

    return $findings;
}

/**
 * Write findings to security_flags. A finding that already exists for the
 * same pattern + target + day is skipped, so running the script every
 * 15 minutes never piles up duplicates.
 *
 * @return array{new:int,existing:int}
 */
function monitor_save_flags(PDO $pdo, array $findings, string $flagDate, int $now): array
{
    $check  = $pdo->prepare('SELECT id FROM security_flags WHERE pattern_type = :p AND target = :t AND flagged_date = :d LIMIT 1');
    $insert = $pdo->prepare(
        'INSERT INTO security_flags (pattern_type, target, severity, details, flagged_date, created_at)
         VALUES (:p, :t, :s, :details, :d, :created)'
    );

    $new = 0;
    $existing = 0;
    foreach ($findings as &$f) {
        $check->execute(['p' => $f['pattern'], 't' => mb_substr($f['target'], 0, 100), 'd' => $flagDate]);
        if ($check->fetch()) {
            $existing++;
            $f['is_new'] = false;
            continue;
        }
        $insert->execute([
            'p'       => $f['pattern'],
            't'       => mb_substr($f['target'], 0, 100),
            's'       => $f['severity'],
            'details' => $f['details'],
            'd'       => $flagDate,
            'created' => monitor_utc($now),
        ]);
        $new++;
        $f['is_new'] = true;
    }
    unset($f);

    return ['new' => $new, 'existing' => $existing];
}

/**
 * Anything an attacker typed (a username) can contain terminal control
 * characters. Strip them before printing so a log row cannot rewrite
 * the administrator's console.
 */
function monitor_safe(string $text): string
{
    return preg_replace('/[\x00-\x1F\x7F]/', '?', $text) ?? '';
}

function monitor_run(PDO $pdo, ?int $now = null, bool $print = true): array
{
    $now = $now ?? time();

    $stmt = $pdo->prepare(
        'SELECT event_type, username_typed, user_id, ip_address, created_at
           FROM activity_log WHERE created_at >= :since ORDER BY created_at ASC'
    );
    $stmt->execute(['since' => monitor_utc($now - MONITOR_WINDOW_HOURS * 3600)]);
    $events = $stmt->fetchAll();

    $findings = monitor_detect($events);

    $order = ['HIGH' => 0, 'MED' => 1, 'LOW' => 2];
    usort($findings, fn($a, $b) => $order[$a['severity']] <=> $order[$b['severity']]);

    $flagDate = monitor_pht($now)->format('Y-m-d');
    $saved    = monitor_save_flags($pdo, $findings, $flagDate, $now);

    $result = ['events' => count($events), 'findings' => $findings] + $saved;

    if ($print) {
        echo PHP_EOL . 'IT 107 Monitoring Report - ' . monitor_pht($now)->format('Y-m-d H:i') . ' PHT' . PHP_EOL . PHP_EOL;
        echo 'Scanned: ' . number_format(count($events)) . ' events (last ' . MONITOR_WINDOW_HOURS . ' hours)' . PHP_EOL . PHP_EOL;
        if ($findings === []) {
            echo 'No suspicious patterns found.' . PHP_EOL;
        }
        foreach ($findings as $f) {
            echo '[' . str_pad($f['severity'], 4) . '] ' . str_pad($f['label'], 17) . ' '
               . monitor_safe($f['target']) . ' ' . monitor_safe($f['details']) . PHP_EOL;
        }
        echo PHP_EOL . 'New flags written: ' . $saved['new'] . '   Already flagged today: ' . $saved['existing'] . PHP_EOL . PHP_EOL;
    }

    return $result;
}

// Run when started from the command line (tests define MONITOR_NO_AUTORUN to load the functions only).
if (!defined('MONITOR_NO_AUTORUN')) {
    try {
        monitor_run(monitor_connect());
    } catch (PDOException $e) {
        error_log('[' . date('Y-m-d H:i:s') . '] monitor.php: ' . $e->getMessage() . PHP_EOL, 3, ERROR_LOG_PATH);
        fwrite(STDERR, 'Could not read the database. See the error log.' . PHP_EOL);
        exit(1);
    }
}
