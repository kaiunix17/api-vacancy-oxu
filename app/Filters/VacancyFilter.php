<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use JetBrains\PhpStorm\ArrayShape;

class VacancyFilter extends AbstractFilter
{
    public const CATEGORY_ID = 'category_id';

    public const TITLE = 'title';

    public const JOB_EXPERIENCE = 'job_experience';

    public const JOB_TYPE = 'job_type';

    public const DATE = 'date';

//    PRICE filter
    public const START_PRICE = 'start_price';

    public const END_PRICE = 'end_price';

    public const RADIO_PRICE = 'radio_price';

    /**
     * @return array[]
     */
    #[ArrayShape([self::CATEGORY_ID => "array", self::TITLE => "array", self::JOB_EXPERIENCE => "array", self::JOB_TYPE => "array", self::DATE => "array", self::START_PRICE => "array", self::END_PRICE => "array", self::RADIO_PRICE => "array"])] protected function getCallbacks(): array
    {
        return [
            self::CATEGORY_ID => [$this, 'category_id'],
            self::TITLE => [$this, 'title'],
            self::JOB_EXPERIENCE => [$this, 'job_experience'],
            self::JOB_TYPE => [$this, 'job_type'],
            self::DATE => [$this, 'date'],
            self::START_PRICE => [$this, 'start_price'],
            self::END_PRICE => [$this, 'end_price'],
            self::RADIO_PRICE => [$this, 'radio_price'],
        ];
    }

    public function category_id(Builder $builder, $value): void
    {
        $builder->where('category_id', $value);
    }

    public function title(Builder $builder, $value): void
    {
        $builder->where('title', 'like', '%' . $value . '%');
    }

    public function job_experience(Builder $builder, $value): void
    {
        $builder->where('job_experience', $value);
    }

    public function job_type(Builder $builder, $value): void
    {
        $builder->where('job_type', $value);
    }

    public function date(Builder $builder, $value): void
    {
        $builder->where(DB::raw('substr(created_at,1,10)'), $value);
    }

//    PRICE FILTER
    public function start_price(Builder $builder, $value): void
    {
        $builder->where('amount', '>=', $value);
    }

    public function end_price(Builder $builder, $value): void
    {
        $builder->where('amount_max', '<=', $value);
    }

    public function radio_price(Builder $builder, $value): void
    {
        $builder->where('amount', '>=', $value);
    }
}
