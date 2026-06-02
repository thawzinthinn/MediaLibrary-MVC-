<?php

namespace App\Domain\User\Entity;

class User
{
    private ?int $id;
    private string $name;
    private string $email;
    private string $password;

    public function __construct(
        ?int $id,
        string $name,
        string $email,
        string $password
    ) {
        if (empty($email)) {
            throw new \Exception("Email required");
        }

        if (strlen($password) < 6) {
            throw new \Exception("Password too short");
        }

        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getName(): string
    {
        return $this->name;
    }
}