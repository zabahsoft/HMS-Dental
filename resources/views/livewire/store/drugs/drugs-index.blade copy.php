 <x-slot name="header">
     <h2 class="text-2xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
         {{ __('Drug Store') }}
     </h2>
 </x-slot>

 <div class="container px-4 py-3 mx-auto sm:px-6 lg:px-4">
     <!-- Header -->
     <div class="flex flex-col items-start justify-between gap-4 p-3 mb-6 bg-white rounded-lg md:flex-row md:items-center">
         <h1 class="text-2xl font-bold text-gray-900">Drug Inventory</h1>
         <div class="flex items-center space-x-2">

             <button
                 wire:click.prevent="$set('showForm', true)"
                 class="flex items-center px-4 py-2 text-white bg-blue-500 rounded hover:bg-blue-600">
                 <svg class="w-4 h-4 mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                 </svg>
                 Add Drug
             </button>
         </div>
     </div>
   

     @if($showForm)
     <!-- Drug Form Modal with Animation -->
     <div
         x-data="{ show: false }"
         x-init="setTimeout(() => show = true, 10)"
         x-show="show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-90 translate-y-10"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-90 translate-y-10"
         class="w-full max-w-6xl mx-auto"
         style="display: none;">
         <div class="w-full p-6 bg-white rounded-lg shadow-lg">
             <h2 class="mb-4 text-lg font-bold">{{ $drugId ? 'Edit Drug' : 'Add New Drug' }}</h2>
             <div class="space-y-4">
                 <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                     <div>
                         <label for="name" class="block text-sm font-medium text-gray-700">Drug Name</label>
                         <input
                             type="text"
                             id="name"
                             class="block w-full mt-1 border border-gray-300 rounded"
                             wire:model="name" />
                         @error('name') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                     </div>

                     <div>
                         <label for="cost_price" class="block text-sm font-medium text-gray-700">Cost Price</label>
                         <input
                             type="number"
                             id="cost_price"
                             class="block w-full mt-1 border border-gray-300 rounded"
                             step="0.01"
                             wire:model="cost_price" />
                         @error('cost_price') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                     </div>
                     <div>
                         <label for="manufacturer" class="block text-sm font-medium text-gray-700">Manufacturer</label>
                         <input
                             type="text"
                             id="manufacturer"
                             class="block w-full mt-1 border border-gray-300 rounded"
                             wire:model="manufacturer" />
                         @error('manufacturer') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                     </div>
                 </div>
                 <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                     <div>
                         <label for="expiration_date" class="block text-sm font-medium text-gray-700">Expiration Date</label>
                         <input
                             type="date"
                             id="expiration_date"
                             class="block w-full mt-1 border border-gray-300 rounded"
                             wire:model="expiration_date" />
                         @error('expiration_date') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                     </div>
                     <div>
                         <label for="dosage" class="block text-sm font-medium text-gray-700">Dosage</label>
                         <input
                             type="text"
                             id="dosage"
                             class="block w-full mt-1 border border-gray-300 rounded"
                             wire:model="dosage" />
                         @error('dosage') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                     </div>
                 </div>
                 <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                     <div>
                         <label for="side_effects" class="block text-sm font-medium text-gray-700">Side Effects</label>
                         <textarea
                             id="side_effects"
                             class="block w-full mt-1 border border-gray-300 rounded"
                             rows="3"
                             wire:model="side_effects"></textarea>
                         @error('side_effects') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                     </div>
                     <div>
                         <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                         <textarea
                             id="description"
                             class="block w-full mt-1 border border-gray-300 rounded"
                             rows="3"
                             wire:model="description"></textarea>
                         @error('description') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                     </div>
                    <div>
                        <label for="media" class="block text-sm font-medium text-gray-700">Upload Image</label>
                        <input
                            type="file"
                            id="media"
                            class="block w-full mt-1 border border-gray-300 rounded"
                            wire:model="media" />
                        @error('media') <span class="text-xs text-red-500">{{ $message }}</span> @enderror


                    </div>
                    <div>
                         @if ($media)
                            <div class="mt-2">
                                <span class="block mb-1 text-xs text-gray-500">Preview:</span>
                                <img src="{{ $media->temporaryUrl() }}" alt="Preview" class="object-cover w-24 h-24 border rounded" />
                            </div>
                        @elseif ($drugId && $existingMedia)
                            <div class="mt-2">
                                <span class="block mb-1 text-xs text-gray-500">Current Image:</span>
                                <img src="{{ asset('storage/' . $existingMedia) }}" alt="Current" class="object-cover w-24 h-24 border rounded" />
                            </div>
                        @endif
                    </div>
                 </div>

             </div>
             <div class="flex justify-end mt-4 space-x-2">
                 <button
                     class="px-4 py-2 text-gray-700 bg-gray-300 rounded hover:bg-gray-400"
                     wire:click="closeForm">
                     Cancel
                 </button>
                 <button
                     class="px-4 py-2 text-white bg-blue-500 rounded hover:bg-blue-600"
                     wire:click="{{ $drugId ? 'update' : 'save' }}">
                     {{ $drugId ? 'Update' : 'Save' }}
                 </button>
             </div>
         </div>
     </div>
     @else
     <!-- Drug Table -->
     <div class="overflow-hidden bg-white rounded-lg shadow">
         <div class="flex flex-col items-center justify-between p-4 border-b md:flex-row">

                 <select
                     class="px-3 py-2 border rounded"
                     wire:model.live="perPage">
                     <option value="10">10 per page</option>
                     <option value="25">25 per page</option>
                     <option value="50">50 per page</option>
                 </select>
                 <div class="relative flex md:w-64">
                     <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                         <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="fill-gray-500" viewBox="0 0 16 16">
                             <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                         </svg>
                     </div>
                     <input wire:model.live="search" type="text"
                         class="block w-full py-2 pl-10 pr-3 border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600"
                         placeholder="Search Drugs...">
                 </div>

         </div>

         <div class="overflow-x-auto">
             <table class="min-w-full divide-y divide-gray-200">
                 <thead class="bg-gray-50">
                     <tr>
                         <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                             Image
                         </th>
                         <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase cursor-pointer" wire:click="sortBy('name')">
                             <div class="flex items-center">
                                 Name
                                 @if($sortField === 'name')
                                 <svg class="w-4 h-4 ml-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}" />
                                 </svg>
                                 @endif
                             </div>
                         </th>
                         <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase cursor-pointer" wire:click="sortBy('cost_price')">
                             <div class="flex items-center">
                                 Cost Price
                                 @if($sortField === 'cost_price')
                                 <svg class="w-4 h-4 ml-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}" />
                                 </svg>
                                 @endif
                             </div>
                         </th>
                         <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Manufacturer</th>
                         <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Expiration</th>
                         <th class="px-6 py-3 text-xs font-medium tracking-wider text-right text-gray-500 uppercase">Actions</th>
                     </tr>
                 </thead>
                 <tbody class="bg-white divide-y divide-gray-200">
                     @forelse($drugs as $drug)
                     <tr class="hover:bg-gray-50">
                         <td class="px-6 py-3 whitespace-nowrap">
                             <div class="flex items-center">
                                 @if($drug->media)
                                 <img src="{{ asset('storage/' . $drug->media) }}" alt="{{ $drug->name }}" class="object-cover w-10 h-10 rounded-full">
                                 @else
                                 <span class="inline-block w-10 h-10 bg-gray-200 rounded-full"></span>
                                 @endif
                             </div>
                         </td>
                         <td class="px-6 py-4 whitespace-nowrap">
                             <div class="text-sm font-medium text-gray-900">{{ $drug->name }}</div>
                             <div class="text-sm text-gray-500">{{ $drug->dosage }}</div>
                         </td>
                         <td class="px-6 py-4 whitespace-nowrap">
                             <div class="text-sm text-gray-900">${{ number_format($drug->cost_price, 2) }}</div>
                         </td>
                         <td class="px-6 py-4 whitespace-nowrap">
                             <div class="text-sm text-gray-900">{{ $drug->manufacturer }}</div>
                         </td>
                         <td class="px-6 py-4 whitespace-nowrap">
                             <div class="text-sm text-gray-900">{{ $drug->expiration_date->format('M d, Y') }}</div>
                         </td>
                         <td class="px-6 py-4 text-sm font-medium text-right whitespace-nowrap">
                             <div class="flex items-center justify-end space-x-2">
                                 <button
                                     class="px-2 py-1 text-white bg-yellow-500 rounded hover:bg-yellow-600"
                                     wire:click="edit({{ $drug->id }})">
                                     <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                     </svg>
                                 </button>
                                 <button
                                     class="px-2 py-1 text-white bg-red-500 rounded hover:bg-red-600"
                                     wire:click="confirmDelete({{ $drug->id }})">
                                     <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                     </svg>
                                 </button>
                             </div>
                         </td>
                     </tr>
                     @empty
                     <tr>
                         <td colspan="6" class="px-6 py-4 text-sm text-center text-gray-500">No drugs found.</td>
                     </tr>
                     @endforelse
                 </tbody>
             </table>
         </div>

         <div class="px-4 py-3 border-t border-gray-200 sm:px-6">
             {{ $drugs->links() }}
         </div>
     </div>
     @endif

     <!-- Delete Confirmation Modal -->
     @if($confirmingDelete)
     <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
         <div class="w-full max-w-md p-6 bg-white rounded-lg shadow-lg">
             <h2 class="mb-4 text-lg font-bold">
                 {{ $deleteMode === 'single' ? 'Delete Drug' : 'Delete Selected Drugs' }}
             </h2>
             <p>
                 {{ $deleteMode === 'single'
                    ? 'Are you sure you want to delete this drug? This action cannot be undone.'
                    : 'Are you sure you want to delete the selected drugs? This action cannot be undone.'
                }}
             </p>
             <div class="flex justify-end mt-4 space-x-2">
                 <button
                     class="px-4 py-2 text-gray-700 bg-gray-300 rounded hover:bg-gray-400"
                     wire:click="$set('confirmingDelete', false)">
                     Cancel
                 </button>
                 <button
                     class="px-4 py-2 text-white bg-red-500 rounded hover:bg-red-600"
                     wire:click="{{ $deleteMode === 'single' ? 'delete' : 'deleteSelected' }}">
                     Delete
                 </button>
             </div>
         </div>
     </div>
     @endif
 </div>
