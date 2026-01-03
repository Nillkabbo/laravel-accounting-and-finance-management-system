<?php

namespace App\Http\Requests;

use App\Models\Expense;

class UpdateExpenseRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('expense')) ?? false;
    }

    public function rules(): array
    {
        return [
            'date' => ['sometimes', 'date'],
            'amount' => ['sometimes', 'numeric', 'min:0'],
            'category_id' => ['sometimes', 'exists:expense_categories,id'],
            'department_id' => ['sometimes', 'exists:departments,id'],
            'description' => ['sometimes', 'string'],
            'status' => ['sometimes', 'in:pending,approved,rejected'],
        ];
    }
}
