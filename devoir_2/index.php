<?php
// index.php
require_once 'config.php';
require_once 'app/controllers/TaskController.php';

$action = $_GET['action'] ?? 'index';

$controller = new TaskController();

if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    die('Action non trouvée');
}