@php
    $isRtl = app()->getLocale() === 'fa';
@endphp

<x-slot name="header">
    <h2 class="text-xl font-semibold leading-tight text-gray-800">
        {{ __('departments.header') }}
    </h2>
</x-slot>

<div class="{{ $isRtl ? 'rtl' : 'ltr' }} container mx-auto px-4 sm:px-6 bg-white lg:px-8 py-4">
    <div class="flex flex-col items-start justify-between gap-4 py-3 mb-6 border-b md:flex-row md:items-center">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('departments.title') }}</h1>
        <div class="flex items-center space-x-2 {{ $isRtl ? 'space-x-reverse' : '' }}">
            <button wire:click="CreateDepartment" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white rounded-md bg-cyan-600 hover:bg-cyan-700">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 4v16m8-8H4" />
                </svg>
                {{ __('departments.add') }}
            </button>
        </div>
    </div>

    @if ($showFormModal)
    <div
        class="flex items-center justify-center w-full my-3 overflow-hidden transition-all duration-300 transform -translate-y-4 border rounded-lg shadow opacity-0 bg-gray-50"
        x-data="{ show: false }"
        x-init="setTimeout(() => show = true, 10)"
        :class="show ? 'scale-100 opacity-100 -translate-y-0 pointer-events-auto' : ''"
        @keydown.escape.window="$wire.set('showFormModal', false)"
        @click.away="$wire.set('showFormModal', false)">
        <div class="w-full mx-auto">
            <div class="flex items-center justify-between px-6 py-3 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">
                    {{ $editingId ? __('departments.edit') : __('departments.create') }}
                </h3>
            </div>
            <form wire:submit.prevent="save" class="p-6 space-y-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="department-name" class="block text-sm font-medium text-gray-700">{{ __('departments.name') }} *</label>
                        <input type="text" id="department-name" wire:model="departmentForm.name" placeholder="{{ __('departments.name_placeholder') }}"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-right:{{ $isRtl ? 'rtl' : 'ltr' }}">
                        @error('departmentForm.name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="department-description" class="block text-sm font-medium text-gray-700">{{ __('departments.description') }}</label>
                        <textarea id="department-description" wire:model="departmentForm.description" rows="2" placeholder="{{ __('departments.description_placeholder') }}"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-right:{{ $isRtl ? 'rtl' : 'ltr' }}"></textarea>
                        @error('departmentForm.description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="flex justify-end space-x-3 {{ $isRtl ? 'space-x-reverse' : '' }}">
                    <button type="button" @click="$wire.set('showFormModal', false)"
                        class="px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase bg-red-400 border border-gray-300 rounded-md shadow-sm hover:bg-red-500">
                        {{ __('departments.cancel') }}
                    </button>
                    <button type="submit" wire:loading.attr="disabled"
                        class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">
                        <svg wire:loading wire:target="save" class="w-4 h-4 mr-2 -ml-1 text-white animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        {{ __('departments.save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Table and search -->
    <div class="overflow-hidden border rounded-lg shadow bg-gray-50">
        <div class="flex flex-col items-center justify-between p-4 border-b md:flex-row">
            <select wire:model.live="perPage" class="px-2 py-2 text-sm border border-gray-300 rounded-md w-28">
                <option value="1">5 {{ __('departments.per_page') }}</option>
                <option value="10">10 {{ __('departments.per_page') }}</option>
                <option value="25">25 {{ __('departments.per_page') }}</option>
            </select>
            <div class="relative flex shadow-sm w-72">
                <input type="text" wire:model.live="search" autocomplete="search" placeholder="{{ __('departments.search_placeholder') }}"
                    class="px-4 py-2 relative w-full outline-none border bg-white top-1 border-gray-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500 text-right:{{ $isRtl ? 'rtl' : 'ltr' }}" />
                <span class="absolute right-2 top-3">
                    <svg class="w-6 h-6 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                    </svg>
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">{{ __('departments.id') }}</th>
                        <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase cursor-pointer" wire:click="sortBy('name')">{{ __('departments.name') }}</th>
                        <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">{{ __('departments.description') }}</th>
                        <th class="px-6 py-3 text-xs font-medium text-right text-gray-500 uppercase">{{ __('departments.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($departments as $department)
                    <tr class="@if(in_array($department->id, $selected)) bg-blue-50 @endif hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $department->id }}</td>
                        <td class="px-6 py-4">{{ $department->name }}</td>
                        <td class="px-6 py-4">{{ $department->description }}</td>
                        <td class="px-6 py-2 text-right">
                            <div class="flex justify-end space-x-2 {{ $isRtl ? 'space-x-reverse' : '' }}">
                                <a href="{{route('departments.show',$department)}}" class="px-1.5 py-1.5 bg-orange-100 text-orange-500 text-sm rounded-md hover:bg-orange-200">{{ __('departments.view') }}</a>
                                <button wire:click="editDepartment({{ $department->id }})" class="px-1.5 py-1.5 bg-blue-100 text-blue-500 text-sm rounded-md hover:bg-blue-200">{{ __('departments.edit') }}</button>
                                <button wire:click="$set('showDeleteModal', true)" class="px-1.5 py-1.5 bg-red-100 text-red-500 text-sm rounded-md hover:bg-red-200">{{ __('departments.delete') }}</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-sm text-center text-gray-500">{{ __('departments.empty') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 sm:px-6">
            {{ $departments->links() }}
        </div>
    </div>

    @if($showDeleteModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-800 bg-opacity-50">
        <div class="w-full max-w-md p-6 bg-white rounded-lg">
            <h2 class="text-lg font-semibold text-gray-900">{{ __('departments.delete_title') }}</h2>
            <p class="mb-4 text-sm text-gray-700">{{ __('departments.delete_message') }}</p>
            <div class="flex justify-end space-x-2 {{ $isRtl ? 'space-x-reverse' : '' }}">
                <button wire:click="$set('showDeleteModal', false)" class="px-4 py-2 text-sm bg-gray-100 rounded hover:bg-gray-200">{{ __('departments.cancel') }}</button>
                <button wire:click="deleteDepartments({{$department}})" class="px-4 py-2 text-sm text-white bg-red-600 rounded hover:bg-red-700">{{ __('departments.delete') }}</button>
            </div>
        </div>
    </div>
    @endif
</div>
