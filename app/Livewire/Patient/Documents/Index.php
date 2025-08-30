<?php

namespace App\Livewire\Patient\Documents;

use App\Models\Patient;
use App\Models\Document;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    use WithPagination, WithFileUploads;

    public Patient $patient;
    public $search = '';
    public $typeFilter = '';
    public $statusFilter = '';
    public $showDocumentModal = false;
    public $editingDocument = null;
    public $showDocumentForm = false;
public $discount = 0;
public $ended_at; // date field
public $selectedTooth = '';
public $selectedServiceId = '';
public $teethPlans = [  // keeps services grouped by plan
    'A' => [],
    'B' => [],
    'C' => [],
    'D' => [],
];


    public $documentForm = [
        'type' => '',
        'status' => 'open',
        'discount' => 0,
        'ended_at' => null,
        'description' => '',
        'stomatology_plan_a' => '',
        'stomatology_plan_b' => '',
        'stomatology_plan_c' => '',
        'stomatology_plan_d' => '',
        'attachments' => []
    ];

    public $searchServices = '';
    public $selectedServices = [];
    public $availableServices = [];
    protected $listeners = ['servicesUpdated' => 'updateSelectedServices'];

    // Define document types as a property
    public $documentTypes = [
        'medical_report',
        'prescription',
        'lab_result',
        'imaging_report',
        'treatment_plan',
        'consent_form',
        'invoice',
        'receipt'
    ];

    protected $queryString = ['search', 'typeFilter', 'statusFilter'];

    public function mount(Patient $patient)
{
    $this->patient = $patient;
    $this->loadAvailableServices();
}

public function loadAvailableServices()
{
    $this->availableServices = \App\Models\DepartmentService::orderBy('name')->get();
}
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function createDocument()
    {
        $this->editingDocument = null;
        $this->reset('documentForm', 'selectedServices');
        $this->documentForm['status'] = 'open';
        $this->showDocumentModal = true;
        $this->showDocumentForm = true;
    }

    protected function getPlanFromTooth($toothNumber)
{
    if ($toothNumber >= 11 && $toothNumber <= 18) return 'stomatology_plan_a';
    if ($toothNumber >= 21 && $toothNumber <= 28) return 'stomatology_plan_b';
    if ($toothNumber >= 31 && $toothNumber <= 38) return 'stomatology_plan_c';
    if ($toothNumber >= 41 && $toothNumber <= 48) return 'stomatology_plan_d';

    return null;
}

public function assignServiceToTooth()
{
    if (!$this->selectedTooth || !$this->selectedServiceId) {
        $this->dispatch('notify', type: 'error', message: 'Please select both a tooth and a service.');
        return;
    }

    $service = \App\Models\DepartmentService::find($this->selectedServiceId);
    if (!$service) return;

    // Determine plan from tooth (A, B, C, D)
    $plan = substr($this->selectedTooth, 0, 1);

    // Save assignment in teethPlans
    $this->teethPlans[$plan][] = [
        'tooth' => $this->selectedTooth,
        'service' => $service->name,
        'price' => $service->price,
    ];

    // Append to description for full overview
    $this->documentForm['description'] .= "\n{$this->selectedTooth}: {$service->name} ({$service->price} AFN)";

    // Also add into the correct plan text area
    $this->documentForm['stomatology_plan_' . strtolower($plan)] .=
        "{$this->selectedTooth}: {$service->name}\n";

    // Reset selections
    $this->selectedTooth = '';
    $this->selectedServiceId = '';
}

public function removeServiceFromTooth($tooth)
{
    // Find the service assignment in the teethPlans
    $plan = substr($tooth, 0, 1);

    // Filter out the service for the specific tooth
    $this->teethPlans[$plan] = array_filter($this->teethPlans[$plan], function ($assignment) use ($tooth) {
        return $assignment['tooth'] !== $tooth;
    });

    // Update the description by removing the corresponding entry
    $this->documentForm['description'] = preg_replace("/\n?{$tooth}:.*?(\n|$)/", '', $this->documentForm['description']);

    // Update the specific plan textarea to reflect the removal
    $this->documentForm['stomatology_plan_' . strtolower($plan)] = preg_replace("/\n?{$tooth}:.*?(\n|$)/", '', $this->documentForm['stomatology_plan_' . strtolower($plan)]);
}

