<?php
class Notification {
  public function all() {
    $pdo = Database::connection();
    if (!$pdo) return [];
    $stmt = $pdo->query('SELECT * FROM notifications ORDER BY created_at DESC');
    return $stmt->fetchAll();
  }
  public function create($user_id, $title, $message, $severity='normal') {
    $pdo = Database::connection();
    if (!$pdo) return false;
    $stmt = $pdo->prepare('INSERT INTO notifications (user_id, title, message, severity, created_at) VALUES (?, ?, ?, ?, NOW())');
    return $stmt->execute([(int)$user_id, $title, $message, $severity]);
  }
}