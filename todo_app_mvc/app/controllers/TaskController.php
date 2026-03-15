<?php
require_once 'app/models/Task.php';

class TaskController {
    private $model;

    public function __construct() {
        $this->model = new Task();
    }

    public function addTask($data, $file) {
        $filename = '';
        if (isset($file['name']) && $file['error'] == 0) {
            $filename = basename($file['name']);
            move_uploaded_file($file['tmp_name'], 'files/' . $filename);
        }

        $this->model->add($data['title'], $data['description'], $filename);
        header('Location: index.php');
    }

    public function showTasks() {
        $tasks = $this->model->getAll();
        include 'app/views/layout.php';
    }
}
?>
