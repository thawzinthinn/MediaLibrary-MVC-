<?php

namespace App\Application\User;

use App\Contract\UserRepositoryInterface;
use App\Application\User\DTO\UserDTO;

class LoginUserUseCase
{
    private UserRepositoryInterface $repo;

    public function __construct(UserRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function execute(array $data): void
    {
        if ($this->repo->count() === 0) {
            throw new \Exception(
                'No users are registered yet. Please create an account first.'
            );
        }

        $user = $this->repo->findByEmail(
            $data['email']
        );

        if (!$user) {
            throw new \Exception(
                'Invalid email or password'
            );
        }

        if (
            !$user->verifyPassword(
                $data['password']
            )
        ) {
            throw new \Exception(
                'Invalid email or password'
            );
        }

        $_SESSION['user_id'] = $user->getId();
        $_SESSION['user_name'] = $user->getName();
        $_SESSION['user_email'] = $user->getEmail();
    }
}