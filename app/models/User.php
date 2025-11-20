<?php
class User {
  public function create($email, $password_hash) {
    $pdo = Database::connection();
    if (!$pdo) return false;
    $stmt = $pdo->prepare('INSERT INTO users (email, password, created_at) VALUES (?, ?, NOW())');
    $ok = $stmt->execute([$email, $password_hash]);
    if (!$ok) return false;
    return (int)$pdo->lastInsertId();
  }
  public function findByEmail($email) {
    $pdo = Database::connection();
    if (!$pdo) return null;
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    return $stmt->fetch();
  }
  public function findById($id) {
    $pdo = Database::connection();
    if (!$pdo) return null;
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([(int)$id]);
    return $stmt->fetch();
  }
  public function all() {
    $pdo = Database::connection();
    if (!$pdo) return [];
    $stmt = $pdo->query('SELECT id, email, is_admin, created_at FROM users ORDER BY id ASC');
    return $stmt->fetchAll();
  }
  public function updatePassword($user_id, $password_hash) {
    $pdo = Database::connection();
    if (!$pdo) return false;
    $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
    return $stmt->execute([$password_hash, (int)$user_id]);
  }
}