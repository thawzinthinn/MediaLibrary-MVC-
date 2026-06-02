<?php

use App\Presentation\Controller\ApiCatalogController;
use App\Presentation\Controller\ApiDetailsController;
use App\Presentation\Controller\ApiSuggestController;
use App\Presentation\Controller\ApiUserController;

/*
|--------------------------------------------------------------------------
| Catalog APIs
|--------------------------------------------------------------------------
*/

$router->get(
    '/api/catalog',
    [ApiCatalogController::class, 'index']
);

$router->get(
    '/api/details',
    [ApiDetailsController::class, 'show']
);

/*
|--------------------------------------------------------------------------
| Suggest API
|--------------------------------------------------------------------------
*/

$router->post(
    '/api/suggest',
    [ApiSuggestController::class, 'store']
);

/*
|--------------------------------------------------------------------------
| User APIs
|--------------------------------------------------------------------------
*/

$router->get('/api/users', [ApiUserController::class, 'index']);
$router->get('/api/user', [ApiUserController::class, 'show']);
$router->post('/api/users', [ApiUserController::class, 'create']);
$router->post('/api/user-update', [ApiUserController::class, 'update']);
$router->post('/api/user-delete', [ApiUserController::class, 'delete']);