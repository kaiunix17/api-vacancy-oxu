<?php

namespace App\Domain\Vacancies\Repositories;

use App\Domain\Vacancies\Models\Vacancy;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class VacancyRepository
{
    /**
     * @param $filter
     * @return LengthAwarePaginator
     */
    public function paginate($filter): LengthAwarePaginator
    {
        return Vacancy::query()
            ->Filter($filter)
            ->orderByDesc('id')
            ->paginate();
    }

    /**
     * @return Builder[]|Collection
     */
    public function getAll(): Collection|array
    {
        return Vacancy::query()
            ->with('category')
            ->orderByDesc('id')
            ->get();
    }

    /**
     * @return Builder[]|Collection
     */
    public function getAllVacancyForCategory($category_id): Collection|array
    {
        return Vacancy::query()
            ->with('category')
            ->where('status', '=', 1)
            ->where('category_id',$category_id)
            ->orderByDesc('id')
            ->get();
    }

    /**
     * @param $filter
     * @return LengthAwarePaginator
     */
    public function paginateData($filter): LengthAwarePaginator
    {
        return Vacancy::query()
            ->Filter($filter)
            ->orderByDesc('id')
            ->paginate();
    }

    /**
     * @param $filter
     * @return mixed
     */
    public function countVacancies($filter): mixed
    {
        return Vacancy::query()->where('status', '=', 1)
            ->Filter($filter)
            ->count();
    }
}
