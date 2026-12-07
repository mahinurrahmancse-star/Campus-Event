<?php
require_once '../config.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/admin/events.php');
csrf_check();
$st = $pdo->prepare('DELETE FROM events WHERE event_id = ?');
$st->execute([(int)($_POST['event_id'] ?? 0)]);
flash($st->rowCount() ? 'Event deleted.' : 'Event not found.', $st->rowCount() ? 'success' : 'error');
redirect('/admin/events.php');
