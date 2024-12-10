<?php
namespace TodosAPI\Repositories;

interface ITodoRepository {
    public function findByUser(int $userId);
    public function create(array $data);
    public function findById(int $id);
    public function search(string $keyword = '', ?string $assignee = null): array;
}