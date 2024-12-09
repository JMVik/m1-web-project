<?php
namespace TodosAPI\Services;

use Exception;
use TodosAPI\Models\User;
use TodosAPI\Repositories\IAuthRepository;
use TodosAPI\Services\IAuthService;

class AuthService implements IAuthService
{
    private IAuthRepository $userRepository;

    public function __construct(IAuthRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function login(string $email, string $password): ?User
    {
        $user = $this->userRepository->findByEmail($email);

        if (!$user || !password_verify($password, $user->toArray()['password'])) {
            return null;
        }

        return $user;
    }

    public function register(array $userData): User
    {
        if ($this->userRepository->findByEmail($userData['email'])) {
            throw new Exception('Email already exists');
        }

        if ($userData['password'] !== $userData['password_confirmation']) {
            throw new Exception('Passwords do not match');
        }

        $user = User::fromArray([
            'email' => $userData['email'],
            'password' => password_hash($userData['password'], PASSWORD_BCRYPT)
        ]);

        return $this->userRepository->create($user);
    }
}