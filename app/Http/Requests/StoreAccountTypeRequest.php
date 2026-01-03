<?php

namespace App\Http\Requests;

use App\Models\AccountType;

class StoreAccountTypeRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', AccountType::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:account_types,name'],
            'slug' => ['required', 'string', 'max:255', 'unique:account_types,slug'],
            'normal_balance' => ['required', 'in:debit,credit'],
        ];
    }
}
