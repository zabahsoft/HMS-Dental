<div class="px-5 py-4 mx-auto max-w-7xl sm:px-0">
    <!-- Success Message -->
    @if (session()->has('success'))
    <div class="p-4 mb-6 text-green-700 border-l-4 border-green-500 bg-green-50">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <p class="font-medium">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    <!-- Prescription List -->
    @if (!$showForm)
    <div class="mb-6 bg-white rounded-lg shadow">
        <div class="flex items-center justify-between px-4 py-5 border-b border-gray-200 sm:px-6">
            <h3 class="text-xl font-medium leading-6 text-gray-900">{{ __('prescription.prescriptions') }}</h3>
            <div class="flex gap-x-3">
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="{{ __('prescription.search_placeholder') }}"
                    class="px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <button
                    wire:click="showCreateForm"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg class="w-5 h-5 mx-2 " fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    {{ __('prescription.new_prescription') }}
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider ltr:text-left rtl:text-right text-gray-500 uppercase">{{ __('prescription.document') }}</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider ltr:text-left rtl:text-right text-gray-500 uppercase">{{ __('prescription.medications_note') }}</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider ltr:text-left rtl:text-right text-gray-500 uppercase">{{ __('prescription.created') }}</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider ltr:text-left rtl:text-right text-gray-500 uppercase">{{ __('prescription.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($prescriptions as $prescription)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $prescription->document->type ?? 'N/A' }}</div>
                            <div class="text-sm text-gray-500">ID: {{ $prescription->document->id ?? __('prescription.no_prescriptions') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ Str::limit($prescription->note,50) }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                            {{ $prescription->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                            <a
                                href="{{ route('patient.prescription.print', ['patient' => $patient->id, 'prescription' => $prescription->id]) }}"
                                target="_blank"
                                class="mr-3 text-purple-600 hover:text-purple-900">{{ __('prescription.print') }}</a>
                            <button
                                wire:click="edit({{ $prescription->id }})"
                                class="mr-3 text-blue-600 hover:text-blue-900">{{ __('prescription.edit') }}</button>
                            <button
                                wire:click="confirmDelete({{ $prescription->id }})"
                                class="text-red-600 hover:text-red-900">{{ __('prescription.delete') }}</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-sm text-center text-gray-500">
                            {{ __('prescription.no_prescriptions') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 bg-gray-50 sm:px-6">
            {{ $prescriptions->links() }}
        </div>
    </div>
    @endif

    <!-- Create/Edit Prescription Form -->
    @if ($showForm)
    <div class="p-6 mb-6 bg-white rounded-lg shadow">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-medium text-gray-900">
                {{ $editingPrescription ? __('prescription.form_title_edit') : __('prescription.form_title_create') }}
            </h3>
            <button wire:click="closeForm" class="text-gray-400 hover:text-gray-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form wire:submit.prevent="{{ $editingPrescription ? 'update' : 'store' }}" class="space-y-6">
            <!-- Main Prescription Details -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label>{{ __('prescription.select_document') }}</label>
                    <select wire:model="document_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="">{{ __('prescription.select_document') }}</option>
                        @forelse ($documents as $document)
                        <option value="{{ $document->id }}">
                            {{ $document->type }} - {{ $document->created_at->format('m/d/Y') }}
                        </option>
                        @empty
                        <option value="">{{ __('prescription.no_prescriptions') }}</option>
                        @endforelse
                    </select>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('prescription.notes') }}</label>
                    <textarea
                        wire:model="note"
                        rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        placeholder="{{ __('prescription.additional_notes_placeholder') }}"></textarea>
                    @error('note') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Prescription Items Section -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-900">{{ __('prescription.prescription_items') }}</h3>
                    <button
                        type="button"
                        wire:click="addItem"
                        class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="-ml-0.5 mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        {{ __('prescription.add_medication') }}
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-3 text-xs font-medium tracking-wider ltr:text-left  rtl:text-right text-gray-500 uppercase">{{ __('prescription.medication') }}</th>
                                <th class="px-3 py-3 text-xs font-medium tracking-wider ltr:text-left  rtl:text-right text-gray-500 uppercase">{{ __('prescription.dosage') }}</th>
                                <th class="px-3 py-3 text-xs font-medium tracking-wider ltr:text-left rtl:text-right text-gray-500 uppercase">{{ __('prescription.quantity') }}</th>
                                <th class="px-3 py-3 text-xs font-medium tracking-wider ltr:text-left  rtl:text-right text-gray-500 uppercase">{{ __('prescription.frequency') }}</th>
                                <th class="px-3 py-3 text-xs font-medium tracking-wider ltr:text-left rtl:text-right text-gray-500 uppercase">{{ __('prescription.duration') }}</th>
                                <th class="px-3 py-3 text-xs font-medium tracking-wider ltr:text-left  rtl:text-right text-gray-500 uppercase">{{ __('prescription.instructions') }}</th>
                                <th class="px-3 py-3 text-xs font-medium tracking-wider ltr:text-left  rtl:text-right text-gray-500 uppercase"></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($items as $index => $item)
                            <tr>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <input wire:model="items.{{ $index }}.medication_name" type="text" placeholder="{{ __('prescription.medication') }}" class="w-full px-2 py-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    @error("items.{$index}.medication_name") <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <select wire:model="items.{{ $index }}.duration"
                                        class="w-full px-2 py-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">{{ __('prescription.select_form') }}</option>
                                        <option value="tablet">{{ __('prescription.form.tablet') }}</option>
                                        <option value="capsule">{{ __('prescription.form.capsule') }}</option>
                                        <option value="injection">{{ __('prescription.form.injection') }}</option>
                                        <option value="syrup">{{ __('prescription.form.syrup') }}</option>
                                        <option value="ointment">{{ __('prescription.form.ointment') }}</option>
                                        <option value="drop">{{ __('prescription.form.drop') }}</option>
                                        <option value="inhaler">{{ __('prescription.form.inhaler') }}</option>
                                    </select>
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <input wire:model="items.{{ $index }}.dosage" type="text" placeholder="{{ __('prescription.dosage') }}" class="w-full px-2 py-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    @error("items.{$index}.dosage") <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <input wire:model="items.{{ $index }}.quantity" type="text" placeholder="{{ __('prescription.quantity') }}" class="w-full px-2 py-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <input wire:model="items.{{ $index }}.frequency" type="text" placeholder="{{ __('prescription.frequency') }}" class="w-full px-2 py-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    @error("items.{$index}.frequency") <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </td>

                                <td class="px-3 py-2 whitespace-nowrap">
                                    <input wire:model="items.{{ $index }}.instructions" type="text" placeholder="{{ __('prescription.instructions') }}" class="w-full px-2 py-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                </td>
                                <td class="px-3 py-2 text-sm font-medium text-right whitespace-nowrap">
                                    @if(count($items) > 1)
                                    <button type="button" wire:click="removeItem({{ $index }})" class="text-red-600 hover:text-red-900">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end pt-4 gap-x-3 border-t border-gray-200">
                <button type="button" wire:click="closeForm" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    {{ __('prescription.cancel') }}
                </button>
                <button type="submit" wire:loading.attr="disabled" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    <svg wire:loading wire:target="store,update" class="w-4 h-4 mx-2 -ml-1 text-white animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    {{ $editingPrescription ? __('prescription.update') : __('prescription.save') }}
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- Delete Confirmation Modal -->
    @if ($confirmingDelete)
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
            <div class="inline-block overflow-hidden ltr:text-left rtl:text-right align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="px-4 pt-5 pb-4 bg-white sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 mx-auto bg-red-100 rounded-full sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:ltr:text-left rtl:text-right">
                            <h3 class="text-lg font-medium leading-6 text-gray-900">{{ __('prescription.delete_prescription') }}</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">{{ __('prescription.delete_confirmation') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-4 py-3 bg-gray-50 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button wire:click="deletePrescription" type="button" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-red-600 border border-transparent rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                        {{ __('prescription.delete') }}
                    </button>
                    <button wire:click="$set('confirmingDelete', null)" type="button" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        {{ __('prescription.cancel') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>