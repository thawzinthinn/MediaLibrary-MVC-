<?php

namespace App\Application\Catalog\UseCase;

use App\Domain\Catalog\Repository\CatalogRepositoryInterface;

class GetCatalogPageUseCase
{
    private CatalogRepositoryInterface $repository;

    public function __construct(CatalogRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(array $queryParams): array
    {
        $category = $queryParams['cat'] ?? null;

        return [
            'catalog' =>
                $this->repository->getCategoryCatalog($category),
            'section' => $category,
            'pageTitle' => 'Catalog'
        ];
    }
}