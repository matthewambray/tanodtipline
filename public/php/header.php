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

if (!isset($page_title))   { $page_title = 'TanodTipLine'; }
if (!isset($current_page)) { $current_page = ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h($page_title) ?> — TanodTipLine</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="site-brand">
  <div class="site-brand-inner">
    <span class="site-brand-name">TanodTipLine</span>
    <span class="site-brand-tag">Confidential Community Crime Tip System</span>
  </div>
</div>

<header class="site-header">
  <nav class="site-nav" aria-label="Main navigation">
    <?php if (is_logged_in()): ?>
      <a href="index.php">Home</a>
      <a href="logout.php">Log-out</a>
    <?php elseif ($current_page === 'login'): ?>
      <a href="index.php">Home</a>
      <a href="register.php">Register</a>
    <?php elseif ($current_page === 'register'): ?>
      <a href="index.php">Home</a>
      <a href="login.php">Log-in</a>
    <?php else: ?>
      <a href="index.php">Home</a>
      <a href="register.php">Register</a>
      <a href="login.php">Log-in</a>
    <?php endif; ?>
  </nav>
</header>

<main class="site-main">