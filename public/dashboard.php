<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/util.php';
require_login();
$u = current_user();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Dashboard</title><link rel="stylesheet" href="/assets/style.css"></head>
<body>
<div class="header">
  <a href="/">Smart Donation</a>
  <div class="grow"></div>
  <span><?= e($u['name']) ?> (<?= e($u['role']) ?>)</span>
  <a class="btn" href="/requests.php">Requests</a>
  <?php if ($u['role']==='ngo'): ?><a class="btn" href="/create_request.php">New Request</a><?php endif; ?>
  <?php if ($u['role']==='admin'): ?><a class="btn" href="/admin.php">Admin</a><?php endif; ?>
  <a class="btn" href="/logout.php">Logout</a>
</div>
<div class="container grid grid-2">
  <div class="card">
    <h2>Welcome</h2>
    <?php if ($u['role']==='ngo' && !$u['approved']): ?>
      <div class="alert"><strong>Pending approval:</strong> An admin must approve your NGO account before posting requests.</div>
    <?php endif; ?>
    <p>Quick links:</p>
    <p>
      <a class="btn" href="/requests.php">Browse Requests</a>
      <?php if ($u['role']==='ngo' && $u['approved']): ?>
        <a class="btn primary" href="/create_request.php">Create Request</a>
      <?php endif; ?>
    </p>
  </div>
  <div class="card">
    <h3>Your Activity</h3>
    <ul>
      <?php
      global $mysqli;
      if ($u['role']==='donor') {
        $stmt = $mysqli->prepare('SELECT d.id, r.description, d.status, d.created_at FROM donations d JOIN requests r ON r.id=d.request_id WHERE d.donor_id = ? ORDER BY d.created_at DESC LIMIT 5');
        $stmt->bind_param('i', $u['id']);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
          echo '<li>Donation #'.e($row['id']).' → '.e($row['description']).' <span class="badge">'.e($row['status']).'</span></li>';
        }
      } elseif ($u['role']==='ngo') {
        $stmt = $mysqli->prepare('SELECT id, description, status, created_at FROM requests WHERE ngo_id = ? ORDER BY created_at DESC LIMIT 5');
        $stmt->bind_param('i', $u['id']);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
          echo '<li>Request #'.e($row['id']).' → '.e($row['description']).' <span class="badge">'.e($row['status']).'</span></li>';
        }
      } else {
        $res = $mysqli->query('SELECT COUNT(*) c FROM users WHERE role="ngo" AND approved=0');
        $pending = $res->fetch_assoc()['c'] ?? 0;
        echo '<li>Pending NGO approvals: <span class="badge warn">'.e($pending).'</span></li>';
      }
      ?>
    </ul>
  </div>
</div>
</body>
</html>
