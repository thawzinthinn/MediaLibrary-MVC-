<?php

namespace App\Application\User;

use App\Contract\UserRepositoryInterface;
use App\Model\User;
use App\Application\User\DTO\UserDTO;

class RegisterUserUseCase
{
    private UserRepositoryInterface $repo;

    public function __construct(UserRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function execute(array $data): void
    {
        $existingUser = $this->repo->findByEmail(
            $data['email']
        );

        if ($existingUser) {
            throw new \InvalidArgumentException(
                'Email already exists'
            );
        }

        $user = new User();

        $user->setName($data['name']);
        $user->setEmail($data['email']);
        $user->setPassword($data['password']);

        $this->repo->create(
            $user->toArray()
        );
    }
}