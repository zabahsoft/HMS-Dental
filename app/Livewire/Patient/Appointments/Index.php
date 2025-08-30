<?php

namespace App\Livewire\Patient\Appointments;

use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Document;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

class Index extends Component
{
    use WithPagination;

    public Patient $patient;
    public $search = '';
    public $statusFilter = '';
    public $dateRange = '';
    public $showAppointmentModal = false;
    public $editingAppointment = null;
    public $filters = [
        'statusFilter' => '',
        'dateRange' => '',

    ];
    public $appointmentForm = [
        'start' => '',
        'end' => '',
        'status' => 'attended',
        'description' => '',
        'document_id' => null
    ];

    protected $queryString = ['search', 'statusFilter', 'dateRange'];

    public function mount(Patient $patient)
    {
        $this->patient = $patient;
        $this->resetAppointmentForm();
    }
    public function resetFilters()
    {
        $this->reset(['search', 'statusFilter', 'dateRange']);
        $this->resetPage();
    }

    public function resetAppointmentForm()
    {
        $this->appointmentForm = [
            'start' => now()->format('Y-m-d\TH:i'),
            'end' => now()->format('Y-m-d\TH:i'),
            'status' => 'attended',
            'description' => '',
            'document_id' => null
        ];
    }

    public function createAppointment()
    {
        $this->editingAppointment = null;
        $this->resetAppointmentForm();
        $this->showAppointmentModal = true;
    }

    public function editAppointment(Appointment $appointment)
    {
        $this->editingAppointment = $appointment;
        $this->appointmentForm = [
            'start' => Carbon::parse($appointment->start)->format('Y-m-d\TH:i'),
            'end' => Carbon::parse($appointment->end)->format('Y-m-d\TH:i'),
            'status' => $appointment->status,
            'description' => $appointment->description,
            'document_id' => $appointment->document_id
        ];
        $this->showAppointmentModal = true;
    }

 public function saveAppointment()
{
    $validated = $this->validate([
        'appointmentForm.start' => 'required|date',
        'appointmentForm.end'   => 'required|date|after:appointmentForm.start',
        'appointmentForm.status' => 'required',
        'appointmentForm.description' => 'nullable|string|max:500',
        'appointmentForm.document_id' => 'nullable|exists:documents,id',
    ]);

    $start = Carbon::parse($validated['appointmentForm']['start']);
    $end   = Carbon::parse($validated['appointmentForm']['end']);

    $appointmentData = [
        'start' => $start,
        'end' => $end,
        'status' => $validated['appointmentForm']['status'],
        'description' => $validated['appointmentForm']['description'],
        'document_id' => $validated['appointmentForm']['document_id'],
    ];

    // ✅ Check for overlap
    $overlap = Appointment::where(function ($query) use ($start, $end) {
            $query->whereBetween('start', [$start, $end])
                  ->orWhereBetween('end', [$start, $end])
                  ->orWhere(function ($q) use ($start, $end) {
                      $q->where('start', '<=', $start)
                        ->where('end', '>=', $end);
                  });
        })
        ->when($this->editingAppointment, fn($q) => $q->where('id', '!=', $this->editingAppointment->id))
        ->exists();

    if ($overlap) {
        $this->addError('appointmentForm.start', 'This time range is already taken by another patient.');
        return;
    }

    if ($this->editingAppointment) {
        $this->editingAppointment->update($appointmentData);
    } else {
        if ($validated['appointmentForm']['document_id']) {
            $document = Document::find($validated['appointmentForm']['document_id']);
            $document->appointments()->create($appointmentData);
        } else {
            Appointment::create(array_merge($appointmentData, [
                'patient_id' => $this->patient->id
            ]));
        }
    }

    $this->showAppointmentModal = false;
    $this->dispatch('notify', type: 'success', message: 'Appointment saved successfully!');

    Mail::to($this->patient->email)
        ->queue(new \App\Mail\AppointmentNotification((object)$this->appointmentForm));
}


    public $confirmingDeletion = false;
    public $appointmentToDelete = null;

    public function confirmDelete($appointmentId)
    {
        $this->confirmingDeletion = true;
        $this->appointmentToDelete = $appointmentId;
    }

    public function cancelDelete()
    {
        $this->confirmingDeletion = false;
        $this->appointmentToDelete = null;
    }

    public function deleteAppointment()
    {
        Appointment::find($this->appointmentToDelete)->delete();
        $this->confirmingDeletion = false;
        $this->dispatch('notify', type: 'success', message: 'Appointment deleted successfully!');
    }
    public function updateStatus($id, $status)
    {
        $validStatuses = ['attended', 'canceled', 'absent'];

        if (!in_array($status, $validStatuses)) return;

        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => $status]);

        $this->dispatch('notify', type: 'success', message: 'Status updated!');
    }

    public function render()
    {
        // Get appointments through the patient's documents
        $appointments = Appointment::where(function ($query) {
            $query->whereHas('document', function ($q) {
                $q->where('patient_id', $this->patient->id);
            })->orWhere('patient_id', $this->patient->id);
        })
            ->with('document')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('description', 'like', '%' . $this->search . '%')
                        ->orWhereHas('document', function ($q2) {
                            $q2->where('type', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->when($this->dateRange, function ($query) {
                if (str_contains($this->dateRange, ' to ')) {
                    [$start, $end] = explode(' to ', $this->dateRange);
                    $query->whereBetween('start', [
                        Carbon::parse($start)->startOfDay(),
                        Carbon::parse($end)->endOfDay()
                    ]);
                }
            })
            ->orderBy('start')
            ->paginate(10);


        return view('livewire.patient.appointments.index', [
            'appointments' => $appointments,
            'statuses' => ['attended', 'absent', 'canceled'],
            'patientDocuments' => $this->patient->documents()->latest()->get()->where('status', 'in_progress'),
        ]);
    }
}
