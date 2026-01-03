<?php

namespace App\Http\Requests;

use App\Models\Currency;

class StoreCurrencyRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Currency::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:10', 'unique:currencies,code'],
            'name' => ['required', 'string', 'max:255'],
            'symbol' => ['required', 'string', 'max:5'],
            'exchange_rate' => ['required', 'numeric', 'min:0'],
            'is_default' => ['sometimes', 'boolean'],
        ];
    }
}
