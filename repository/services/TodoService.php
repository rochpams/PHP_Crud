<?php
class TodoService {
    private $repo;

    public function __construct($repo) {
        $this->repo = $repo;
    }

    public function listTodos() {
        return $this->repo->getAll();
    }

    public function addTodo($title) {
        if (!empty($title)) {
            return $this->repo->create($title);
        }
    }

    public function editTodo($id, $title) {
        return $this->repo->update($id, $title);
    }

    public function deleteTodo($id) {
        return $this->repo->delete($id);
    }
}