<?php

namespace App\Http\Livewire\Settings;

use App\Models\Department;
use Livewire\Component;
use Livewire\WithPagination;

class DepartmentManager extends Component
{
    use WithPagination;

    public $name;
    public $code;
    public $search = '';
    public $perPage = 10;
    
    public $showModal = false;
    public $departmentId = null;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255|unique:departments,name,' . $this->departmentId,
            'code' => 'required|string|max:50|unique:departments,code,' . $this->departmentId,
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->reset(['name', 'code', 'departmentId']);
        $this->showModal = true;
    }

    public function edit($id)
    {
        $department = Department::findOrFail($id);
        $this->departmentId = $id;
        $this->name = $department->name;
        $this->code = $department->code;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->departmentId) {
            $department = Department::findOrFail($this->departmentId);
            $department->update([
                'name' => $this->name,
                'code' => $this->code,
            ]);
        } else {
            Department::create([
                'name' => $this->name,
                'code' => $this->code,
            ]);
        }

        $this->showModal = false;
        $this->reset(['name', 'code', 'departmentId']);
        $this->dispatch('departmentSaved');
    }

    public function delete($id)
    {
        $department = Department::findOrFail($id);
        // Optional: Check if department has associated users or expenses before deleting
        // For now, we'll rely on foreign key constraints (if any) or standard delete
        $department->delete();
    }

    public function render()
    {
        $departments = Department::query()
            ->when($this->search, function($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('code', 'like', '%' . $this->search . '%');
            })
            ->orderBy('name')
            ->paginate($this->perPage);

        return view('livewire.settings.department-manager', [
            'departments' => $departments
        ]);
    }
}
