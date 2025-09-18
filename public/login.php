<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/util.php';

if (is_post()) {
  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';
  if (login($email, $password)) {
    redirect('/dashboard.php');
  } else {
    flash('err', 'Invalid credentials');
  }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title><link rel="stylesheet" href="/assets/style.css"></head>
<body>
<div class="header"><a href="/">Smart Donation</a></div>
<div class="container">
  <?php if ($m = flash('err')): ?><div class="alert"><?= e($m) ?></div><?php endif; ?>
  <div class="card">
    <form method="post">
      <label class="label">Email</label>
      <input class="input" type="email" name="email" required>
      <label class="label">Password</label>
      <input class="input" type="password" name="password" required>
      <div style="margin-top:.75rem">
        <button class="btn primary" type="submit">Login</button>
        <a class="btn" href="/register.php">Create account</a>
      </div>
    </form>
  </div>
</div>
</body>
</html>
