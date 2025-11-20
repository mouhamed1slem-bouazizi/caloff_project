<?php
class AuthController extends Controller {
  public function signupForm() {
    $this->render('signup', ['page_title' => 'Sign Up']);
  }
  public function signup() {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $hours = isset($_POST['hours_per_day']) ? $_POST['hours_per_day'] : '';
    $stop = isset($_POST['gaming_stop_time']) ? $_POST['gaming_stop_time'] : '';
    $lose = isset($_POST['lose_track']) ? $_POST['lose_track'] : '';
    $breaks = isset($_POST['breaks']) ? $_POST['breaks'] : '';
    $healthArr = isset($_POST['health_issues']) ? (array)$_POST['health_issues'] : [];
    $health = count($healthArr) ? implode(',', $healthArr) : 'None';
    $stress = isset($_POST['stress_reliance']) ? $_POST['stress_reliance'] : '';
    $emotion = isset($_POST['emotional_state']) ? $_POST['emotional_state'] : '';
    if ($email && $password) {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $user = new User();
      $user_id = $user->create($email, $hash);
      if ($user_id) {
        $classification = $this->classify([$hours, $stop, $lose, $breaks, $health, $stress, $emotion]);
        $profile = new UserGamingProfile();
        $profile->save($user_id, $hours, $stop, $lose, $breaks, $health, $stress, $emotion, $classification);
        $_SESSION['flash'] = 'Account created';
        $_SESSION['user_id'] = $user_id;
        header('Location: /home');
        return;
      } else {
        $_SESSION['flash'] = 'Signup failed';
      }
    } else {
      $_SESSION['flash'] = 'Enter email and password';
    }
    header('Location: /signup');
  }
  private function classify($answers) {
    $hours = $answers[0];
    $stop = $answers[1];
    $lose = $answers[2];
    $breaks = $answers[3];
    $health = $answers[4];
    $stress = $answers[5];
    $emotion = $answers[6];
    $score = 0;
    if ($hours==='Less than 1 hour') $score += 0; elseif ($hours==='1–2 hours') $score += 1; elseif ($hours==='2–4 hours') $score += 2; elseif ($hours==='4–6 hours') $score += 3; elseif ($hours==='More than 6 hours') $score += 5;
    if ($stop==='Before 9 PM') $score += 0; elseif ($stop==='Between 9–11 PM') $score += 1; elseif ($stop==='After 11 PM') $score += 3; elseif ($stop==='Very late / until early morning') $score += 5;
    if ($lose==='Never') $score += 0; elseif ($lose==='Sometimes') $score += 2; elseif ($lose==='Often') $score += 3; elseif ($lose==='Almost always') $score += 5;
    if ($breaks==='Yes, every hour') $score += 0; elseif ($breaks==='Sometimes') $score += 1; elseif ($breaks==='Rarely') $score += 3; elseif ($breaks==='Never') $score += 5;
    if ($health!=='None') {
      $hcount = count(array_filter(explode(',', $health)));
      if ($hcount>=3) $score += 4; elseif ($hcount==2) $score += 2; elseif ($hcount==1) $score += 1;
    }
    if ($stress==='Yes') $score += 3;
    if ($emotion==='Relaxed') $score += 0; elseif ($emotion==='Neutral') $score += 1; elseif ($emotion==='Tired') $score += 3; elseif ($emotion==='Irritable') $score += 4; elseif ($emotion==='Depressed') $score += 6;
    if ($score<=3) return 'Casual Gamer';
    if ($score<=6) return 'Balanced Gamer';
    if ($score<=9) return 'Heavy Gamer';
    if ($score<=12) return 'High-Risk Gamer';
    return 'Needs Awareness Support';
  }
  public function login() {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $user = new User();
    $found = $user->findByEmail($email);
    if ($found && password_verify($password, $found['password'])) {
      $_SESSION['user_id'] = $found['id'];
      $_SESSION['is_admin'] = isset($found['is_admin']) ? (int)$found['is_admin'] : 0;
      $_SESSION['flash'] = 'Welcome';
      header('Location: /home');
    } else {
      $_SESSION['flash'] = 'Login failed';
      header('Location: /signin');
    }
  }
  public function logout() {
    session_destroy();
    header('Location: /home');
  }
  public function signinForm() {
    $this->render('signin', ['page_title' => 'Sign In']);
  }
}