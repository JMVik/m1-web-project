<?php
namespace TodosAPI\Services;

interface ITodoService {
    public function getUserTodos(int $userId);
    public function createTodo(array $data);
    public function searchTodos(string $keyword = '', ?string $assignee = null): array;
}