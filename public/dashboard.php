<?php
require_once __DIR__ . '/php/bootstrap.php';
require_once __DIR__ . '/php/dashboard_data.php';

require_admin(); // normal users: "Access denied" + ADMIN_ACCESS_DENIED logged

$page_title   = 'Security dashboard';
$current_page = 'dashboard';
$main_class   = 'site-main-wide';

// Watching the logs is itself logged (13.1) — accountability.
log_activity('ADMIN_VIEWED_DASHBOARD', $_SESSION['username'] ?? null, current_user_id());

$filters  = dashboard_parse_filters($_GET);
$snapshot = dashboard_snapshot(get_pdo(), time(), $filters);

require __DIR__ . '/php/header.php';
?>

<section class="page-hero">
  <div class="wrap page-hero-inner page-hero-split">
    <div>
      <h1>Security dashboard</h1>
      <p>Read-only view of the activity log. It refreshes by itself every 60 seconds.
        <span id="dash-updated" class="dash-updated">Updated <?= h($snapshot['generated']) ?></span></p>
    </div>
    <a href="review-tips.php" class="btn btn-primary">Review tips</a>
  </div>
</section>

<div class="wrap page-body">

<div id="dash-status" class="dash-status" role="status"></div>

<noscript><div class="general-error">This dashboard needs JavaScript to draw its tables.</div></noscript>

<!-- The first snapshot travels in a data attribute: h() makes it safe, dashboard.js reads it. -->
<div id="dashboard" data-snapshot="<?= h(json_encode($snapshot, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE)) ?>">

  <section class="cards" id="dash-cards" aria-label="Today's summary"></section>

  <section class="card">
    <h2>Failed log-ins per hour <span class="muted">(last 24 hours, Philippine time)</span></h2>
    <div id="dash-chart" class="chart-box"></div>
  </section>

  <div class="dash-two">
    <section class="card">
      <h2>Top IP addresses <span class="muted">(failures, 24 h)</span></h2>
      <table class="data-table" id="dash-ips">
        <thead><tr><th>IP address</th><th>Failures</th><th>Blocked now?</th></tr></thead>
        <tbody></tbody>
      </table>
    </section>

    <section class="card">
      <h2>Flags <span class="muted">(from the monitoring script)</span></h2>
      <table class="data-table" id="dash-flags">
        <thead><tr><th>Severity</th><th>Pattern</th><th>Target</th><th>Details</th><th>Date</th></tr></thead>
        <tbody></tbody>
      </table>
    </section>
  </div>

  <section class="card">
    <h2>Recent events <span class="muted">(latest 50)</span></h2>

    <form method="get" action="dashboard.php" class="filter-form">
      <div class="field">
        <label for="date_from">From date</label>
        <input type="date" id="date_from" name="date_from" value="<?= h($filters['date_from']) ?>">
      </div>
      <div class="field">
        <label for="date_to">To date</label>
        <input type="date" id="date_to" name="date_to" value="<?= h($filters['date_to']) ?>">
      </div>
      <div class="field">
        <label for="event_type">Event type</label>
        <select id="event_type" name="event_type">
          <option value="">All events</option>
          <?php foreach (DASHBOARD_EVENT_TYPES as $type): ?>
            <option value="<?= h($type) ?>" <?= $filters['event_type'] === $type ? 'selected' : '' ?>><?= h($type) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="100" placeholder="e.g. adminuser" value="<?= h($filters['username']) ?>">
      </div>
      <div class="field">
        <label for="ip">IP address</label>
        <input type="text" id="ip" name="ip" maxlength="45" placeholder="e.g. 192.168.1.5" value="<?= h($filters['ip']) ?>">
      </div>
      <div class="filter-actions">
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="dashboard.php" class="btn btn-secondary">Reset</a>
      </div>
    </form>

    <div class="table-scroll">
      <table class="data-table" id="dash-events">
        <thead><tr><th>Time (PHT)</th><th>Event</th><th>Who</th><th>Details</th></tr></thead>
        <tbody></tbody>
      </table>
    </div>
  </section>
</div>

</div>

<script src="<?= asset('js/dashboard.js') ?>"></script>
<?php require __DIR__ . '/php/footer.php'; ?>
