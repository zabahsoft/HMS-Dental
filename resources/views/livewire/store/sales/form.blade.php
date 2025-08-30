 <x-slot name="header">
     <h2 class="text-2xl font-semibold leading-tight text-gray-800">
         {{ __('Sales Form') }}
     </h2>
 </x-slot>

<div>
    <form wire:submit.prevent="save" class="p-6 space-y-6 bg-white rounded-lg shadow-md">
        <div class="flex items-center justify-between pb-4 border-b">
            <h2 class="text-2xl font-semibold text-gray-700">formTitle </h2>
        </div>

        {{-- Main Sale Details --}}
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <label for="patient_id" class="block text-sm font-medium text-gray-700">Patient</label>
                <select wire:model="patient_id" id="patient_id" class="block w-full px-3 py-2 mt-1 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    <option value="">Select Patient</option>
                    @foreach($allPatients as $patient)
                        <option value="{{ $patient->id }}">ID:{{ $patient->id }} - {{ $patient->first_name }}</option>
                    @endforeach
                </select>
                @error('patient_id') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
              <div class="">
                        <label for="payment_status" class="text-sm font-medium text-gray-700">Status</label>
                        <select wire:model="payment_status" class="w-full p-2  border border-gray-300 rounded-md">
                            <option value="">Select Status</option>
                           <option value="paid">Paid</option>
                           <option value="unpaid">Unpaid</option>
                           <option value="remaind">Remaind</option>
                            
                        </select>   
                         @error('payment_status') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
            <div class="col-span-2">
                <label for="description" class="block text-sm font-medium text-gray-700">Description (Optional)</label>
                <textarea wire:model="description" id="description" rows="3" class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                @error('description') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- Sale Items --}}
        <div class="pt-6 space-y-4 border-t">
            <h3 class="text-lg font-medium leading-6 text-gray-900">Sale Items</h3>
            @error('items') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror

            @foreach($items as $index => $item)
                <div class="grid items-center grid-cols-12 gap-4 p-4 border rounded-md" wire:key="item-{{ $index }}">
                    {{-- Drug Selection --}}
                    <div class="col-span-12 md:col-span-4">
                        <label class="text-sm font-medium text-gray-700">Drug</label>
                        <select wire:model.live="items.{{ $index }}.drug_id" class="w-full p-2 mt-1 border border-gray-300 rounded-md">
                            <option value="">Select Drug</option>
                            @foreach($allDrugs as $drug)
                                <option value="{{ $drug->id }}">{{ $drug->name }}</option>
                            @endforeach
                        </select>
                         @error('items.'.$index.'.drug_id') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                          <h4 class="text-sm text-green-600">Available Stock: {{ $this->getAvailableStock() }}</h4>

                    
                    <div>
    
  
</div>
                        </div>

                  
                    {{-- Quantity --}}
                    <div class="col-span-6 md:col-span-2">
                         <label class="text-sm font-medium text-gray-700    ">Quantity</label>
                        <input type="number"  wire:model="items.{{ $index }}.quantity" min="0" max="{{ $this->getAvailableStock() }}"  class="w-full p-2 mt-1 border border-gray-300 rounded-md" placeholder="Qty">
                        @error('items.'.$index.'.quantity') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                      
                    </div>
                    {{-- Price --}}
                    <div class="col-span-6 md:col-span-2">
                         <label class="text-sm font-medium text-gray-700">Price</label>
                        <input type="number" step="0.01" wire:model.live="items.{{ $index }}.price" class="w-full p-2 mt-1 border border-gray-300 rounded-md" placeholder="Price">
                        @error('items.'.$index.'.price') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                    {{-- Discount --}}
                    <div class="col-span-6 md:col-span-2">
                         <label class="text-sm font-medium text-gray-700">Discount</label>
                        <input type="number" step="0.01" wire:model.live="items.{{ $index }}.discount" class="w-full p-2 mt-1 border border-gray-300 rounded-md" placeholder="Discount">
                        @error('items.'.$index.'.discount') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                    {{-- Remove Button --}}
                    <div class="flex items-end justify-center col-span-6 md:col-span-2 ">
                        <button type="button" wire:click="removeItem({{ $index }})" class=" px-3 py-2 text-sm font-medium text-red-600 bg-red-100 border border-transparent rounded-md hover:bg-red-200 focus:outline-none"> <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>  </button>
                    </div>
                </div>
            @endforeach

            <button type="button" wire:click="addItem" class="px-4 py-2 text-sm font-medium text-blue-600 border border-blue-600 rounded-md hover:bg-blue-50">
                + Add Another Item
            </button>
        </div>

        {{-- Footer with Total and Actions --}}
        <div class="flex items-center justify-between pt-6 border-t">
            <div>
                <span class="text-lg font-semibold text-gray-700">Grand Total:</span>
                <span class="text-xl font-bold text-gray-900">${{ number_format($totalAmount, 2) }}</span>
            </div>
            <div class="flex items-center space-x-4">
                <button type="button" wire:click="cancel" class="px-6 py-2 font-semibold text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">Cancel</button>
                <button type="submit" class="px-6 py-2 font-semibold text-white bg-green-600 rounded-md hover:bg-green-700">Save Sale</button>
            </div>
        </div>
    </form>
</div>