<?php

session_start();

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/vendor/autoload.php';

use Dotenv\Dotenv;
use App\Core\ErrorHandler;
use App\inc\Database;
use App\Shared\Container\Container;
use App\Core\Router;

/*
|--------------------------------------------------------------------------
| ERROR HANDLER
|--------------------------------------------------------------------------
*/
set_exception_handler([ErrorHandler::class, 'handle']);

/*
|--------------------------------------------------------------------------
| ENV
|--------------------------------------------------------------------------
*/
$dotenv = Dotenv::createImmutable(BASE_PATH);
$dotenv->load();

/*
|--------------------------------------------------------------------------
| CONTAINER
|--------------------------------------------------------------------------
*/
$container = new Container();

/*
|--------------------------------------------------------------------------
| DATABASE
|--------------------------------------------------------------------------
*/
$container->set(PDO::class, function () {
    return Database::getConnection();
});

/*
|--------------------------------------------------------------------------
| REPOSITORIES
|--------------------------------------------------------------------------
*/
$container->set(
    App\Domain\Catalog\Repository\CatalogRepositoryInterface::class,
    fn($c) => new App\Infrastructure\Persistence\MySQL\CatalogRepository(
        $c->get(PDO::class)
    )
);

$container->set(
    App\Domain\User\Repository\UserRepositoryInterface::class,
    fn($c) => new App\Repository\UserRepository(
        $c->get(PDO::class)
    )
);

/*
|--------------------------------------------------------------------------
| USE CASES
|--------------------------------------------------------------------------
*/
$container->set(
    App\Application\Catalog\UseCase\GetHomePageUseCase::class,
    fn($c) => new App\Application\Catalog\UseCase\GetHomePageUseCase(
        $c->get(App\Domain\Catalog\Repository\CatalogRepositoryInterface::class)
    )
);

$container->set(
    App\Application\Catalog\UseCase\GetCatalogPageUseCase::class,
    fn($c) => new App\Application\Catalog\UseCase\GetCatalogPageUseCase(
        $c->get(App\Domain\Catalog\Repository\CatalogRepositoryInterface::class)
    )
);

$container->set(
    App\Application\Catalog\UseCase\GetCatalogItemUseCase::class,
    fn($c) => new App\Application\Catalog\UseCase\GetCatalogItemUseCase(
        $c->get(App\Domain\Catalog\Repository\CatalogRepositoryInterface::class)
    )
);

$container->set(
    App\Application\User\GetUserUseCase::class,
    fn($c) => new App\Application\User\GetUserUseCase(
        $c->get(App\Domain\User\Repository\UserRepositoryInterface::class)
    )
);

$container->set(
    App\Application\User\GetAllUsersUseCase::class,
    fn($c) => new App\Application\User\GetAllUsersUseCase(
        $c->get(App\Domain\User\Repository\UserRepositoryInterface::class)
    )
);

$container->set(
    App\Application\User\RegisterUserUseCase::class,
    fn($c) => new App\Application\User\RegisterUserUseCase(
        $c->get(App\Domain\User\Repository\UserRepositoryInterface::class)
    )
);

$container->set(
    App\Application\User\LoginUserUseCase::class,
    fn($c) => new App\Application\User\LoginUserUseCase(
        $c->get(App\Domain\User\Repository\UserRepositoryInterface::class)
    )
);

$container->set(
    App\Application\User\LogoutUserUseCase::class,
    fn() => new App\Application\User\LogoutUserUseCase()
);

/*
|--------------------------------------------------------------------------
| ROUTER
|--------------------------------------------------------------------------
*/
$router = new Router($container);

/*
|--------------------------------------------------------------------------
| LOAD ROUTES
|--------------------------------------------------------------------------
*/
require BASE_PATH . '/routes/api.php';
require BASE_PATH . '/routes/web.php';

/*
|--------------------------------------------------------------------------
| DISPATCH
|--------------------------------------------------------------------------
*/
$uri = $_GET['api'] ?? $_GET['page'] ?? '/';

$router->dispatch(
    '/' . trim($uri, '/'),
    $_SERVER['REQUEST_METHOD']
);