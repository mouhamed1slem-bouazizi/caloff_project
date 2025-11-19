<?php
class NewsletterController extends Controller {
  public function subscribe() {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    if ($email) {
      $n = new Newsletter();
      $ok = $n->subscribe($email);
      $_SESSION['flash'] = $ok ? 'Subscribed' : 'Subscription saved';
    } else {
      $_SESSION['flash'] = 'Enter email';
    }
    $ref = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '/home';
    header('Location: '.$ref);
  }
}