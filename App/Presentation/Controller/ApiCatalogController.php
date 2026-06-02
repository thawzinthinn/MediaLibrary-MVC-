<?php

namespace App\Presentation\Controller;

use App\Application\Catalog\UseCase\GetHomePageUseCase;

class ApiCatalogController
{
    private GetHomePageUseCase $getHomePageUseCase;

    public function __construct(
        GetHomePageUseCase $getHomePageUseCase
    ) {
        $this->getHomePageUseCase = $getHomePageUseCase;
    }

    /**
     * GET /api/catalog
     */
    public function index(): void
    {
        header('Content-Type: application/json');

        $data = $this->getHomePageUseCase->execute();

        echo json_encode([
            'success' => true,
            'data' => $data
        ]);
    }
}