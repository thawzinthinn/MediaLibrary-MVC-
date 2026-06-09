<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/App/inc/Database.php';
require __DIR__ . '/App/Shared/Container/container.php';

use App\Shared\Container\Container;
use Dotenv\Dotenv;
use App\inc\Database;

Dotenv::createImmutable(__DIR__)->load();

$container = new Container();
$container->set(PDO::class, fn() => Database::getConnection());
$container->set(
    App\Domain\Catalog\Repository\CatalogRepositoryInterface::class,
    fn($c) => new App\Infrastructure\Persistence\MySQL\CatalogRepository($c->get(PDO::class))
);
$container->set(
    App\Contract\CatalogRepositoryInterface::class,
    fn($c) => new App\Repository\CatalogRepository($c->get(PDO::class))
);
$container->set(
    App\Service\CatalogService::class,
    fn($c) => new App\Service\CatalogService($c->get(App\Contract\CatalogRepositoryInterface::class))
);
$catalogService = $container->get(App\Service\CatalogService::class);
var_dump(get_class($catalogService));
