<?php
require_once __DIR__ . '/php/bootstrap.php';
require_once __DIR__ . '/php/crypto.php';
require_once __DIR__ . '/php/tips.php';

require_login(); // protected page: no session, no content

$page_title   = 'My account';
$current_page = 'account';
$main_class   = 'site-main-wide';

$stmt = get_pdo()->prepare(
    'SELECT first_name, family_name, username, email, service_barangay, relationship_to_incidents, role FROM users WHERE id_number = :id LIMIT 1'
);
$stmt->execute(['id' => current_user_id()]);
$me = $stmt->fetch();

if (!$me) { // account vanished while logged in
    destroy_session();
    header('Location: login.php');
    exit;
}

$myTips   = list_user_tips((string) current_user_id());
$tipTotal = count($myTips);
$tipOpen  = 0;
$tipDone  = 0;
foreach ($myTips as $t) {
    if ($t['status'] === 'under_review') { $tipOpen++; }
    if ($t['status'] === 'resolved')     { $tipDone++; }
}
$initial = mb_strtoupper(mb_substr((string) $me['first_name'], 0, 1));

require __DIR__ . '/php/header.php';
?>

<section class="page-hero">
  <div class="wrap page-hero-inner">
    <span class="avatar" aria-hidden="true"><?= h($initial) ?></span>
    <div>
      <h1>Maayong adlaw, <?= h($me['first_name']) ?>.</h1>
      <p>Signed in as <strong><?= h($me['username']) ?></strong> &middot; reporting through Brgy. <?= h($me['service_barangay']) ?></p>
    </div>
  </div>
</section>

<div class="wrap page-body">

  <div class="tiles">
    <a class="tile tile-main" href="tip.php">
      <svg class="tile-icon" width="40" height="40" viewBox="0 0 40 40" aria-hidden="true" focusable="false"><path d="M6 20 34 7 28 33l-7-9-7 4 2-8z" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linejoin="round"/><path d="m16 20 18-13" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg>
      <span class="tile-title">Submit a tip</span>
      <span class="tile-text">Tell the barangay what you saw. Takes about two minutes.</span>
    </a>
    <a class="tile" href="my-tips.php">
      <span class="tile-number"><?= (int) $tipTotal ?></span>
      <span class="tile-title">My tips</span>
      <span class="tile-text"><?= $tipTotal === 0 ? 'Nothing sent yet.' : ((int) $tipOpen . ' under review, ' . (int) $tipDone . ' resolved') ?></span>
    </a>
    <?php if ($me['role'] === 'admin'): ?>
    <a class="tile tile-admin" href="review-tips.php">
      <span class="tile-title">Review tips</span>
      <span class="tile-text">Read incoming tips and update their status. Senders stay hidden.</span>
    </a>
    <a class="tile tile-admin" href="dashboard.php">
      <span class="tile-title">Security dashboard</span>
      <span class="tile-text">Log-ins, lockouts, blocked networks and alerts.</span>
    </a>
    <?php endif; ?>
  </div>

  <div class="card">
    <h2>Your account</h2>
    <dl class="detail-list">
      <dt>Name</dt><dd><?= h($me['first_name'] . ' ' . $me['family_name']) ?></dd>
      <dt>Email</dt><dd><?= h($me['email']) ?></dd>
      <dt>Reporting through</dt><dd>Brgy. <?= h($me['service_barangay']) ?></dd>
      <?php $relationship = decrypt_field($me['relationship_to_incidents']); ?>
      <?php if ($relationship !== null): ?>
        <dt>Relationship to incidents</dt><dd><?= h($relationship) ?></dd>
      <?php endif; ?>
      <dt>Role</dt><dd><?= h(ucfirst($me['role'])) ?></dd>
    </dl>
  </div>

</div>

<?php require __DIR__ . '/php/footer.php'; ?>
