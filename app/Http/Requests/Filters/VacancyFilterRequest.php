<?php

namespace App\Http\Requests\Filters;

use Illuminate\Foundation\Http\FormRequest;

class VacancyFilterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => 'nullable',
            'title' => 'nullable',
            'job_experience' => 'nullable',
            'job_type' => 'nullable',
            'date' => 'nullable',
            'start_price' => 'nullable',
            'end_price' => 'nullable',
            'radio_price' => 'nullable'
        ];
    }
}
