<?php

namespace App\Domain\Categories\Actions;

use App\Domain\Categories\DTO\StoreCategoryDTO;
use App\Domain\Categories\DTO\UpdateCategoryDTO;
use App\Domain\Categories\Models\Category;
use Exception;
use Illuminate\Support\Facades\DB;

class UpdateCategoryAction
{
    public function execute(UpdateCategoryDTO $dto)
    {
        DB::beginTransaction();
        try {
            $category = $dto->getCategory();
            $category->title = $dto->getTitle();
            $category->update();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
        DB::commit();
        return $category;
    }
}
