<?php

namespace App\Http\Livewire\Settings;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Role;
use App\Models\SalaryStructure;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class EmployeeManager extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $departmentFilter = '';

    public $showModal = false;
    public $employeeId = null; // For Edit

    // User Fields
    public $name;
    public $email;
    public $role = 'employee';

    // Employee Fields
    public $employee_code; // Map to employee_id column
    public $department_id;
    public $hire_date;
    public $status = 'active';

    // Salary Fields
    public $base_salary;

    protected function rules()
    {
        $userId = $this->employeeId ? Employee::find($this->employeeId)->user_id : null;
        $empId = $this->employeeId;

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $userId,
            'role' => 'required|exists:roles,slug',
            'employee_code' => 'required|string|max:50|unique:employees,employee_id,' . $empId,
            'department_id' => 'required|exists:departments,id',
            'hire_date' => 'required|date',
            'base_salary' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive,terminated',
        ];
    }

    public function mount()
    {
        $this->hire_date = now()->format('Y-m-d');
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->reset(['name', 'email', 'role', 'employee_code', 'department_id', 'base_salary', 'employeeId']);
        $this->hire_date = now()->format('Y-m-d');
        $this->status = 'active';
        $this->role = 'employee';
        $this->showModal = true;
    }

    public function edit($id)
    {
        $employee = Employee::with(['user', 'salaryStructures'])->findOrFail($id);
        
        $this->employeeId = $id;
        
        // User Data
        $this->name = $employee->user->name;
        $this->email = $employee->user->email;
        $this->role = $employee->user->roles()->first()?->slug ?? 'employee';

        // Employee Data
        $this->employee_code = $employee->employee_id;
        $this->department_id = $employee->department_id;
        $this->hire_date = $employee->hire_date->format('Y-m-d');
        $this->status = $employee->status;

        // Salary Data
        $salary = $employee->salaryStructures()->latest()->first();
        $this->base_salary = $salary ? $salary->base_salary : 0;

        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        DB::transaction(function () {
            if ($this->employeeId) {
                // Update
                $employee = Employee::findOrFail($this->employeeId);
                $user = $employee->user;

                $user->update([
                    'name' => $this->name,
                    'email' => $this->email,
                ]);

                // Sync Role
                $role = Role::where('slug', $this->role)->first();
                if ($role) {
                    $user->roles()->sync([$role->id]);
                }

                $employee->update([
                    'employee_id' => $this->employee_code,
                    'department_id' => $this->department_id,
                    'hire_date' => $this->hire_date,
                    'status' => $this->status,
                ]);

                // Update Salary (Simple: Update latest or create new if significantly different?)
                // For simplicity, we create a new structure/update existing if we want history, 
                // but let's just update the current active one for CRUD purposes or create if missing.
                $salary = $employee->salaryStructures()->latest()->first();
                if ($salary) {
                    $salary->update(['base_salary' => $this->base_salary]);
                } else {
                    $employee->salaryStructures()->create([
                        'base_salary' => $this->base_salary,
                        'type' => 'fixed'
                    ]);
                }

            } else {
                // Create
                $user = User::create([
                    'name' => $this->name,
                    'email' => $this->email,
                    'password' => Hash::make('password'), // Default password
                    'status' => 'active',
                ]);

                $role = Role::where('slug', $this->role)->first();
                if ($role) {
                    $user->roles()->attach($role->id);
                }

                $employee = Employee::create([
                    'user_id' => $user->id,
                    'employee_id' => $this->employee_code,
                    'department_id' => $this->department_id,
                    'hire_date' => $this->hire_date,
                    'status' => 'active',
                ]);

                $employee->salaryStructures()->create([
                    'base_salary' => $this->base_salary,
                    'type' => 'fixed'
                ]);
            }
        });

        $this->showModal = false;
        $this->reset(['name', 'email', 'employee_code', 'department_id', 'base_salary', 'employeeId']);
        $this->dispatch('employeeSaved');
    }

    public function delete($id)
    {
        $employee = Employee::findOrFail($id);
        $user = $employee->user;
        
        DB::transaction(function () use ($employee, $user) {
            // Employee cascade deletes salary structures
            // User cascade deletes employee? Check migration. 
            // Migration: foreignId('user_id')->constrained()->cascadeOnDelete();
            // So if we delete User, Employee goes.
            
            // Delete User (which deletes Employee via cascade)
            $user->delete(); 
        });
    }

    public function render()
    {
        $departments = Department::orderBy('name')->get();
        $roles = Role::orderBy('name')->get();

        $employees = Employee::with(['user', 'department', 'salaryStructures'])
            ->when($this->search, function($query) {
                $query->whereHas('user', function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                })->orWhere('employee_id', 'like', '%' . $this->search . '%');
            })
            ->when($this->departmentFilter, function($query) {
                $query->where('department_id', $this->departmentFilter);
            })
            ->orderByDesc('created_at')
            ->paginate($this->perPage);

        return view('livewire.settings.employee-manager', [
            'employees' => $employees,
            'departments' => $departments,
            'roles' => $roles,
        ]);
    }
}
