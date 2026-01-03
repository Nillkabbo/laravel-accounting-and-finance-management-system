<?php

namespace App\Http\Requests;

use App\Models\Department;
use Illuminate\Validation\Rule;

class UpdateDepartmentRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('department')) ?? false;
    }

    public function rules(): array
    {
        $departmentId = $this->route('department')?->id;

        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('departments', 'name')->ignore($departmentId),
            ],
            'code' => [
                'sometimes',
                'string',
                'max:50',
                Rule::unique('departments', 'code')->ignore($departmentId),
            ],
        ];
    }
}
