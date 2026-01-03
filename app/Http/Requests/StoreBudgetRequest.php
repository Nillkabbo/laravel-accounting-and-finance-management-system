<?php

namespace App\Http\Requests;

use App\Models\Budget;
use Illuminate\Validation\Rule;

class StoreBudgetRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Budget::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('budgets')->where(fn ($query) => $query
                    ->where('department_id', $this->input('department_id'))
                    ->where('period_month', $this->input('period_month'))
                    ->where('period_year', $this->input('period_year')))
            ],
            'department_id' => ['nullable', 'exists:departments,id'],
            'period_month' => ['required', 'integer', 'between:1,12'],
            'period_year' => ['required', 'integer', 'between:2000,2100'],
            'status' => ['sometimes', 'in:planned,approved,rejected'],
            'notes' => ['sometimes', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.chart_of_account_id' => ['required', 'exists:chart_of_accounts,id'],
            'items.*.allocated_amount' => ['required', 'numeric', 'min:0'],
            'items.*.notes' => ['sometimes', 'string'],
        ];
    }
}
