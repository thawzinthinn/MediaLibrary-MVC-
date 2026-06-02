<?php

namespace App\Controller;

use App\Application\Catalog\UseCase\GetHomePageUseCase;
use App\Application\Catalog\UseCase\GetCatalogPageUseCase;

class CatalogController extends BaseController
{
    public function __construct(
        private GetHomePageUseCase $homeUseCase,
        private GetCatalogPageUseCase $catalogUseCase
    ) {
    }

    public function home(): void
    {
        $data = $this->homeUseCase->execute();
        $this->view('home', $data);
    }

    public function index(): void
    {
        $data = $this->catalogUseCase->execute($_GET);
        $this->view('catalog', $data);
    }
}