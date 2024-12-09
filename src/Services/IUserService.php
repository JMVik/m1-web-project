<?php
namespace TodosAPI\Services;

use TodosAPI\Models\User;

interface IUserService
{
public function login(string $email, string $password): ?User;
public function register(array $userData): User;
public function getAllUsers(): array;
}