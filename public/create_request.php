<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/util.php';
require_role('ngo');
$u = current_user();
if (!$u['approved']) { http_response_code(403); echo 'NGO not approved yet.'; exit; }

if (is_post()) {
  global $mysqli;
  $category = $_POST['category'] ?? 'money';
  $description = trim($_POST['description'] ?? '');
  $urgency = $_POST['urgency'] ?? 'medium';
  $qty = $_POST['qty_needed'] !== '' ? (int)$_POST['qty_needed'] : null;
  $stmt = $mysqli->prepare('INSERT INTO requests(ngo_id, category, description, urgency, status, qty_needed, created_at) VALUES (?,?,?,?, "open", ?, ?)');
  $ts = date('Y-m-d H:i:s');
  $stmt->bind_param('isssis', $u['id'], $category, $description, $urgency, $qty, $ts);
  if ($stmt->execute()) { flash('ok', 'Request created'); redirect('/requests.php'); }
  else { flash('err', 'Error creating request'); }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>New Request</title><link rel="stylesheet" href="/assets/style.css"></head>
<body>
<div class="header"><a href="/">Smart Donation</a> <div class="grow"></div> <a class="btn" href="/dashboard.php">Back</a></div>
<div class="container">
  <?php if ($m = flash('ok')): ?><div class="alert"><?= e($m) ?></div><?php endif; ?>
  <?php if ($m = flash('err')): ?><div class="alert"><?= e($m) ?></div><?php endif; ?>
  <div class="card">
    <form method="post">
      <label class="label">Category</label>
      <select class="input" name="category">
        <option value="money">Money</option>
        <option value="food">Food</option>
        <option value="clothes">Clothes</option>
      </select>
      <label class="label">Urgency</label>
      <select class="input" name="urgency">
        <option value="low">Low</option>
        <option value="medium" selected>Medium</option>
        <option value="high">High</option>
      </select>
      <label class="label">Quantity / Amount (optional)</label>
      <input class="input" name="qty_needed" type="number" min="0">
      <label class="label">Description</label>
      <textarea class="input" name="description" rows="4" required placeholder="Describe the need..."></textarea>
      <div style="margin-top:.75rem">
        <button class="btn primary" type="submit">Create</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>
