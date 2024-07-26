<?php

namespace App\Domain\Categories\Repositories;

use App\Domain\Categories\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class CategoryRepository
{
    /**
     * @return LengthAwarePaginator
     */
    public function paginate(): LengthAwarePaginator
    {
        return Category::query()
            ->orderByDesc('id')
            ->paginate();
    }

    /**
     * @return Builder[]|Collection
     */
    public function getAll()
    {
        return Category::query()
            ->withCount('vacancies')
            ->withCount(['vacancies as vacancy_amount_min' => function($query) {
                $query->select(DB::raw('MIN(amount)'));
            }])
            ->withCount(['vacancies as vacancy_amount_max' => function($query) {
                $query->select(DB::raw('MAX(amount_max)'));
            }])
            ->orderByDesc('id')
            ->get();
    }
}
