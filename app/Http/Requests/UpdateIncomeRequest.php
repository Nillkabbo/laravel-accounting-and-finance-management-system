<?php

namespace App\Http\Requests;

use App\Models\Income;

class UpdateIncomeRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('income')) ?? false;
    }

    public function rules(): array
    {
        return [
            'date' => ['sometimes', 'date'],
            'amount' => ['sometimes', 'numeric', 'min:0'],
            'category_id' => ['sometimes', 'exists:income_categories,id'],
            'source_id' => ['sometimes', 'exists:income_sources,id'],
            'notes' => ['sometimes', 'string'],
        ];
    }
}
