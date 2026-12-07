<?php
require_once '../config.php';
require_admin();
$pageTitle = 'Manage Events';

$events = $pdo->query("SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.event_id) AS taken
                       FROM events e ORDER BY e.event_date DESC, e.event_time")->fetchAll();
include '../includes/header.php';
?>
<div class="row-between">
  <h1>Manage Events</h1>
  <a class="btn btn-primary" href="event_form.php">+ Add event</a>
</div>
<div class="table-wrap">
<table>
  <thead><tr><th>Title</th><th>Category</th><th>Date</th><th>Venue</th><th>Registered</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($events as $ev): ?>
    <tr>
      <td><?= e($ev['title']) ?></td>
      <td><?= e($ev['category']) ?></td>
      <td><?= date('d M Y', strtotime($ev['event_date'])) ?></td>
      <td><?= e($ev['venue']) ?></td>
      <td><?= (int)$ev['taken'] ?> / <?= (int)$ev['capacity'] ?></td>
      <td class="actions">
        <a class="btn" href="attendees.php?id=<?= (int)$ev['event_id'] ?>">Attendees</a>
        <a class="btn" href="event_form.php?id=<?= (int)$ev['event_id'] ?>">Edit</a>
        <form method="post" action="delete_event.php" style="display:inline">
          <?= csrf_field() ?>
          <input type="hidden" name="event_id" value="<?= (int)$ev['event_id'] ?>">
          <button class="btn btn-danger" type="submit" onclick="return confirm('Delete this event and all its registrations?')">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php include '../includes/footer.php'; ?>
