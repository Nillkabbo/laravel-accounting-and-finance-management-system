<?php

namespace App\Http\Requests;

use App\Models\IncomeCategory;

class StoreIncomeCategoryRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', IncomeCategory::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:income_categories,name'],
            'description' => ['sometimes', 'string'],
        ];
    }
}
