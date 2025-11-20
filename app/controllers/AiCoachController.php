<?php
class AiCoachController extends Controller {
  private function isGaming($text) {
    $t = strtolower($text);
    $k = ['game','gaming','console','ps5','playstation','xbox','nintendo','switch','steam','pc','controller','joystick','fps','rpg','mmorpg','quest','level','exp','esports','lan','multiplayer','singleplayer','vr','virtual reality','dlc','patch','update','lobby','matchmaking'];
    foreach ($k as $w) { if (strpos($t, $w) !== false) return true; }
    return false;
  }
  public function index() {
    $this->render('ai', ['page_title' => 'AI Coach']);
  }
  public function query() {
    $prompt = isset($_POST['prompt']) ? trim($_POST['prompt']) : '';
    if ($prompt === '') { $_SESSION['flash'] = 'Enter a question'; header('Location: /ai'); return; }
    if (!$this->isGaming($prompt)) {
      $answer = 'I am an AI coach specialized in gaming. Please ask gaming-related questions.';
      $this->render('ai', ['page_title' => 'AI Coach', 'question' => $prompt, 'answer' => $answer]);
      return;
    }
    $q = urlencode($prompt);
    $url = 'https://text.pollinations.ai/'.$q;
    $opts = ['http' => ['method' => 'GET', 'timeout' => 10]];
    $ctx = stream_context_create($opts);
    $resp = @file_get_contents($url, false, $ctx);
    if ($resp === false) { $resp = 'Service unavailable. Try again later.'; }
    $this->render('ai', ['page_title' => 'AI Coach', 'question' => $prompt, 'answer' => $resp]);
  }
}