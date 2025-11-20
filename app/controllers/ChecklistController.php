<?php
class ChecklistController extends Controller {
  private $items = [
    'Gameplay Health' => [
      'take_breaks','drink_water','adjust_posture','balanced_brightness'
    ],
    'Awareness & Safety' => [
      'avoid_toxic','protect_data','report_harm','recognize_fatigue'
    ],
    'Real Life Balance' => [
      'separate_study_work','maintain_social','sleep_7h','manage_emotions'
    ]
  ];
  private $labels = [
    'take_breaks' => 'Take a break every 45–60 minutes',
    'drink_water' => 'Drink water regularly',
    'adjust_posture' => 'Adjust posture during gameplay',
    'balanced_brightness' => 'Keep screen brightness balanced',
    'avoid_toxic' => 'Avoid toxic behavior',
    'protect_data' => 'Protect personal information',
    'report_harm' => 'Report harmful players',
    'recognize_fatigue' => 'Recognize signs of gaming fatigue',
    'separate_study_work' => 'Keep gaming separate from study/work',
    'maintain_social' => 'Maintain social connections',
    'sleep_7h' => 'Sleep 7+ hours',
    'manage_emotions' => 'Manage emotions after losing'
  ];
  public function index() {
    $user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
    $statuses = [];
    if ($user_id) {
      $m = new ChecklistModel();
      $statuses = $m->getStatuses($user_id);
    }
    $total = 12;
    $checked = 0;
    foreach ($statuses as $s) { if ($s) $checked++; }
    $progress = $total ? intval(($checked/$total)*100) : 0;
    $timer_value = 45;
    if ($user_id) { $tm = new ChecklistModel(); $timer_value = $tm->getTimer($user_id); }
    $this->render('checklist', [
      'page_title' => 'Checklist',
      'items' => $this->items,
      'labels' => $this->labels,
      'statuses' => $statuses,
      'progress' => $progress,
      'signed' => $user_id ? 1 : 0,
      'timer_value' => (int)$timer_value
    ]);
  }
  public function update() {
    header('Content-Type: application/json');
    $user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
    if (!$user_id) { echo json_encode(['ok'=>false,'reason'=>'auth']); return; }
    $item = isset($_POST['item']) ? trim($_POST['item']) : '';
    $status = isset($_POST['status']) ? (int)$_POST['status'] : 0;
    $m = new ChecklistModel();
    $ok = $m->setStatus($user_id, $item, $status);
    echo json_encode(['ok'=>$ok]);
  }
  public function timer() {
    header('Content-Type: application/json');
    $user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
    if (!$user_id) { echo json_encode(['ok'=>false,'reason'=>'auth']); return; }
    $val = isset($_POST['timer_value']) ? (int)$_POST['timer_value'] : 45;
    if ($val < 1) $val = 1; if ($val > 240) $val = 240;
    $m = new ChecklistModel();
    $ok = $m->setTimer($user_id, $val);
    echo json_encode(['ok'=>$ok,'timer_value'=>$val]);
  }
}