<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/util.php';
require_role('admin');
global $mysqli;

if (is_post() && isset($_POST['approve_id'])) {
  $id = (int)$_POST['approve_id'];
  $stmt = $mysqli->prepare('UPDATE users SET approved=1 WHERE id=? AND role="ngo"');
  $stmt->bind_param('i', $id);
  $stmt->execute();
}

$ngos = $mysqli->query('SELECT id, name, email, approved FROM users WHERE role="ngo" ORDER BY approved ASC, id DESC');
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Admin</title><link rel="stylesheet" href="/assets/style.css"></head>
<body>
<div class="header"><a href="/">Smart Donation</a> <div class="grow"></div> <a class="btn" href="/dashboard.php">Back</a></div>
<div class="container">
  <div class="card">
    <h3>NGO Approvals</h3>
    <table class="table">
      <tr><th>#</th><th>Name</th><th>Email</th><th>Status</th><th>Action</th></tr>
      <?php while ($n = $ngos->fetch_assoc()): ?>
        <tr>
          <td><?= e($n['id']) ?></td>
          <td><?= e($n['name']) ?></td>
          <td><?= e($n['email']) ?></td>
          <td><?= $n['approved'] ? '<span class="badge ok">Approved</span>' : '<span class="badge warn">Pending</span>' ?></td>
          <td>
            <?php if (!$n['approved']): ?>
              <form method="post" style="display:inline">
                <input type="hidden" name="approve_id" value="<?= e($n['id']) ?>">
                <button class="btn primary" type="submit">Approve</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>
</body>
</html>
