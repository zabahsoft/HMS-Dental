<x-slot name="header">
    <h2 class="text-2xl font-semibold leading-tight text-gray-800">
        {{ __('Drug Store') }}
    </h2>
</x-slot>

<div class="container px-4 py-3 mx-auto sm:px-6 lg:px-4">
    <!-- Add this near the toast notification -->
    @if(session()->has('error'))
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 5000)"
        x-show="show"
        class="fixed bottom-0 right-0 p-4 m-4 text-white bg-red-500 rounded-lg shadow-lg">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            {{ session('error') }}
        </div>
    </div>
    @endif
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

            <!-- Export buttons -->
            <div class="relative" x-data="{ open: false }">
                <button
                    @click="open = !open"
                    class="flex items-center px-4 py-2 text-white bg-green-500 rounded hover:bg-green-600">
                    <svg class="w-4 h-4 mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Export
                </button>

                <div
                    x-show="open"
                    @click.away="open = false"
                    class="absolute right-0 z-10 w-48 mt-2 origin-top-right bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5">
                    <div class="py-1">
                        <a
                            wire:click="exportExcel"
                            href="#"
                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            Export to Excel
                        </a>
                        <a href="{{route('drugs.print',['drugs'=>$drugs])}}" target="_blank"
                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 cursor-pointer">
                            Export to PDF
                        </a>

                    </div>
                </div>
            </div>

            <!-- Filter toggle -->
            <button
                wire:click="$toggle('showFilters')"
                class="flex items-center px-4 py-2 text-white bg-purple-500 rounded hover:bg-purple-600">
                <svg class="w-4 h-4 mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                Filters
            </button>
        </div>
    </div>

    <!-- Filters Panel -->
    @if($showFilters)
    <div class="p-4 mb-6 bg-white rounded-lg shadow">
        <div class="flex flex-wrap gap-3">
            <!-- Price Range -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Price Range</label>
                <div class="flex space-x-2">
                    <input
                        type="number"
                        placeholder="Min"
                        class="block w-full mt-1 border border-gray-300 rounded"
                        wire:model.lazy="filters.price_min">
                    <input
                        type="number"
                        placeholder="Max"
                        class="block w-full mt-1 border border-gray-300 rounded"
                        wire:model.lazy="filters.price_max">
                </div>
            </div>

            <!-- Expiration Date Range -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Expiration Date Range</label>
                <div class="flex space-x-2">
                    <input
                        type="date"
                        class="block w-full mt-1 border border-gray-300 rounded"
                        wire:model="filters.expiration_start">
                    <input
                        type="date"
                        class="block w-full mt-1 border border-gray-300 rounded"
                        wire:model="filters.expiration_end">
                </div>
            </div>

            <!-- Manufacturer Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Manufacturer</label>
                <select
                    class="block w-full mt-1 border border-gray-300 rounded"
                    wire:model="filters.manufacturer">
                    <option value="">All Manufacturers</option>
                    @foreach($manufacturers as $manufacturer)
                    <option value="{{ $manufacturer }}">{{ $manufacturer }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Actions -->
            <div class="flex items-center gap-2">
                <button
                    wire:click="resetFilters"
                    class="px-4 py-2 text-gray-700 bg-gray-200 rounded hover:bg-gray-300">
                    Reset Filters
                </button>
                <button
                    wire:click=""
                    class="px-4 py-2 text-white bg-green-600 rounded hover:bg-green-800">
                    Search
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Drug Form Modal -->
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
    @endif

    <!-- Drug Table -->
    <div class="overflow-hidden bg-white rounded-lg shadow">
        <div class="flex flex-col items-center justify-between p-4 border-b md:flex-row">
            <!-- Per Page Selector -->
            <div class="flex items-center space-x-2">
                <span class="text-sm text-gray-600">Show</span>
                <select
                    class="px-3 w-16 py-1.5 border-gray-300 border rounded"
                    wire:model.live="perPage">
                    <option value="1">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <span class="text-sm text-gray-600">entries</span>
            </div>

            <!-- Search Box -->
            <div class="relative flex mt-2 md:mt-0 md:w-64">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="fill-gray-500" viewBox="0 0 16 16">
                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                    </svg>
                </div>
                <input
                    wire:model.live.debounce.300ms="search"
                    type="text"
                    class="block w-full py-2 pl-10 pr-3 border border-gray-300 rounded-lg"
                    placeholder="Search Drugs...">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="w-8 px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                           ID
                        </th>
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
                        <td class="px-6 py-4 text-sm whitespace-nowrap">
                          {{$drug->id}}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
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
                            <div class="text-sm text-gray-900 {{ $drug->expiration_date->isPast() ? 'text-red-500 font-semibold' : ($drug->expiration_date->diffInDays(now()) < 30 ? 'text-yellow-500' : 'text-green-500') }}">
                                {{ $drug->expiration_date->format('M d, Y') }}
                                @if($drug->expiration_date->isPast())
                                <span class="px-2 py-1 ml-2 text-xs text-white bg-red-500 rounded-full">Expired</span>
                                @elseif($drug->expiration_date->diffInDays(now()) < 30)
                                    <span class="px-2 py-1 ml-2 text-xs text-white bg-yellow-500 rounded-full">Expiring Soon</span>
                                    @else
                                    <span class="px-2 py-1 ml-2 text-xs text-white bg-green-500 rounded-full">Valid</span>
                                    @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-right whitespace-nowrap">
                            <div class="flex items-center justify-end space-x-2">
                                <button
                                    class="p-1 text-blue-500 rounded hover:bg-blue-100"
                                    wire:click="edit({{ $drug->id }})"
                                    title="Edit">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <button
                                    class="p-1 text-red-500 rounded hover:bg-red-100"
                                    wire:click="confirmDelete({{ $drug->id }})"
                                    title="Delete">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-sm text-center text-gray-500">No drugs found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Table Footer -->
        <div class="flex flex-col items-center justify-between px-4 py-3 border-t border-gray-200 sm:px-6 md:flex-row">
            <div class="mb-2 text-sm text-gray-600 md:mb-0">
                @if($drugs->total() > 0)
                Showing <span class="font-medium">{{ $drugs->firstItem() }}</span> to
                <span class="font-medium">{{ $drugs->lastItem() }}</span> of
                <span class="font-medium">{{ $drugs->total() }}</span> results
                @else
                No results found
                @endif
            </div>

            <!-- Bulk Actions -->
            @if(count($selectedDrugs) > 0)
            <div class="flex items-center space-x-2">
                <span class="text-sm text-gray-600">
                    {{ count($selectedDrugs) }} selected
                </span>
                <button
                    wire:click="confirmDelete"
                    class="px-3 py-1 text-sm text-white bg-red-500 rounded hover:bg-red-600">
                    Delete Selected
                </button>
            </div>
            @endif

            <!-- Pagination -->
            <div class="mt-2 md:mt-0">
                {{ $drugs->links() }}
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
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

    <!-- Toast Notification -->
    @if(session()->has('success'))
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 3000)"
        x-show="show"
        class="fixed bottom-0 right-0 p-4 m-4 text-white bg-green-500 rounded-lg shadow-lg">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            {{ session('success') }}
        </div>
    </div>
    @endif
</div>

<script>
    document.addEventListener('livewire:load', function() {
        document.getElementById('printPdfBtn').addEventListener('click', function() {
            // Get the table element
            const element = document.querySelector('.overflow-x-auto');

            // Options for PDF generation
            const opt = {
                margin: 10,
                filename: 'drug-inventory-' + new Date().toISOString().slice(0, 10) + '.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'landscape'
                }
            };

            // Generate PDF
            html2pdf()
                .set(opt)
                .from(element)
                .save()
                .catch(err => {
                    console.error('Error generating PDF:', err);
                    alert('Error generating PDF. Please try again.');
                });
        });
    });
</script>