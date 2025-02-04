<?php
namespace TodosAPI\Repositories;

interface ITodoRepository extends ICrudRepository {
    public function findById(int $id): ?array;
    public function search(string $keyword = '', string $assignee = ''): array;
}