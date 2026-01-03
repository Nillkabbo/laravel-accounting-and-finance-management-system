<?php

namespace App\Http\Requests;

use App\Models\ChartOfAccount;
use Illuminate\Validation\Rule;

class UpdateChartOfAccountRequest extends ApiRequest
{
    public function authorize(): bool
    {
        $account = $this->route('chart_of_account');

        return $this->user()?->can('update', $account) ?? false;
    }

    public function rules(): array
    {
        $account = $this->route('chart_of_account');

        return [
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('chart_of_accounts', 'code')->ignore($account),
            ],
            'name' => ['required', 'string', 'max:255'],
            'account_type_id' => ['required', 'exists:account_types,id'],
            'parent_id' => ['nullable', 'exists:chart_of_accounts,id'],
            'balance' => ['sometimes', 'numeric'],
        ];
    }
}
