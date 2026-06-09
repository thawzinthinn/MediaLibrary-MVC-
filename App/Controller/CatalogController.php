<?php

namespace App\Controller;

use App\Application\Catalog\UseCase\GetHomePageUseCase;
use App\Service\CatalogService;

class CatalogController extends BaseController
{
    private $homeHandler;
    private CatalogService $catalogService;

    public function __construct($homeHandler, CatalogService $catalogService)
    {
        $this->homeHandler = $homeHandler;
        $this->catalogService = $catalogService;
    }

    public function home(): void
    {
        $this->requireLogin();

        $data = $this->homeHandler instanceof GetHomePageUseCase
            ? $this->homeHandler->execute()
            : $this->homeHandler->getHomePageData();

        $this->view('home', $data);
    }

    public function index(): void
    {
        $this->requireLogin();

        $data = $this->catalogService->getCatalogPage($_GET);
        $this->view('catalog', $data);
    }
}