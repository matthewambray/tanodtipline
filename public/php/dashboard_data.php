<?php
/**
 * public/php/dashboard_data.php
 * ------------------------------------------------------------------
 * Everything the security dashboard (section 13) shows, as plain
 * functions that return arrays. dashboard.php uses them for the first
 * screen and dashboard-data.php returns the same thing as JSON for the
 * 60-second refresh, so the page and the refresh can never disagree.
 *
 * READ-ONLY: every query in this file is a SELECT. Nothing in the
 * project ever runs UPDATE or DELETE on activity_log (13.3).
 *
 * "Today" means today in the Philippines (PHT, UTC+8), since that is
 * where the barangay is. Times are stored in UTC and converted here.
 * ------------------------------------------------------------------
 */

declare(strict_types=1);

// Opened directly in the address bar? Pretend it does not exist (section 15).
if (basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === basename(__FILE__)) { http_response_code(404); exit('Page Not Found'); }

const DASHBOARD_EVENT_TYPES = [
    'REGISTERED', 'ACCOUNT_VERIFIED', 'LOGIN_SUCCESS', 'LOGIN_FAILED', 'LOGOUT',
    'OTP_SENT', 'OTP_FAILED',
    'LOCKOUT_TIER_1', 'LOCKOUT_TIER_2', 'LOCKOUT_TIER_3',
    'IP_BLOCKED', 'ALERT_EMAIL_SENT',
    'RESET_REQUESTED', 'PASSWORD_CHANGED',
    'CAPTCHA_FAILED', 'CSRF_REJECTED',
    'ADMIN_VIEWED_DASHBOARD', 'ADMIN_ACCESS_DENIED',
    'SESSION_TIMEOUT', 'TIP_SUBMITTED', 'TIP_ACCESS_DENIED', 'TIP_REVIEWED', 'TIP_STATUS_CHANGED',
];

const DASHBOARD_PHT_OFFSET = 8 * 3600;   // Asia/Manila has no daylight saving time

/** Start of today, Philippine time, as a UTC timestamp. */
function dashboard_today_start(int $now): int
{
    return intdiv($now + DASHBOARD_PHT_OFFSET, 86400) * 86400 - DASHBOARD_PHT_OFFSET;
}

function dashboard_ts(string $utc): int
{
    return (int) strtotime($utc . ' UTC');
}

function dashboard_pht_string(int $ts, string $format): string
{
    return gmdate($format, $ts + DASHBOARD_PHT_OFFSET);
}

/**
 * Today's summary cards (13.2 #1).
 */
function dashboard_summary(PDO $pdo, int $now): array
{
    $types = ['LOGIN_SUCCESS', 'LOGIN_FAILED', 'OTP_SENT', 'OTP_FAILED', 'ALERT_EMAIL_SENT'];
    $marks = implode(',', array_fill(0, count($types), '?'));

    $stmt = $pdo->prepare(
        "SELECT event_type, COUNT(*) AS n FROM activity_log
          WHERE created_at >= ? AND event_type IN ($marks) GROUP BY event_type"
    );
    $stmt->execute(array_merge([gmdate('Y-m-d H:i:s', dashboard_today_start($now))], $types));
    $counts = array_fill_keys($types, 0);
    foreach ($stmt->fetchAll() as $row) {
        $counts[$row['event_type']] = (int) $row['n'];
    }

    $nowUtc = gmdate('Y-m-d H:i:s', $now);

    $locked = $pdo->prepare('SELECT COUNT(*) FROM users WHERE locked_until IS NOT NULL AND locked_until > :now');
    $locked->execute(['now' => $nowUtc]);

    $blocked = $pdo->prepare('SELECT COUNT(*) FROM ip_blocks WHERE blocked_until > :now');
    $blocked->execute(['now' => $nowUtc]);

    return [
        'logins_ok'     => $counts['LOGIN_SUCCESS'],
        'logins_failed' => $counts['LOGIN_FAILED'],
        'locked_now'    => (int) $locked->fetchColumn(),
        'ips_blocked'   => (int) $blocked->fetchColumn(),
        'otp_sent'      => $counts['OTP_SENT'],
        'otp_failed'    => $counts['OTP_FAILED'],
        'alerts_sent'   => $counts['ALERT_EMAIL_SENT'],
    ];
}

/**
 * Failed log-ins per hour for the last 24 hours (13.2 #2).
 * Returns 24 buckets, oldest first, labelled with the Philippine hour.
 */
function dashboard_hourly_failures(PDO $pdo, int $now): array
{
    $currentHour = intdiv($now + DASHBOARD_PHT_OFFSET, 3600) * 3600 - DASHBOARD_PHT_OFFSET;
    $firstHour   = $currentHour - 23 * 3600;

    $stmt = $pdo->prepare("SELECT created_at FROM activity_log WHERE event_type = 'LOGIN_FAILED' AND created_at >= :since");
    $stmt->execute(['since' => gmdate('Y-m-d H:i:s', $firstHour)]);

    $buckets = [];
    for ($i = 0; $i < 24; $i++) {
        $start = $firstHour + $i * 3600;
        $buckets[$i] = ['label' => dashboard_pht_string($start, 'H:00'), 'count' => 0];
    }
    foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $createdAt) {
        $index = intdiv(dashboard_ts((string) $createdAt) - $firstHour, 3600);
        if ($index >= 0 && $index < 24) {
            $buckets[$index]['count']++;
        }
    }
    return $buckets;
}

/**
 * The five IPs with the most failures in 24 hours, and whether each is blocked now (13.2 #3).
 */
