<?php

namespace App\Http\Requests;

use App\Models\IncomeSource;

class StoreIncomeSourceRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', IncomeSource::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['sometimes', 'string', 'max:255'],
            'contact_info' => ['sometimes', 'string'],
        ];
    }
}
