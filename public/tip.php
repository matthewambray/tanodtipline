<?php
require_once __DIR__ . '/php/bootstrap.php';
require_once __DIR__ . '/php/validation.php';
require_once __DIR__ . '/php/tips.php';

require_login(); // only signed-in residents can send a tip

$page_title   = 'Submit a tip';
$current_page = 'tip';
$main_class   = 'site-main-wide';

$userId = (string) current_user_id();

// The resident's own barangay is the starting choice; they may pick another.
$me = get_pdo()->prepare('SELECT service_barangay, username FROM users WHERE id_number = :id LIMIT 1');
$me->execute(['id' => $userId]);
$meRow = $me->fetch();
if (!$meRow) {
    destroy_session();
    header('Location: login.php');
    exit;
}

$fields = ['category', 'barangay', 'incident_date', 'location', 'description'];
$old    = array_fill_keys($fields, '');
$old['barangay'] = (string) $meRow['service_barangay'];
$errors = array_fill_keys($fields, '');
$general = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (trim((string) ($_POST['website'] ?? '')) !== '') {
        // Honeypot (protection 8): a person never sees this field. Refuse silently.
        log_error('Honeypot triggered on tip form from IP ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));

    } elseif (!csrf_check($_POST['csrf_token'] ?? null)) {
        log_activity('CSRF_REJECTED', $meRow['username'], $userId, 'page=tip');
        $general = 'Your session expired. Please refresh the page and try again.';

    } else {
        foreach ($fields as $f) {
            $old[$f] = trim((string) ($_POST[$f] ?? ''));
        }
        $old['description'] = str_replace(["\r\n", "\r"], "\n", $old['description']);

        $errors['category']      = validate_tip_category($old['category']) ?? '';
        $errors['barangay']      = validate_service_barangay($old['barangay']) ?? '';
        $errors['incident_date'] = validate_tip_date($old['incident_date']) ?? '';
        $errors['location']      = validate_tip_location($old['location']) ?? '';
        $errors['description']   = validate_tip_description($old['description']) ?? '';

        if (implode('', $errors) === '') {
            if (tips_sent_last_hour($userId) >= TIP_MAX_PER_HOUR) {
                $general = 'You have sent several tips recently. Please wait a while before sending another.';
            } else {
                try {
                    $ref = save_tip($userId, [
                        'category'      => $old['category'],
                        'barangay'      => $old['barangay'],
                        'incident_date' => $old['incident_date'],
                        'location'      => $old['location'],
                        'description'   => $old['description'],
                    ]);
                    log_activity('TIP_SUBMITTED', $meRow['username'], $userId, 'ref=' . $ref . '; category=' . $old['category']);
                    header('Location: my-tips.php?ref=' . urlencode($ref) . '&sent=1'); // redirect: reload cannot re-send
                    exit;
                } catch (Throwable $e) {
                    log_error('Saving a tip failed: ' . $e->getMessage());
                    $general = 'Something went wrong while saving your tip. Please try again.';
                }
            }
        }
    }
}

$today = (new DateTime('today', new DateTimeZone('Asia/Manila')))->format('Y-m-d');
$min   = (new DateTime('today', new DateTimeZone('Asia/Manila')))->modify('-1 year')->format('Y-m-d');

function tip_err(array $errors, string $name): string
{
    return '<span class="error-msg' . ($errors[$name] !== '' ? ' show' : '') . '">' . h($errors[$name]) . '</span>';
}

require __DIR__ . '/php/header.php';
?>

<section class="page-hero">
  <div class="wrap">
    <h1>Submit a tip</h1>
    <p>Tell the barangay what you saw. The location and your description are stored encrypted, and only you can read them back.</p>
  </div>
</section>

<div class="wrap page-body">

<?php if ($general !== ''): ?><div class="general-error"><?= h($general) ?></div><?php endif; ?>

