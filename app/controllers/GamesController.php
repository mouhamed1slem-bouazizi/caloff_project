<?php
class GamesController extends Controller {
  public function index() {
    $this->render('games', ['page_title' => 'Games']);
  }
}