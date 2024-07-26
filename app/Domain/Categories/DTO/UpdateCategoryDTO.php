<?php

namespace App\Domain\Categories\DTO;

use App\Domain\Categories\Models\Category;

class UpdateCategoryDTO
{
    /**
     * @var string
     */
    private string $title;

    /**
     * @var Category
     */
    private Category $category;

    /**
     * @param array $data
     * @return UpdateCategoryDTO
     */
    public static function fromArray(array $data): UpdateCategoryDTO
    {
        $dto = new self();
        $dto->setTitle($data['title']);
        $dto->setCategory($data['category']);

        return $dto;
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * @param string $title
     */
    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    /**
     * @return Category
     */
    public function getCategory(): Category
    {
        return $this->category;
    }

    /**
     * @param Category $category
     */
    public function setCategory(Category $category): void
    {
        $this->category = $category;
    }
}
