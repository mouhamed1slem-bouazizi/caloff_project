<?php
class HealthController extends Controller {
  public function db() {
    header('Content-Type: application/json');
    $ok = false; $msg = ''; $tables = [];
    try {
      $dsn = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4';
      $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
      $ok = true;
      $rs = $pdo->query('SHOW TABLES');
      foreach ($rs as $row) { $tables[] = array_values($row)[0]; }
    } catch (Exception $e) {
      $msg = $e->getMessage();
    }
    echo json_encode(['connected'=>$ok,'message'=>$msg,'tables'=>$tables]);
  }
}