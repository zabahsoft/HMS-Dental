<?php

namespace App\Livewire\Patient\Payments;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Document;
use App\Models\Patient;
use App\Models\Payment;
use Illuminate\Support\Carbon;

class Index extends Component
{
    use WithPagination;

    public Document $document; // This should be initialized properly.
    public Patient $patient;
    public $search = '';
    public $filters = [
        'payment_type' => '',
        'payment_status' => '',
        'dateRange' => '',
    ];

    public $showPaymentModal = false;
    public $editingPayment = null;

    public $paymentForm = [
        'amount' => '',
        'date' => '',
        'time' => '',
        'description' => '',
        'payment_type' => '',
        'payment_status' => '',
        
        'document_id' => null,
    ];

    protected $queryString = ['search'];

    public $paymentTypes = ['cash', 'check', 'bank_transfer', 'online'];
    public $paymentStatuses = ['paid', 'unpaid', 'complete'];

    public function mount(Patient $patient, Document $document) // Pass Document here
    {

        $this->patient = $patient;
        $this->document = $document; // Initialize the document
        $this->resetPaymentForm();
    }

    public function resetPaymentForm()
    {
        $this->paymentForm = [
            'amount' => '',
            'date' => now()->format('Y-m-d'),
            'time' => now()->format('H:i'),
            'description' => '',
            'payment_type' => '',
            'payment_status' => 'pending',
            'document_id' => null,
            'discount'=>''
        ];
        $this->editingPayment = null;
    }

    public function createPayment()
    {
        $this->resetPaymentForm();
        $this->showPaymentModal = true;
    }

    public function editPayment($paymentId)
    {
        $payment = Payment::findOrFail($paymentId);
        $this->editingPayment = $payment;

        $this->paymentForm = [
            'amount' => $payment->amount,
            'date' => Carbon::parse($payment->date)->format('Y-m-d'),
            'time' => Carbon::parse($payment->time)->format('H:i'),
            'description' => $payment->description,
            'payment_type' => $payment->payment_type,
            'payment_status' => $payment->payment_status,
            'discount' => $payment->discount,
            'document_id' => $payment->document_id,
        ];

        $this->showPaymentModal = true;
    }

    
    // Selected Document
    public function getSelectedDocumentProperty()
    {
        if (!$this->paymentForm['document_id']) return null;

        return Document::with('departmentServices', 'payments')
            ->find($this->paymentForm['document_id']);
    }

    // Remaining payable
    public function getPayableFeeProperty()
    {
        return $this->selectedDocument ? $this->selectedDocument->remaining_payable : 0;
    }

    public function savePayment()
    {

        $validated = $this->validate([
            'paymentForm.amount' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    if ($value > $this->payableFee) {
                        $fail('The payment amount cannot exceed the remaining payable ($'.number_format($this->payableFee, 2).').');
                    }
                },
            ],
            'paymentForm.date' => 'required|date',
            'paymentForm.time' => 'required',
            'paymentForm.description' => 'nullable|string|max:500',
            'paymentForm.payment_type' => 'required|in:' . implode(',', $this->paymentTypes),
            'paymentForm.payment_status' => 'required|in:' . implode(',', $this->paymentStatuses),
            'paymentForm.document_id' => 'required|exists:documents,id',
        ]);
        $paymentData = [
            'amount' => $validated['paymentForm']['amount'],
            'date' => $validated['paymentForm']['date'],
            'time' => $validated['paymentForm']['time'],
            'description' => $validated['paymentForm']['description'],
            'payment_type' => $validated['paymentForm']['payment_type'],
            'payment_status' => $validated['paymentForm']['payment_status'],
            'document_id' => $validated['paymentForm']['document_id'],
           
        ];

        if ($this->editingPayment) {
            $this->editingPayment->update($paymentData);
        } else {
            Payment::create($paymentData);
        }

        $this->showPaymentModal = false;
        $this->resetPaymentForm();
    }

   // Delete
    public $confirmingDeletion = false;
    public $paymentToDelete = null;

    public function confirmDelete($paymentId)
    {
        $this->confirmingDeletion = true;
        $this->paymentToDelete = $paymentId;
    }

    public function cancelDelete()
    {
        $this->confirmingDeletion = false;
        $this->paymentToDelete = null;
    }

    public function deletePayment()
    {
        Payment::find($this->paymentToDelete)->delete();
        $this->confirmingDeletion = false;

        $this->dispatchBrowserEvent('notify', ['type' => 'success', 'message' => 'Payment deleted successfully!']);
    }

    public function resetPageFilters()
    {
        $this->filters = [
            'payment_type' => '',
            'payment_status' => '',
            'dateRange' => '',
        ];
        $this->resetPage();
    }





    public function render()
    {
        
    $payments = Payment::whereHas('document', function ($query) {
            $query->where('patient_id', $this->patient->id);
        })
        ->orWhere('patient_id', $this->patient->id)
        ->with('document')
        ->when($this->search, fn($q) =>
            $q->where('description', 'like', '%'.$this->search.'%')
            ->orWhere('payment_type', 'like', '%'.$this->search.'%')
        )
        ->when($this->filters['payment_type'], fn($q) => $q->where('payment_type', $this->filters['payment_type']))
        ->when($this->filters['payment_status'], fn($q) => $q->where('payment_status', $this->filters['payment_status']))
        ->when($this->filters['dateRange'], function ($q) {
            if (str_contains($this->filters['dateRange'], ' to ')) {
                [$start, $end] = explode(' to ', $this->filters['dateRange']);
                $q->whereBetween('date', [Carbon::parse($start)->startOfDay(), Carbon::parse($end)->endOfDay()]);
            }
        })
        ->orderByDesc('date')
        ->paginate(10);

    return view('livewire.patient.payments.index', [
        'payments' => $payments,
        'documents' => $this->patient->documents()->where('status', 'in_progress')->latest()->get(),
    ]);
}
    
}
