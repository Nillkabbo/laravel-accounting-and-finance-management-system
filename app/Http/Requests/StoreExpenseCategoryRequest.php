<?php

namespace App\Http\Requests;

use App\Models\ExpenseCategory;

class StoreExpenseCategoryRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', ExpenseCategory::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:expense_categories,name'],
            'description' => ['sometimes', 'string'],
        ];
    }
}
