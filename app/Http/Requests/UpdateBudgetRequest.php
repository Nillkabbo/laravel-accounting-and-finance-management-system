<?php

namespace App\Http\Requests;

use App\Models\Budget;
use Illuminate\Validation\Rule;

class UpdateBudgetRequest extends ApiRequest
{
    public function authorize(): bool
    {
        $budget = $this->route('budget');

        return $this->user()?->can('update', $budget) ?? false;
    }

    public function rules(): array
    {
        $budget = $this->route('budget');

        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('budgets')
                    ->ignore($budget?->id)
                    ->where(fn ($query) => $query
                        ->where('department_id', $this->input('department_id', $budget?->department_id))
                        ->where('period_month', $this->input('period_month', $budget?->period_month))
                        ->where('period_year', $this->input('period_year', $budget?->period_year))),
            ],
            'department_id' => ['sometimes', 'nullable', 'exists:departments,id'],
            'period_month' => ['sometimes', 'integer', 'between:1,12'],
            'period_year' => ['sometimes', 'integer', 'between:2000,2100'],
            'status' => ['sometimes', 'in:planned,approved,rejected'],
            'notes' => ['sometimes', 'string'],
            'items' => ['sometimes', 'array', 'min:1'],
            'items.*.chart_of_account_id' => ['required_with:items', 'exists:chart_of_accounts,id'],
            'items.*.allocated_amount' => ['required_with:items', 'numeric', 'min:0'],
            'items.*.notes' => ['sometimes', 'string'],
        ];
    }
}
