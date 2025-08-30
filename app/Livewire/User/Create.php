<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class Create extends Component
{
    use WithFileUploads;

    public $name, $last_name, $email, $password;
    public $phone, $secondary_phone,$father_name, $address, $secondary_address;
    public $birth_year, $profile_image,$file;

    public function save()
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'secondary_address' => 'nullable|string',
            'birth_year' => 'nullable|integer',
            'profile_image' => 'nullable|image|max:8116', // Max 2MB
            'file' => 'nullable|file|max:10240', // Max 10MB
        ]);

        if ($this->profile_image) {
            $validated['profile_image'] = $this->profile_image->store('profiles', 'public');
        }
          
          if ($this->file) {
            $validated['file'] = $this->file->store('files', 'public');
        }

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        session()->flash('success', 'User created successfully.');
        return redirect()->route('users.index');
    }

    public function render()
    {
        return view('livewire.user.create')->layout('layouts.app');
    }
}
