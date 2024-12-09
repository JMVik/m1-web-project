<?php
namespace TodosAPI\Repositories;

use PDO;
use TodosAPI\Models\User;
use TodosAPI\Repositories\IUserRepository;

class UserRepository implements IUserRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $userData = $stmt->fetch(PDO::FETCH_ASSOC);

        return $userData ? User::fromArray($userData) : null;
    }

    public function create(User $user): User
    {
        $userData = $user->toArray();
        $stmt = $this->db->prepare('INSERT INTO users (email, password) VALUES (?, ?)');
        $stmt->execute([$userData['email'], $userData['password']]);

        return User::fromArray([
            'id' => $this->db->lastInsertId(),
            'email' => $userData['email'],
            'password' => $userData['password']
        ]);
    }

    public function getAllUsers(): array
    {
        $stmt = $this->db->prepare("SELECT id, email FROM users");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}