<?php 
namespace App\Application\Catalog\UseCase;

use App\Domain\Catalog\Repository\CatalogRepositoryInterface;

class GetHomePageUseCase
{
    private CatalogRepositoryInterface $repository;

public function __construct(
    CatalogRepositoryInterface $repository
) {
    $this->repository = $repository;
}

    public function execute(): array
    {
        return [
            'random' => $this->repository->getRandomCatalog(),
            'pageTitle' => 'Personal Media Library',
            'section' => 'catalog'
        ];
    }
}