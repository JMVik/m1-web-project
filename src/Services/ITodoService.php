<?php
namespace TodosAPI\Services;

interface ITodoService {
    public function getTodoById(int $id);
    public function createTodo(array $data);
    public function searchTodos(string $keyword = '', string $assignee = ''): array;
}