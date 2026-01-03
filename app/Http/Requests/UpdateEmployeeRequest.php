<?php

namespace App\Http\Requests;

use App\Models\Employee;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('employee')) ?? false;
    }

    public function rules(): array
    {
        $employeeId = $this->route('employee')?->id;

        return [
            'employee_id' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('employees', 'employee_id')->ignore($employeeId),
            ],
            'department_id' => ['sometimes', 'exists:departments,id'],
            'hire_date' => ['sometimes', 'date'],
            'status' => ['sometimes', 'in:active,inactive,terminated'],
        ];
    }
}
