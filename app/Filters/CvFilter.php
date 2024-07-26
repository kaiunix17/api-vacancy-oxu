<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use JetBrains\PhpStorm\ArrayShape;

class CvFilter extends AbstractFilter
{
    public const VACANCY = 'vacancy';

    public const FIO = 'fio';

    /**
     * @return array[]
     */
    #[ArrayShape([self::VACANCY => "array", self::FIO => "array"])] protected function getCallbacks(): array
    {
        return [
            self::VACANCY => [$this, 'vacancy'],
            self::FIO => [$this, 'fio']
        ];
    }

    public function fio(Builder $builder, $value): void
    {
        $builder->where('fio', 'like', '%' . $value . '%');
    }

    public function vacancy(Builder $builder, $value): void
    {
        $builder->whereHas('vacancy', function ($query) use ($value) {
            $query->where('title', 'like', '%' . $value . '%');
        });
    }
}
