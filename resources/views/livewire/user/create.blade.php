
<div>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Add User') }}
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

    <h3 class="text-xl pb-3 text-center font-bold">Create New User</h3>
    
    <form wire:submit.prevent="save" class="space-y-6 bg-gray-100 border p-6 rounded ">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
               
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" wire:model="name" id="name"
                    class="w-full rounded border-gray-300 bg-white text-gray-900" />
                @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="last_name" class="block text-sm font-medium text-gray-700">Last Name</label>
                <input type="text" wire:model="last_name" id="last_name"
                    class="w-full rounded border-gray-300 bg-white text-gray-900" />
            </div>

              <div>
                <label for="father_name" class="block text-sm font-medium text-gray-700">Father Name</label>
                <input type="text" wire:model="father_name" id="father_name"
                    class="w-full rounded border-gray-300 bg-white text-gray-900" />
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" wire:model="email" id="email"
                    class="w-full rounded border-gray-300 bg-white text-gray-900" />
                @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
            

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" wire:model="password" id="password"
                    class="w-full rounded border-gray-300 bg-white text-gray-900" />
                @error('password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                <input type="text" wire:model="phone" id="phone"
                    class="w-full rounded border-gray-300 bg-white text-gray-900" />
            </div>

            <div>
                <label for="secondary_phone" class="block text-sm font-medium text-gray-700">Secondary Phone</label>
                <input type="text" wire:model="secondary_phone" id="secondary_phone"
                    class="w-full rounded border-gray-300 bg-white text-gray-900" />
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                <input type="text" wire:model="address" id="address"
                    class="w-full rounded border-gray-300 bg-white text-gray-900" />
            </div>

            <div>
                <label for="secondary_address" class="block text-sm font-medium text-gray-700">Secondary Address</label>
                <input type="text" wire:model="secondary_address" id="secondary_address"
                    class="w-full rounded border-gray-300 bg-white text-gray-900" />
            </div>

            <div>
                <label for="birth_year" class="block text-sm font-medium text-gray-700">Birth Year</label>
                <input type="number" wire:model="birth_year" id="birth_year"
                    class="w-full rounded border-gray-300 bg-white text-gray-900" />
            </div>

            <div>
                <label for="profile_image" class="block text-sm font-medium text-gray-700">Profile Image</label>

                <input type="file" wire:model="profile_image" id="profile_image"
                    class="w-full rounded border-gray-300 p-1 bg-white text-gray-900" />

                @error('profile_image') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror

               
            </div>
            @if ($profile_image)
                <div class="mt-2">
                    <img src="{{ $profile_image->temporaryUrl() }}" class="h-20 w-20 object-cover bg-white rounded-full border" />
                </div>
                @endif

                <div>
                <label for="file" class="block text-sm font-medium text-gray-700">Profile Image</label>

                <input type="file" wire:model="file" id="file"
                    class="w-full rounded border-gray-300 p-1 bg-white text-gray-900" />

                @error('file') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror

               
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Create User</button>
        </div>
    </form>
</div>
</div>