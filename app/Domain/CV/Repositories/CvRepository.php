<?php

namespace App\Domain\CV\Repositories;

use App\Domain\CV\Models\Cv;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CvRepository
{
    /**
     * @param $filter
     * @return LengthAwarePaginator
     */
    public function paginate($filter): LengthAwarePaginator
    {
        return Cv::query()
            ->Filter($filter)
            ->orderByDesc('id')
            ->paginate();
    }
}
