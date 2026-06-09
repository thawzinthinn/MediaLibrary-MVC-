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
            'categories' => $this->repo->get_category_drop_down(),
            'formats' => $this->repo->get_format_drop_down(),
            'genres' => $this->repo->get_genres_drop_down(),
        ];
    }
}