<?php
require_once __DIR__ . '/php/bootstrap.php';

$page_title   = 'Home';
$current_page = 'home';
$main_class   = 'site-main-wide';
$notice = (string) ($_SESSION['flash'] ?? '');
unset($_SESSION['flash']);
require __DIR__ . '/php/header.php';
?>

<?php if ($notice !== ''): ?>
  <div class="session-notice" role="status"><div class="wrap"><strong>Signed out.</strong> <?= h($notice) ?></div></div>
<?php endif; ?>

<section class="hero">
  <div class="wrap hero-grid">
    <div>
      <h1>Tell the barangay what you saw. Nobody learns it was you.</h1>
      <p class="hero-lede">
        TanodTipLine is where registered residents of Magallanes, Agusan del Norte
        report crimes and suspicious activity to barangay investigators. The person
        you report never finds out who filed the tip.
      </p>
      <div class="hero-actions">
        <?php if (is_logged_in()): ?>
          <a href="<?= is_admin() ? 'dashboard.php' : 'account.php' ?>" class="btn btn-primary"><?= is_admin() ? 'Open dashboard' : 'Go to my account' ?></a>
        <?php else: ?>
          <a href="register.php" class="btn btn-primary">Register an account</a>
          <a href="login.php" class="btn btn-secondary">Sign in</a>
        <?php endif; ?>
      </div>
    </div>

    <figure class="slip" aria-label="Example of how a tip is stored">
      <div class="slip-head"><span>Tip slip</span><span class="slip-ref">Ref. TIP-7F3A19C2</span></div>
      <div class="slip-row">
        <span class="slip-label">What you write</span>
        <p class="slip-text" id="slip-plain">Two men near the basketball court, Purok 3, around 9 PM.</p>
      </div>
      <div class="slip-row">
        <span class="slip-label">What the database keeps</span>
        <p class="slip-cipher" id="slip-cipher" aria-hidden="true" data-final="vXd08ldu2CVaSzMTNPSSY3y8xrNFDdESniRDjpxDTNIsB2WxxcD5jmFSZeiJg0HCxBFDaD2m1SDrauBLZVTkrGUCLjFISBr5mL17D5ILqCEJdQkc">vXd08ldu2CVaSzMTNPSSY3y8xrNFDdESniRDjpxDTNIsB2WxxcD5jmFSZeiJg0HCxBFDaD2m1SDrauBLZVTkrGUCLjFISBr5mL17D5ILqCEJdQkc</p>
      </div>
      <figcaption class="slip-foot">
        <span>Example text. Only you can read your own tips back.</span>
        <button type="button" class="slip-replay" id="slip-replay">Show it again</button>
      </figcaption>
    </figure>
  </div>
</section>

<section class="wrap journey" aria-labelledby="journey-title">
  <h2 id="journey-title">How a tip travels</h2>
  <ol class="journey-steps">
    <li>
      <strong>You write it</strong>
      <span>Sign in with your password and a code sent to your email, then describe what happened.</span>
    </li>
    <li>
      <strong>It is locked away</strong>
      <span>The location and your account of events are encrypted before they reach the database.</span>
    </li>
    <li>
      <strong>Investigators read it</strong>
      <span>They see the tip and where it happened. They never see your name, username or email.</span>
    </li>
  </ol>
</section>

<section class="wrap assure">
  <div class="assure-box">
    <p>Before you register, read the <a href="privacy.php">Privacy Notice</a>. It lists what we collect, why, and how it is protected under the Data Privacy Act of 2012 (RA 10173).</p>
    <a href="privacy.php" class="btn btn-secondary">Read the Privacy Notice</a>
  </div>
</section>

<script src="<?= asset('js/home.js') ?>"></script>
<?php require __DIR__ . '/php/footer.php'; ?>
