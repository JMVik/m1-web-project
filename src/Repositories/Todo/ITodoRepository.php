<?php
namespace TodosAPI\Repositories\Todo;

use TodosAPI\Repositories\ICrudRepository;

interface ITodoRepository extends ICrudRepository {
    public function findById(int $id): ?array;
    public function search(string $keyword = '', string $assignee = ''): array;
}