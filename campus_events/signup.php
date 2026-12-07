<?php
require_once 'config.php';
if (is_logged_in()) redirect('/index.php');
$pageTitle = 'Sign up';
$errors = []; $old = ['student_id' => '', 'full_name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $old['student_id'] = trim($_POST['student_id'] ?? '');
    $old['full_name']  = trim($_POST['full_name'] ?? '');
    $old['email']      = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';

    if (!preg_match('/^[A-Za-z0-9]{5,20}$/', $old['student_id'])) $errors[] = 'Student ID must be 5-20 letters/digits.';
    if ($old['full_name'] === '' || mb_strlen($old['full_name']) > 100) $errors[] = 'Enter your full name.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (strlen($pass) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($pass !== $pass2) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $chk = $pdo->prepare('SELECT 1 FROM users WHERE student_id = ? OR email = ?');
        $chk->execute([$old['student_id'], $old['email']]);
        if ($chk->fetch()) {
            $errors[] = 'Student ID or email is already registered.';
        } else {
            $ins = $pdo->prepare('INSERT INTO users (student_id, full_name, email, password) VALUES (?,?,?,?)');
            $ins->execute([$old['student_id'], $old['full_name'], $old['email'], password_hash($pass, PASSWORD_DEFAULT)]);
            flash('Account created. Please log in.');
            redirect('/login.php');
        }
    }
}
include 'includes/header.php';
?>
<div class="form-box">
  <h1>Create account</h1>
  <?php foreach ($errors as $er): ?><div class="alert alert-error"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post">
    <?= csrf_field() ?>
    <label>Student ID<input type="text" name="student_id" value="<?= e($old['student_id']) ?>" required></label>
    <label>Full name<input type="text" name="full_name" value="<?= e($old['full_name']) ?>" required></label>
    <label>Email<input type="email" name="email" value="<?= e($old['email']) ?>" required></label>
    <label>Password<input type="password" name="password" required></label>
    <label>Confirm password<input type="password" name="password2" required></label>
    <button class="btn btn-primary" type="submit">Sign up</button>
  </form>
  <p>Already have an account? <a href="login.php">Log in</a></p>
</div>
<?php include 'includes/footer.php'; ?>
