<?php
class ChecklistController extends Controller {
  private $items = [
    'Healthy Gaming Habits' => [
      'take_breaks','drink_water','balanced_routine','sleep_7h'
    ],
    'Awareness & Safety' => [
      'avoid_toxic','report_harm','protect_data','know_fatigue'
    ],
    'Mental & Social Balance' => [
      'play_with_friends','separate_time','stay_calm','real_life_first'
    ]
  ];
  private $labels = [
    'take_breaks' => 'I take breaks every 45–60 minutes',
    'drink_water' => 'I drink water during gaming',
    'balanced_routine' => 'I keep a balanced daily routine',
    'sleep_7h' => 'I sleep at least 7 hours',
    'avoid_toxic' => 'I avoid toxic interactions',
    'report_harm' => 'I report harmful behavior',
    'protect_data' => 'I protect my personal data',
    'know_fatigue' => 'I know the symptoms of gaming fatigue',
    'play_with_friends' => 'I play with friends or family',
    'separate_time' => 'I separate gaming time from study/work',
    'stay_calm' => 'I stay calm after losing',
    'real_life_first' => 'I don’t let games replace real life'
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
    $this->render('checklist', [
      'page_title' => 'Checklist',
      'items' => $this->items,
      'labels' => $this->labels,
      'statuses' => $statuses,
      'progress' => $progress,
      'signed' => $user_id ? 1 : 0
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
}