<?php
require_once __DIR__ . '/php/bootstrap.php';

$page_title   = 'Privacy Notice';
$current_page = 'privacy';
require __DIR__ . '/php/header.php';
?>

<h1 class="page-title">Privacy Notice</h1>
<p class="page-subtitle">
  This notice explains what TanodTipLine collects when you register, why
  each piece of information is needed, and how it is protected — in line
  with the Data Privacy Act of 2012 (Republic Act No. 10173).
</p>

<div class="card">
  <h2>What we collect</h2>
  <p>When you create an account, we collect:</p>
  <ul>
    <li>Your ID Number, full name, birthdate, and complete address</li>
    <li>Your email address and the username and password you choose</li>
    <li>Answers to three security questions, used only to verify it's you during password recovery</li>
    <li>Your Resident Certificate Number, Service Barangay, and — optionally — how long you've lived in the area and your relationship to any incidents you report</li>
  </ul>
  <p>When you use the system, we also automatically record:</p>
  <ul>
    <li>The IP address and browser/device information of each sign-in and sign-in attempt</li>
    <li>Timestamps of account activity, for security monitoring</li>
    <li>The content of any crime tip report you submit, stored encrypted</li>
  </ul>
</div>

<div class="card">
  <h2>Why each field is collected</h2>
  <ul>
    <li><strong>Resident Certificate Number</strong> — confirms you hold a genuine barangay residency certificate, so tips come from verified local residents rather than anonymous or fabricated accounts.</li>
    <li><strong>Service Barangay</strong> — determines which barangay's tanod/investigators your tip is routed to. This is separate from your home address because you may be reporting through a barangay's TanodTipLine even if you live in a different part of the municipality.</li>
    <li><strong>Resident Since</strong> (optional) — gives investigators context on your familiarity with the area. You may leave this blank.</li>
    <li><strong>Relationship to Reported Incidents</strong> (optional) — helps investigators understand your vantage point (witness, victim, concerned citizen). You may leave this blank.</li>
    <li><strong>Security questions</strong> — used only if you lose access to your account, to confirm you are the account owner before a password reset is allowed.</li>
    <li><strong>IP address, browser/device, and timestamps</strong> — used to detect attacks on accounts (such as repeated failed sign-ins) and to alert you if your own account is targeted.</li>
  </ul>
</div>

<div class="card">
  <h2>How your data is protected</h2>
  <ul>
    <li>Your password and security question answers are hashed — stored in a form that cannot be reversed, even by us.</li>
    <li>Crime report descriptions are encrypted (AES-256) and are only decrypted to be shown to you or an investigator authorized to review that specific report.</li>
    <li>Signing in requires both your password and a one-time code sent to your email — a stolen password alone cannot open your account.</li>
    <li>Repeated failed sign-in attempts temporarily lock the account and block the originating connection.</li>
    <li>All data is stored in a database that is not directly reachable from the internet, behind server-side checks on every request.</li>
  </ul>
</div>

<div class="card">
  <h2>How long we keep it</h2>
  <p>
    Your account information is kept for as long as your account remains
    active. Crime tip reports and the activity log are retained for five
    (5) years after a report is filed or an account is closed, consistent
    with standard barangay recordkeeping practice, unless a longer period
    is required by law or an ongoing investigation.
  </p>
  <p class="note-small">
    Placeholder retention period — confirm the actual figure with your
    barangay's records policy before this notice is used outside a class
    demonstration.
  </p>
</div>

<div class="card">
  <h2>Your rights, and who to contact</h2>
  <p>
    Under RA 10173, you have the right to be informed, to access, to
    correct, and to request the deletion of your personal data, subject to
    legitimate record-keeping requirements (for example, an open
    investigation). To exercise these rights or ask a question about this
    notice, contact:
  </p>
  <p>
    <strong>Barangay Data Protection Contact</strong><br>
    Email: dpo@example.gov.ph<br>
    Phone: (000) 000-0000
  </p>
  <p class="note-small">
    Placeholder contact details — replace with a real designated contact
    before this notice is used outside a class demonstration.
  </p>
</div>

<div class="card">
  <p class="card-actions">
    <a href="register.php" class="btn btn-primary">Continue to registration</a>
  </p>
</div>

<?php require __DIR__ . '/php/footer.php'; ?>