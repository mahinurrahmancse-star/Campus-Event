<?php
require_once '../config.php';
require_admin();
$id = (int)($_GET['id'] ?? 0);

$st = $pdo->prepare('SELECT * FROM events WHERE event_id = ?');
$st->execute([$id]);
$ev = $st->fetch();
if (!$ev) { flash('Event not found.', 'error'); redirect('/admin/events.php'); }

$st = $pdo->prepare('SELECT u.student_id, u.full_name, u.email, r.registered_at
                     FROM registrations r JOIN users u ON u.user_id = r.user_id
                     WHERE r.event_id = ? ORDER BY r.registered_at');
$st->execute([$id]);
$rows = $st->fetchAll();
$pageTitle = 'Attendees';
include '../includes/header.php';
?>
<a href="events.php">&larr; Back</a>
<h1>Attendees: <?= e($ev['title']) ?></h1>
<p><?= count($rows) ?> of <?= (int)$ev['capacity'] ?> seats filled.</p>
<?php if (!$rows): ?>
  <p class="empty">No registrations yet.</p>
<?php else: ?>
<div class="table-wrap">
<table>
  <thead><tr><th>#</th><th>Student ID</th><th>Name</th><th>Email</th><th>Registered on</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $i => $r): ?>
    <tr><td><?= $i + 1 ?></td><td><?= e($r['student_id']) ?></td><td><?= e($r['full_name']) ?></td>
        <td><?= e($r['email']) ?></td><td><?= date('d M Y, g:i A', strtotime($r['registered_at'])) ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
<?php include '../includes/footer.php'; ?>
