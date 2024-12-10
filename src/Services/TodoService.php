<?php
namespace TodosAPI\Services;

use TodosAPI\Repositories\ITodoRepository;

class TodoService implements ITodoService {
    private ITodoRepository $todoRepository;

    public function __construct(ITodoRepository $todoRepository) {
        $this->todoRepository = $todoRepository;
    }

    public function getTodoById(int $id)
    {
        return $this->todoRepository->findById($id);
    }

    public function getUserTodos(int $userId) {
        return $this->todoRepository->findByUser($userId);
    }

    public function createTodo(array $data) {
        $todoId = $this->todoRepository->create($data);
        return $this->todoRepository->findById($todoId);
    }

    public function searchTodos(string $keyword = '', ?string $assignee = null): array {
        return $this->todoRepository->search($keyword, $assignee);
    }
}