<div class="tip-grid">
<form id="form-tip" method="post" action="tip.php" novalidate
      data-desc-min="<?= (int) TIP_DESCRIPTION_MIN ?>" data-desc-max="<?= (int) TIP_DESCRIPTION_MAX ?>"
      data-loc-min="<?= (int) TIP_LOCATION_MIN ?>" data-loc-max="<?= (int) TIP_LOCATION_MAX ?>">
  <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">

  <div class="hp-field" aria-hidden="true">
    <label for="website">Website</label>
    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
  </div>

  <section class="card">
    <h2 class="step-title"><span class="step-num">1</span> The incident</h2>
    <div class="field">
      <label for="category">What kind of incident? <span class="required-mark">*</span></label>
      <select id="category" name="category" class="<?= $errors['category'] !== '' ? 'field-invalid' : '' ?>">
        <option value="">Select a category</option>
        <?php foreach (TIP_CATEGORIES as $c): ?>
          <option value="<?= h($c) ?>" <?= $old['category'] === $c ? 'selected' : '' ?>><?= h($c) ?></option>
        <?php endforeach; ?>
      </select>
      <?= tip_err($errors, 'category') ?>
    </div>

    <h2 class="step-title"><span class="step-num">2</span> Where and when</h2>
    <div class="field-row">
      <div class="field">
        <label for="barangay">Barangay where it happened <span class="required-mark">*</span></label>
        <select id="barangay" name="barangay" class="<?= $errors['barangay'] !== '' ? 'field-invalid' : '' ?>">
          <?php foreach (SERVICE_BARANGAYS as $b): ?>
            <option value="<?= h($b) ?>" <?= $old['barangay'] === $b ? 'selected' : '' ?>><?= h($b) ?></option>
          <?php endforeach; ?>
        </select>
        <?= tip_err($errors, 'barangay') ?>
      </div>
      <div class="field">
        <label for="incident_date">Date it happened <span class="required-mark">*</span></label>
        <input type="date" id="incident_date" name="incident_date" min="<?= h($min) ?>" max="<?= h($today) ?>"
               value="<?= h($old['incident_date']) ?>" class="<?= $errors['incident_date'] !== '' ? 'field-invalid' : '' ?>">
        <?= tip_err($errors, 'incident_date') ?>
      </div>
    </div>

    <div class="field">
      <label for="location">Where exactly? <span class="required-mark">*</span></label>
      <input type="text" id="location" name="location" maxlength="<?= (int) TIP_LOCATION_MAX ?>" placeholder="e.g. Near the basketball court, Purok 3"
             value="<?= h($old['location']) ?>" class="<?= $errors['location'] !== '' ? 'field-invalid' : '' ?>">
      <div class="hint">Stored encrypted.</div>
      <?= tip_err($errors, 'location') ?>
    </div>

    <h2 class="step-title"><span class="step-num">3</span> What you saw</h2>
    <div class="field">
      <label for="description">What happened? <span class="required-mark">*</span></label>
      <textarea id="description" name="description" rows="7" maxlength="<?= (int) TIP_DESCRIPTION_MAX ?>"
                placeholder="Say what you saw: what happened, who was there, and anything you remember like clothes, vehicles or direction."
                class="<?= $errors['description'] !== '' ? 'field-invalid' : '' ?>"><?= h($old['description']) ?></textarea>
      <div class="hint"><span id="desc-count"><?= mb_strlen($old['description']) ?></span> / <?= (int) TIP_DESCRIPTION_MAX ?> characters
        (at least <?= (int) TIP_DESCRIPTION_MIN ?>). Stored encrypted.</div>
      <?= tip_err($errors, 'description') ?>
    </div>

    <button type="submit" class="btn btn-primary">Send tip</button>
    <a href="my-tips.php" class="btn btn-secondary">My tips</a>
  </section>
</form>

<aside class="tip-aside" aria-label="Before you send">
  <h2>Before you send</h2>
  <ul>
    <li><strong>In an emergency, call 911 first.</strong> This form is not watched around the clock.</li>
    <li>Say what you saw, where and when. Small details help investigators act.</li>
    <li>You do not need to write your own name. Investigators never see who sent a tip.</li>
    <li>After sending you get a reference code (TIP-&hellip;). Use it to find the tip under My tips.</li>
  </ul>
</aside>
</div>

</div>

<script src="<?= asset('js/tip.js') ?>"></script>
<?php require __DIR__ . '/php/footer.php'; ?>
