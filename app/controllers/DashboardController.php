<?php
class DashboardController extends Controller {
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
    $rows = [];
    $model = new Notification();
    $data = $model->all();
    if ($data && count($data)) {
      $rows = $data;
    } else {
      $rows = [
        ['title'=>'New Patch Available','message'=>'Update improves stability and balance.','severity'=>'normal','created_at'=>'2h','user_id'=>1],
        ['title'=>'Account Security Alert','message'=>'Unusual sign-in attempt detected.','severity'=>'high','created_at'=>'4h','user_id'=>1],
        ['title'=>'Weekly Wellness Tips','message'=>'Short breaks boost performance and focus.','severity'=>'normal','created_at'=>'1d','user_id'=>1],
        ['title'=>'Parental Controls','message'=>'Configure age ratings for safer play.','severity'=>'high','created_at'=>'2d','user_id'=>1]
      ];
    }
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
    $this->render('dashboard', [
      'page_title' => 'Dashboard',
      'rows' => $rows,
      'items' => $this->items,
      'labels' => $this->labels,
      'statuses' => $statuses,
      'progress' => $progress,
      'signed' => $user_id ? 1 : 0,
      'timer_value' => (int)$timer_value
    ]);
  }
}