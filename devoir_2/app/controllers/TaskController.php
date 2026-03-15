<?php
// app/controllers/TaskController.php
require_once __DIR__ . '/../models/Task.php';
class TaskController {
    private $taskModel;

    public function __construct() {
        $this->taskModel = new Task();
    }

    public function index() {
        $tasks = $this->taskModel->getAllTasks();
        require __DIR__ . '/../views/layout.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            
            // Gestion de l'upload du fichier
            $filename = '';
            if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
                $filename = basename($_FILES['file']['name']);
                $targetPath = UPLOAD_DIR . $filename;
                
                if (!move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {
                    die('Erreur lors de l\'upload du fichier');
                }
            }

            $this->taskModel->createTask($title, $description, $filename);
            header('Location: index.php');
            exit;
        }
        
        require __DIR__. '/../views/task_form.php';
        echo $content;
    }
}
?>