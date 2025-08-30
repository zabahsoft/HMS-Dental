<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class Edit extends Component
{
    use WithFileUploads;

    public $userId;
    public $name, $last_name, $email, $password;
    public $phone, $secondary_phone,$father_name, $address, $secondary_address;
    public $birth_year, $profile_image;
    public $current_image, $file;

    public function mount($id)
    {
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->last_name = $user->last_name;
        $this->father_name = $user->father_name;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->secondary_phone = $user->secondary_phone;
        $this->address = $user->address;
        $this->secondary_address = $user->secondary_address;
        $this->birth_year = $user->birth_year;
        $this->file = $user->file;
        $this->current_image = $user->profile_image;
    }

    public function update()
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($this->userId)],
            'password' => 'nullable|min:6',
            'phone' => 'nullable|string',
            'secondary_phone' => 'nullable|string',
            'address' => 'nullable|string',
            'secondary_address' => 'nullable|string',
            'birth_year' => 'nullable|integer',
            'file' => 'nullable|file|max:10240',
            'profile_image' => 'nullable|max:2048',
        ]);

        if ($this->profile_image) {
            $validated['profile_image'] = $this->profile_image->store('profiles', 'public');
        } else {
            $validated['profile_image'] = $this->current_image;
        }

        if($this->file) {
            $validated['file'] = $this->file->store('files', 'public');
        } else {
            $validated['file'] = $this->file;
        }

        if ($this->password) {
            $validated['password'] = Hash::make($this->password);
        } else {
            unset($validated['password']);
        }

        User::findOrFail($this->userId)->update($validated);

        session()->flash('success', 'User updated successfully.');
        return redirect()->route('users.index');
    }

    public function render()
    {
        return view('livewire.user.edit')->layout('layouts.app');
    }
}
