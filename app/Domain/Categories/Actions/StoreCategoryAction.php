<?php

namespace App\Domain\Categories\Actions;

use App\Domain\Categories\DTO\StoreCategoryDTO;
use App\Domain\Categories\Models\Category;
use Exception;
use Illuminate\Support\Facades\DB;

class StoreCategoryAction
{
    public function execute(StoreCategoryDTO $dto)
    {
        DB::beginTransaction();
        try {
            $category = new Category();
            $category->title = $dto->getTitle();
            $category->save();
        }catch (Exception $exception){
            DB::rollBack();
            throw $exception;
        }
        DB::commit();
        return $category;
    }
}
