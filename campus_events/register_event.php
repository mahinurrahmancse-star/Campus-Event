<?php
require_once 'config.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/index.php');
csrf_check();

$eid = (int)($_POST['event_id'] ?? 0);
if (is_admin()) { flash('Admins cannot register for events.', 'error'); redirect(back_url($eid)); }

try {
    $pdo->beginTransaction();
    $st = $pdo->prepare('SELECT capacity, event_date FROM events WHERE event_id = ? FOR UPDATE');
    $st->execute([$eid]);
    $ev = $st->fetch();
    if (!$ev) throw new Exception('Event not found.');
    if ($ev['event_date'] < date('Y-m-d')) throw new Exception('This event has already passed.');

    $cnt = $pdo->prepare('SELECT COUNT(*) FROM registrations WHERE event_id = ?');
    $cnt->execute([$eid]);
    if ($cnt->fetchColumn() >= $ev['capacity']) throw new Exception('Sorry, this event is full.');

    $ins = $pdo->prepare('INSERT INTO registrations (user_id, event_id) VALUES (?, ?)');
    $ins->execute([$_SESSION['user_id'], $eid]);
    $pdo->commit();
    flash('You are registered for the event!');
} catch (PDOException $ex) {
    $pdo->rollBack();
    flash($ex->getCode() == 23000 ? 'You are already registered for this event.' : 'Something went wrong.', 'error');
} catch (Exception $ex) {
    $pdo->rollBack();
    flash($ex->getMessage(), 'error');
}
redirect(back_url($eid));
