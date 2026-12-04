<?php
require_once __DIR__ . '/php/bootstrap.php';
require_once __DIR__ . '/php/tips.php';

require_admin(); // normal users: "Access denied" and ADMIN_ACCESS_DENIED is logged

$page_title   = 'Review tips';
$current_page = 'dashboard';
$main_class   = 'site-main-wide';

$username = (string) ($_SESSION['username'] ?? '');
$userId   = (string) current_user_id();
$message  = '';
$error    = '';

$ref = (string) ($_GET['ref'] ?? $_POST['ref'] ?? '');
$detail = null;
$notFound = false;

if ($ref !== '') {
    if (preg_match('/^TIP-[0-9A-F]{8}$/', $ref)) {
        $detail = get_tip_for_review($ref);
    }
    $notFound = $detail === null;
}

// ---- Change the status (a POST, with a CSRF token) ----
if ($detail !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        log_activity('CSRF_REJECTED', $username, $userId, 'page=review-tips');
        $error = 'Your session expired. Please refresh the page and try again.';
    } else {
        $new = (string) ($_POST['status'] ?? '');
        if (!array_key_exists($new, TIP_STATUSES)) {
            $error = 'Please choose a valid status.';
        } else {
            $before = set_tip_status($ref, $new);
            if ($before !== null && $before !== $new) {
                log_activity('TIP_STATUS_CHANGED', $username, $userId, 'ref=' . $ref . '; from=' . $before . '; to=' . $new);
            }
            $message = 'Status updated.';
            $detail  = get_tip_for_review($ref);
        }
    }
}

// Reading a tip is itself logged (accountability): who looked at which tip, and when.
if ($detail !== null && $_SERVER['REQUEST_METHOD'] === 'GET') {
    log_activity('TIP_REVIEWED', $username, $userId, 'ref=' . $ref);
}

if ($notFound) {
    http_response_code(404);
}

$filters = parse_tip_filters($_GET);
$tips    = ($detail === null && !$notFound) ? list_tips_for_review($filters) : [];

require __DIR__ . '/php/header.php';
?>

<section class="page-hero">
  <div class="wrap page-hero-inner page-hero-split">
    <div>
      <h1><?= $detail !== null ? h($detail['reference_code']) : 'Review tips' ?></h1>
      <p><?= $detail !== null ? 'The sender\'s identity is kept separate and is not shown on this page.' : 'Tips from all residents. Opening a tip is recorded in the activity log.' ?></p>
    </div>
    <a href="dashboard.php" class="btn btn-secondary">Security dashboard</a>
  </div>
</section>

<div class="wrap page-body">

<?php if ($notFound): ?>
  <div class="general-error">Tip not found.</div>
  <p><a href="review-tips.php" class="btn btn-secondary">Back to all tips</a></p>

<?php elseif ($detail !== null): ?>
  <?php if ($message !== ''): ?><div class="general-success"><?= h($message) ?></div><?php endif; ?>
  <?php if ($error !== ''): ?><div class="general-error"><?= h($error) ?></div><?php endif; ?>

  <div class="review-grid">
    <div class="card tip-detail">
      <div class="tip-detail-head">
        <h2 class="plain"><?= h($detail['category']) ?></h2>
        <span class="status status-<?= h((string) $detail['status']) ?>"><?= h(tip_status_label((string) $detail['status'])) ?></span>
      </div>
      <ol class="progress" aria-label="Where this tip is">
        <?php foreach (tip_progress((string) $detail['status']) as $step): ?>
          <li class="progress-<?= h($step['state']) ?>"><?= h($step['label']) ?></li>
        <?php endforeach; ?>
      </ol>
      <dl class="detail-list">
        <dt>Barangay</dt><dd>Brgy. <?= h($detail['barangay']) ?></dd>
        <dt>Date it happened</dt><dd><?= h($detail['incident_date']) ?></dd>
        <dt>Location</dt><dd><?= $detail['location'] !== null ? h($detail['location']) : 'Could not be read.' ?></dd>
        <dt>Received</dt><dd><?= h(format_pht(utc_to_timestamp((string) $detail['created_at']))) ?></dd>
      </dl>
      <h3 class="tip-subhead">What happened</h3>
      <p class="tip-text tip-quote"><?= $detail['description'] !== null ? nl2br(h($detail['description'])) : 'Could not be read.' ?></p>
    </div>

    <form method="post" action="review-tips.php" class="card review-action">
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
      <input type="hidden" name="ref" value="<?= h($detail['reference_code']) ?>">
      <h2>Update status</h2>
      <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
          <?php foreach (TIP_STATUSES as $key => $label): ?>
            <option value="<?= h($key) ?>" <?= $detail['status'] === $key ? 'selected' : '' ?>><?= h($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-primary">Save status</button>
      <a href="review-tips.php" class="btn btn-secondary">Back to all tips</a>
      <p class="note-small">Every status change is written to the activity log.</p>
    </form>
  </div>

<?php else: ?>
  <form method="get" action="review-tips.php" class="filter-form card">
    <div class="field">
      <label for="f-status">Status</label>
      <select id="f-status" name="status">
        <option value="">All</option>
        <?php foreach (TIP_STATUSES as $key => $label): ?>
          <option value="<?= h($key) ?>" <?= $filters['status'] === $key ? 'selected' : '' ?>><?= h($label) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label for="f-barangay">Barangay</label>
      <select id="f-barangay" name="barangay">
        <option value="">All</option>
        <?php foreach (SERVICE_BARANGAYS as $b): ?>
          <option value="<?= h($b) ?>" <?= $filters['barangay'] === $b ? 'selected' : '' ?>><?= h($b) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="filter-actions">
      <button type="submit" class="btn btn-primary">Filter</button>
      <a href="review-tips.php" class="btn btn-secondary">Reset</a>
    </div>
  </form>

  <?php if ($tips === []): ?>
    <div class="empty-state">
      <h2>No tips match</h2>
      <p>Try a different status or barangay, or reset the filters.</p>
    </div>
  <?php else: ?>
    <p class="list-count"><?= count($tips) ?> <?= count($tips) === 1 ? 'tip' : 'tips' ?>, newest first</p>
    <ul class="tip-list">
      <?php foreach ($tips as $t): ?>
        <li>
          <a class="tip-row tip-row-<?= h((string) $t['status']) ?>" href="review-tips.php?ref=<?= h(urlencode($t['reference_code'])) ?>">
            <span class="tip-row-main">
              <span class="tip-row-ref"><?= h($t['reference_code']) ?></span>
              <span class="tip-row-cat"><?= h($t['category']) ?></span>
              <span class="tip-row-meta">Brgy. <?= h($t['barangay']) ?> &middot; happened <?= h($t['incident_date']) ?> &middot; received <?= h(format_pht(utc_to_timestamp((string) $t['created_at']))) ?></span>
            </span>
            <span class="status status-<?= h((string) $t['status']) ?>"><?= h(tip_status_label((string) $t['status'])) ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
<?php endif; ?>

</div>

<?php require __DIR__ . '/php/footer.php'; ?>
