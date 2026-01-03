<?php

namespace App\Http\Requests;

use App\Models\TaxConfiguration;

class UpdateTaxConfigurationRequest extends ApiRequest
{
    public function authorize(): bool
    {
        $config = $this->route('tax_configuration');

        return $this->user()?->can('update', $config) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'rate' => ['sometimes', 'numeric', 'min:0'],
            'type' => ['sometimes', 'in:percentage,fixed'],
            'description' => ['sometimes', 'string'],
        ];
    }
}
