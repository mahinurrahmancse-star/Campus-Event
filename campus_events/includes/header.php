<?php /* expects config.php already loaded; optional $pageTitle */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Campus Events') ?> | ULAB Campus Events</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container nav">
    <a class="brand" href="<?= BASE_URL ?>/index.php">Campus<span>Events</span></a>
    <input type="checkbox" id="menu-toggle" class="menu-toggle">
    <label for="menu-toggle" class="menu-icon">&#9776;</label>
    <nav class="menu">
      <a href="<?= BASE_URL ?>/index.php">Events</a>
      <?php if (is_logged_in() && !is_admin()): ?>
        <a href="<?= BASE_URL ?>/my_events.php">My Registrations</a>
      <?php endif; ?>
      <?php if (is_admin()): ?>
        <a href="<?= BASE_URL ?>/admin/events.php">Manage Events</a>
      <?php endif; ?>
      <?php if (is_logged_in()): ?>
        <span class="who"><?= e($_SESSION['name']) ?></span>
        <form method="post" action="<?= BASE_URL ?>/logout.php" style="display:inline">
          <?= csrf_field() ?><button class="linkbtn" type="submit">Logout</button>
        </form>
      <?php else: ?>
        <a href="<?= BASE_URL ?>/login.php">Login</a>
        <a href="<?= BASE_URL ?>/signup.php">Sign up</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
<?php if (!empty($_SESSION['flash'])): [$fm, $ft] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="alert alert-<?= e($ft) ?>"><?= e($fm) ?></div>
<?php endif; ?>
