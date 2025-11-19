<?php
class AboutController extends Controller {
  public function index() {
    $this->render('about', ['page_title' => 'About']);
  }
}