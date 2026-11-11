<?php
require_once __DIR__ . '/php/bootstrap.php';

$page_title   = 'Home';
$current_page = 'home';
require __DIR__ . '/php/header.php';
?>

<section class="hero">
  <div class="hero-text">
    <h1>Report what you see. Keep who you are to yourself.</h1>
    <p>
      TanodTipLine lets registered residents of Magallanes, Agusan del Norte
      report crimes or suspicious activity to barangay investigators —
      without the person they report on ever learning who filed the tip.
    </p>
    <div class="hero-actions">
      <a href="register.php" class="btn btn-primary">Register an account</a>
      <a href="login.php" class="btn btn-secondary">Sign in</a>
    </div>
  </div>

  <div class="hero-points">
    <div class="hero-point">
      <strong>Verified residents only</strong>
      <span>Every account is tied to a real barangay residency certificate, so tips come from people who are actually here.</span>
    </div>
    <div class="hero-point">
      <strong>Identity kept separate from your report</strong>
      <span>Report details are encrypted, and your identity is never shown alongside the tip content investigators review.</span>
    </div>
    <div class="hero-point">
      <strong>Every sign-in is verified twice</strong>
      <span>Password, then a one-time code sent to your email — both are required before your account opens.</span>
    </div>
  </div>
</section>

<div class="card">
  <h2>Before you register</h2>
  <p>
    Read the <a href="privacy.php">Privacy Notice</a> first — it explains exactly
    what TanodTipLine collects, why, and how it's protected, in line with the
    Data Privacy Act of 2012 (RA 10173).
  </p>
</div>

<?php require __DIR__ . '/php/footer.php'; ?>