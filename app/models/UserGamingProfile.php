<?php
class UserGamingProfile {
  public function save($user_id, $hours_per_day, $gaming_stop_time, $lose_track, $breaks, $health_issues, $stress_reliance, $emotional_state, $classification) {
    $pdo = Database::connection();
    if (!$pdo) return false;
    $stmt = $pdo->prepare('INSERT INTO user_gaming_profile (user_id, hours_per_day, gaming_stop_time, lose_track, breaks, health_issues, stress_reliance, emotional_state, classification, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())');
    return $stmt->execute([$user_id, $hours_per_day, $gaming_stop_time, $lose_track, $breaks, $health_issues, $stress_reliance, $emotional_state, $classification]);
  }
}