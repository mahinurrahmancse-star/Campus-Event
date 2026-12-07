<?php
require_once 'config.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/index.php');
csrf_check();

$eid = (int)($_POST['event_id'] ?? 0);
$st = $pdo->prepare('DELETE FROM registrations WHERE user_id = ? AND event_id = ?');
$st->execute([$_SESSION['user_id'], $eid]);
flash($st->rowCount() ? 'Your registration has been cancelled.' : 'No registration found.', $st->rowCount() ? 'success' : 'error');
redirect(back_url($eid));
