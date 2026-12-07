<?php
require_once 'config.php';
if (is_logged_in()) redirect('/index.php');
$pageTitle = 'Login';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id   = trim($_POST['student_id'] ?? '');
    $pass = $_POST['password'] ?? '';
    $st = $pdo->prepare('SELECT * FROM users WHERE student_id = ?');
    $st->execute([$id]);
    $u = $st->fetch();
    if ($u && password_verify($pass, $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u['user_id'];
        $_SESSION['name']    = $u['full_name'];
        $_SESSION['role']    = $u['role'];
        flash('Welcome back, ' . $u['full_name'] . '!');
        redirect($u['role'] === 'admin' ? '/admin/events.php' : '/index.php');
    }
    $error = 'Invalid Student ID or password.';
}
include 'includes/header.php';
?>
<div class="form-box">
  <h1>Login</h1>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <label>Student ID<input type="text" name="student_id" required></label>
    <label>Password<input type="password" name="password" required></label>
    <button class="btn btn-primary" type="submit">Login</button>
  </form>
  <p>No account? <a href="signup.php">Sign up</a></p>
</div>
<?php include 'includes/footer.php'; ?>