function dashboard_top_ips(PDO $pdo, int $now): array
{
    $stmt = $pdo->prepare(
        "SELECT ip_address, COUNT(*) AS n FROM activity_log
          WHERE event_type = 'LOGIN_FAILED' AND created_at >= :since
          GROUP BY ip_address ORDER BY n DESC, ip_address ASC LIMIT 5"
    );
    $stmt->execute(['since' => gmdate('Y-m-d H:i:s', $now - 86400)]);

    $isBlocked = $pdo->prepare('SELECT 1 FROM ip_blocks WHERE ip_address = :ip AND blocked_until > :now LIMIT 1');

    $out = [];
    foreach ($stmt->fetchAll() as $row) {
        $isBlocked->execute(['ip' => $row['ip_address'], 'now' => gmdate('Y-m-d H:i:s', $now)]);
        $out[] = [
            'ip'      => (string) $row['ip_address'],
            'count'   => (int) $row['n'],
            'blocked' => (bool) $isBlocked->fetchColumn(),
        ];
    }
    return $out;
}

/**
 * Findings written by scripts/monitor.php (13.2 #4).
 */
function dashboard_flags(PDO $pdo): array
{
    $stmt = $pdo->query(
        'SELECT pattern_type, target, severity, details, flagged_date, created_at
           FROM security_flags ORDER BY id DESC LIMIT 20'
    );
    $out = [];
    foreach ($stmt->fetchAll() as $row) {
        $out[] = [
            'pattern'  => (string) $row['pattern_type'],
            'target'   => (string) $row['target'],
            'severity' => (string) $row['severity'],
            'details'  => (string) $row['details'],
            'date'     => (string) $row['flagged_date'],
        ];
    }
    return $out;
}

/**
 * Turn the filter form's query string into safe, validated values.
 * Anything that does not validate is simply ignored.
 */
function dashboard_parse_filters(array $src): array
{
    $f = ['date_from' => '', 'date_to' => '', 'event_type' => '', 'username' => '', 'ip' => ''];

    foreach (['date_from', 'date_to'] as $key) {
        $v = trim((string) ($src[$key] ?? ''));
        $d = DateTime::createFromFormat('Y-m-d', $v);
        if ($d && $d->format('Y-m-d') === $v) {
            $f[$key] = $v;
        }
    }

    $type = trim((string) ($src['event_type'] ?? ''));
    if (in_array($type, DASHBOARD_EVENT_TYPES, true)) {
        $f['event_type'] = $type;
    }

    $f['username'] = mb_substr(trim((string) ($src['username'] ?? '')), 0, 100);
    $f['ip']       = mb_substr(trim((string) ($src['ip'] ?? '')), 0, 45);

    return $f;
}

/** Escape LIKE wildcards in a typed value ("!" is the escape character). */
function dashboard_like(string $value): string
{
    return str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $value);
}

/**
 * The latest 50 events, optionally filtered (13.2 #5).
 *
 * The SQL text below is built only from FIXED fragments; every value the
 * admin types goes in as a bound parameter (protection 1).
 */
function dashboard_events(PDO $pdo, array $filters): array
{
    $where  = [];
    $params = [];

    if ($filters['date_from'] !== '') {
        $where[] = 'created_at >= :from';
        $params['from'] = gmdate('Y-m-d H:i:s', strtotime($filters['date_from'] . ' 00:00:00 UTC') - DASHBOARD_PHT_OFFSET);
    }
    if ($filters['date_to'] !== '') {
        $where[] = 'created_at < :to';   // up to the END of the chosen Philippine day
        $params['to'] = gmdate('Y-m-d H:i:s', strtotime($filters['date_to'] . ' 00:00:00 UTC') + 86400 - DASHBOARD_PHT_OFFSET);
    }
    if ($filters['event_type'] !== '') {
        $where[] = 'event_type = :type';
        $params['type'] = $filters['event_type'];
    }
    if ($filters['username'] !== '') {
        $where[] = "username_typed LIKE :username ESCAPE '!'";
        $params['username'] = '%' . dashboard_like($filters['username']) . '%';
    }
    if ($filters['ip'] !== '') {
        $where[] = "ip_address LIKE :ip ESCAPE '!'";
        $params['ip'] = dashboard_like($filters['ip']) . '%';
    }

    $sql = 'SELECT id, event_type, username_typed, user_id, ip_address, user_agent, details, created_at FROM activity_log'
         . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
         . ' ORDER BY id DESC LIMIT 50';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $out = [];
    foreach ($stmt->fetchAll() as $row) {
        $out[] = [
            'id'       => (int) $row['id'],
            'time'     => dashboard_pht_string(dashboard_ts((string) $row['created_at']), 'M j, g:i:s A'),
            'type'     => (string) $row['event_type'],
            // Attacker-controlled text. It is NOT escaped here because this is
            // JSON; dashboard.js writes it with textContent, never innerHTML.
            'username' => (string) ($row['username_typed'] ?? ''),
            'user_id'  => (string) ($row['user_id'] ?? ''),
            'ip'       => (string) $row['ip_address'],
            'browser'  => (string) ($row['user_agent'] ?? ''),
            'details'  => (string) ($row['details'] ?? ''),
        ];
    }
    return $out;
}

/** Everything the dashboard needs, in one array. */
function dashboard_snapshot(PDO $pdo, int $now, array $filters): array
{
    return [
        'generated'  => dashboard_pht_string($now, 'g:i:s A') . ' PHT',
        'summary'    => dashboard_summary($pdo, $now),
        'hourly'     => dashboard_hourly_failures($pdo, $now),
        'top_ips'    => dashboard_top_ips($pdo, $now),
        'flags'      => dashboard_flags($pdo),
        'events'     => dashboard_events($pdo, $filters),
    ];
}
