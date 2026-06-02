use App\Presentation\Controller\CatalogController;

/** @var \App\Core\Router $router */
$controller = $container->get(App\Presentation\Controller\UserController::class);
$controller = $container->get(App\Presentation\Controller\CatalogController::class);
$router->get('/', [App\Presentation\Controller\CatalogController::class, 'home']);