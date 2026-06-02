<?php
namespace App\Infrastructure\Persistence\MySQL;

use PDO;
use App\Domain\Catalog\Repository\CatalogRepositoryInterface;

class CatalogRepository implements CatalogRepositoryInterface
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getRandomCatalog(): array
    {
        return $this->db->query("SELECT * FROM view_random")->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("CALL sp_get_item_full_detail(?)");
        $stmt->execute([$id]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ?: null;
    }

    public function getCategoryCatalog(string $category, ?int $limit = null, int $offset = 0): array
    {
        $stmt = $this->db->prepare("CALL sp_get_catalog(?, ?, ?)");
        $stmt->execute([$category, $limit, $offset]);

        return $stmt->fetchAll();
    }

    public function getSearchCatalog(?string $search, ?string $category, ?int $limit, int $offset): array
    {
        $stmt = $this->db->prepare("CALL sp_search_catalog(?, ?, ?, ?)");
        $stmt->execute([$search, $category, $limit, $offset]);

        return $stmt->fetchAll();
    }

    public function count(array $filters = []): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM view_catalog");
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }
}