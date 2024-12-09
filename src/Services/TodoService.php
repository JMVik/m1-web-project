<?php
namespace TodosAPI\Services;

use TodosAPI\Repositories\ITodoRepository;

class TodoService implements ITodoService {
    private ITodoRepository $todoRepository;

    public function __construct(ITodoRepository $todoRepository) {
        $this->todoRepository = $todoRepository;
    }

    public function getUserTodos(int $userId) {
        return $this->todoRepository->findByUser($userId);
    }

    public function createTodo(array $data) {
        return $this->todoRepository->create($data);
    }
}