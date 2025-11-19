<?php
class NotificationsController extends Controller {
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
    $this->render('notifications', ['page_title' => 'Notifications', 'rows' => $rows]);
  }
}