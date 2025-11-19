<?php
class HomeController extends Controller {
  public function index() {
    $this->render('home', ['page_title' => 'Home']);
  }
}