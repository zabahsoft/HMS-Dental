

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Edit Patient') }}
    </h2>
</x-slot>

<div class="p-6">
    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
            class="fixed top-4 right-4 z-50 bg-green-600 text-white px-4 py-2 rounded shadow">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="update" class="space-y-6 p-6 bg-white rounded shadow-md">
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-md">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input label="First Name" wire:model="first_name" id="first_name" required />
            <x-input label="Last Name" wire:model="last_name" id="last_name" required />
            <x-input label="Age" wire:model="age" id="age" type="number" />
            <x-input label="NID" wire:model="nid" id="nid" />

            <div>
                <label class="block text-sm font-medium text-gray-600">Sex</label>
                <select wire:model="sex"
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-500 bg-white text-gray-900">
                    <option value="">-- Select --</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600">Material Status</label>
                <select wire:model="material_status"
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-500 bg-white text-gray-900">
                    <option value="">-- Select --</option>
                    <option value="single">Single</option>
                    <option value="married">Married</option>
                    <option value="divorced">Divorced</option>
                    <option value="widowed">Widowed</option>
                </select>
            </div>

            <x-input label="Husband Name" wire:model="husband_name" id="husband_name" />
            <x-input label="Father Name" wire:model="father_name" id="father_name" />
            <x-input label="Phone Number" wire:model="phone_number" id="phone_number" required />
            <x-input label="Secondary Phone" wire:model="secondary_phone_number" id="secondary_phone_number" />
            <x-input label="Address" wire:model="address" id="address" />
            <x-input label="Secondary Address" wire:model="secondary_address" id="secondary_address" />
            <x-input label="Email" wire:model="email" id="email" type="email" />
            <x-input label="Interducer" wire:model="interducer" id="interducer" />

            <div>
                <label class="block text-sm font-medium text-gray-600">Profile Image</label>
                <input type="file" wire:model="profile_image"
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 bg-white text-gray-900" />
                @if ($profile_image)
                    <img src="{{ $profile_image->temporaryUrl() }}" class="mt-2 h-20 w-20 object-cover rounded-full border" />
                @elseif ($current_profile_image)
                    <img src="{{ asset('storage/' . $current_profile_image) }}" class="mt-2 h-20 w-20 object-cover rounded-full border" />
                @endif
            </div>
        </div>

        <div class="flex justify-end gap-x-2">
            <button type="button" onclick="window.history.back()"
                    class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">
                    Cancel
                </button>
            <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition" type="submit">
                Update Patient
            </button>
        </div>
    </form>
</div>
