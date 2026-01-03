<?php

namespace App\Http\Requests;

use App\Models\TaxConfiguration;

class StoreTaxConfigurationRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', TaxConfiguration::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'rate' => ['required', 'numeric', 'min:0'],
            'type' => ['required', 'in:percentage,fixed'],
            'description' => ['sometimes', 'string'],
        ];
    }
}
