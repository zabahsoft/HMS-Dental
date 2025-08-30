<?php

namespace App\Livewire\Store\Transactions;

use App\Models\Drug;
use App\Models\DrugStockTransaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $activeTab = 'inventory';
    public $search = '';
    public $perPage = 7;
    public $sortField = 'name';
    public $sortDirection = 'asc';
// at top of class add these properties:
public $stockFilter = 'all'; // for inventory stock filter
public $transactionSearch = '';
public $transactionTypeFilter = ''; // '', 'in', 'out'
public $dateFrom = null;
public $dateTo = null;

// Edit modal props
public $showEditModal = false;
public $showDeleteConfirm = false;
public $editTransactionId = null;
public $editQuantity = 1;
public $editType = 'in';
public $editDescription = null;
public $deleteTransactionId = null;
    // Form-specific properties
    public $showTransactionModal = false;
    public $transactionType = 'in';
    public $formItems = []; // Renamed from 'transactions' to avoid confusion

    protected function rules()
    {
        return [
            'formItems' => 'required|array|min:1',
            'formItems.*.drug_id' => 'required|exists:drugs,id',
            'formItems.*.quantity' => 'required|integer|min:1',
            'formItems.*.description' => 'nullable|string|max:255',
        ];
    }

    protected $messages = [
        'formItems.*.drug_id.required' => 'The drug field is required.',
        'formItems.*.quantity.required' => 'The quantity field is required.',
        'formItems.*.quantity.min' => 'Quantity must be at least 1.',
    ];

    public function mount()
    {
        $this->addFormItem();
    }


   public function exportInventoryPdf()
{
  
    $drugs = $this->getFilteredDrugs()->get();
          $drugs->each(function ($drug) {
        $drug->name = $this->cleanString($drug->name);
        $drug->manufacturer = $this->cleanString($drug->manufacturer);
    });
        $title = $this->cleanString('Drug Inventory Report - ' . now()->format('Y-m-d'));
        
        $pdf = Pdf::loadView('print.inventory', [
            'drugs' => $drugs,
            'title' => $title,
            'filters' => [
                'search' => $this->cleanString($this->search),
                'stockFilter' => $this->stockFilter,
            ]
        ])->setOption('encoding', 'UTF-8');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, $title . '.pdf');
        
    
}

