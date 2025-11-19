<?php
class BlogPost {
  public function all() {
    $pdo = Database::connection();
    if (!$pdo) return [];
    $stmt = $pdo->query('SELECT * FROM blog_posts ORDER BY created_at DESC');
    return $stmt->fetchAll();
  }
}