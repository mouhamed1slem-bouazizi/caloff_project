<?php
class BlogController extends Controller {
  public function index() {
    $posts = [];
    $model = new BlogPost();
    $data = $model->all();
    if ($data && count($data)) {
      $posts = $data;
    } else {
      $posts = [
        ['title'=>'Balancing Play And Wellbeing','description'=>'Strategies to manage screen time and social play.','image'=>'/images/sample1.svg','created_at'=>date('Y-m-d')],
        ['title'=>'Understanding Game Ratings','description'=>'A quick guide to ESRB and PEGI for families.','image'=>'/images/sample2.svg','created_at'=>date('Y-m-d')],
        ['title'=>'AI Coach: Smarter Habits','description'=>'How AI can nudge healthier gaming routines.','image'=>'/images/sample3.svg','created_at'=>date('Y-m-d')]
      ];
    }
    $this->render('blog', ['page_title' => 'Blog', 'posts' => $posts]);
  }
}