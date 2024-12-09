<?php
namespace TodosAPI\Models;

use Exception;

class User
{
    private ?int $id;
    private string $email;
    private string $password;

    public function __construct(?int $id, string $email, string $password){
        $this->id = $id;
        $this->setEmail($email);
        $this->password = $password;
    }

    public function setEmail(string $email) : void{
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email");
        }
        $this->email = $email;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'password' => $this->password
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'] ?? null,
            $data['email'],
            $data['password']
        );
    }
}