<?php
/**
 * public/php/tips.php
 * ------------------------------------------------------------------
 * Storage and lookup of crime tips. The location and the description
 * are encrypted (AES-256-GCM, see crypto.php) before they are saved and
 * are decrypted only for the person who sent the tip.
 *
 * Every query is a prepared statement. A tip is always looked up by
 * reference code AND the logged-in user's ID, so one resident can never
 * open another resident's tip by guessing a reference code.
 * ------------------------------------------------------------------
 */

declare(strict_types=1);

// Opened directly in the address bar? Pretend it does not exist (section 15).
if (basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === basename(__FILE__)) { http_response_code(404); exit('Page Not Found'); }

require_once __DIR__ . '/crypto.php';

/** How many tips this user sent in the last hour (the rate limit counts rows, not log text). */
function tips_sent_last_hour(string $userId): int
{
    $stmt = get_pdo()->prepare('SELECT COUNT(*) FROM tips WHERE user_id = :uid AND created_at >= :since');
    $stmt->execute(['uid' => $userId, 'since' => utc_datetime(time() - 3600)]);
    return (int) $stmt->fetchColumn();
}

/**
 * Save a tip. Returns its reference code.
 *
 * @param array{category:string,barangay:string,incident_date:string,location:string,description:string} $tip
 */
function save_tip(string $userId, array $tip): string
{
    $stmt = get_pdo()->prepare(
        'INSERT INTO tips (reference_code, user_id, category, barangay, incident_date, location_enc, description_enc, status, created_at)
         VALUES (:ref, :uid, :cat, :brgy, :idate, :loc, :descr, :status, :created)'
    );

    for ($try = 0; $try < 5; $try++) {
        $ref = 'TIP-' . strtoupper(bin2hex(random_bytes(4)));
        try {
            $stmt->execute([
                'ref'     => $ref,
                'uid'     => $userId,
                'cat'     => $tip['category'],
                'brgy'    => $tip['barangay'],
                'idate'   => $tip['incident_date'],
                'loc'     => encrypt_field($tip['location']),
                'descr'   => encrypt_field($tip['description']),
                'status'  => 'received',
                'created' => utc_datetime(time()),
            ]);
            return $ref;
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') { // 23000 = the reference code already exists: try another
                throw $e;
            }
        }
    }
    throw new RuntimeException('Could not create a unique tip reference.');
}

/** The user's tips, newest first (no decrypting: the list shows only the readable columns). */
function list_user_tips(string $userId): array
{
    $stmt = get_pdo()->prepare(
        'SELECT reference_code, category, barangay, incident_date, status, created_at
           FROM tips WHERE user_id = :uid ORDER BY id DESC LIMIT 50'
    );
    $stmt->execute(['uid' => $userId]);
    return $stmt->fetchAll();
}

/**
 * One tip, decrypted, only if it belongs to this user.
 * Returns null for "no such tip" and "someone else's tip" alike.
 */
function get_user_tip(string $userId, string $reference): ?array
{
    $stmt = get_pdo()->prepare('SELECT * FROM tips WHERE reference_code = :ref AND user_id = :uid LIMIT 1');
    $stmt->execute(['ref' => $reference, 'uid' => $userId]);
    $row = $stmt->fetch();
    if (!$row) {
        return null;
    }
    $row['location']    = decrypt_field((string) $row['location_enc']);
    $row['description'] = decrypt_field((string) $row['description_enc']);
    return $row;
}

/** Does a tip with this reference exist at all (used only to log a refused access)? */
function tip_exists(string $reference): bool
{
    $stmt = get_pdo()->prepare('SELECT 1 FROM tips WHERE reference_code = :ref LIMIT 1');
    $stmt->execute(['ref' => $reference]);
    return (bool) $stmt->fetchColumn();
}

// ------------------------------------------------------------------
// Admin review
// The reviewer never receives the informant's identity: these queries do
// not select user_id, so no page built on them can print it.
// ------------------------------------------------------------------

const TIP_STATUSES = [
    'received'     => 'Received',
    'under_review' => 'Under review',
    'resolved'     => 'Resolved',
    'dismissed'    => 'Dismissed',
];

function tip_status_label(string $status): string
{
    return TIP_STATUSES[$status] ?? ucfirst(str_replace('_', ' ', $status));
}

/** Filters from the query string; anything that is not in the allowed lists is ignored. */
function parse_tip_filters(array $src): array
{
    $status   = (string) ($src['status'] ?? '');
    $barangay = (string) ($src['barangay'] ?? '');
    return [
        'status'   => array_key_exists($status, TIP_STATUSES) ? $status : '',
        'barangay' => in_array($barangay, SERVICE_BARANGAYS, true) ? $barangay : '',
    ];
}

/** Tips newest first, without text and without the sender. */
function list_tips_for_review(array $filters): array
{
    $where  = [];
    $params = [];
    if ($filters['status'] !== '') {
        $where[] = 'status = :status';
        $params['status'] = $filters['status'];
    }
    if ($filters['barangay'] !== '') {
        $where[] = 'barangay = :barangay';
        $params['barangay'] = $filters['barangay'];
    }
    $sql = 'SELECT reference_code, category, barangay, incident_date, status, created_at FROM tips'
         . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
         . ' ORDER BY id DESC LIMIT 100';
    $stmt = get_pdo()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/** One tip, decrypted, WITHOUT the sender's identity. */
function get_tip_for_review(string $reference): ?array
{
    $stmt = get_pdo()->prepare(
        'SELECT reference_code, category, barangay, incident_date, location_enc, description_enc, status, created_at
           FROM tips WHERE reference_code = :ref LIMIT 1'
    );
    $stmt->execute(['ref' => $reference]);
    $row = $stmt->fetch();
    if (!$row) {
        return null;
    }
    $row['location']    = decrypt_field((string) $row['location_enc']);
    $row['description'] = decrypt_field((string) $row['description_enc']);
    unset($row['location_enc'], $row['description_enc']);
    return $row;
}

/** Change a tip's status. Returns the old status, or null when the tip does not exist. */
function set_tip_status(string $reference, string $newStatus): ?string
{
    if (!array_key_exists($newStatus, TIP_STATUSES)) {
        throw new InvalidArgumentException('Unknown status.');
    }
    $pdo = get_pdo();
    $old = $pdo->prepare('SELECT status FROM tips WHERE reference_code = :ref LIMIT 1');
    $old->execute(['ref' => $reference]);
    $before = $old->fetchColumn();
    if ($before === false) {
        return null;
    }
    $upd = $pdo->prepare('UPDATE tips SET status = :status WHERE reference_code = :ref');
    $upd->execute(['status' => $newStatus, 'ref' => $reference]);
    return (string) $before;
}

/** Where a tip is on its way: the three steps it moves through. */
function tip_progress(string $status): array
{
    $steps = ['received' => 'Received', 'under_review' => 'Under review', 'resolved' => 'Resolved'];
    $keys  = array_keys($steps);
    $at    = array_search($status, $keys, true);
    $out   = [];
    foreach ($steps as $key => $label) {
        $i = array_search($key, $keys, true);
        if ($status === 'dismissed') {
            $state = $key === 'received' ? 'done' : 'todo';
        } else {
            $state = $at === false ? 'todo' : ($i < $at ? 'done' : ($i === $at ? 'now' : 'todo'));
        }
        $out[] = ['label' => $label, 'state' => $state];
    }
    return $out;
}
