<?php
require_once 'app/controllers/TaskController.php';

$controller = new TaskController();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $controller->addTask($_POST, $_FILES['fichier']);
} else {
    $controller->showTasks();
}
