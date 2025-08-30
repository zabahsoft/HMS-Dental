<?php

namespace App\Livewire\Department;

use App\Models\Department;
use App\Models\DepartmentService;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;

class DepartmentIndex extends Component
{
   use WithPagination;
     public bool $showFormModal = false;
    public $search = '';
    public $perPage = 4;
    public $sortField = 'name';
    public $sortAsc = true;
    public $selected = [];
    public $showDeleteModal = false;

    protected $listeners = ['refreshDepartments' => '$refresh'];

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortAsc = !$this->sortAsc;
        } else {
            $this->sortAsc = true;
        }
        $this->sortField = $field;
    }

    public $departmentForm = [
        'name' => '',
       'description' => ''
    ];
     public function CreateDepartment()
    {
        $this->editingId = null;
       
        $this->showFormModal = true;
        $this->reset(['departmentForm', 'editingId']);
    }
    public $editingId = null;

    public function editDepartment($id)
    {
        $department = Department::findOrFail($id);
        $this->editingId = $department->id;
        $this->departmentForm = [
            'name' => $department->name,
            'description' => $department->description
        ];
        $this->showFormModal = true;
    }
    public function save()
    {
        $this->validate([
            'departmentForm.name' => 'required|string|max:255',
            'departmentForm.description' => 'nullable|string|max:1000',
            // Add other validation rules as needed
        ]);

        if ($this->editingId) {
            $department = Department::findOrFail($this->editingId);
            $department->update($this->departmentForm);
            session()->flash('success', 'Department updated successfully.');
        } else {
            Department::create($this->departmentForm);
            session()->flash('success', 'Department created successfully.');
        }

        $this->showFormModal = false;
        $this->reset(['departmentForm', 'editingId']);
        // No emit, just rely on Livewire's automatic reactivity
    }
    public function deleteDepartments(Department $department)
    {
         $department->services()->delete();
        $department->expenses()->delete();
        $department->inventories()->delete();
        $department->delete();
        $this->showDeleteModal = false;
        session()->flash('message', 'Department and its related items deleted.');

    }
    public function render()
    {
       

        return view('livewire.department.department-index', [
                      'departments' => Department::search($this->search)
                ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                ->paginate($this->perPage)

        ])->layout('layouts.app');
    }
}