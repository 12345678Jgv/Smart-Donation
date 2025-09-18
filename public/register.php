<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../lib/util.php';

if (is_post()) {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $role = $_POST['role'] ?? 'donor';
  $location = trim($_POST['location'] ?? '');
  if (!$name || !$email || !$password) { flash('err', 'All fields required'); }
  else {
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $approved = ($role === 'ngo') ? 0 : 1;
    $stmt = $mysqli->prepare('INSERT INTO users(name, email, password_hash, role, location, approved) VALUES (?,?,?,?,?,?)');
    $stmt->bind_param('sssssi', $name, $email, $hash, $role, $location, $approved);
    if ($stmt->execute()) { flash('ok', 'Account created. You can login now.'); redirect('/login.php'); }
    else { flash('err', 'Email already exists or error creating user'); }
  }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Register</title><link rel="stylesheet" href="/assets/style.css"></head>
<body>
<div class="header"><a href="/">Smart Donation</a></div>
<div class="container">
  <?php if ($m = flash('ok')): ?><div class="alert"><?= e($m) ?></div><?php endif; ?>
  <?php if ($m = flash('err')): ?><div class="alert"><?= e($m) ?></div><?php endif; ?>
  <div class="card">
    <form method="post">
      <label class="label">Name</label>
      <input class="input" name="name" required>
      <label class="label">Email</label>
      <input class="input" type="email" name="email" required>
      <label class="label">Password</label>
      <input class="input" type="password" name="password" required>
      <label class="label">Role</label>
      <select class="input" name="role">
        <option value="donor">Donor</option>
        <option value="ngo">NGO</option>
      </select>
      <label class="label">Location</label>
      <input class="input" name="location" placeholder="City, Country">
      <div style="margin-top:.75rem">
        <button class="btn primary" type="submit">Create account</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>
