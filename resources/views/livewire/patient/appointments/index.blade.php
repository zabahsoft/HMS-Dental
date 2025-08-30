<div class="px-6 py-4 bg-white rounded-md">
    <!-- Header and Actions -->
    <div class="flex flex-col items-start justify-between gap-4 py-3 mb-6 border-b md:flex-row md:items-center">
        <h3 class="text-2xl font-semibold text-gray-900">{{ __('appointments.title') }}</h3>

        <div class="flex flex-col w-full gap-3 md:flex-row md:w-auto">
            <!-- Add Appointment Button -->
            <button wire:click="createAppointment"
                class="flex items-center gap-2 px-4 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700 whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-calendar2-plus" viewBox="0 0 16 16">
                    <path d="M3.5 0a.5.5 ..."></path>
                    <path d="M2.5 4a.5.5 ..."></path>
                </svg> {{ __('appointments.add_appointment') }}
            </button>
        </div>
    </div>

    <!-- Filters -->
    <div class="grid grid-cols-1 gap-4 mb-6 text-sm md:grid-cols-4">
        <!-- Search -->
        <div>
            <label for="search" class="block mb-1 text-sm font-medium text-gray-700">{{ __('appointments.search') }}</label>
            <div class="relative flex-grow md:w-64">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="fill-gray-500" viewBox="0 0 16 16">
                        <path d="M11.742 10.344..."></path>
                    </svg>
                </div>
                <input wire:model.debounce.300ms="search" type="text"
                    class="block w-full py-2 pl-10 pr-3 text-sm border border-gray-300 rounded-lg"
                    placeholder="{{ __('appointments.search_placeholder') }}">
            </div>
        </div>

        <!-- Status Filter -->
        <div>
            <label for="statusFilter" class="block mb-1 text-sm font-medium text-gray-700">{{ __('appointments.status') }}</label>
            <select wire:model.live="statusFilter" id="statusFilter" class="w-full px-3 py-2 text-sm border rounded-lg">
                <option value="">{{ __('appointments.all_statuses') }}</option>
                @foreach ($statuses as $status)
                <option value="{{ $status }}">{{ Str::headline($status) }}</option>
                @endforeach
            </select>
        </div>

        <!-- Date Range Filter -->
        <div x-data x-init="flatpickr($refs.input, {
            mode: 'range',
            dateFormat: 'Y-m-d',
            onChange: function(selectedDates, dateStr) {
                @this.set('dateRange', dateStr);
            }
        })">
            <label for="dateRange" class="block mb-1 text-sm font-medium text-gray-700">{{ __('appointments.date_range') }}</label>
            <input x-ref="input" type="text" id="dateRange" class="w-full px-3 py-2 text-sm border rounded-lg"
                placeholder="YYYY-MM-DD to YYYY-MM-DD">
        </div>

        <!-- Reset Filters -->
        <div class="flex items-end">
            <button wire:click="resetFilters"
                class="w-full px-4 py-2 text-gray-800 bg-gray-200 rounded-lg hover:bg-gray-300">
                {{ __('appointments.reset_filters') }}
            </button>
        </div>
    </div>

    <!-- Appointments Table -->
    <div class="overflow-hidden bg-white rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-6 py-3">{{ __('appointments.date_time') }}</th>
                    <th class="px-6 py-3">{{ __('appointments.status') }}</th>
                    <th class="px-6 py-3">{{ __('appointments.document') }}</th>
                    <th class="px-6 py-3">{{ __('appointments.description') }}</th>
                    <th class="px-6 py-3">{{ __('appointments.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-gray-50">
                @forelse ($appointments as $appointment)
                <tr>
                    <td class="px-6 py-4">
                        @php
                        $start = $appointment->start ? \Carbon\Carbon::parse($appointment->start) : null;
                        $end = $appointment->end ? \Carbon\Carbon::parse($appointment->end) : null;
                        @endphp

                        @if($start && $end)
                        <div class="font-medium">
                            {{ $start->format('M d, Y') }}
                            @if(!$start->isSameDay($end))
                            - {{ $end->format('M d, Y') }}
                            @endif
                        </div>
                        <div class="text-sm text-gray-500">
                            {{ $start->format('h:i A') }} - {{ $end->format('h:i A') }}
                        </div>
                        @else
                        <span class="text-gray-400 text-sm">No date set</span>
                        @endif
                    </td>



                    <!-- Status -->
                    <td class="px-6 py-4">
                        <select wire:change="updateStatus({{ $appointment->id }}, $event.target.value)"
                            @class([ 'px-2 w-24 py-1 text-xs rounded-full' , 'bg-blue-100 text-blue-800'=> $appointment->status === 'absent',
                            'bg-green-100 text-green-800' => $appointment->status === 'attended',
                            'bg-red-100 text-red-800' => $appointment->status === 'canceled',
                            ])>
                            @foreach ($statuses as $status)
                            <option class="bg-white" value="{{ $status }}"
                                {{ $appointment->status === $status ? 'selected' : '' }}>
                                {{ Str::headline($status) }}
                            </option>
                            @endforeach
                        </select>
                    </td>

                    <!-- Document -->
                    <td class="px-6 py-4">
                        @if ($appointment->document)
                        {{ Str::headline($appointment->document->type) }}
                        @else
                        <span class="text-sm text-gray-500">{{ __('appointments.no_document') }}</span>
                        @endif
                    </td>

                    <!-- Description -->
                    <td class="px-6 py-4">
                        {{ $appointment->description ?? __('appointments.no_description') }}
                    </td>

                    <!-- Actions -->
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center gap-2">
                            <button wire:click="editAppointment({{ $appointment->id }})"
                                class="text-blue-600 hover:text-blue-900">
                                ✏️
                            </button>
                            <button wire:click="confirmDelete({{ $appointment->id }})"
                                class="text-red-600 hover:text-red-900">
                                🗑️
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                        {{ __('appointments.no_appointments') }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $appointments->links() }}
    </div>

    <!-- Appointment Modal -->
    @if ($showAppointmentModal)
    <div class="fixed inset-0 z-50 px-4 py-6 overflow-y-auto sm:px-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75" wire:click="$set('showAppointmentModal', false)"></div>
        <div class="mx-auto sm:w-full relative sm:max-w-lg">
            <div class="overflow-hidden bg-white rounded-lg shadow-xl">
                <div class="flex items-center justify-between px-6 py-4 border-b">
                    <h3 class="text-lg font-medium text-gray-900">
                        {{ $editingAppointment ? __('appointments.edit') : __('appointments.create') }}
                    </h3>
                    <button wire:click="$set('showAppointmentModal', false)" class="text-gray-400">✖</button>
                </div>

                <form wire:submit.prevent="saveAppointment">
                    <div class="px-6 py-4 space-y-6">
                        <!-- Date & Time -->
                        <div>
                            <label class="block mb-1">{{ __('appointments.start') }}</label>
                            <input type="datetime-local" wire:model="appointmentForm.start" required
                                class="w-full px-3 py-2 border rounded-lg">
                            @error('appointmentForm.start') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block mb-1">{{ __('appointments.end') }}</label>
                            <input type="datetime-local" wire:model="appointmentForm.end" required
                                class="w-full px-3 py-2 border rounded-lg">
                            @error('appointmentForm.end') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>


                        <!-- Status -->
                        <div>
                            <label class="block mb-1">{{ __('appointments.status_label') }}</label>
                            <select wire:model="appointmentForm.status" required class="w-full px-3 py-2 border rounded-lg">
                                @foreach ($statuses as $status)
                                <option value="{{ $status }}">{{ Str::headline($status) }}</option>
                                @endforeach
                            </select>
                            @error('appointmentForm.status') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <!-- Document -->
                        <div>
                            <label class="block mb-1">{{ __('appointments.document_label') }}</label>
                            <select wire:model="appointmentForm.document_id" class="w-full px-3 py-2 border rounded-lg">
                                <option value="">{{ __('appointments.document_placeholder') }}</option>
                                @foreach ($patientDocuments as $document)
                                <option value="{{ $document->id }}">{{ Str::headline($document->type) }} - {{ $document->created_at->format('M d, Y') }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block mb-1">{{ __('appointments.description_label') }}</label>
                            <textarea wire:model="appointmentForm.description" rows="3"
                                class="w-full px-3 py-2 border rounded-lg"></textarea>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="flex justify-end px-6 py-4 space-x-3 border-t bg-gray-50">
                        <button type="button" wire:click="$set('showAppointmentModal', false)"
                            class="px-4 py-2 bg-gray-200 rounded-lg">
                            {{ __('appointments.cancel') }}
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                            {{ $editingAppointment ? __('appointments.update') : __('appointments.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Delete Confirmation -->
    @if ($confirmingDeletion)
    <div class="fixed inset-0 z-50 px-4 py-6 overflow-y-auto sm:px-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75" wire:click="cancelDelete"></div>
        <div class="mx-auto sm:w-full sm:max-w-md">
            <div class="overflow-hidden bg-white rounded-lg shadow-xl">
                <div class="px-6 py-4">
                    <h3 class="mb-2 text-lg font-medium">{{ __('appointments.delete_title') }}</h3>
                    <p class="text-sm text-gray-600">{{ __('appointments.delete_confirm') }}</p>
                </div>
                <div class="flex justify-end px-6 py-4 space-x-3 border-t bg-gray-50">
                    <button wire:click="cancelDelete" class="px-4 py-2 bg-gray-200 rounded-lg">
                        {{ __('appointments.cancel') }}
                    </button>
                    <button wire:click="deleteAppointment" class="px-4 py-2 text-white bg-red-600 rounded-lg">
                        {{ __('appointments.delete') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>