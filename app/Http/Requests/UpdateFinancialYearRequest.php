<?php

namespace App\Http\Requests;

use App\Models\FinancialYear;

class UpdateFinancialYearRequest extends ApiRequest
{
    public function authorize(): bool
    {
        $year = $this->route('financial_year');

        return $this->user()?->can('update', $year) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'start_date' => ['sometimes', 'date'],
            'end_date' => ['sometimes', 'date', 'after:start_date'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
