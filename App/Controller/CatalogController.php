<?php

namespace App\Controller;

use App\Application\Catalog\UseCase\GetHomePageUseCase;
use App\Service\CatalogService;

class CatalogController extends BaseController
{
    private $handler;

    public function __construct($handler)
    {
        $this->handler = $handler;
    }

    public function home(): void
    {
        $this->requireLogin();

        $data = $this->handler instanceof GetHomePageUseCase
            ? $this->handler->execute()
            : $this->handler->getHomePageData();

        $this->view('home', $data);
    }

    public function index(): void
    {
        $this->requireLogin();

        if (!$this->handler instanceof CatalogService) {
            throw new \InvalidArgumentException(
                'CatalogController index requires CatalogService'
            );
        }

        $data = $this->handler->getCatalogPage($_GET);
        $this->view('catalog', $data);
    }
}