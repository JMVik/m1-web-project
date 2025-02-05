<?php
namespace TodosAPI\Repositories\User;

use TodosAPI\Models\User;

interface IUserRepository
{
    public function findByEmail(string $email): ?User;
    public function create(User $user): User;
    public function getAllUsers(): array;
}
