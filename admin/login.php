<?php
declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';

if (current_admin() !== null) {
    redirect('/admin/');
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(post_value('email'));
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    $statement = db()->prepare('SELECT id, name, email, password_hash FROM admins WHERE email = :email LIMIT 1');
    $statement->execute(['email' => $email]);
    $admin = $statement->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        if (password_needs_rehash($admin['password_hash'], PASSWORD_DEFAULT)) {
            $rehash = db()->prepare('UPDATE admins SET password_hash = :hash WHERE id = :id');
            $rehash->execute(['hash' => password_hash($password, PASSWORD_DEFAULT), 'id' => $admin['id']]);
        }
        login_admin($admin);
        redirect('/admin/');
    }
    $error = 'The email or password was incorrect.';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin sign in · SWD Blog</title>
  <link rel="stylesheet" href="<?= e(site_url('/assets/style.css')) ?>">
</head>
<body class="login-page">
  <main class="login-card">
    <a class="brand" href="<?= e(site_url('/')) ?>">swd<span>.</span>blog</a>
    <p class="eyebrow">Administration</p>
    <h1>Welcome back</h1>
    <p class="muted">Sign in to manage your blog.</p>
    <?php render_flash(); ?>
    <?php if ($error !== null): ?><div class="notice notice-error"><?= e($error) ?></div><?php endif; ?>
    <form class="form-grid" method="post" action="<?= e(site_url('/admin/login.php')) ?>">
      <?= csrf_field() ?>
      <div class="field"><label for="email">Email address</label><input class="form-control" id="email" name="email" type="email" autocomplete="username" required value="<?= e(isset($_POST['email']) && is_string($_POST['email']) ? $_POST['email'] : '') ?>"></div>
      <div class="field"><label for="password">Password</label><input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required></div>
      <button class="button" type="submit">Sign in</button>
    </form>
  </main>
</body>
</html>
