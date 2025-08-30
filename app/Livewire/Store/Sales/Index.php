<?php

namespace App\Livewire\Store\Sales;

use App\Models\Sale;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class Index extends Component
{
    use WithPagination;

    public $showForm = false;
    public $saleId = null;

    // Properties for search and pagination
    public $search = '';
    public $perPage = 10;
    public $statusFilter = '';
    public $dateFrom = '';
    public $dateTo = '';

    // Property to hold the sale object for the details modal
    public ?Sale $selectedSale = null;

    #[On('sale-saved')]
    public function handleSaleSaved()
    {
        $this->showForm = false;
        $this->saleId = null;
        $this->selectedSale = null;
        session()->flash('success', 'Sale saved successfully.');
    }
    
    #[On('form-closed')]
    public function handleFormClosed()
    {
        $this->showForm = false;
        $this->saleId = null;
    }

    // Reset pagination when filters change
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatedStatusFilter()
    {
        $this->resetPage();
    }

    public function updatedDateFrom()
    {
        $this->resetPage();
    }

    public function updatedDateTo()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'statusFilter', 'dateFrom', 'dateTo']);
        $this->resetPage();
    }

    public function createSale()
    {
        $this->saleId = null;
        $this->showForm = true;
    }

    public function editSale($saleId)
    {
        $this->saleId = $saleId;
        $this->showForm = true;
    }

    public function showDetails(Sale $sale)
    {
        $this->selectedSale = $sale->load(['patient', 'saleItems.drug']);
    }

    public function closeModal()
    {
        $this->selectedSale = null;
    }

    public function deleteSale(Sale $sale)
    {
        $sale->delete();
        $this->closeModal();
        session()->flash('success', 'Sale deleted successfully.');
    }

    public function render()
    {
        $salesQuery = Sale::query()
            ->with('patient')
            ->when($this->search, function ($query) {
                $query->whereHas('patient', function ($subQuery) {
                    $subQuery->where('first_name', 'like', '%' . $this->search . '%')
                            ->orWhere('last_name', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('payment_status', $this->statusFilter);
            })
            ->when($this->dateFrom, function ($query) {
                $query->whereDate('created_at', '>=', $this->dateFrom);
            })
            ->when($this->dateTo, function ($query) {
                $query->whereDate('created_at', '<=', $this->dateTo);
            })
            ->latest();

        $sales = $salesQuery->paginate($this->perPage);

        return view('livewire.store.sales.index', [
            'sales' => $sales,
            'statusOptions' => [
                '' => 'All Statuses',
                'paid' => 'Paid',
                'pending' => 'Pending',
                'cancelled' => 'Cancelled'
            ]
        ])->layout('layouts.app');
    }
}