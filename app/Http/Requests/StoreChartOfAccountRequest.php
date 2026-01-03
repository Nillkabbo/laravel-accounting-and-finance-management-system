<?php

namespace App\Http\Requests;

use App\Models\ChartOfAccount;

class StoreChartOfAccountRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', ChartOfAccount::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:255', 'unique:chart_of_accounts,code'],
            'name' => ['required', 'string', 'max:255'],
            'account_type_id' => ['required', 'exists:account_types,id'],
            'parent_id' => ['nullable', 'exists:chart_of_accounts,id'],
            'balance' => ['sometimes', 'numeric'],
        ];
    }
}
