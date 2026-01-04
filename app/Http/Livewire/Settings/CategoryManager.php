<?php

namespace App\Http\Livewire\Settings;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\IncomeCategory;
use App\Models\ExpenseCategory;
use App\Models\IncomeSource;

class CategoryManager extends Component
{
    use WithPagination;

    public $activeTab = 'income_categories'; // income_categories, expense_categories, income_sources
    public $showModal = false;
    public $deleteId = null;
    public $confirmingDeletion = false;

    // Form fields
    public $editingId = null;
    public $name;
    public $description;
    public $type;
    public $contact_info;

    protected $queryString = ['activeTab'];

    public function rules()
    {
        if ($this->activeTab === 'income_sources') {
            return [
                'name' => 'required|string|max:255',
                'type' => 'nullable|string|max:255',
                'contact_info' => 'nullable|string|max:255',
            ];
        }

        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ];
    }

    public function updatedActiveTab()
    {
        $this->resetPage();
        $this->resetForm();
    }

    public function render()
    {
        $query = $this->getModelQuery();
        
        return view('livewire.settings.category-manager', [
            'items' => $query->paginate(10),
        ])->layout('layouts.app');
    }

    protected function getModelQuery()
    {
        switch ($this->activeTab) {
            case 'expense_categories':
                return ExpenseCategory::query()->orderBy('name');
            case 'income_sources':
                return IncomeSource::query()->orderBy('name');
            case 'income_categories':
            default:
                return IncomeCategory::query()->orderBy('name');
        }
    }

    protected function getModelClass()
    {
        switch ($this->activeTab) {
            case 'expense_categories':
                return ExpenseCategory::class;
            case 'income_sources':
                return IncomeSource::class;
            case 'income_categories':
            default:
                return IncomeCategory::class;
        }
    }

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function edit($id)
    {
        $this->resetForm();
        $this->editingId = $id;
        $modelClass = $this->getModelClass();
        $item = $modelClass::findOrFail($id);

        $this->name = $item->name;
        
        if ($this->activeTab === 'income_sources') {
            $this->type = $item->type;
            $this->contact_info = $item->contact_info;
        } else {
            $this->description = $item->description;
        }

        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        $modelClass = $this->getModelClass();
        
        $data = [
            'name' => $this->name,
        ];

        if ($this->activeTab === 'income_sources') {
            $data['type'] = $this->type;
            $data['contact_info'] = $this->contact_info;
        } else {
            $data['description'] = $this->description;
        }

        if ($this->editingId) {
            $item = $modelClass::findOrFail($this->editingId);
            $item->update($data);
        } else {
            $modelClass::create($data);
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->confirmingDeletion = true;
    }

    public function delete()
    {
        $modelClass = $this->getModelClass();
        $item = $modelClass::findOrFail($this->deleteId);
        $item->delete();

        $this->confirmingDeletion = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editingId = null;
        $this->name = '';
        $this->description = '';
        $this->type = '';
        $this->contact_info = '';
        $this->showModal = false;
        $this->deleteId = null;
        $this->confirmingDeletion = false;
        $this->resetValidation();
    }
}
