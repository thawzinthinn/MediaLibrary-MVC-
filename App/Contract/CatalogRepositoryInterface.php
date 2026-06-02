<?php

/**
 * Defines methods for retrieving catalog data
 * from the data source.
 */
namespace App\Contract;
interface CatalogRepositoryInterface extends BaseInterface
{
    // Get catalog items by category
    public function getCategoryCatalog(string $category, ?int $limit = null, int $offset = 0): array;

    // Search catalog items by keyword and category
    public function getSearchCatalog(?string $search, ?string $category = null, ?int $limit = null, int $offset = 0): array;

    // Get random catalog items
    public function getRandomCatalog(): array;

    // Get a single catalog item by ID
    public function getSingleItem(int $id): ?array;
}