<?php // Opened directly in the address bar? Pretend it does not exist (section 15).
if (basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === basename(__FILE__)) { http_response_code(404); exit('Page Not Found'); } ?>
</main>

<footer class="site-footer">
  <p>&copy; <?= date('Y') ?> Ralph Matthew Ambray. All rights reserved.</p>
</footer>

<?php if (is_logged_in()): ?>
<script src="<?= asset('js/idle.js') ?>" data-timeout-seconds="<?= (int) IDLE_TIMEOUT_SECONDS ?>"></script>
<?php endif; ?>
</body>
</html>