<?php
namespace TodosAPI\Repositories;

interface ITodoRepository {
    public function findByUser(int $userId);
    public function create(array $data);
}