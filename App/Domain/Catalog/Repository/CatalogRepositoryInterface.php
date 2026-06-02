<?php
namespace App\Domain\Catalog\Repository;

use App\Model\Catalog;

interface CatalogRepositoryInterface
{
    public function findById(int $id): ?array;

    public function getCategoryCatalog(string $category, ?int $limit = null, int $offset = 0): array;

    public function getSearchCatalog(?string $search, ?string $category, ?int $limit, int $offset): array;

    public function getRandomCatalog(): array;

    public function count(array $filters = []): int;
}
?>