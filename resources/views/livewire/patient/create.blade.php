<x-slot name="header">
    <h2 class="text-xl font-semibold leading-tight text-gray-800">
        {{ __('patient.add_new_patient') }}
    </h2>
</x-slot>

<div class="p-6">
    <!-- Success Message -->
    @if (session()->has('success'))
    <div x-data="{ show: true }" x-show="show"
        x-init="setTimeout(() => show = false, 4000)"
        class="fixed z-50 px-4 py-2 text-white bg-green-600 rounded shadow top-4 right-4">
        {{ session('success') }}
    </div>
    @endif

    <form wire:submit.prevent="save" enctype="multipart/form-data" class="p-6 space-y-6 bg-white rounded shadow-md">
        <!-- Validation Errors -->
        @if ($errors->any())
        <div class="p-4 mb-4 text-red-700 bg-red-100 rounded-md">
            <ul class="text-sm list-disc list-inside">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="flex items-center gap-x-1">
                <label for="first_name" class="block w-32 text-sm font-medium text-gray-700 whitespace-nowrap">{{ __('patient.first_name') }}:</label>
                <input wire:model="first_name" id="first_name" type="text" required
                    class="block w-full mt-1 text-gray-900 bg-white border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="{{ __('patient.first_name') }}" />
            </div>

            <div class="flex items-center gap-x-1">
                <label for="last_name" class="block w-32 text-sm font-medium text-gray-700 whitespace-nowrap">{{ __('patient.last_name') }}:</label>
                <input wire:model="last_name" id="last_name" type="text" required
                    class="block w-full mt-1 text-gray-900 bg-white border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="{{ __('patient.last_name') }}" />
            </div>

            <div class="flex items-center gap-x-1">
                <label for="age" class="block w-32 text-sm font-medium text-gray-700 whitespace-nowrap">{{ __('patient.age') }}:</label>
                <input wire:model="age" id="age" type="number"
                    class="block w-full mt-1 text-gray-900 bg-white border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="{{ __('patient.age') }}" />
            </div>

            <div class="flex items-center gap-x-1">
                <label for="nid" class="block w-32 text-sm font-medium text-gray-700 whitespace-nowrap">{{ __('patient.nid') }}:</label>
                <input wire:model="nid" id="nid" type="text"
                    class="block w-full mt-1 text-gray-900 bg-white border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="{{ __('patient.nid') }}" />
            </div>

            <div class="flex items-center gap-x-1">
                <label for="sex" class="block w-32 text-sm font-medium text-gray-700 whitespace-nowrap">{{ __('patient.sex') }}:</label>
                <select wire:model="sex" id="sex"
                    class="block w-full mt-1 text-gray-900 bg-white border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    <option value="">-- {{ __('patient.sex') }} --</option>
                    <option value="male">{{ __('patient.male') }}</option>
                    <option value="female">{{ __('patient.female') }}</option>
                </select>
            </div>

            <div class="flex items-center gap-x-1">
                <label for="material_status" class="block w-32 text-sm font-medium text-gray-700 whitespace-nowrap">{{ __('patient.marital_status') }}:</label>
                <select wire:model="material_status" id="material_status"
                    class="block w-full mt-1 text-gray-900 bg-white border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    <option value="">-- {{ __('patient.marital_status') }} --</option>
                    <option value="single">{{ __('patient.single') }}</option>
                    <option value="married">{{ __('patient.married') }}</option>
                    <option value="divorced">{{ __('patient.divorced') }}</option>
                    <option value="widowed">{{ __('patient.widowed') }}</option>
                </select>
            </div>

            <div class="flex items-center gap-x-1">
                <label for="husband_name" class="block w-32 text-sm font-medium text-gray-700 whitespace-nowrap">{{ __('patient.husband_name') }}:</label>
                <input wire:model="husband_name" id="husband_name" type="text"
                    class="block w-full mt-1 text-gray-900 bg-white border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="{{ __('patient.husband_name') }}" />
            </div>

            <div class="flex items-center gap-x-1">
                <label for="father_name" class="block w-32 text-sm font-medium text-gray-700 whitespace-nowrap">{{ __('patient.father_name') }}:</label>
                <input wire:model="father_name" id="father_name" type="text"
                    class="block w-full mt-1 text-gray-900 bg-white border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="{{ __('patient.father_name') }}" />
            </div>

            <div class="flex items-center gap-x-1">
                <label for="phone_number" class="block w-32 text-sm font-medium text-gray-700 whitespace-nowrap">{{ __('patient.phone_number') }}:</label>
                <input wire:model="phone_number" id="phone_number" type="text" required
                    class="block w-full mt-1 text-gray-900 bg-white border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="{{ __('patient.phone_number') }}" />
            </div>

            <div class="flex items-center gap-x-1">
                <label for="secondary_phone_number" class="block w-32 text-sm font-medium text-gray-700 whitespace-nowrap">{{ __('patient.secondary_phone_number') }}:</label>
                <input wire:model="secondary_phone_number" id="secondary_phone_number" type="text"
                    class="block w-full mt-1 text-gray-900 bg-white border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="{{ __('patient.secondary_phone_number') }}" />
            </div>

            <div class="flex items-center gap-x-1">
                <label for="address" class="block w-32 text-sm font-medium text-gray-700 whitespace-nowrap">{{ __('patient.address') }}:</label>
                <input wire:model="address" id="address" type="text"
                    class="block w-full mt-1 text-gray-900 bg-white border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="{{ __('patient.address') }}" />
            </div>

            <div class="flex items-center gap-x-1">
                <label for="secondary_address" class="block w-32 text-sm font-medium text-gray-700 whitespace-nowrap">{{ __('patient.secondary_address') }}:</label>
                <input wire:model="secondary_address" id="secondary_address" type="text"
                    class="block w-full mt-1 text-gray-900 bg-white border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="{{ __('patient.secondary_address') }}" />
            </div>

            <div class="flex items-center gap-x-1">
                <label for="email" class="block w-32 text-sm font-medium text-gray-700 whitespace-nowrap">{{ __('patient.email') }}:</label>
                <input wire:model="email" id="email" type="email"
                    class="block w-full mt-1 text-gray-900 bg-white border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="{{ __('patient.email') }}" />
            </div>

            <div class="flex items-center gap-x-1">
                <label for="interducer" class="block w-32 text-sm font-medium text-gray-700 whitespace-nowrap">{{ __('patient.interducer') }}:</label>
                <input wire:model="interducer" id="interducer" type="text"
                    class="block w-full mt-1 text-gray-900 bg-white border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="{{ __('patient.interducer') }}" />
            </div>

            <div class="col-span-1">
                <label for="profile" class="block text-sm font-medium text-gray-700">{{ __('patient.profile_image') }}</label>
                <input wire:model="profile" id="profile" type="file"
                    class="block w-full mt-1 text-sm text-gray-500 border border-gray-200 file:mr-4 file:py-2 file:px-4 file:border file:rounded-md file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                @if ($profile)
                    <div class="mt-2">
                        <img src="{{ $profile->temporaryUrl() }}" alt="Preview" class="h-20 rounded shadow" />
                    </div>
                @endif
            </div>
        </div>

        <div class="flex justify-end gap-x-2">
            <button type="button" onclick="window.history.back()"
                class="px-4 py-2 text-gray-800 bg-gray-200 rounded-lg hover:bg-gray-300">
                {{ __('patient.cancel') }}
            </button>
            <button class="px-2 py-1 text-white bg-blue-500 rounded" type="submit">
                {{ __('patient.save') }}
            </button>
        </div>
    </form>
</div>
