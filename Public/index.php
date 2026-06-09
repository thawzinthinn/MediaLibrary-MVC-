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
    App\Contract\CatalogRepositoryInterface::class,
    fn($c) => new App\Repository\CatalogRepository(
        $c->get(PDO::class)
    )
);

$container->set(
    App\Contract\UserRepositoryInterface::class,
    fn($c) => new App\Repository\UserRepository(
        $c->get(PDO::class)
    )
);

$container->set(
    App\Contract\FormatRepositoryInterface::class,
    fn($c) => new App\Repository\FormatRepository(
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
    App\Service\CatalogService::class,
    fn($c) => new App\Service\CatalogService(
        $c->get(App\Contract\CatalogRepositoryInterface::class)
    )
);

$container->set(
    App\Application\User\GetUserUseCase::class,
    fn($c) => new App\Application\User\GetUserUseCase(
        $c->get(App\Contract\UserRepositoryInterface::class)
    )
);

$container->set(
    App\Application\User\GetAllUsersUseCase::class,
    fn($c) => new App\Application\User\GetAllUsersUseCase(
        $c->get(App\Contract\UserRepositoryInterface::class)
    )
);

$container->set(
    App\Application\User\RegisterUserUseCase::class,
    fn($c) => new App\Application\User\RegisterUserUseCase(
        $c->get(App\Contract\UserRepositoryInterface::class)
    )
);

$container->set(
    App\Application\User\LoginUserUseCase::class,
    fn($c) => new App\Application\User\LoginUserUseCase(
        $c->get(App\Contract\UserRepositoryInterface::class)
    )
);

$container->set(
    App\Application\User\LogoutUserUseCase::class,
    fn() => new App\Application\User\LogoutUserUseCase()
);

$container->set(
    App\Application\Suggest\UseCase\GetSuggestionFormDataUseCase::class,
    fn($c) => new App\Application\Suggest\UseCase\GetSuggestionFormDataUseCase(
        $c->get(App\Contract\FormatRepositoryInterface::class)
    )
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

if (isset($_GET['api'])) {
    $router->dispatch(
        '/' . trim($_GET['api'], '/'),
        $_SERVER['REQUEST_METHOD']
    );
    exit;
}

require BASE_PATH . '/routes/web.php';
exit;