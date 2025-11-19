<?php
class User {
  public function create($email, $password_hash) {
    $pdo = Database::connection();
    if (!$pdo) return false;
    $stmt = $pdo->prepare('INSERT INTO users (email, password, created_at) VALUES (?, ?, NOW())');
    return $stmt->execute([$email, $password_hash]);
  }
  public function findByEmail($email) {
    $pdo = Database::connection();
    if (!$pdo) return null;
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    return $stmt->fetch();
  }
}