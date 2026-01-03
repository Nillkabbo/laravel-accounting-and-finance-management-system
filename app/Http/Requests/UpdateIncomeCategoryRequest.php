<?php

namespace App\Http\Requests;

use App\Models\IncomeCategory;
use Illuminate\Validation\Rule;

class UpdateIncomeCategoryRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('income_category')) ?? false;
    }

    public function rules(): array
    {
        $categoryId = $this->route('income_category')?->id;

        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('income_categories', 'name')->ignore($categoryId),
            ],
            'description' => ['sometimes', 'string'],
        ];
    }
}
