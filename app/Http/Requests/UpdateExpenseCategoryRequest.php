<?php

namespace App\Http\Requests;

use App\Models\ExpenseCategory;
use Illuminate\Validation\Rule;

class UpdateExpenseCategoryRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('expense_category')) ?? false;
    }

    public function rules(): array
    {
        $categoryId = $this->route('expense_category')?->id;

        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('expense_categories', 'name')->ignore($categoryId),
            ],
            'description' => ['sometimes', 'string'],
        ];
    }
}
