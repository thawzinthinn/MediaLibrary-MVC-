<?php

namespace App\Application\User;

use App\Contract\UserRepositoryInterface;
use App\Application\Catalog\DTO\CatalogDTO;

class GetUserUseCase
{
    private UserRepositoryInterface $repo;

    public function __construct(
        UserRepositoryInterface $repo
    ) {
        $this->repo = $repo;
    }

    public function execute(int $id): ?array
    {
        $user = $this->repo->findById($id);

        if (!$user) {
            return null;
        }

        return [
            'id' => $user->getId(),
            'name' => $user->getName(),
            'email' => $user->getEmail(),
        ];
    }
}