<?php
namespace TodosAPI\Services;

interface ITodoService {
    public function getUserTodos(int $userId);
    public function createTodo(array $data);
}