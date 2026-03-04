<?php
class TodoRepository {
    private $conn;
    private $table = "todos";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($title) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table}(title) VALUES(?)");
        return $stmt->execute([$title]);
    }

    public function update($id, $title) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET title=? WHERE id=?");
        return $stmt->execute([$title, $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=?");
        return $stmt->execute([$id]);
    }
}