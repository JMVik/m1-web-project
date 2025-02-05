<?php

namespace TodosAPI\Repositories;

interface ICrudRepository
{
    public function add(array $data): int;
    public function get(int $id): ?array;
    public function getAll(array $criteria): array;
    public function delete(int $id): bool;
}