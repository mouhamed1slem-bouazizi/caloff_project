<?php
class Newsletter {
  public function subscribe($email) {
    $pdo = Database::connection();
    if (!$pdo) return false;
    $stmt = $pdo->prepare('INSERT INTO newsletter (email, created_at) VALUES (?, NOW())');
    return $stmt->execute([$email]);
  }
}