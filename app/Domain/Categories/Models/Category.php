<?php

namespace App\Domain\Categories\Models;

use App\Domain\Vacancies\Models\Vacancy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $perPage = 30;

    /**
     * @return mixed
     */
    public function vacancies()
    {
        return $this->hasMany(Vacancy::class)->select('id','category_id','amount','amount_max');
    }
}
