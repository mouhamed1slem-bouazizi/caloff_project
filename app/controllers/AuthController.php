<?php
class AuthController extends Controller {
  public function join() {
    $this->render('join', ['page_title' => 'Join Us']);
  }
  public function signup() {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    if ($email && $password) {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $user = new User();
      $ok = $user->create($email, $hash);
      $_SESSION['flash'] = $ok ? 'Account created' : 'Signup failed';
    } else {
      $_SESSION['flash'] = 'Enter email and password';
    }
    header('Location: /join');
  }
  public function login() {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $user = new User();
    $found = $user->findByEmail($email);
    if ($found && password_verify($password, $found['password'])) {
      $_SESSION['user_id'] = $found['id'];
      $_SESSION['flash'] = 'Welcome';
      header('Location: /home');
    } else {
      $_SESSION['flash'] = 'Login failed';
      header('Location: /join');
    }
  }
  public function logout() {
    session_destroy();
    header('Location: /home');
  }
}