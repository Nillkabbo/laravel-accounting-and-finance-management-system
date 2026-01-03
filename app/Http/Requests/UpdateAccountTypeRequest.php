<?php

namespace App\Http\Requests;

use App\Models\AccountType;
use Illuminate\Validation\Rule;

class UpdateAccountTypeRequest extends ApiRequest
{
    public function authorize(): bool
    {
        $accountType = $this->route('account_type');

        return $this->user()?->can('update', $accountType) ?? false;
    }

    public function rules(): array
    {
        $accountType = $this->route('account_type');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('account_types', 'name')->ignore($accountType),
            ],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('account_types', 'slug')->ignore($accountType),
            ],
            'normal_balance' => ['required', 'in:debit,credit'],
        ];
    }
}
