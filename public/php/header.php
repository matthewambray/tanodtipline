<?php
/**
 * public/php/header.php
 * ------------------------------------------------------------------
 * Included by every page AFTER bootstrap.php. The including page
 * should set $page_title and $current_page ('home' | 'login' |
 * 'register' | '' ) before requiring this file. The nav links
 * follow the exact table in handout section 3.2 — logged-in state
 * always wins, regardless of $current_page.
 * ------------------------------------------------------------------
 */

// Opened directly in the address bar? Pretend it does not exist (section 15).
if (basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === basename(__FILE__)) { http_response_code(404); exit('Page Not Found'); }

if (!isset($page_title))   { $page_title = 'TanodTipLine'; }
if (!isset($current_page)) { $current_page = ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h($page_title) ?> — TanodTipLine</title>
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>

<div class="site-brand">
  <div class="site-brand-inner">
    <svg class="site-brand-mark" width="34" height="38" viewBox="0 0 34 38" aria-hidden="true" focusable="false">
      <path d="M17 1.5 31.5 6v12.5c0 9-6.2 15.6-14.5 18-8.3-2.4-14.5-9-14.5-18V6z" fill="#F6B21A"/>
      <circle cx="17" cy="15.5" r="4.6" fill="#0E2A5C"/>
      <path d="M14.8 18.6h4.4l1.5 9H13.3z" fill="#0E2A5C"/>
    </svg>
    <span class="site-brand-name">TanodTipLine</span>
    <span class="site-brand-tag">Confidential Community Crime Tip System</span>
  </div>
</div>

<header class="site-header">
  <nav class="site-nav" aria-label="Main navigation">
    <?php $here = fn(string $page): string => $current_page === $page ? ' aria-current="page"' : ''; ?>
    <?php if (is_logged_in()): ?>
      <a href="index.php"<?= $here('home') ?>>Home</a>
      <a href="logout.php">Log-out</a>
    <?php elseif ($current_page === 'login'): ?>
      <a href="index.php"<?= $here('home') ?>>Home</a>
      <a href="register.php">Register</a>
    <?php elseif ($current_page === 'register'): ?>
      <a href="index.php"<?= $here('home') ?>>Home</a>
      <a href="login.php">Log-in</a>
    <?php else: ?>
      <a href="index.php"<?= $here('home') ?>>Home</a>
      <a href="register.php"<?= $here('register') ?>>Register</a>
      <a href="login.php"<?= $here('login') ?>>Log-in</a>
    <?php endif; ?>
  </nav>
</header>

<main class="site-main<?= isset($main_class) && $main_class !== '' ? ' ' . h($main_class) : '' ?>">