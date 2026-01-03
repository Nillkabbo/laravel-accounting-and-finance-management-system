<?php

namespace App\Http\Requests;

use App\Models\FinancialYear;

class StoreFinancialYearRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', FinancialYear::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