protected function cleanString($string)
{
    if (!is_string($string)) {
        return $string;
    }
    
    // First, try to detect encoding
    $encoding = mb_detect_encoding($string, 'UTF-8, ISO-8859-1, WINDOWS-1252', true);
    
    // If detection fails, assume ISO-8859-1
    $encoding = $encoding ?: 'ISO-8859-1';
    
    // Convert to UTF-8
    $string = mb_convert_encoding($string, 'UTF-8', $encoding);
    
    // Remove any remaining invalid characters
    return preg_replace('/[^\x{0009}\x{000a}\x{000d}\x{0020}-\x{D7FF}\x{E000}-\x{FFFD}]+/u', ' ', $string);
}

    public function exportTransactionsPdf()
    {
        $transactions = $this->getFilteredTransactions()->get();


         $transactions = $this->getFilteredTransactions()->get()->map(function ($transaction) {
            // Clean all string fields including nested drug relationship
            if ($transaction->drug) {
                $transaction->drug->name = $this->cleanString($transaction->drug->name);
                $transaction->drug->manufacturer = $this->cleanString($transaction->drug->manufacturer);
            }
            
            $transaction->description = $this->cleanString($transaction->description);
            
            // Convert dates to properly formatted strings
            $transaction->formatted_date = $transaction->created_at->format('Y-m-d H:i');
            
            return $transaction;
        });
        $title = $this->cleanString('Drug Transactions Report - ' . now()->format('Y-m-d'));
        
            if ($this->transactionTypeFilter) {
            $title .= $this->cleanString(' (' . ucfirst($this->transactionTypeFilter) . ' only)');
        }
        
         $html = view('print.transaction', [
            'transactions' => $transactions,
            'title' => $title,
            'filters' => [
                'search' => $this->cleanString($this->transactionSearch),
                'type' => $this->cleanString($this->transactionTypeFilter),
                'dateFrom' => $this->dateFrom, // Dates don't need cleaning
                'dateTo' => $this->dateTo,
            ]
        ])->render();

        // Save HTML for debugging (optional)
        // file_put_contents(storage_path('transaction_debug.html'), $html);

        $pdf = Pdf::loadHTML($html)
            ->setOption('encoding', 'UTF-8')
            ->setOption('defaultFont', 'dejavu sans');

        return response()->streamDownload(
            function () use ($pdf) {
                echo $pdf->stream();
            },
            $title . '.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }

    protected function getFilteredDrugs()
    {
        return Drug::query()
            ->withSum('stockInTransactions', 'quantity')
            ->withSum('stockOutTransactions', 'quantity')
            ->when($this->search, function ($q) {
                $term = trim($this->search);
                if (is_numeric($term)) {
                    $q->where('id', (int)$term)
                      ->orWhere('name', 'like', "%{$term}%")
                      ->orWhere('manufacturer', 'like', "%{$term}%")
                      ->orWhere('current_stock', (int)$term);
                } else {
                    $q->where('name', 'like', "%{$term}%")
                      ->orWhere('manufacturer', 'like', "%{$term}%");
                }
            })
            ->when($this->stockFilter === 'in', fn($q) => $q->where('current_stock', '>', 0))
            ->when($this->stockFilter === 'out', fn($q) => $q->where('current_stock', '<=', 0))
            ->when($this->stockFilter === 'low', fn($q) => $q->where('current_stock', '<', 10))
            ->orderBy($this->sortField, $this->sortDirection);
    }

    protected function getFilteredTransactions()
    {
        return DrugStockTransaction::with('drug')
            ->when($this->transactionSearch, function ($q) {
                $term = trim($this->transactionSearch);
                $q->whereHas('drug', function ($dq) use ($term) {
                    $dq->where('name', 'like', "%{$term}%")
                       ->orWhere('id', $term);
                });
            })
            ->when($this->transactionTypeFilter, function ($q) {
                $q->where('type', $this->transactionTypeFilter);
            })
            ->when($this->dateFrom, function ($q) {
                $q->whereDate('created_at', '>=', $this->dateFrom);
            })
            ->when($this->dateTo, function ($q) {
                $q->whereDate('created_at', '<=', $this->dateTo);
            })
            ->orderBy('created_at', 'desc');
    }

    public function render()
    {
       $drugsQuery = Drug::query()
        ->withSum('stockInTransactions', 'quantity')
        ->withSum('stockOutTransactions', 'quantity')
        ->when($this->search, function ($q) {
            $term = trim($this->search);
            // if numeric -> also search id or exact stock; otherwise name/manufacturer
            if (is_numeric($term)) {
                $q->where('id', (int)$term)
                  ->orWhere('name', 'like', "%{$term}%")
                  ->orWhere('manufacturer', 'like', "%{$term}%")
                  ->orWhere('current_stock', (int)$term);
            } else {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('manufacturer', 'like', "%{$term}%");
            }
        })
        ->when($this->stockFilter === 'in', fn($q) => $q->where('current_stock', '>', 0))
        ->when($this->stockFilter === 'out', fn($q) => $q->where('current_stock', '<=', 0))
        ->when($this->stockFilter === 'low', fn($q) => $q->where('current_stock', '<', 10))
        ->orderBy($this->sortField, $this->sortDirection);

    // TRANSACTIONS query with filters
    $transactions = DrugStockTransaction::with('drug')
        ->when($this->transactionSearch, function ($q) {
            $term = trim($this->transactionSearch);
            $q->whereHas('drug', function ($dq) use ($term) {
                $dq->where('name', 'like', "%{$term}%")
                   ->orWhere('id', $term);
            });
        })
        ->when($this->transactionTypeFilter, function ($q) {
            $q->where('type', $this->transactionTypeFilter);
        })
        ->when($this->dateFrom, function ($q) {
            $q->whereDate('created_at', '>=', $this->dateFrom);
        })
        ->when($this->dateTo, function ($q) {
            $q->whereDate('created_at', '<=', $this->dateTo);
        })
        ->orderBy('created_at', 'desc')
        ->paginate($this->perPage);

    return view('livewire.store.transactions.index', [
            'drugs' => $this->getFilteredDrugs() ->paginate($this->perPage),
            'transactionsHistory' => $this->getFilteredTransactions()->paginate($this->perPage),
            'allDrugs' => Drug::orderBy('name')->get(),
        ])->layout('layouts.app');
    }

    public function openEditTransaction($id)
{
    $tx = DrugStockTransaction::findOrFail($id);
    $this->editTransactionId = $tx->id;
    $this->editType = $tx->type;
    $this->editQuantity = $tx->quantity;
    $this->editDescription = $tx->description;
    $this->showEditModal = true;
}

public function updateTransaction()
{
    $this->validate([
        'editQuantity' => 'required|integer|min:1',
        'editType' => 'required|in:in,out',
        'editDescription' => 'nullable|string|max:255',
    ]);

    DB::transaction(function () {
        $tx = DrugStockTransaction::findOrFail($this->editTransactionId);
        $tx->type = $this->editType;
        $tx->quantity = (int)$this->editQuantity;
        $tx->description = $this->editDescription;
        $tx->save();

        // Recompute stock_after for all transactions of this drug and set current_stock
        $this->recalcStockAfter($tx->drug_id);
    });

    session()->flash('success', 'Transaction updated and stock recalculated.');
    $this->showEditModal = false;
}

public function confirmDeleteTransaction($id)
{
    $this->deleteTransactionId = $id;
    $this->showDeleteConfirm = true;
}

public function deleteTransaction()
{
    if (!$this->deleteTransactionId) return;

    DB::transaction(function () {
        $tx = DrugStockTransaction::findOrFail($this->deleteTransactionId);
        $drugId = $tx->drug_id;
        $tx->delete();

        // Recompute stock_after and drug current_stock
        $this->recalcStockAfter($drugId);
    });

    session()->flash('success', 'Transaction deleted and stock recalculated.');
    $this->showDeleteConfirm = false;
    $this->deleteTransactionId = null;
}

protected function recalcStockAfter($drugId)
{
    // Get transactions in chronological order
    $transactions = DrugStockTransaction::where('drug_id', $drugId)
        ->orderBy('created_at')
        ->get();

    $running = 0;
    foreach ($transactions as $t) {
        if ($t->type === 'in') {
            $running += (int)$t->quantity;
        } else {
            $running -= (int)$t->quantity;
        }
      
        $t->saveQuietly(); // avoid events if you have observers
    }

    // Finally set drug current_stock to the running total
    $drug = Drug::find($drugId);
    if ($drug) {
       
        $drug->saveQuietly();
    }
}

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        $this->sortField = $field;
    }

    public function openTransactionModal($type, $drugId = null)
    {
        $this->resetForm();
        $this->transactionType = $type;
        if ($drugId) {
            $this->formItems[0]['drug_id'] = $drugId;
        }
        $this->showTransactionModal = true;
    }

    public function addFormItem()
    {
        $this->formItems[] = ['drug_id' => '', 'quantity' => 1, 'description' => ''];
    }

    public function removeFormItem($index)
    {
        if (count($this->formItems) > 1) {
            unset($this->formItems[$index]);
            $this->formItems = array_values($this->formItems);
        }
    }

    public function saveTransactions()
    {
        $this->validate();

        DB::transaction(function () {
            foreach ($this->formItems as $item) {
                $drug = Drug::find($item['drug_id']);
                $quantity = (int)$item['quantity'];


                // Create the transaction record with the new `stock_after` value
                DrugStockTransaction::create([
                    'drug_id' => $drug->id,
                    'quantity' => $quantity,
                    'type' => $this->transactionType,
                    'description' => $item['description'],
                    'stock_after' => $drug->current_stock, // Save the new balance
                ]);
            }
        });

        session()->flash('success', 'Stock has been updated successfully!');
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->formItems = [];
        $this->addFormItem();
        $this->showTransactionModal = false;
        $this->resetErrorBag();
    }
}