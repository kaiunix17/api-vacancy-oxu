<?php

namespace App\Domain\Emails\Repositories;

use App\Domain\Emails\Models\Email;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EmailRepository
{
    /**
     * @return LengthAwarePaginator
     */
    public function paginate(): LengthAwarePaginator
    {
        return Email::query()
            ->orderByDesc('id')
            ->paginate();
    }
}
