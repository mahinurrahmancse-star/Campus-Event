<?php
require_once '../config.php';
require_admin();

$id = (int)($_GET['id'] ?? $_POST['event_id'] ?? 0);
$ev = ['title'=>'','description'=>'','category'=>'','venue'=>'','event_date'=>'','event_time'=>'','capacity'=>50];
$taken = 0;

if ($id) {
    $st = $pdo->prepare('SELECT * FROM events WHERE event_id = ?');
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) { flash('Event not found.', 'error'); redirect('/admin/events.php'); }
    $ev = $row;
    $c = $pdo->prepare('SELECT COUNT(*) FROM registrations WHERE event_id = ?');
    $c->execute([$id]);
    $taken = (int)$c->fetchColumn();
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach (['title','description','category','venue','event_date','event_time'] as $f) $ev[$f] = trim($_POST[$f] ?? '');
    $ev['capacity'] = (int)($_POST['capacity'] ?? 0);

    if ($ev['title'] === '' || mb_strlen($ev['title']) > 150) $errors[] = 'Title is required (max 150 chars).';
    if ($ev['category'] === '' || mb_strlen($ev['category']) > 50) $errors[] = 'Category is required.';
    if ($ev['venue'] === '' || mb_strlen($ev['venue']) > 100) $errors[] = 'Venue is required.';
    $d = DateTime::createFromFormat('Y-m-d', $ev['event_date']);
    if (!$d || $d->format('Y-m-d') !== $ev['event_date']) $errors[] = 'Enter a valid date.';
    if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $ev['event_time'])) $errors[] = 'Enter a valid time.';
    if ($ev['capacity'] < 1) $errors[] = 'Capacity must be at least 1.';
    if ($id && $ev['capacity'] < $taken) $errors[] = "Capacity cannot be lower than current registrations ($taken).";

    if (!$errors) {
        if ($id) {
            $q = $pdo->prepare('UPDATE events SET title=?, description=?, category=?, venue=?, event_date=?, event_time=?, capacity=? WHERE event_id=?');
            $q->execute([$ev['title'],$ev['description'],$ev['category'],$ev['venue'],$ev['event_date'],$ev['event_time'],$ev['capacity'],$id]);
            flash('Event updated.');
        } else {
            $q = $pdo->prepare('INSERT INTO events (title, description, category, venue, event_date, event_time, capacity) VALUES (?,?,?,?,?,?,?)');
            $q->execute([$ev['title'],$ev['description'],$ev['category'],$ev['venue'],$ev['event_date'],$ev['event_time'],$ev['capacity']]);
            flash('Event created.');
        }
        redirect('/admin/events.php');
    }
}
$pageTitle = $id ? 'Edit Event' : 'Add Event';
include '../includes/header.php';
?>
<div class="form-box wide">
  <h1><?= $id ? 'Edit event' : 'Add event' ?></h1>
  <?php foreach ($errors as $er): ?><div class="alert alert-error"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="event_id" value="<?= $id ?>">
    <label>Title<input type="text" name="title" value="<?= e($ev['title']) ?>" required></label>
    <label>Description<textarea name="description" rows="4"><?= e($ev['description']) ?></textarea></label>
    <label>Category<input type="text" name="category" value="<?= e($ev['category']) ?>" placeholder="Technical, Cultural, Workshop..." required></label>
    <label>Venue<input type="text" name="venue" value="<?= e($ev['venue']) ?>" required></label>
    <div class="two-col">
      <label>Date<input type="date" name="event_date" value="<?= e($ev['event_date']) ?>" required></label>
      <label>Time<input type="time" name="event_time" value="<?= e(substr($ev['event_time'],0,5)) ?>" required></label>
    </div>
    <label>Capacity<input type="number" name="capacity" min="1" value="<?= (int)$ev['capacity'] ?>" required></label>
    <button class="btn btn-primary" type="submit">Save</button>
    <a class="btn" href="events.php">Cancel</a>
  </form>
</div>
<?php include '../includes/footer.php'; ?>
