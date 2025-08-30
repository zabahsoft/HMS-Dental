
<div><x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Edit User') }}
    </h2>
</x-slot>

<div class="m-4 p-6 rounded-lg bg-white shadow-md flex justify-between">
<h3 class="text-2xl font-bold text-teal-500">User Management</h3>
<button onclick="window.history.back()" class="rounded px-2 py-1 bg-red-500 hover:bg-red-700 text-white">← Back</button>

</div>
<div class="p-6 m-4   bg-white rounded-lg shadow-md">
    @if (session()->has('success'))
        <div class="mb-4 px-4 py-2 bg-green-100 text-green-800 rounded-md">
            {{ session('success') }}
        </div>
    @endif
  <h3 class="text-xl pb-3 text-center font-bold">Update User ID: {{$userId}}</h3>
    

    <form wire:submit.prevent="update" class="space-y-6 bg-gray-100 border  p-6 rounded ">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            <x-input label="Name" name="name" wire:model="name" />
            <x-input label="Last Name" wire:model="last_name" />
            <x-input label="Father Name" wire:model="father_name" />
            <x-input label="Email" type="email" wire:model="email" />
            <x-input label="Password" type="password" wire:model="password" placeholder="Leave empty to keep current" />
            <x-input label="Phone" wire:model="phone" />
            <x-input label="Secondary Phone" wire:model="secondary_phone" />
            <x-input label="Address" wire:model="address" />
            <x-input label="Secondary Address" wire:model="secondary_address" />
            <x-input label="Birth Year" type="number" wire:model="birth_year" />

            <div>
                <label class="block text-sm font-medium text-gray-700 ">Profile Image</label>
                <input type="file" wire:model="profile_image"
                    class="w-full rounded border-gray-300 d bg-white  text-gray-900 " />
                @error('profile_image') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror

                @if ($profile_image)
                    <img src="{{ $profile_image->temporaryUrl() }}" class="mt-2 h-20 w-20 rounded-full object-cover">
                @elseif ($current_image)
                    <img src="{{ asset('storage/' . $current_image) }}" class="mt-2 h-20 w-20 rounded-full object-cover">
                @endif
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 ">File</label>
                <input type="file" wire:model="file"
                    class="w-full rounded border-gray-300 d bg-white  text-gray-900 " />
                @error('file') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                @if ($file instanceof \Livewire\TemporaryUploadedFile)
                    <p class="mt-2 text-sm text-gray-600">Selected file: {{ $file->getClientOriginalName() }}</p>
                @elseif ($file)
                    <a href="{{ asset('storage/' . $file) }}" class="mt-2   
                    text-blue-600 hover:underline" target="_blank">View Current File</a>
                @endif  
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Update User</button>
        </div>
    </form>
</div>
</div>
