<?php

namespace App\Application\Suggest\UseCase;

use App\Contract\FormatRepositoryInterface;

class GetSuggestionFormDataUseCase
{
    private FormatRepositoryInterface $repo;

    public function __construct(
        FormatRepositoryInterface $repo
    ) {
        $this->repo = $repo;
    }

    public function execute(): array
    {
        return [
            'categories' => $this->repo->getCategories(),
            'formats' => $this->repo->getFormats(),
            'genres' => $this->repo->getGenres(),
        ];
    }
}