<?php
class Notification {
  public function all() {
    $pdo = Database::connection();
    if (!$pdo) return [];
    $stmt = $pdo->query('SELECT * FROM notifications ORDER BY created_at DESC');
    return $stmt->fetchAll();
  }
}