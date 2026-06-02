<?php

namespace App\Domain\Catalog\Entity;

class Catalog
{
    private $id;
    private $title;
    private $category;

    public function __construct(
        $id,
        $title,
        $category
    ) {
        if (empty($title)) {
            throw new \Exception('Title required');
        }

        $this->id = $id;
        $this->title = $title;
        $this->category = $category;
    }

    public function getTitle()
    {
        return $this->title;
    }
}