<?php
namespace App\Livewire\Patient;

use App\Models\Patient;
use App\Models\MedicalInfo;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Livewire\WithPagination;

class Show extends Component
{
    use WithPagination, WithFileUploads;

    public Patient $patient;
    public $activeTab = 'personal';
    public $editingMedicalInfo = false;
    public $medicalInfoForm = [];

    protected $queryString = ['activeTab'];

    public $bloodTypes = [
        'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'
    ];

    public function mount(Patient $patient)
    {
        $this->patient = $patient->load('medicalInfo');
        $this->resetMedicalInfoForm();
    }

    public function resetMedicalInfoForm()
    {
        $this->medicalInfoForm = [
            'height'          => $this->patient->medicalInfo->height ?? '',
            'weight'          => $this->patient->medicalInfo->weight ?? '',
            'blood_type'      => $this->patient->medicalInfo->blood_type ?? '',
            'allergies'       => $this->patient->medicalInfo->allergies ?? '',
            'chronic_diseases'=> $this->patient->medicalInfo->chronic_diseases ?? '',
            'medications'     => $this->patient->medicalInfo->medications ?? '',
            'surgeries'       => $this->patient->medicalInfo->surgeries ?? '',
            'family_history'  => $this->patient->medicalInfo->family_history ?? '',
            'description'     => $this->patient->medicalInfo->description ?? '',
            'fileuploads'     => null, // keep null for new uploads
        ];
    }

    public function editMedicalInfo()
    {
        $this->editingMedicalInfo = true;
        $this->resetMedicalInfoForm();
    }

    public function cancelEditMedicalInfo()
    {
        $this->editingMedicalInfo = false;
    }

    public function changeTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function saveMedicalInfo()
    {
        $validated = $this->validate([
            'medicalInfoForm.height'           => 'nullable|numeric',
            'medicalInfoForm.weight'           => 'nullable|numeric',
            'medicalInfoForm.blood_type'       => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'medicalInfoForm.allergies'        => 'nullable|string',
            'medicalInfoForm.chronic_diseases' => 'nullable|string',
            'medicalInfoForm.medications'      => 'nullable|string',
            'medicalInfoForm.surgeries'        => 'nullable|string',
            'medicalInfoForm.family_history'   => 'nullable|string',
            'medicalInfoForm.description'      => 'nullable|string',
            'medicalInfoForm.fileuploads'      => 'nullable|file|max:10240',
        ]);

        // Handle file upload
        if (isset($validated['medicalInfoForm']['fileuploads']) && $validated['medicalInfoForm']['fileuploads']) {
            $path = $validated['medicalInfoForm']['fileuploads']->store('medical_files', 'public');
            $validated['medicalInfoForm']['fileuploads'] = $path;
        } else {
            // keep old file if exists
            $validated['medicalInfoForm']['fileuploads'] = $this->patient->medicalInfo->fileuploads ?? null;
        }

        // Update or create medical info
        $this->patient->medicalInfo()->updateOrCreate(
            ['patient_id' => $this->patient->id],
            array_merge($validated['medicalInfoForm'], [
                'user_id' => Auth::id(),
            ])
        );

        $this->patient->load('medicalInfo');
        $this->editingMedicalInfo = false;

        session()->flash('message', 'Medical information saved successfully!');
    }

    public function render()
    {
        return view('livewire.patient.show')->layout('layouts.app');
    }
}
