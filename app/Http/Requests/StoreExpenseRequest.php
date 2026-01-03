<?php

namespace App\Http\Requests;

use App\Models\Expense;

class StoreExpenseRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Expense::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
            'category_id' => ['required', 'exists:expense_categories,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'description' => ['sometimes', 'string'],
            'status' => ['sometimes', 'in:pending,approved,rejected'],
        ];
    }
}
