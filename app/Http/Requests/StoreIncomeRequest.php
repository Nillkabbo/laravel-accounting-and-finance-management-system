<?php

namespace App\Http\Requests;

use App\Models\Income;

class StoreIncomeRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Income::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
            'category_id' => ['required', 'exists:income_categories,id'],
            'source_id' => ['required', 'exists:income_sources,id'],
            'notes' => ['sometimes', 'string'],
        ];
    }
}
