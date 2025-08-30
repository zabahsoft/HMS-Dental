<?php

namespace App\Livewire\Department;

use App\Models\Department;
use App\Models\DepartmentService;
use App\Models\Expense;
use App\Models\Inventory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;

class DepartmentShow extends Component
{
    use WithPagination;

    // State properties
    public ?Department $selectedDepartment = null;
    public array $departmentForm = [
        'name' => '',
        'description' => ''
    ];
    public array $serviceForm = [
        'name' => '',
        'price' => 0,
        'description' => '',
        'department_id' => null
    ];
    public array $inventoryForm = [
        'name' => '',
        'quantity' => 0,
        'description' => '',
        'department_id' => null,
        'department' => 'medical'
    ];

    // UI state
    public bool $showFormModal = false;
    public string $activeTab = 'services'; // Default to services tab
    public string $search = '';
    public string $formType = ''; // 'department', 'service', or 'inventory'
    public ?int $editingId = null;
    public bool $showDeleteModalService = false;
    public bool $showDeleteModalInventory = false;

    // Validation rules
    protected function rules(): array
    {
        return match ($this->formType) {
            'department' => [
                'departmentForm.name' => 'required|string|max:255',
                'departmentForm.description' => 'nullable|string|max:1000',
            ],
            'service' => [
                'serviceForm.name' => 'required|string|max:255',
                'serviceForm.price' => 'required|numeric|min:0',
                'serviceForm.description' => 'required|string|max:1000',
                'serviceForm.department_id' => 'required|exists:departments,id',
            ],
            'inventory' => [
                'inventoryForm.name' => 'required|string|max:255',
                'inventoryForm.quantity' => 'required|integer|min:0',
                'inventoryForm.description' => 'nullable|string|max:1000',
                'inventoryForm.department_id' => 'required|exists:departments,id',
                'inventoryForm.department' => 'required|in:medical,office',
            ],
            default => [],
        };
    }

    public function mount()
    {
        $this->selectedDepartment = Department::query()->withCount(['services', 'expenses', 'inventories'])->first();
    }

    public function selectDepartment($departmentId)
    {
        $this->selectedDepartment = Department::withCount(['services', 'expenses', 'inventories'])->find($departmentId);
        $this->resetPage('servicesPage');
        $this->resetPage('expensesPage');
        $this->resetPage('inventoryPage');
        $this->activeTab = 'services';
    }

    // Department actions
    public function newDepartment()
    {
        $this->formType = 'department';
        $this->departmentForm = [
            'name' => '',
            'description' => ''
        ];
        $this->editingId = null;
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function editDepartment(Department $department)
    {
        $this->formType = 'department';
        $this->departmentForm = $department->only(['name', 'description']);
        $this->editingId = $department->id;
        $this->resetValidation();
        $this->showFormModal = true;
    }

    // Service actions
    public function newService()
    {
        if (!$this->selectedDepartment) return;

        $this->formType = 'service';
        $this->serviceForm = [
            'name' => '',
            'price' => 0,
            'description' => '',
            'department_id' => $this->selectedDepartment->id
        ];
        $this->editingId = null;
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function editService(DepartmentService $service)
    {
        $this->formType = 'service';
        $this->serviceForm = $service->only(['name', 'price', 'description', 'department_id']);
        $this->editingId = $service->id;
        $this->resetValidation();
        $this->showFormModal = true;
    }

    // Inventory actions
    public function newInventory()
    {
        if (!$this->selectedDepartment) return;

        $this->formType = 'inventory';
        $this->inventoryForm = [
            'name' => '',
            'quantity' => 0,
            'description' => '',
            'department_id' => $this->selectedDepartment->id,
            'department' => 'medical'
        ];
        $this->editingId = null;
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function editInventory(Inventory $inventory)
    {
        $this->formType = 'inventory';
        $this->inventoryForm = $inventory->only([
            'name',
            'quantity',
            'description',
            'department_id',
            'department_type'
        ]);
        $this->editingId = $inventory->id;
        $this->resetValidation();
        $this->showFormModal = true;
    }

    // Save actions
    public function save()
    {


        $this->validate();


        try {
            if ($this->formType === 'department') {
                $department = $this->editingId
                    ? Department::find($this->editingId)
                    : new Department();

                $department->fill($this->departmentForm);
                $department->save();

                session()->flash('message', 'Department saved successfully.');

                if (!$this->selectedDepartment || $department->id !== $this->selectedDepartment->id) {
                    $this->selectDepartment($department->id);
                }
            } elseif ($this->formType === 'service') {
                $service = $this->editingId
                    ? DepartmentService::find($this->editingId)
                    : new DepartmentService();

                $service->fill($this->serviceForm);
                $service->save();

                session()->flash('message', 'Service saved successfully.');
                $this->selectDepartment($this->selectedDepartment->id);
            } elseif ($this->formType === 'inventory') {
                DB::beginTransaction();
                try {
                    Log::debug('Processing inventory form', $this->inventoryForm);

                    $inventory = $this->editingId
                        ? Inventory::findOrFail($this->editingId)
                        : new Inventory();

                    $inventory->fill($this->inventoryForm);
                    $inventory->save();

                    DB::commit();

                    session()->flash('message', 'Inventory item saved successfully.');
                    $this->selectDepartment($this->selectedDepartment->id);
                } catch (\Exception $e) {
                    DB::rollBack();
                    Log::error('Inventory save failed: ' . $e->getMessage());
                    $this->addError('inventory', 'Failed to save inventory: ' . $e->getMessage());
                }
            }

            $this->showFormModal = false;
        } catch (\Exception $e) {
            $this->addError('save', 'Error saving: ' . $e->getMessage());
        }
    }

    // Delete actions
    #[On('confirmed-delete-department')]
    public function deleteDepartment(Department $department)
    {
        $department->services()->delete();
        $department->expenses()->delete();
        $department->inventories()->delete();
        $department->delete();
        session()->flash('message', 'Department and its related items deleted.');

        if ($this->selectedDepartment && $this->selectedDepartment->id === $department->id) {
            $this->selectedDepartment = Department::query()->withCount(['services', 'expenses', 'inventories'])->first();
            $this->activeTab = 'services';
        }
    }

    #[On('confirmed-delete-service')]
    public function deleteService(DepartmentService $service)
    {
        $service->delete();

        session()->flash('message', 'Service deleted successfully.');
        $this->selectDepartment($this->selectedDepartment->id);
    }

    #[On('confirmed-delete-inventory')]
    public function deleteInventory(Inventory $inventory)
    {
        $inventory->delete();
        session()->flash('message', 'Inventory item deleted successfully.');
        $this->selectDepartment($this->selectedDepartment->id);
    }

    public function render()
    {
        $departments = Department::where('name', 'like', '%' . $this->search . '%')
            ->withCount(['services', 'expenses', 'inventories'])
            ->orderBy('name')
            ->get();

        $services = $this->selectedDepartment
            ? $this->selectedDepartment->services()->paginate(5, ['*'], 'servicesPage')
            : collect([]);

        $expenses = $this->selectedDepartment
            ? $this->selectedDepartment->expenses()->paginate(5, ['*'], 'expensesPage')
            : collect([]);

        $inventories = $this->selectedDepartment
            ? $this->selectedDepartment->inventories()->paginate(5, ['*'], 'inventoryPage')
            : collect([]);

        return view('livewire.department.department-show', [
            'departments' => $departments,
            'services' => $services,
            'expenses' => $expenses,
            'inventories' => $inventories,
        ])->layout('layouts.app');
    }
}
