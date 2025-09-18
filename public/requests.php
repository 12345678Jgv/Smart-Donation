<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/util.php';
$u = current_user();
global $mysqli;

$filter = $_GET['category'] ?? 'all';
$q = 'SELECT r.*, u.name ngo_name FROM requests r JOIN users u ON u.id=r.ngo_id WHERE r.status="open"';
if ($filter !== 'all') { $q .= ' AND r.category = ?'; }
$q .= ' ORDER BY r.urgency DESC, r.created_at DESC';

if ($filter !== 'all') {
  $stmt = $mysqli->prepare($q);
  $stmt->bind_param('s', $filter);
  $stmt->execute();
  $res = $stmt->get_result();
} else {
  $res = $mysqli->query($q);
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Requests</title><link rel="stylesheet" href="/assets/style.css"></head>
<body>
<div class="header">
  <a href="/">Smart Donation</a>
  <div class="grow"></div>
  <form>
    <select class="input" name="category" onchange="this.form.submit()">
      <option value="all" <?= $filter==='all'?'selected':'' ?>>All</option>
      <option value="money" <?= $filter==='money'?'selected':'' ?>>Money</option>
      <option value="food" <?= $filter==='food'?'selected':'' ?>>Food</option>
      <option value="clothes" <?= $filter==='clothes'?'selected':'' ?>>Clothes</option>
    </select>
  </form>
  <?php if ($u): ?>
    <a class="btn" href="/dashboard.php">Dashboard</a>
    <a class="btn" href="/logout.php">Logout</a>
  <?php else: ?>
    <a class="btn" href="/login.php">Login</a>
  <?php endif; ?>
</div>
<div class="container">
  <div class="card">
    <table class="table">
      <tr><th>#</th><th>NGO</th><th>Category</th><th>Description</th><th>Urgency</th><th>Qty/Amount</th><th>Action</th></tr>
      <?php while ($row = $res->fetch_assoc()): ?>
        <tr>
          <td><?= e($row['id']) ?></td>
          <td><?= e($row['ngo_name']) ?></td>
          <td><span class="badge"><?= e($row['category']) ?></span></td>
          <td><?= e($row['description']) ?></td>
          <td><span class="badge <?= e($row['urgency']=='high'?'bad':($row['urgency']=='medium'?'warn':'ok')) ?>"><?= e($row['urgency']) ?></span></td>
          <td><?= e($row['qty_needed'] ?? '-') ?></td>
          <td><a class="btn primary" href="/donate.php?id=<?= e($row['id']) ?>">Donate</a></td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>
</body>
</html>
