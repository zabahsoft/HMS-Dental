<?php

namespace App\Livewire\Patient\Prescription;

use App\Models\Document;
use App\Models\Prescription;
use Livewire\Component;

use App\Models\Patient; // Add this import
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    // For listing prescriptions
   public $patient; 
    public $search = '';
    public $perPage = 3;
    public $confirmingDelete = null;
    public $editingPrescription = null;

    // For creating/editing prescriptions
    public $note;
    public $document_id;
    public $user_id;
    public $items = [
        ['medication_name' => '', 'dosage' => '', 'quantity' => '', 'frequency' => '', 'duration' => '', 'instructions' => '']
    ];
    public $showForm = false;
    public $formTitle = 'Create New Prescription';

    protected $rules = [
        'note' => 'nullable|string',
        'document_id' => 'required|integer|exists:documents,id',
        'user_id' => 'required|integer|exists:users,id',
        'items.*.medication_name' => 'required|string',
        'items.*.dosage' => 'required|string',
        'items.*.quantity' => 'nullable|string',
        'items.*.frequency' => 'required|string',
        'items.*.duration' => 'nullable|string',
        'items.*.instructions' => 'nullable|string',
    ];

    public function mount($patient = null)
    {
      
        $this->user_id = auth()->id();
         $this->patient = $patient;

   }

    public function addItem()
    {
        $this->items[] = ['medication_name' => '', 'dosage' => '', 'quantity' => '', 'frequency' => '', 'duration' => '', 'instructions' => ''];
    }

    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function store()
    {
        $this->validate();

        $prescription = Prescription::create([
            'note' => $this->note,
            'document_id' => $this->document_id,
            'user_id' => $this->user_id,
        ]);

        foreach ($this->items as $item) {
            $prescription->prescriptionItems()->create($item);
        }

        $this->resetForm();
        session()->flash('success', 'Prescription created successfully.');
    }

    public function edit($id)
    {
        $this->editingPrescription = Prescription::with('prescriptionItems')->findOrFail($id);
        $this->note = $this->editingPrescription->note;
        $this->document_id = $this->editingPrescription->document_id;
        $this->user_id = $this->editingPrescription->user_id;
        
        $this->items = $this->editingPrescription->prescriptionItems->map(function($item) {
            return [
                'medication_name' => $item->medication_name,
                'dosage' => $item->dosage,
                'quantity' => $item->quantity,
                'frequency' => $item->frequency,
                'duration' => $item->duration,
                'instructions' => $item->instructions
            ];
        })->toArray();
        
        if (empty($this->items)) {
            $this->items = [['medication_name' => '', 'dosage' => '', 'quantity' => '', 'frequency' => '', 'duration' => '', 'instructions' => '']];
        }
        
        $this->formTitle = 'Edit Prescription';
        $this->showForm = true;
    }

    public function update()
    {
        $this->validate();

        $this->editingPrescription->update([
            'note' => $this->note,
            'document_id' => $this->document_id,
            'user_id' => $this->user_id,
        ]);

        // Delete existing items and create new ones
        $this->editingPrescription->prescriptionItems()->delete();
        foreach ($this->items as $item) {
            $this->editingPrescription->prescriptionItems()->create($item);
        }

        $this->resetForm();
        session()->flash('success', 'Prescription updated successfully.');
    }

    public function confirmDelete($id)
    {
        $this->confirmingDelete = $id;
    }

    public function deletePrescription()
    {
        Prescription::find($this->confirmingDelete)->delete();
        $this->confirmingDelete = null;
        session()->flash('success', 'Prescription deleted successfully.');
    }

    public function showCreateForm()
    {
        $this->formTitle = 'Create New Prescription';
        $this->resetForm();
        $this->showForm = true;
    }

    public function resetForm()
    {
        $this->reset(['note', 'document_id', 'items', 'editingPrescription']);
        $this->items = [['medication_name' => '', 'dosage' => '', 'quantity' => '', 'frequency' => '', 'duration' => '', 'instructions' => '']];
        $this->resetErrorBag();
    }

    public function closeForm()
    {
        $this->showForm = false;
        $this->resetForm();
    }

// Add this method to your component class
public function printPrescription($id)
{
    $prescription = Prescription::with(['user', 'document', 'prescriptionItems'])
        ->where('id', $id)
        ->when($this->patient, function ($query) {
            $query->where('user_id', $this->patient->id);
        })
        ->firstOrFail();
        
    return view('print.prescription', ['prescription' => $prescription]);
}

     public function render()
    {
        $prescriptions = Prescription::with(['user', 'document', 'prescriptionItems'])
            ->when($this->patient, function ($query) {
                // Assuming documents have a patient_id field
                $query->whereHas('document', function ($docQuery) {
                    $docQuery->where('patient_id', $this->patient->id);
                });
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->whereHas('document', function ($docQuery) {
                        $docQuery->where('type', 'like', '%'.$this->search.'%')
                            ->when($this->patient, function ($docQuery) {
                                $docQuery->where('patient_id', $this->patient->id);
                            });
                    })
                    ->orWhereHas('prescriptionItems', function ($itemQuery) {
                        $itemQuery->where('medication_name', 'like', '%'.$this->search.'%');
                    })
                    ->orWhere('note', 'like', '%'.$this->search.'%');
                });
            })
            ->latest()
            ->paginate($this->perPage);
        $douments = $this->patient 
                ? Document::where('patient_id', $this->patient->id)->get()->where('status','in_progress')
                : Document::all();

        return view('livewire.patient.prescription.index', [
            'prescriptions' => $prescriptions,
            'documents' => $douments
        ]);
    }

}