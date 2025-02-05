<?php
namespace TodosAPI\Services;

interface ICommentService {
    public function post(array $data): array;
}