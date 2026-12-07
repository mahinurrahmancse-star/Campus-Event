<?php
require_once 'config.php';
require_login();
$pageTitle = 'My Registrations';

$st = $pdo->prepare("SELECT e.*, r.registered_at,
      (SELECT COUNT(*) FROM registrations x WHERE x.event_id = e.event_id) AS taken,
      1 AS mine
      FROM registrations r JOIN events e ON e.event_id = r.event_id
      WHERE r.user_id = ? ORDER BY e.event_date, e.event_time");
$st->execute([$_SESSION['user_id']]);
$rows = $st->fetchAll();
include 'includes/header.php';
?>
<h1>My Registrations</h1>
<?php if (!$rows): ?>
  <p class="empty">You have not registered for any events yet. <a href="index.php">Browse events</a></p>
<?php else: ?>
<div class="table-wrap">
<table>
  <thead><tr><th>Event</th><th>Date &amp; Time</th><th>Venue</th><th>Registered on</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): $past = $r['event_date'] < date('Y-m-d'); ?>
    <tr>
      <td><a href="event.php?id=<?= (int)$r['event_id'] ?>"><?= e($r['title']) ?></a></td>
      <td><?= date('d M Y', strtotime($r['event_date'])) ?>, <?= date('g:i A', strtotime($r['event_time'])) ?></td>
      <td><?= e($r['venue']) ?></td>
      <td><?= date('d M Y', strtotime($r['registered_at'])) ?></td>
      <td><?= $past ? '<span class="badge">Completed</span>' : action_button($r, 'my') ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
