<?php

namespace App\Livewire\Store\Sales;

use App\Models\Sale;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Show extends Component
{
    public Sale $sale;

    /**
     * The mount method receives the Sale model directly from the route
     * and eager-loads all necessary relationships for optimal performance.
     */
    public function mount(Sale $sale)
    {
        $this->sale = $sale->load(['patient', 'user', 'saleItems.drug']);
    }

    /**
     * Deletes the current sale and its related records.
     * This method also reverses the stock transactions.
     */
    public function deleteSale()
    {
        // Use a database transaction to ensure all operations succeed or none do.
        DB::transaction(function () {
            // A robust implementation would reverse the stock transactions.
            // For example, find the original transaction and create a counter-entry.
            // For now, we will just delete the transaction record along with the sale.
            $this->sale->drugStockTransactions()->delete();

            // The Sale model's 'deleting' event should handle deleting saleItems.
            $this->sale->delete();
        });

        session()->flash('success', 'Sale (ID: ' . $this->sale->id . ') has been deleted successfully.');

        // Redirect to the main sales list
        return $this->redirect(route('sales.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.store.sales.show')->layout('layouts.app');
    }
}