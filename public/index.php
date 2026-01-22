<?php
require_once '../config/database.php';
require_once '../app/core/Database.php'; // Penting! Load ini sebelum Controller
// Tentukan root path aplikasi
define('ROOT_PATH', realpath(dirname(__DIR__)));

// Include konfigurasi database
require_once ROOT_PATH . '/config/database.php';

// Routing sederhana
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'dashboard';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Load controller yang sesuai
$controllerFile = ROOT_PATH . "/app/controllers/" . ucfirst($controller) . "Controller.php";

if (file_exists($controllerFile)) {
  require_once $controllerFile;
  $controllerClass = ucfirst($controller) . "Controller";

  if (class_exists($controllerClass)) {
    $controllerObj = new $controllerClass();

    if (method_exists($controllerObj, $action)) {
      $controllerObj->$action();
    } else {
      die("Action $action tidak ditemukan pada controller $controllerClass");
    }
  } else {
    die("Controller $controllerClass tidak ditemukan");
  }
} else {
  die("File controller $controllerFile tidak ditemukan");
}
