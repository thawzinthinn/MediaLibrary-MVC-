<?php

session_start();

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/vendor/autoload.php';

use App\Shared\Container\Container;
use App\Infrastructure\Database\Database;
use App\Infrastructure\Persistence\MySQL\CatalogRepository;
use App\Application\Catalog\UseCase\GetHomePageUseCase;
use App\Presentation\Controller\CatalogController;


// DB
$db = Database::getConnection();

// Container
$container = new Container();

/*
|--------------------------------------------------------------------------
| REGISTER REPOSITORIES
|--------------------------------------------------------------------------
*/
$container->set(CatalogRepository::class, fn() => new CatalogRepository($db));

/*
|--------------------------------------------------------------------------
| REGISTER USE CASES
|--------------------------------------------------------------------------
*/
$container->set(GetHomePageUseCase::class, function ($c) {
    return new GetHomePageUseCase(
        $c->get(CatalogRepository::class)
    );
});

/*
|--------------------------------------------------------------------------
| REGISTER CONTROLLERS
|--------------------------------------------------------------------------
*/
$container->set(CatalogController::class, function ($c) {
    return new CatalogController(
        $c->get(GetHomePageUseCase::class)
    );
    $container = new Container();

    $router = new Router($container);
});

$container->set(
    CatalogRepository::class,
    fn() => new CatalogRepository($db)
);

$container->set(
    GetHomePageUseCase::class,
    fn($c) => new GetHomePageUseCase(
        $c->get(CatalogRepository::class)
    )
);

$container->set(
    CatalogController::class,
    fn($c) => new CatalogController(
        $c->get(GetHomePageUseCase::class)
    )
);
