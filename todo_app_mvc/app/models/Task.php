<?php
require_once 'config.php';

class Task {
    private $pdo;

    public function __construct() {
        $this->pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM tasks ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($title, $description, $filename) {
        $stmt = $this->pdo->prepare("INSERT INTO tasks (title, description, fichier) VALUES (?, ?, ?)");
        return $stmt->execute([$title, $description, $filename]);
    }
}
?>
