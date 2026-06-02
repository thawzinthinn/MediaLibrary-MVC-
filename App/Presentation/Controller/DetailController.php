<?php

namespace App\Presentation\Controller;

use App\Application\Catalog\UseCase\GetCatalogItemUseCase;

class DetailsController extends BaseController
{
    private GetCatalogItemUseCase $getItemUseCase;

    public function __construct(
        GetCatalogItemUseCase $getItemUseCase
    ) {
        $this->getItemUseCase = $getItemUseCase;
    }

    public function show(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            $this->redirect(BASE_URL . "/Public/index.php?page=catalog");
        }

        $item = $this->getItemUseCase->execute($id);

        $this->view('details', [
            'item' => $item
        ]);
    }
}