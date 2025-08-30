<div class="px-6 py-3 bg-white">
    <!-- Header and Actions -->
    <div class="flex flex-col items-start justify-between gap-4 py-3 mb-6 border-b md:flex-row md:items-center">
        <h3 class="text-xl font-semibold text-gray-900">{{ __('documents.title') }}</h3>

        <div class="flex flex-col w-full gap-3 md:flex-row md:w-auto">
            <!-- Search -->
            <div class="relative flex-grow md:w-64">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="fill-gray-500" viewBox="0 0 16 16">
                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                    </svg>
                </div>
                <input wire:model.live="search" type="text"
                    class="block w-full py-2 pl-10 pr-3 border border-gray-300 rounded-lg"
                    placeholder="{{ __('documents.search_placeholder') }}">
            </div>

            <!-- Add Document Button -->
            <button wire:click="createDocument"
                class="flex items-center gap-2 px-4 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700 whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M8 7a.5.5 0 0 1 .5.5V9H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V10H6a.5.5 0 0 1 0-1h1.5V7.5A.5.5 0 0 1 8 7" />
                    <path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1z" />
                    <path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0z" />
                </svg> {{ __('documents.add_button') }}
            </button>
        </div>
    </div>

    @if (!$showDocumentForm)
    <!-- Documents Table -->
    <div class="overflow-auto bg-white rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-2 py-3 text-xs font-medium tracking-wider ltr:text-left rtl:text-right text-gray-500 uppercase">{{ __('documents.id') }}</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider ltr:text-left rtl:text-right text-gray-500 uppercase">{{ __('documents.type') }}</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider ltr:text-left rtl:text-right text-gray-500 uppercase">{{ __('documents.services') }}</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider ltr:text-left rtl:text-right text-gray-500 uppercase">{{ __('documents.status') }}</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider ltr:text-left rtl:text-right text-gray-500 uppercase">{{ __('documents.created') }}</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider ltr:text-left rtl:text-right text-gray-500 uppercase">{{ __('documents.ended_at') }}</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider ltr:text-left rtl:text-right text-gray-500 uppercase">{{ __('documents.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-gray-50">
                @forelse ($documents as $document)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 text-gray-600">{{ $loop->iteration }}</td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-medium text-gray-900">{{ Str::headline($document->type) }}</div>
                    </td>

                    <td class="px-6 py-4">
                        @if($document->departmentServices->count() > 0)
                        <div class="flex flex-wrap gap-1">
                            @foreach($document->departmentServices->take(3) as $service)
                            <span class="px-2 py-1 text-xs text-blue-800 bg-blue-100 rounded-full">{{ $service->name }}</span>
                            @endforeach
                            @if($document->departmentServices->count() > 3)
                            <span class="px-2 py-1 text-xs text-gray-800 bg-gray-100 rounded-full">
                                {{ __('documents.more_services', ['count' => $document->departmentServices->count() - 3]) }}
                            </span>
                            @endif
                        </div>
                        @else
                        <span class="text-sm text-gray-500">{{ __('documents.no_services') }}</span>
                        @endif
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <span @class([ 'px-2 py-1 text-xs rounded-full' , 'bg-green-100 text-green-800'=> $document->status === 'in_progress',
                            'bg-gray-100 text-gray-800' => $document->status === 'ended',
                            ])>
                            @if($document->status === 'in_progress')
                            {{ __('documents.in_progress') }}
                            @elseif($document->status === 'absent')
                            {{ __('documents.absent') }}
                            @elseif($document->status === 'ended')
                            {{ __('documents.ended') }}
                            @else
                            {{ __('documents.' . $document->status) }}
                            @endif
                        </span>
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">{{ $document->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">{{ $document->created_at->format('M d, Y') }}</td>

                    <td class="px-6 py-4 text-sm font-medium text-right whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('documents.show', $document) }}" class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" class="fill-amber-600 hover:fill-amber-800" viewBox="0 0 16 16">
                                    <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z" />
                                    <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0" />
                                </svg>
                            </a>
                            <button wire:click="editDocument({{ $document->id }})" class="text-blue-600 hover:text-blue-900">{{ __('documents.edit') }}</button>
                            <button wire:click="deleteDocument({{ $document->id }})" onclick="confirm('{{ __('documents.delete_confirm') }}') || event.stopImmediatePropagation()" class="text-red-600 hover:text-red-900">{{ __('documents.delete') }}</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">{{ __('documents.no_documents') }}</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">{{ $documents->links() }}</div>

    @else
    <!-- Document Modal -->
    <div class="mx-auto overflow-hidden text-sm transition-all transform bg-white border rounded-lg shadow-xl sm:w-full sm:max-w-6xl">
        <!-- Modal Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b bg-cyan-200">
            <h3 class="text-lg font-medium text-gray-900">
                {{ $editingDocument ? __('documents.edit_title') : __('documents.create_title') }}
            </h3>
            <button wire:click="$set('showDocumentModal', false)" class="text-gray-400 hover:text-gray-500">
                <x-icon name="x" class="w-6 h-6" />
            </button>
        </div>

        <!-- Modal Content -->
        <form wire:submit.prevent="saveDocument">
            <div class="px-6 py-4 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- Document Type -->
                    <div>
                        <label for="documentType" class="block mb-1 text-sm font-medium text-gray-700">{{ __('documents.type_field') }}</label>
                        <input wire:model="documentForm.type" id="documentType" required class="w-full px-3 py-2 border border-gray-300 rounded-lg" />


                        @error('documentForm.type') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="documentStatus" class="block mb-1 text-sm font-medium text-gray-700">{{ __('documents.status_field') }}</label>
                        <select wire:model="documentForm.status" id="documentStatus" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="in_progress">{{ __('documents.in_progress') }}</option>
                            <option value="absent">{{ __('documents.absent') }}</option>
                            <option value="ended">{{ __('documents.ended') }}</option>
                        </select>
                        @error('documentForm.status') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>

                

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-t pt-4">
                    <!-- Select Tooth -->
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Select Tooth</label>
                        <select wire:model="selectedTooth" class="w-full px-3 py-2 border rounded-lg">
                            <option value="">-- Choose a tooth --</option>

                            <optgroup label="Plan A (A1 - A8)">
                                @for($i=1; $i<=8; $i++)
                                    <option value="A{{ $i }}"> A{{ $i }}</option>
                                    @endfor
                            </optgroup>

                            <optgroup label="Plan B (B1 - B8)">
                                @for($i=1; $i<=8; $i++)
                                    <option value="B{{ $i }}"> B{{ $i }}</option>
                                    @endfor
                            </optgroup>

                            <optgroup label="Plan C (C1 - C8)">
                                @for($i=1; $i<=8; $i++)
                                    <option value="C{{ $i }}"> C{{ $i }}</option>
                                    @endfor
                            </optgroup>

                            <optgroup label="Plan D (D1 - D8)">
                                @for($i=1; $i<=8; $i++)
                                    <option value="D{{ $i }}"> D{{ $i }}</option>
                                    @endfor
                            </optgroup>
                        </select>
                    </div>


                    <!-- Select Service -->
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Select Service</label>
                        <select wire:model="selectedServiceId" class="w-full px-3 py-2 border rounded-lg">
                            <option value="">-- Choose a service --</option>
                            @foreach($availableServices as $service)
                            <option value="{{ $service->id }}">{{ $service->name }} ({{ $service->price }} AFN)</option>
                            @endforeach
                        </select>
                        @error('selectedServiceId')
                            <span class="text-xs text-red-500">{{ $message }}</span>
                        @enderror
                           @error('selectedServices') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                
                    </div>

                    <!-- Assign Button -->
                    <div class="col-span-2">
                        <button type="button" wire:click="assignServiceToTooth"
                            class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700">
                            Assign to Plan
                        </button>
                    </div>
                </div>


                <!-- Stomatology Plans -->
                <div class="space-y-4 border-t-2">
                    <h4 class="pt-3 text-lg font-medium text-gray-900">{{ __('documents.stomatology_plans') }}</h4>


  
     <!-- Assigned Services -->
      @if (count($teethPlans) > 0)
          <div class="max-w-md border rounded-lg p-4">
                 <div class="space-y-2">
                    @foreach ($teethPlans as $plan => $assignments)
                        @foreach ($assignments as $assignment)
                            <div class="flex justify-between">
                                <span>{{ $assignment['tooth'] }}: {{ $assignment['service'] }} ({{ $assignment['price'] }} AFN)</span>
                                <button type="button" wire:click="removeServiceFromTooth('{{ $assignment['tooth'] }}')" class="text-red-600 hover:text-red-900">
                                   <svg class="w-5 h-5 text-red-860 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
  <path fill-rule="evenodd" d="M8.586 2.586A2 2 0 0 1 10 2h4a2 2 0 0 1 2 2v2h3a1 1 0 1 1 0 2v12a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V8a1 1 0 0 1 0-2h3V4a2 2 0 0 1 .586-1.414ZM10 6h4V4h-4v2Zm1 4a1 1 0 1 0-2 0v8a1 1 0 1 0 2 0v-8Zm4 0a1 1 0 1 0-2 0v8a1 1 0 1 0 2 0v-8Z" clip-rule="evenodd"/>
</svg>

                                </button>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
      @endif
            
                    <!-- Description -->
                    <div>
                        <label for="documentDescription" class="block mb-1 text-sm font-medium text-gray-700">{{ __('documents.stomatology_plans') }}</label>
                        <textarea wire:model="documentForm.description" id="documentDescription" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                        @error('documentForm.description') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    Tooth<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label for="planA" class="block mb-1 text-sm font-medium text-gray-700">{{ __('documents.plan_a') }}</label>

                            

                            <!-- Editable textarea for notes -->
                            <textarea wire:model="documentForm.stomatology_plan_a" id="planA" rows="3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                        </div>

                        <div>
                            <label for="planB" class="block mb-1 text-sm font-medium text-gray-700">{{ __('documents.plan_b') }}</label>
                         
                               

                             
                            <textarea wire:model="documentForm.stomatology_plan_b" id="planB" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                        </div>
                        <div>
                            <label for="planC" class="block mb-1 text-sm font-medium text-gray-700">{{ __('documents.plan_c') }}</label>
                            <textarea wire:model="documentForm.stomatology_plan_c" id="planC" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                        </div>
                        <div>
                            <label for="planD" class="block mb-1 text-sm font-medium text-gray-700">{{ __('documents.plan_d') }}</label>
                            <textarea wire:model="documentForm.stomatology_plan_d" id="planD" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                        </div>
                    </div>
                    <!-- Discount + Ended At -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-t pt-4">
    <!-- Discount Input -->
    <div>
        <label for="discount" class="block mb-1 text-sm font-medium text-gray-700">Discount (AFN)</label>
        <input type="number" wire:model.lazy="discount"  max={{ `$this->totalPrice` }}  id="discount"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg"
            placeholder="Enter discount amount">
        @error('discount') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
    </div>

    <!-- Ended At Input -->
    <div>
        <label for="ended_at" class="block mb-1 text-sm font-medium text-gray-700">Ended At</label>
        <input type="date" wire:model="ended_at" id="ended_at"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        @error('ended_at') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
    </div>
</div>

<!-- Summary Box -->
<div class="mt-6 p-4 border rounded-lg bg-gray-50 shadow-sm">
    <h4 class="text-lg font-semibold text-gray-900 mb-3">Payment Summary</h4>

    <div class="flex justify-between text-sm text-gray-700 mb-1">
        <span>Total Services Fee:</span>
        <span class="font-medium">{{ $this->totalPrice }} AFN</span>
    </div>
   


    <div class="flex justify-between text-sm text-gray-700 mb-1">
        <span>Discount:</span>
        <span class="font-medium text-red-600">- {{ number_format($discount, 2) }} AFN</span>
    </div>

    <div class="flex justify-between text-base font-semibold text-gray-900 border-t pt-2">
        <span>Payable Amount:</span>
        <span class="text-teal-600">{{ $this->payableAmount }} AFN</span>
    </div>
</div>

                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex justify-end px-6 py-4 space-x-3 border-t bg-gray-50">
                <button type="button" wire:click="$set('showDocumentForm', false)" class="px-4 py-2 text-gray-800 bg-gray-200 rounded-lg hover:bg-gray-300">
                    {{ __('documents.cancel') }}
                </button>
                <button type="submit" class="flex items-center gap-2 px-4 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    <x-icon name="save" class="w-5 h-5" />
                    {{ $editingDocument ? __('documents.update') : __('documents.save') }}
                </button>
            </div>
        </form>
    </div>
    @endif
</div>