<?php

namespace App\Livewire\Patient;

use App\Models\Patient;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Edit extends Component
{
    use WithFileUploads;

    public $patientId;
    public $first_name, $last_name, $age, $nid, $sex, $material_status;
    public $husband_name, $father_name, $phone_number, $secondary_phone_number;
    public $address, $secondary_address, $email, $interducer;
    public $profile_image, $current_profile_image;

    public function mount($id)
    {
        $patient = Patient::findOrFail($id);

        $this->patientId = $id;
        $this->first_name = $patient->first_name;
        $this->last_name = $patient->last_name;
        $this->age = $patient->age;
        $this->nid = $patient->nid;
        $this->sex = $patient->sex;
        $this->material_status = $patient->material_status;
        $this->husband_name = $patient->husband_name;
        $this->father_name = $patient->father_name;
        $this->phone_number = $patient->phone_number;
        $this->secondary_phone_number = $patient->secondary_phone_number;
        $this->address = $patient->address;
        $this->secondary_address = $patient->secondary_address;
        $this->email = $patient->email;
        $this->interducer = $patient->interducer;
        $this->current_profile_image = $patient->profile_image;
    }

    public function update()
    {
        $this->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'age' => 'nullable|integer',
            'nid' => 'nullable|string|max:255',
            'sex' => 'nullable|string|in:male,female',
            'material_status' => 'nullable|string',
            'husband_name' => 'nullable|string',
            'father_name' => 'nullable|string',
            'phone_number' => 'required|string|max:20',
            'secondary_phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'secondary_address' => 'nullable|string',
            'email' => 'nullable|email',
            'interducer' => 'nullable|string|max:255',
            'profile_image' => 'nullable|max:2048',
        ]);

        $patient = Patient::findOrFail($this->patientId);

        $data = [
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'age' => $this->age,
            'nid' => $this->nid,
            'sex' => $this->sex,
            'material_status' => $this->material_status,
            'husband_name' => $this->husband_name,
            'father_name' => $this->father_name,
            'phone_number' => $this->phone_number,
            'secondary_phone_number' => $this->secondary_phone_number,
            'address' => $this->address,
            'secondary_address' => $this->secondary_address,
            'email' => $this->email,
            'interducer' => $this->interducer,
        ];

        if ($this->profile_image) {
            if ($this->current_profile_image && Storage::disk('public')->exists($this->current_profile_image)) {
                Storage::disk('public')->delete($this->current_profile_image);
            }
            $data['profile'] = $this->profile_image->store('patients', 'public');
        }

        $patient->update($data);

        session()->flash('success', 'Patient updated successfully.');
        return redirect()->route('patients.index');
    }

    public function render()
    {
        return view('livewire.patient.edit')->layout('layouts.app');
    }
}
