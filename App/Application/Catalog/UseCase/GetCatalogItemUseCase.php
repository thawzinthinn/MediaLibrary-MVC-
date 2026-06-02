<?php

namespace App\Application\Catalog\UseCase;

use App\Domain\Catalog\Repository\CatalogRepositoryInterface;

class GetCatalogItemUseCase
{
    private CatalogRepositoryInterface $repo;

    public function __construct(
        CatalogRepositoryInterface $repo
    ) {
        $this->repo = $repo;
    }

    public function execute(int $id): array
    {
        return $this->repo->findById($id);
    }
}