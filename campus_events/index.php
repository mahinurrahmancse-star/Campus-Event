<?php
require_once 'config.php';
$pageTitle = 'Upcoming Events';

$q   = trim($_GET['q'] ?? '');
$cat = trim($_GET['category'] ?? '');
$uid = $_SESSION['user_id'] ?? 0;

$sql = "SELECT e.*,
          (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.event_id) AS taken,
          (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.event_id AND r.user_id = :uid) AS mine
        FROM events e
        WHERE e.event_date >= CURDATE()
          AND (e.title LIKE :q1 OR e.description LIKE :q2 OR e.venue LIKE :q3)";
$params = [':uid' => $uid, ':q1' => "%$q%", ':q2' => "%$q%", ':q3' => "%$q%"];
if ($cat !== '') { $sql .= " AND e.category = :cat"; $params[':cat'] = $cat; }
$sql .= " ORDER BY e.event_date, e.event_time";

$st = $pdo->prepare($sql);
$st->execute($params);
$events = $st->fetchAll();
$cats = $pdo->query("SELECT DISTINCT category FROM events ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

include 'includes/header.php';
?>
<h1>Upcoming Campus Events</h1>

<form class="filter" method="get">
  <input type="text" name="q" placeholder="Search events..." value="<?= e($q) ?>">
  <select name="category">
    <option value="">All categories</option>
    <?php foreach ($cats as $c): ?>
      <option value="<?= e($c) ?>" <?= $c === $cat ? 'selected' : '' ?>><?= e($c) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn btn-primary" type="submit">Search</button>
</form>

<?php if (!$events): ?>
  <p class="empty">No upcoming events found.</p>
<?php else: ?>
<div class="grid">
  <?php foreach ($events as $ev): $left = $ev['capacity'] - $ev['taken']; ?>
  <article class="card">
    <span class="badge"><?= e($ev['category']) ?></span>
    <h3><?= e($ev['title']) ?></h3>
    <p class="meta">&#128197; <?= date('D, d M Y', strtotime($ev['event_date'])) ?> at <?= date('g:i A', strtotime($ev['event_time'])) ?></p>
    <p class="meta">&#128205; <?= e($ev['venue']) ?></p>
    <p><?= e(mb_strimwidth($ev['description'], 0, 90, '...')) ?></p>
    <p class="seats <?= $left <= 5 ? 'low' : '' ?>"><?= max($left, 0) ?> of <?= (int)$ev['capacity'] ?> seats left</p>
    <div class="actions">
      <a class="btn" href="event.php?id=<?= (int)$ev['event_id'] ?>">Details</a>
      <?= action_button($ev, 'index') ?>
    </div>
  </article>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
