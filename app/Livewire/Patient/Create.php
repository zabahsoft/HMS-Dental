<?php

namespace App\Livewire\Patient;

use App\Models\Patient;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
     use WithFileUploads;
    public $first_name, $last_name, $age, $nid, $sex, $material_status, $husband_name, $father_name;
    public $phone_number, $secondary_phone_number, $address, $secondary_address, $email, $interducer;
  public $profile;
public $full_name;
    protected $rules = [
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'age' => 'nullable|integer',
        'nid' => 'nullable|string',
        'sex' => 'required|in:male,female',
        'material_status' => 'nullable|in:single,married,divorced,widowed',
        'husband_name' => 'nullable|string',
        'father_name' => 'nullable|string',
        'phone_number' => 'required|string',
        'secondary_phone_number' => 'nullable|string',
        'address' => 'nullable|string',
        'secondary_address' => 'nullable|string',
        'email' => 'nullable|email',
        'interducer' => 'nullable|string',
        'profile' => 'nullable|image|max:2048',
    ];

    public function save()
    {
        $this->validate();
        $imagePath = $this->profile
            ? $this->profile->store('patients', 'public')
            : null;

        Patient::create([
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
            'profile' => $imagePath,
        ]);

        session()->flash('success', 'Patient created successfully.');
     $this->full_name = $this->first_name . ' ' . $this->last_name;
        Mail::to($this->email)
            ->send(new \App\Mail\PatientGreetingMail($this->full_name));
        return redirect()->route('patients.index');
    }
    public function render()
    {
        return view('livewire.patient.create')->layout('layouts.app');
    }
}
