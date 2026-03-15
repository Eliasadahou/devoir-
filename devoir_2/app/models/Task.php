<?php
// app/models/Task.php
class Task {
    private $db;

    public function __construct() {
        $this->db = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME,
            DB_USER,
            DB_PASS
        );
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function getAllTasks() {
        $query = $this->db->query('SELECT * FROM tasks ORDER BY created_at DESC');
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createTask($title, $description, $filename) {
        $query = $this->db->prepare('
            INSERT INTO tasks (title, description, fichier, created_at)
            VALUES (:title, :description, :fichier, NOW())
        ');
        $query->execute([
            ':title' => $title,
            ':description' => $description,
            ':fichier' => $filename
        ]);
        return $this->db->lastInsertId();
    }
}