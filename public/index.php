<?php
require_once __DIR__ . '/../lib/auth.php';
$u = current_user();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Smart Donation</title>
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
  <div class="header">
    <strong>Smart Donation</strong>
    <div class="grow"></div>
    <?php if ($u): ?>
      <span>Hello, <?= e($u['name']) ?> (<?= e($u['role']) ?>)</span>
      <a class="btn" href="/dashboard.php">Dashboard</a>
      <a class="btn" href="/logout.php">Logout</a>
    <?php else: ?>
      <a class="btn" href="/login.php">Login</a>
      <a class="btn primary" href="/register.php">Register</a>
    <?php endif; ?>
  </div>
  <div class="container">
    <div class="grid grid-2">
      <div class="card">
        <h2>Give with Confidence</h2>
        <p>Connect with verified NGOs and make an impact where it matters most.</p>
        <a class="btn primary" href="/requests.php">Browse Requests</a>
      </div>
      <div class="card">
        <h3>How it works</h3>
        <ol>
          <li>Admin approves NGOs</li>
          <li>NGOs post needs</li>
          <li>Donors pledge/donate</li>
        </ol>
      </div>
    </div>
    <footer>© Smart Donation</footer>
  </div>
</body>
</html>
