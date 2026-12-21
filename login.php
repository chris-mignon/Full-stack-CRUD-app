<?php
require_once __DIR__ . '/inc/helpers.php';
if (is_admin()) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $okUser = hash_equals(ADMIN_USER, (string)($_POST['username'] ?? ''));
    $okPass = hash_equals(ADMIN_PASSWORD, (string)($_POST['password'] ?? ''));
    if ($okUser && $okPass) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        redirect('index.php');
    }
    $error = 'Incorrect username or password.';
    usleep(400000); // slow down guessing
}
$title = 'Admin login';
require __DIR__ . '/inc/header.php';
?>
<section class="page-head"><div><p class="kicker">Inquiry desk</p><h1>Admin login</h1></div></section>
<form method="post" class="card form narrow">
  <?= csrf_field() ?>
  <?php if ($error): ?><p class="field-error" role="alert"><?= e($error) ?></p><?php endif; ?>
  <div class="row"><label for="username">Username</label><input id="username" name="username" autocomplete="username" required></div>
  <div class="row"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
  <div class="actions"><button class="btn" type="submit">Log in</button></div>
</form>
<?php require __DIR__ . '/inc/footer.php'; ?>
