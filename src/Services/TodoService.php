<?php
namespace TodosAPI\Services;

use TodosAPI\Repositories\Todo\ITodoRepository;

class TodoService implements ITodoService {
    private ITodoRepository $todoRepository;

    public function __construct(ITodoRepository $todoRepository) {
        $this->todoRepository = $todoRepository;
    }

    public function getTodoById(int $id)
    {
        return $this->todoRepository->findById($id);
    }

    public function createTodo(array $data) {
        $todoId = $this->todoRepository->post($data);
        return $this->todoRepository->findById($todoId);
    }

    public function searchTodos(string $keyword = '', string $assignee = ''): array {
        return $this->todoRepository->search($keyword, $assignee);
    }
}