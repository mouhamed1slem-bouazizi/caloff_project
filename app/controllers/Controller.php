<?php
class Controller {
  protected function render($view, $data = []) {
    extract($data);
    include __DIR__.'/../views/partials/header.php';
    include __DIR__.'/../views/'.$view.'.php';
    include __DIR__.'/../views/partials/footer.php';
  }
}