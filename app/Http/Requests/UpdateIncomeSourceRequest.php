<?php

namespace App\Http\Requests;

use App\Models\IncomeSource;

class UpdateIncomeSourceRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('income_source')) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'type' => ['sometimes', 'string', 'max:255'],
            'contact_info' => ['sometimes', 'string'],
        ];
    }
}
