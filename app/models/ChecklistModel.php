<?php
class ChecklistModel {
  public function getStatuses($user_id) {
    $pdo = Database::connection();
    if (!$pdo) return [];
    $stmt = $pdo->prepare('SELECT item_name, status FROM user_checklist WHERE user_id = ?');
    $stmt->execute([$user_id]);
    $rows = $stmt->fetchAll();
    $out = [];
    foreach ($rows as $r) { $out[$r['item_name']] = (int)$r['status']; }
    return $out;
  }
  public function setStatus($user_id, $item, $status) {
    $pdo = Database::connection();
    if (!$pdo) return false;
    $stmt = $pdo->prepare('SELECT id FROM user_checklist WHERE user_id = ? AND item_name = ? LIMIT 1');
    $stmt->execute([$user_id, $item]);
    $found = $stmt->fetch();
    if ($found) {
      $u = $pdo->prepare('UPDATE user_checklist SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?');
      return $u->execute([(int)$status, $found['id']]);
    } else {
      $i = $pdo->prepare('INSERT INTO user_checklist (user_id, item_name, status) VALUES (?, ?, ?)');
      return $i->execute([$user_id, $item, (int)$status]);
    }
  }
}