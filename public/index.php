<?php
session_start();
require_once __DIR__.'/../app/config.php';
require_once __DIR__.'/../app/models/Database.php';
require_once __DIR__.'/../app/models/User.php';
require_once __DIR__.'/../app/models/UserGamingProfile.php';
require_once __DIR__.'/../app/models/BlogPost.php';
require_once __DIR__.'/../app/models/Notification.php';
require_once __DIR__.'/../app/models/Newsletter.php';
require_once __DIR__.'/../app/models/ChecklistModel.php';
require_once __DIR__.'/../app/models/Notification.php';
require_once __DIR__.'/../app/controllers/Controller.php';
require_once __DIR__.'/../app/controllers/HomeController.php';
require_once __DIR__.'/../app/controllers/AboutController.php';
require_once __DIR__.'/../app/controllers/BlogController.php';
require_once __DIR__.'/../app/controllers/GamesController.php';
require_once __DIR__.'/../app/controllers/AuthController.php';
require_once __DIR__.'/../app/controllers/NotificationsController.php';
require_once __DIR__.'/../app/controllers/NewsletterController.php';
require_once __DIR__.'/../app/controllers/ChecklistController.php';
require_once __DIR__.'/../app/controllers/DashboardController.php';
require_once __DIR__.'/../app/controllers/HealthController.php';
require_once __DIR__.'/../app/controllers/AdminController.php';
require_once __DIR__.'/../app/controllers/AiCoachController.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
switch ($path) {
  case '/':
  case '/home':
    (new HomeController())->index();
    break;
  case '/about':
    (new AboutController())->index();
    break;
  case '/blog':
    (new BlogController())->index();
    break;
  case '/games':
    (new GamesController())->index();
    break;
  case '/signup':
    if ($_SERVER['REQUEST_METHOD']==='POST') { (new AuthController())->signup(); } else { (new AuthController())->signupForm(); }
    break;
  case '/signin':
    if ($_SERVER['REQUEST_METHOD']==='GET') { (new AuthController())->signinForm(); } else { header('Location: /signin'); }
    break;
  case '/login':
    if ($_SERVER['REQUEST_METHOD']==='POST') { (new AuthController())->login(); } else { header('Location: /signin'); }
    break;
  case '/logout':
    (new AuthController())->logout();
    break;
  case '/notifications':
    (new NotificationsController())->index();
    break;
  case '/ai':
    if ($_SERVER['REQUEST_METHOD']==='GET') { (new AiCoachController())->index(); } else { header('Location: /ai'); }
    break;
  case '/ai/query':
    if ($_SERVER['REQUEST_METHOD']==='POST') { (new AiCoachController())->query(); } else { header('Location: /ai'); }
    break;
  case '/admin':
    (new AdminController())->index();
    break;
  case '/admin/notify':
    if ($_SERVER['REQUEST_METHOD']==='POST') { (new AdminController())->notify(); } else { header('Location: /admin'); }
    break;
  case '/admin/update-password':
    if ($_SERVER['REQUEST_METHOD']==='POST') { (new AdminController())->setPassword(); } else { header('Location: /admin'); }
    break;
  case '/checklist':
    (new ChecklistController())->index();
    break;
  case '/checklist/update':
    if ($_SERVER['REQUEST_METHOD']==='POST') { (new ChecklistController())->update(); } else { http_response_code(405); echo 'Method Not Allowed'; }
    break;
  case '/checklist/timer':
    if ($_SERVER['REQUEST_METHOD']==='POST') { (new ChecklistController())->timer(); } else { http_response_code(405); echo 'Method Not Allowed'; }
    break;
  case '/dashboard':
    (new DashboardController())->index();
    break;
  case '/newsletter/subscribe':
    if ($_SERVER['REQUEST_METHOD']==='POST') { (new NewsletterController())->subscribe(); } else { header('Location: /home'); }
    break;
  case '/health/db':
    (new HealthController())->db();
    break;
  default:
    http_response_code(404);
    echo 'Not Found';
}