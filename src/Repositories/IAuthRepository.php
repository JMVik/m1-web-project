<?php
namespace TodosAPI\Repositories;

use TodosAPI\Models\User;

interface IAuthRepository
{
    public function findByEmail(string $email): ?User;
    public function create(User $user): User;
}
