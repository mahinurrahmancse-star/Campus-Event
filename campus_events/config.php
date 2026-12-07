<?php
// ---------- Database & session configuration ----------
session_start();

define('BASE_URL', '/campus_events');

$DB_HOST = 'localhost';
$DB_NAME = 'campus_events';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $ex) {
    die('Database connection failed. Is MySQL running in XAMPP?');
}

// ---------- Helpers ----------
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function is_logged_in() { return isset($_SESSION['user_id']); }
function is_admin() { return ($_SESSION['role'] ?? '') === 'admin'; }

function require_login() {
    if (!is_logged_in()) { flash('Please log in first.', 'error'); redirect('/login.php'); }
}
function require_admin() {
    if (!is_admin()) { flash('Admin access only.', 'error'); redirect('/index.php'); }
}
function redirect($path) { header('Location: ' . BASE_URL . $path); exit; }

function flash($msg, $type = 'success') { $_SESSION['flash'] = [$msg, $type]; }

// CSRF protection
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        die('Invalid request (CSRF check failed).');
    }
}

function back_url($eid) {
    switch ($_POST['back'] ?? '') {
        case 'event': return '/event.php?id=' . (int)$eid;
        case 'my':    return '/my_events.php';
        default:      return '/index.php';
    }
}

// Register / Cancel / Login button shown on cards and detail page
function action_button($ev, $back = 'index') {
    $left = $ev['capacity'] - $ev['taken'];
    if (!is_logged_in()) {
        return '<a class="btn btn-primary" href="' . BASE_URL . '/login.php">Login to register</a>';
    }
    if (is_admin()) return '';
    $form = '<form method="post" action="' . BASE_URL . '/%s" style="display:inline">'
          . csrf_field()
          . '<input type="hidden" name="event_id" value="' . (int)$ev['event_id'] . '">'
          . '<input type="hidden" name="back" value="' . e($back) . '">'
          . '<button class="btn %s" type="submit" %s>%s</button></form>';
    if ($ev['mine']) {
        return sprintf($form, 'cancel_event.php', 'btn-danger', 'onclick="return confirm(\'Cancel your registration?\')"', 'Cancel registration');
    }
    if ($left <= 0) return '<button class="btn" disabled>Event full</button>';
    return sprintf($form, 'register_event.php', 'btn-primary', '', 'Register');
}
