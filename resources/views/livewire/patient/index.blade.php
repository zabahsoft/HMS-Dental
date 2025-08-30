
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Patients') }}
    </h2>
</x-slot>

<div class="p-6">
    <!-- Header and Add Button -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Patients Management</h2>
        <a href="{{route('patients.create')}}" 
           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
            <x-icon name="user-plus" class="w-5 h-5" />
            Add Patient
        </a>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 ">
           
             <div>
                  <input type="text" wire:model.live="idSearch" 
                       placeholder="Search patients ID ..." 
                       class="w-full px-4 py-2 text-sm border rounded-lg border-gray-300">
           
       
             </div>
              <div class="col-span-1  gap-1">
                   <input type="text" wire:model.live="search" 
                       placeholder="Search patients..." 
                       class="w-full px-4 py-2 text-sm border rounded-lg border-gray-300">
             </div>

            <div>
                <select wire:model.live="filters.sex" class="w-full text-sm px-4 py-2 border rounded-lg border-gray-300">
                    <option value="">All Genders</option>
                    @foreach($sexOptions as $option)
                    <option value="{{ $option }}">{{ ucfirst($option) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select wire:model.live="filters.material_status" class="w-full text-sm px-4 py-2 border rounded-lg border-gray-300">
                    <option value="">All Statuses</option>
                    @foreach($materialStatuses as $status)
                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select wire:model.live="filters.age_range" class="w-full text-sm px-4 py-2 border rounded-lg border-gray-300">
                    <option value="">All Ages</option>
                    @foreach($ageRanges as $range)
                    <option value="{{ $range }}">{{ $range }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button wire:click="resetFilters" 
                        class="w-full px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 border-gray-300">
                    Reset Filters
                </button>
            </div>
        </div>
    </div>

    <!-- Patients Table -->
    <div class="bg-white rounded-lg shadow overflow-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Medical Info</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($patients as $patient)
                <tr class="hover:bg-gray-50">
                    <td class="px-2 py-3 text-center">{{$patient->id}}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="flex-shrink-0 h-10 w-10">
                                <img class="h-10 w-10 rounded-full object-cover" 
                                     src="{{ $patient->profile ? asset('storage/'.$patient->profile) : asset('images/default-profile.png') }}" 
                                     alt="{{ $patient->full_name }}">
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">{{ $patient->first_name }} {{ $patient->last_name }}</div>
                                <div class="text-sm text-gray-500">
                                    {{ ucfirst($patient->sex) }} • {{ $patient->age ? $patient->age.' years' : 'Age not specified' }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-gray-900">{{ $patient->phone_number }}</div>
                        <div class="text-sm text-gray-500">{{ $patient->email ?? 'No email' }}</div>
                    </td>
                    <td class="px-6 py-4">
                        @if($patient->medicalInfo)
                        <div class="flex flex-wrap gap-1">
                            <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">
                                {{ $patient->medicalInfo->blood_type ?? 'No blood type' }}
                            </span>
                            @if($patient->medicalInfo->allergies)
                            <span class="px-2 py-1 text-xs bg-red-100 text-red-800 rounded-full">
                                Allergies
                            </span>
                            @endif
                        </div>
                        @else
                        <span class="text-sm text-gray-500">No medical info</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('patients.show', $patient) }}" 
                               class="text-blue-600 hover:text-blue-900 flex items-center gap-1">
                                <x-icon name="eye" class="w-4 h-4" /> View
                            </a>
                            <a href="{{ route('patients.edit', $patient) }}" 
                               class="text-green-600 hover:text-green-900 flex items-center gap-1">
                                <x-icon name="pencil" class="w-4 h-4" /> Edit
                            </a>
                            <button wire:click="confirmDelete({{ $patient->id }})" 
                                    class="text-red-600 hover:text-red-900 flex items-center gap-1">
                                <x-icon name="trash-2" class="w-4 h-4" /> Delete
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">No patients found</td>
                </tr>
                @endforelse
               
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $patients->links() }}
    </div>
</div>