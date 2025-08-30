<?php

namespace App\Livewire\Store\Sales;

use App\Models\Drug;
use App\Models\Patient;
use App\Models\Sale;
use App\Models\DrugStockTransaction;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Form extends Component
{
    public $saleId;
    public $patient_id;
    public $user_id;
    public $description;
    public $payment_status;
    public $items = [];
    public $allDrugs = [];
    public $allPatients = [];
    public $formTitle = 'Create New Sale';
     public $selectedDrug;
    public $selectedDrugData; // New property to hold selected drug data

    protected function rules()
    {
        return [
            'patient_id' => 'required|exists:patients,id',
            'description' => 'nullable|string',
        'payment_status'=>'required',
            'items' => 'required|array|min:1',
            'items.*.drug_id' => 'required|exists:drugs,id',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.discount' => 'nullable|numeric|min:0',
        ];
    }

    public function mount($saleId = null)
    {
        $this->allDrugs = Drug::all();
        $this->allPatients = Patient::all();
        $this->user_id = auth()->id();

        if ($saleId) {
            $this->saleId = $saleId;
            $sale = Sale::with('saleItems')->findOrFail($saleId);
            $this->patient_id = $sale->patient_id;
            $this->description = $sale->description;
            $this->payment_status = $sale->payment_status;
            $this->items = $sale->saleItems->map(function ($item) {
                return [
                    'drug_id' => $item->drug_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'discount' => $item->discount,
                ];
            })->toArray();
            $this->formTitle = 'Edit Sale';
        } else {
            $this->addItem();
        }
    }

    public function updated($name, $value)
    {
        // This hook automatically triggers when a public property is updated.
        // We check if the updated property is a drug_id within the items array.
        if (preg_match('/items\.(\d+)\.drug_id/', $name, $matches)) {
            $index = $matches[1];
            $drug = $this->allDrugs->find($value);
            if ($drug) {
                // Automatically set the price from the selected drug
                $this->items[$index]['price'] = $drug->sale_price; // Assumes your Drug model has a 'sale_price' attribute
           $this->selectedDrugData = $drug;
            }
        }
    }

    public function getAvailableStock()
{
    if ($this->selectedDrugData) {
        return $this->selectedDrugData->stockInTransactions->sum('quantity') +
               $this->selectedDrugData->stockOutTransactions->sum('quantity');
    }
    return 0; // Default to 0 if no drug is selected
}
    public function addItem()
    {
        $this->items[] = ['drug_id' => '', 'quantity' => 1, 'price' => 0, 'discount' => 0];
    }

    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

  
public function save()
{
    $this->validate();
foreach ($this->items as $item) {
        // Validate the quantity against available stock
        $availableStock = $this->getAvailableStock();
        if ($item['quantity'] > $availableStock) {
            $this->addError('items.' . $item['drug_id'] . '.quantity', 'Quantity exceeds available stock.');
            return;
        }
    }
    DB::transaction(function () {
        $totalAmount = collect($this->items)->reduce(function ($carry, $item) {
            $price = is_numeric($item['price']) ? $item['price'] : 0;
            $discount = is_numeric($item['discount']) ? $item['discount'] : 0;
            $quantity = is_numeric($item['quantity']) ? $item['quantity'] : 0;
            return $carry + (($price - $discount) * $quantity);
        }, 0);

        $saleData = [
            'patient_id' => $this->patient_id,
            'user_id' => $this->user_id,
            'description' => $this->description,
            'payment_status' => $this->payment_status,
            'total_amount' => $totalAmount,
            // Default status
        ];

        // Use updateOrCreate to handle both creating and editing
        $sale = Sale::updateOrCreate(['id' => $this->saleId], $saleData);

        // Delete old items and stock transactions before creating new ones for simplicity
        if ($this->saleId) {
            // This is a simplified stock management approach.
            // A more advanced system would calculate the difference.
            DrugStockTransaction::where('description', 'Sale ID: ' . $sale->id)->delete();
            $sale->saleItems()->delete();
        }

        foreach ($this->items as $item) {
            $sale->saleItems()->create($item);
            DrugStockTransaction::create([
                'drug_id' => $item['drug_id'],
                'quantity' => $item['quantity'], // Negative quantity for stock out
                'type' => 'out', // <-- CORRECTED VALUE
                'description' => 'Sale ID: ' . $sale->id,
               
            ]);
        }
    });

    // Dispatch an event to notify the parent component
    $this->dispatch('sale-saved');
}
    public function cancel()
    {
        // Dispatch an event to notify the parent component to close the form
        $this->dispatch('form-closed');
    }

    public function render()
    {
        $totalAmount = collect($this->items)->reduce(function ($carry, $item) {
            $price = is_numeric($item['price']) ? $item['price'] : 0;
            $discount = is_numeric($item['discount']) ? $item['discount'] : 0;
            $quantity = is_numeric($item['quantity']) ? $item['quantity'] : 0;
            return $carry + (($price - $discount) * $quantity);
        }, 0);

        return view('livewire.store.sales.form', [
            'totalAmount' => $totalAmount
        ]);
    }
}