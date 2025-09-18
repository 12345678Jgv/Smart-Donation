<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/util.php';
require_role('donor');
$u = current_user();
global $mysqli;

$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare('SELECT r.*, u.name ngo_name FROM requests r JOIN users u ON u.id=r.ngo_id WHERE r.id=? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$req = $stmt->get_result()->fetch_assoc();
if (!$req) { http_response_code(404); echo 'Request not found'; exit; }

if (is_post()) {
  $qty = $_POST['quantity'] !== '' ? (int)$_POST['quantity'] : null;
  $amount = $_POST['amount'] !== '' ? (float)$_POST['amount'] : null;
  $status = 'pledged';
  $stmt = $mysqli->prepare('INSERT INTO donations(donor_id, request_id, amount, quantity, status, created_at) VALUES (?,?,?,?,?,?)');
  $ts = date('Y-m-d H:i:s');
  $stmt->bind_param('iidiis', $u['id'], $req['id'], $amount, $qty, $status, $ts);
  if ($stmt->execute()) { flash('ok', 'Thank you! Donation pledged. NGO will contact you.'); redirect('/dashboard.php'); }
  else { flash('err', 'Error creating donation'); }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Donate</title><link rel="stylesheet" href="/assets/style.css"></head>
<body>
<div class="header"><a href="/">Smart Donation</a> <div class="grow"></div> <a class="btn" href="/requests.php">Back</a></div>
<div class="container">
  <?php if ($m = flash('ok')): ?><div class="alert"><?= e($m) ?></div><?php endif; ?>
  <?php if ($m = flash('err')): ?><div class="alert"><?= e($m) ?></div><?php endif; ?>
  <div class="card">
    <h3>Donate to "<?= e($req['ngo_name']) ?>"</h3>
    <p><strong>Need:</strong> <?= e($req['category']) ?> — <?= e($req['description']) ?></p>
    <form method="post">
      <label class="label">Quantity (for food/clothes)</label>
      <input class="input" type="number" name="quantity" min="0" placeholder="e.g., 10">
      <label class="label">Amount (for money)</label>
      <input class="input" type="number" name="amount" step="0.01" min="0" placeholder="e.g., 1000.00">
      <div style="margin-top:.75rem">
        <button class="btn primary" type="submit">Pledge</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>
