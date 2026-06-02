<?php

namespace App\Application\User;

use App\Contract\UserRepositoryInterface;

class GetAllUsersUseCase
{
    private UserRepositoryInterface $repo;

    public function __construct(UserRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function execute(int $limit = 20, int $offset = 0): array
    {
        return $this->repo->findAll($limit, $offset);
    }
}