public function updateSelectedServices($selectedIds)
{
      $this->selectedServices = $selectedIds;
    logger()->info('Updated selected services:', $this->selectedServices);
    $this->dispatch('services-synced');  // Optional event for UI feedback
}



// Calculate total price based on teethPlans
public function getTotalPriceProperty()
{
    $total = 0;
    foreach ($this->teethPlans as $plan => $assignments) {
        foreach ($assignments as $assignment) {
            $total += $assignment['price'];
        }
    }
    return $total;
}

public function getPayableAmountProperty()
{
    return max(0, $this->totalPrice - $this->discount);
}

public function updatedDiscount($value)
{
    $this->discount = (float) $value;

    if ($this->discount < 0) {
        $this->discount = 0;
    }

    if ($this->discount > $this->totalPrice) {
        $this->discount = $this->totalPrice;
    }
}




    public function editDocument(Document $document)
    {
        $this->editingDocument = $document;

        $this->documentForm = [
            'type' => $document->type,
            'status' => $document->status,
            'description' => $document->description,
            'stomatology_plan_a' => $document->stomatology_plan_a,
            'stomatology_plan_b' => $document->stomatology_plan_b,
            'stomatology_plan_c' => $document->stomatology_plan_c,
            'stomatology_plan_d' => $document->stomatology_plan_d,
            'discount' => $document->discount,
            'ended_at' => $document->ended_at,
        ];

        $this->selectedServices = $document->departmentServices->pluck('id')->toArray();

        // Debug output
        logger()->info('Editing document:', [
            'document' => $document->toArray(),
            'selectedServices' => $this->selectedServices
        ]);

        $this->showDocumentModal = true;
        $this->showDocumentForm = true;
    }

    public function resetFilters()
    {
        $this->reset('filters');
        $this->resetPage();
    }
  

    
  
    // In your Index component
    public function saveDocument()
    {
        $validated = $this->validate([
            'documentForm.type' => 'required|string|max:255',
            'documentForm.status' => 'required',
            'documentForm.description' => 'nullable|string',
            'documentForm.stomatology_plan_a' => 'nullable|string',
            'documentForm.stomatology_plan_b' => 'nullable|string',
            'documentForm.stomatology_plan_c' => 'nullable|string',
            'documentForm.stomatology_plan_d' => 'nullable|string',
            'discount' => 'nullable|numeric|min:0|max:' . $this->totalPrice,
            'ended_at' => 'nullable|date',
            'selectedServices.*' => 'exists:department_services,id',
        ]);

        DB::beginTransaction();
        try {
           $documentData = $validated['documentForm'];
$documentData['discount'] = $validated['discount'];
$documentData['ended_at'] = $validated['ended_at'];

            if ($this->editingDocument) {
                logger()->info('Updating document:', [
                    'old_data' => $this->editingDocument->toArray(),
                    'new_data' => $documentData
                ]);
                $this->editingDocument->update($documentData);
                $document = $this->editingDocument;
            } else {
                $document = $this->patient->documents()->create(
                    array_merge(
                        $documentData,
                        ['user_id' => auth()->id()]
                    )
                );
            }

            // Sync services
            $document->departmentServices()->sync($validated['selectedServices'] ?? []);
            DB::commit();
            $this->showDocumentModal = false;
            $this->showDocumentForm = false;
            $this->dispatch('notify', type: 'success', message: 'Document saved successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            logger()->error('Document save error:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $this->dispatch('notify', type: 'error', message: 'Error saving document: ' . $e->getMessage());
        }
    }

    public function deleteDocument(Document $document)
    {
        $document->delete();
        $this->dispatch('notify', type: 'success', message: 'Document deleted successfully!');
    }



    public function updatingSearchServices()
    {
        $this->resetPage();
    }

    public function getFilteredServicesProperty()
    {
        return collect($this->availableServices)->filter(function ($service) {
            $name = is_object($service) ? $service->name : $service['name'];
            return str_contains(strtolower($name), strtolower($this->searchServices));
        });
    }
    public function render()
    {
        $documents = $this->patient->documents()
            ->with(['departmentServices', 'appointments', 'payments'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('type', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->typeFilter, function ($query) {
                $query->where('type', $this->typeFilter);
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.patient.documents.index', [
            'documents' => $documents,
            'availableServices' => $this->availableServices,
            'filteredServices' => $this->filteredServices,
            // No need to pass documentTypes separately since it's now a public property
        ]);
    }
}
