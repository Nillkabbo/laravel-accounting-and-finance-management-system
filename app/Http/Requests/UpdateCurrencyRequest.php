<?php

namespace App\Http\Requests;

use App\Models\Currency;
use Illuminate\Validation\Rule;

class UpdateCurrencyRequest extends ApiRequest
{
    public function authorize(): bool
    {
        $currency = $this->route('currency');

        return $this->user()?->can('update', $currency) ?? false;
    }

    public function rules(): array
    {
        $currency = $this->route('currency');

        return [
            'code' => [
                'sometimes',
                'string',
                'max:10',
                Rule::unique('currencies', 'code')->ignore($currency?->id),
            ],
            'name' => ['sometimes', 'string', 'max:255'],
            'symbol' => ['sometimes', 'string', 'max:5'],
            'exchange_rate' => ['sometimes', 'numeric', 'min:0'],
            'is_default' => ['sometimes', 'boolean'],
        ];
    }
}
