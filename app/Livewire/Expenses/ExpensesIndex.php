<?php
namespace App\Livewire\Expenses;

use App\Models\Department;
use App\Models\Expense;
use Livewire\Component;
use Livewire\WithPagination;

class ExpensesIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $sortField = 'title';
    public $sortAsc = true;
    public $selected = [];
    public $showDeleteModal = false;
    public $activeModal = null; // 'create', 'edit', 'delete'
    public $editingExpense = null;
    public $departmentId; // Add this property for department ID

    // Form fields
    public $title;
    public $amount;
    public $description;
    public $expense_type = 'office_cost';
    public $expense_status = 'unpaid';
    public $department_id;

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortAsc = !$this->sortAsc;
        } else {
            $this->sortAsc = true;
        }
        $this->sortField = $field;
    }

    public function create()
    {
        $this->resetForm();
        $this->department_id = $this->departmentId; // Set department ID
        $this->activeModal = 'create';
    }

    public function edit($expenseId)
    {
        $this->editingExpense = Expense::findOrFail($expenseId);
        $this->title = $this->editingExpense->title;
        $this->amount = $this->editingExpense->amount;
        $this->description = $this->editingExpense->description;
        $this->expense_type = $this->editingExpense->expense_type;
        $this->expense_status = $this->editingExpense->expense_status;
        $this->department_id = $this->editingExpense->department_id;
        $this->activeModal = 'edit';
    }

    public function save()
    {
        $validated = $this->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'expense_type' => 'required|in:office_cost,medical,annually,wages',
            'expense_status' => 'required|in:paid,unpaid',
            'department_id' => 'required|exists:departments,id',
        ]);

        if ($this->editingExpense) {
            $this->editingExpense->update($validated);
            session()->flash('success', 'Expense updated successfully.');
        } else {
            Expense::create($validated);
            session()->flash('success', 'Expense created successfully.');
        }

        $this->closeModal();
    }

    public function deleteExpenses()
    {
        Expense::whereIn('id', $this->selected)->delete();
        $this->selected = [];
        session()->flash('success', 'Expenses deleted successfully.');
        $this->closeModal();
    }

    public function closeModal()
    {
        $this->activeModal = null;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->reset([
            'title', 'amount', 'description', 
            'expense_type', 'expense_status', 'department_id',
            'editingExpense'
        ]);
    }

    public function render()
    {
        return view('livewire.expenses.expenses-index', [
            'expenses' => Expense::with('department')
                ->when($this->search, function($query) {
                    $query->where('title', 'like', '%'.$this->search.'%');
                         
                })
                ->when($this->departmentId, function($query) {
                    $query->where('department_id', $this->departmentId);
                })
                ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                ->paginate($this->perPage),
            'departments' => Department::all(),
        ]);
    }
}