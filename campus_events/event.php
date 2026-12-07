<?php
require_once 'config.php';
$id  = (int)($_GET['id'] ?? 0);
$uid = $_SESSION['user_id'] ?? 0;

$st = $pdo->prepare("SELECT e.*,
      (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.event_id) AS taken,
      (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.event_id AND r.user_id = :uid) AS mine
      FROM events e WHERE e.event_id = :id");
$st->execute([':uid' => $uid, ':id' => $id]);
$ev = $st->fetch();
if (!$ev) { flash('Event not found.', 'error'); redirect('/index.php'); }

$pageTitle = $ev['title'];
$left = $ev['capacity'] - $ev['taken'];
include 'includes/header.php';
?>
<a href="index.php">&larr; Back to events</a>
<div class="detail">
  <span class="badge"><?= e($ev['category']) ?></span>
  <h1><?= e($ev['title']) ?></h1>
  <p class="meta">&#128197; <?= date('l, d F Y', strtotime($ev['event_date'])) ?> at <?= date('g:i A', strtotime($ev['event_time'])) ?></p>
  <p class="meta">&#128205; <?= e($ev['venue']) ?></p>
  <p><?= nl2br(e($ev['description'])) ?></p>
  <p class="seats <?= $left <= 5 ? 'low' : '' ?>"><?= max($left, 0) ?> of <?= (int)$ev['capacity'] ?> seats left</p>
  <?php if (strtotime($ev['event_date']) < strtotime(date('Y-m-d'))): ?>
    <p class="empty">This event has already taken place.</p>
  <?php else: echo action_button($ev, 'event'); endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
