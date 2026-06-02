<?php

namespace App\Core;

use App\Shared\Container\Container;
use App\Presentation\Controller\ApiCatalogController;
class Router
{
    private array $routes = [];
    private Container $container;

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $uri, string $method): void
    {
        $path = rtrim(parse_url($uri, PHP_URL_PATH), '/');

        if ($path === '') {
            $path = '/';
        }

        if (!isset($this->routes[$method][$path])) {
            die("ROUTE NOT FOUND: " . $path);
        }

        [$controllerClass, $action] = $this->routes[$method][$path];

        $controller = $this->container->get($controllerClass);

        $controller->$action();
    }
}