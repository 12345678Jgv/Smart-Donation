<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/util.php';

function current_user() {
  return $_SESSION['user'] ?? null;
}

function require_login() {
  if (!current_user()) { redirect('/login.php'); }
}

function require_role($role) {
  require_login();
  $u = current_user();
  if ($u['role'] !== $role) {
    http_response_code(403);
    echo 'Forbidden'; exit;
  }
}

function login($email, $password) {
  global $mysqli;
  $sql = 'SELECT id, name, email, password_hash, role, location, approved FROM users WHERE email = ? LIMIT 1';
  $stmt = $mysqli->prepare($sql);
  $stmt->bind_param('s', $email);
  $stmt->execute();
  $res = $stmt->get_result();
  $user = $res->fetch_assoc();
  if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['user'] = $user;
    return true;
  }
  return false;
}

function logout() {
  $_SESSION = [];
  session_destroy();
}
?>