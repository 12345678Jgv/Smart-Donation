<?php
require_once __DIR__ . '/../config.php';
$now = date('Y-m-d H:i:s');
// Example: find open requests older than 7 days and log a reminder (in real life: send emails)
$q = "SELECT id, description FROM requests WHERE status='open' AND created_at < (NOW() - INTERVAL 7 DAY)";
$res = $mysqli->query($q);
while ($row = $res->fetch_assoc()) {
  error_log("[Reminder {$now}] Request #{$row['id']} still open: {$row['description']}");
}
echo "Reminders processed at {$now}\n";
?>