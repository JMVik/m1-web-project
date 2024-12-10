<?php
namespace TodosAPI\Repositories;

interface ICommentRepository {
    public function create(array $data): int;
    public function findById(int $id): ?array;
}