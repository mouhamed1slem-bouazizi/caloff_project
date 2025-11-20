<?php
class AdminController extends Controller {
  private function requireAdmin() {
    $uid = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
    if (!$uid) { header('Location: /signin'); exit; }
    $user = (new User())->findById($uid);
    if (!$user || !(int)$user['is_admin']) { http_response_code(403); echo 'Forbidden'; exit; }
    return $user;
  }
  public function index() {
    $this->requireAdmin();
    $users = (new User())->all();
    $this->render('admin', ['page_title' => 'Admin', 'users' => $users]);
  }
  public function setPassword() {
    $this->requireAdmin();
    $user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    if ($user_id && $password) {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $ok = (new User())->updatePassword($user_id, $hash);
      $_SESSION['flash'] = $ok ? 'Password updated' : 'Update failed';
    } else {
      $_SESSION['flash'] = 'Enter user and new password';
    }
    header('Location: /admin');
  }
  public function notify() {
    $this->requireAdmin();
    $target = isset($_POST['target']) ? $_POST['target'] : 'all';
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    $severity = isset($_POST['severity']) ? $_POST['severity'] : 'normal';
    $n = new Notification();
    $count = 0;
    if ($title && $message) {
      if ($target==='all') {
        $users = (new User())->all();
        foreach ($users as $u) { if ($n->create($u['id'], $title, $message, $severity)) $count++; }
      } else {
        $uid = (int)$target;
        if ($uid) { if ($n->create($uid, $title, $message, $severity)) $count = 1; }
      }
      $_SESSION['flash'] = $count ? 'Notification sent' : 'Nothing sent';
    } else {
      $_SESSION['flash'] = 'Enter title and message';
    }
    header('Location: /admin');
  }
}