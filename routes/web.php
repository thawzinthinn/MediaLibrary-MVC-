<?php

use App\Controller\CatalogController;
use App\Controller\DetailsController;
use App\Controller\SuggestController;
use App\Controller\ProfileController;
use App\Controller\UserController;

use App\Application\Catalog\UseCase\GetHomePageUseCase;
use App\Application\Catalog\UseCase\GetCatalogPageUseCase;
use App\Application\Catalog\UseCase\GetCatalogItemUseCase;
use App\Service\CatalogService;

use App\Application\Suggest\UseCase\GetSuggestionFormDataUseCase;
use App\Application\User\RegisterUserUseCase;
use App\Application\User\LoginUserUseCase;
use App\Application\User\GetUserUseCase;
use App\Application\User\GetAllUsersUseCase;
use App\Application\User\LogoutUserUseCase;

/*
|--------------------------------------------------------------------------
| PAGE VALIDATION
|--------------------------------------------------------------------------
*/

$allowedPages = [
    'home',
    'catalog',
    'details',
    'suggest',
    'profile',
    'login',
    'register',
    'logout'
];

$page = $_GET['page'] ?? 'home';

if (!in_array($page, $allowedPages, true)) {
    http_response_code(404);
    require BASE_PATH . '/view/error.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| USE CASES (ONLY)
|--------------------------------------------------------------------------
*/

$getHomePageUseCase = $container->get(GetHomePageUseCase::class);
$getCatalogPageUseCase = $container->get(GetCatalogPageUseCase::class);
$getCatalogItemUseCase = $container->get(GetCatalogItemUseCase::class);
$getCatalogService = $container->get(CatalogService::class);
$getSuggestionFormDataUseCase = $container->get(GetSuggestionFormDataUseCase::class);

$registerUserUseCase = $container->get(RegisterUserUseCase::class);
$loginUserUseCase = $container->get(LoginUserUseCase::class);
$getUserUseCase = $container->get(GetUserUseCase::class);
$getAllUsersUseCase = $container->get(GetAllUsersUseCase::class);
$logoutUserUseCase = $container->get(LogoutUserUseCase::class);

/*
|--------------------------------------------------------------------------
| ROUTES
|--------------------------------------------------------------------------
*/

switch ($page) {

    case 'home':
        $controller = new CatalogController(
            $getHomePageUseCase,
            $getCatalogService
        );
        $controller->home();
        break;

    case 'catalog':
        $controller = new CatalogController(
            $getHomePageUseCase,
            $getCatalogService
        );
        $controller->index();
        break;

    case 'details':
        $controller = new DetailsController($getCatalogService);
        $controller->show();
        break;

    case 'suggest':
        $controller = new SuggestController($getSuggestionFormDataUseCase);
        $controller->index();
        break;

    case 'profile':
        $controller = new ProfileController();
        $controller->index();
        break;

    case 'login':
        $controller = new UserController(
            $loginUserUseCase,
            $registerUserUseCase,
            $getUserUseCase,
            $getAllUsersUseCase,
            $logoutUserUseCase
        );
        $controller->login();
        break;

    case 'register':
        $controller = new UserController(
            $loginUserUseCase,
            $registerUserUseCase,
            $getUserUseCase,
            $getAllUsersUseCase,
            $logoutUserUseCase
        );
        $controller->register();
        break;

    case 'logout':
        $controller = new UserController(
            $loginUserUseCase,
            $registerUserUseCase,
            $getUserUseCase,
            $getAllUsersUseCase,
            $logoutUserUseCase
        );
        $controller->logout();
        break;

    default:
        throw new \Exception("Page not found: " . $page);
}