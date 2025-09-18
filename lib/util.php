<?php
function e($str) { return htmlspecialchars($str ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect($path) { header('Location: ' . $path); exit; }
function is_post() { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
function now() { return date('Y-m-d H:i:s'); }
function flash($key, $msg=null) {
  if (!isset($_SESSION['__flash'])) { $_SESSION['__flash'] = []; }
  if ($msg !== null) { $_SESSION['__flash'][$key] = $msg; return; }
  $m = $_SESSION['__flash'][$key] ?? null; unset($_SESSION['__flash'][$key]); return $m;
}
?>