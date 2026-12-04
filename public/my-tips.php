<?php
require_once __DIR__ . '/php/bootstrap.php';
require_once __DIR__ . '/php/tips.php';

require_login();

$page_title   = 'My tips';
$current_page = 'tip';
$main_class   = 'site-main-wide';

$userId = (string) current_user_id();
$detail = null;
$notFound = false;

if (isset($_GET['ref'])) {
    $ref = (string) $_GET['ref'];
    if (preg_match('/^TIP-[0-9A-F]{8}$/', $ref)) {
        $detail = get_user_tip($userId, $ref);
        if ($detail === null && tip_exists($ref)) {
            // Someone else's tip: the visitor sees the same message as for a tip that does not exist.
            log_activity('TIP_ACCESS_DENIED', $_SESSION['username'] ?? null, $userId, 'ref=' . $ref);
        }
    }
    $notFound = $detail === null;
    if ($notFound) {
        http_response_code(404);
    }
}

$tips = $detail === null && !$notFound ? list_user_tips($userId) : [];

require __DIR__ . '/php/header.php';

?>

<section class="page-hero">
  <div class="wrap">
    <h1>My tips</h1>
    <p><?= $detail !== null ? 'Only you can read this tip.' : 'Only you can see these. Open one to read what you sent.' ?></p>
  </div>
</section>

<div class="wrap page-body">

<?php if ($notFound): ?>
  <div class="general-error">Tip not found.</div>
  <p><a href="my-tips.php" class="btn btn-secondary">Back to my tips</a></p>

<?php elseif ($detail !== null): ?>
  <?php if (isset($_GET['sent'])): ?>
    <div class="sent-banner" role="status">
      <svg width="36" height="36" viewBox="0 0 36 36" aria-hidden="true" focusable="false"><circle cx="18" cy="18" r="17" fill="#1F6B43"/><path d="m10 18.5 5.5 5.5L26 12.5" fill="none" stroke="#fff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
      <div>
        <strong>Your tip was sent.</strong>
        <span>Keep this reference code to find it again:</span>
        <code class="sent-code"><?= h($detail['reference_code']) ?></code>
      </div>
    </div>
  <?php endif; ?>

  <div class="card tip-detail">
    <div class="tip-detail-head">
      <h2><?= h($detail['reference_code']) ?></h2>
      <span class="status status-<?= h((string) $detail['status']) ?>"><?= h(tip_status_label((string) $detail['status'])) ?></span>
    </div>

    <ol class="progress" aria-label="Where this tip is">
      <?php foreach (tip_progress((string) $detail['status']) as $step): ?>
        <li class="progress-<?= h($step['state']) ?>"><?= h($step['label']) ?></li>
      <?php endforeach; ?>
    </ol>
    <?php if ($detail['status'] === 'dismissed'): ?>
      <p class="note-small">Investigators closed this tip without further action.</p>
    <?php endif; ?>

    <dl class="detail-list">
      <dt>Category</dt><dd><?= h($detail['category']) ?></dd>
      <dt>Barangay</dt><dd>Brgy. <?= h($detail['barangay']) ?></dd>
      <dt>Date it happened</dt><dd><?= h($detail['incident_date']) ?></dd>
      <dt>Location</dt><dd><?= $detail['location'] !== null ? h($detail['location']) : 'Could not be read.' ?></dd>
      <dt>Sent</dt><dd><?= h(format_pht(utc_to_timestamp((string) $detail['created_at']))) ?></dd>
    </dl>
    <h3 class="tip-subhead">What happened</h3>
    <p class="tip-text tip-quote"><?= $detail['description'] !== null ? nl2br(h($detail['description'])) : 'Could not be read.' ?></p>
  </div>
  <p><a href="my-tips.php" class="btn btn-secondary">Back to my tips</a>
     <a href="tip.php" class="btn btn-primary">Submit another tip</a></p>

<?php else: ?>
  <?php if ($tips === []): ?>
    <div class="empty-state">
      <svg width="64" height="72" viewBox="0 0 34 38" aria-hidden="true" focusable="false"><path d="M17 1.5 31.5 6v12.5c0 9-6.2 15.6-14.5 18-8.3-2.4-14.5-9-14.5-18V6z" fill="#F6B21A"/><circle cx="17" cy="15.5" r="4.6" fill="#0E2A5C"/><path d="M14.8 18.6h4.4l1.5 9H13.3z" fill="#0E2A5C"/></svg>
      <h2>No tips yet</h2>
      <p>When you send a tip, it shows up here with a reference code and its status.</p>
      <a href="tip.php" class="btn btn-primary">Submit your first tip</a>
    </div>
  <?php else: ?>
    <ul class="tip-list">
      <?php foreach ($tips as $t): ?>
        <li>
          <a class="tip-row tip-row-<?= h((string) $t['status']) ?>" href="my-tips.php?ref=<?= h(urlencode($t['reference_code'])) ?>">
            <span class="tip-row-main">
              <span class="tip-row-ref"><?= h($t['reference_code']) ?></span>
              <span class="tip-row-cat"><?= h($t['category']) ?></span>
              <span class="tip-row-meta">Brgy. <?= h($t['barangay']) ?> &middot; happened <?= h($t['incident_date']) ?> &middot; sent <?= h(format_pht(utc_to_timestamp((string) $t['created_at']))) ?></span>
            </span>
            <span class="status status-<?= h((string) $t['status']) ?>"><?= h(tip_status_label((string) $t['status'])) ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
    <p><a href="tip.php" class="btn btn-primary">Submit a tip</a></p>
  <?php endif; ?>
<?php endif; ?>

</div>

<?php require __DIR__ . '/php/footer.php'; ?>
