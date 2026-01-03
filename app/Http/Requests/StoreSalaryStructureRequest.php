<?php

namespace App\Http\Requests;

use App\Models\SalaryStructure;

class StoreSalaryStructureRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('assign', SalaryStructure::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'in:fixed,hourly'],
            'base_salary' => ['required', 'numeric', 'min:0'],
            'hourly_rate' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
