<?php

namespace App\Http\Requests;

use App\Models\Employee;

class StoreEmployeeRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Employee::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'employee_id' => ['required', 'string', 'max:255', 'unique:employees,employee_id'],
            'department_id' => ['sometimes', 'exists:departments,id'],
            'hire_date' => ['required', 'date'],
            'status' => ['sometimes', 'in:active,inactive,terminated'],
        ];
    }
}
