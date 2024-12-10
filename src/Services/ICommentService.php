<?php
namespace TodosAPI\Services;

interface ICommentService {
    public function create(array $data): array;
}