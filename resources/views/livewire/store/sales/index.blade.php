<div>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-gray-800">
            {{ __('Sales Management') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl sm:px-6 ">
            @if (session()->has('success'))
            <div
                x-data="{ show: true }"
                x-init="setTimeout(() => show = false, 5000)"
                x-show="show"
                class=" fixed bottom-6 right-6  m-4 p-4 mb-4 text-sm text-white   bg-green-500 rounded-lg" role="alert">
                <span class="font-medium">Success!</span> {{ session('success') }}
            </div>
            @endif

            @if ($showForm)
            {{-- The form for creating/editing a sale will be displayed here --}}
            @livewire('store.sales.form', ['saleId' => $saleId], key($saleId ?? 'new-sale'))
            @else
            {{-- The main view with the sales list --}}
            <div class=" space-y-3">
                <div class="p-6 border-b bg-white rounded-lg shadow-lg border-gray-200 md:flex md:items-center md:justify-between">
                    <h3 class="text-2xl font-semibold text-gray-800">Sales History</h3>
                    <button wire:click="createSale" class="inline-flex items-center px-4 py-2 mt-4 font-bold text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 md:mt-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2 -ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        New Sale
                    </button>
                </div>
                <div class="bg-white shadow-md rounded-md">
                    <div class=" flex flex-col p-6 flex-wrap gap-4 md:flex-row md:items-center md:justify-between md:space-y-0">
                        <div class="flex items-center  space-x-2">
                            <select wire:model.live="perPage" class="block py-2 pl-3 pr-8 border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="10">10 per page</option>
                                <option value="25">25 per page</option>
                                <option value="50">50 per page</option>
                                <option value="100">100 per page</option>
                            </select>
                        </div>
                        <div class="relative flex-1 md:max-w-xs">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input wire:model.live.debounce.300ms="search" type="text" class="block w-full py-2 pl-10 pr-3 border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="Search by patient name...">
                        </div>
                        <div class="flex flex-col  gap-4 mt-4 md:flex-row md:items-center md:gap-6">
                            <!-- Status Filter -->
                            <div class="w-full md:w-48">
                                <select wire:model.live="statusFilter" class="block w-full py-2 pl-3 pr-8 text-sm border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                                    @foreach($statusOptions as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Date Range Filter -->
                            <div class="flex flex-col w-full  gap-2 md:flex-row md:items-center">
                                <div class="relative flex-1">
                                    <input
                                        wire:model.live="dateFrom"
                                        type="date"
                                        class="block w-full py-2 pl-3 pr-8 text-sm border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                        placeholder="From Date">
                                </div>
                                <span class="self-center text-gray-500">to</span>
                                <div class="relative flex-1">
                                    <input
                                        wire:model.live="dateTo"
                                        type="date"
                                        class="block w-full py-2 pl-3 pr-8 text-sm border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                        placeholder="To Date">
                                </div>
                            </div>

                            <!-- Reset Filters Button -->
                            <button
                                wire:click="resetFilters"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Reset Filters
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Patient</th>
                                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Total Amount</th>
                                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Status</th>
                                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Date</th>
                                    <th scope="col" class="relative px-6 py-3">
                                        <span class="sr-only">Actions</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200  ">
                                @forelse ($sales as $sale)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900 whitespace-nowrap">
                                        <div class="flex flex-col gap-1">
                                            <span>{{ $sale->patient->first_name ?? 'N/A' }}</span>
                                            <span class="text-gray-500 text-xs">
                                                ID: {{ $sale->patient->id ?? 'N/A' }}

                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">${{ number_format($sale->total_amount, 2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex px-2 text-xs font-semibold leading-5 {{ $sale->payment_status == 'paid' ? 'text-green-800 bg-green-100' : 'text-yellow-800 bg-yellow-100' }} rounded-full">
                                            {{ ucfirst($sale->payment_status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">{{ $sale->created_at->format('M d, Y') }}</td>
                                    <td class="flex items-center justify-end px-6 py-4 space-x-2 text-sm font-medium text-right whitespace-nowrap">
                                        <a href="{{ route('sales.show', $sale) }}" wire:navigate class="text-indigo-600 hover:text-indigo-900" title="View Details">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.022 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                            </svg>
                                        </a>
                                        <button wire:click="editSale({{ $sale->id }})" class="text-blue-600 hover:text-blue-900" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                                <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                        <button wire:click="deleteSale({{ $sale->id }})" wire:confirm="Are you sure you want to delete this sale? This action cannot be undone." class="text-red-600 hover:text-red-900" title="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="text-gray-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            <p class="mt-4 text-lg font-medium">No sales found.</p>
                                            <p class="mt-1 text-sm">Try adjusting your search or filters.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-6 border-t border-gray-200">
                        {{ $sales->links() }}
                    </div>
                </div>
                @endif

            </div>
            <!-- Sale Details Modal -->
            @if ($selectedSale)
            <div
                class="fixed inset-0 z-30 flex items-center justify-center"
                x-data="{ open: @entangle('selectedSale') }"
                x-show="open"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                wire:keydown.escape.window="closeModal()">
                <!-- Modal Backdrop -->
                <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" wire:click="closeModal()"></div>

                <!-- Modal Panel -->
                <div class="relative z-40 w-full max-w-3xl mx-4 bg-white rounded-lg shadow-xl" @click.away="closeModal()">
                    <div class="flex items-start justify-between p-6 border-b rounded-t">
                        <h3 class="text-2xl font-semibold text-gray-900">
                            Sale Details
                        </h3>
                        <button type="button" wire:click="closeModal()" class="inline-flex items-center p-1.5 ml-auto text-sm text-gray-400 bg-transparent rounded-lg hover:bg-gray-200 hover:text-gray-900">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Modal body -->
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <h4 class="font-semibold text-gray-500">Patient</h4>
                                <p class="text-gray-800">{{ $selectedSale->patient->first_name }}</p>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-500">Date</h4>
                                <p class="text-gray-800">{{ $selectedSale->created_at->format('F j, Y, g:i a') }}</p>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-500">Payment Status</h4>
                                <p class="text-gray-800">{{ ucfirst($selectedSale->payment_status) }}</p>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-500">Description</h4>
                                <p class="text-gray-800">{{ $selectedSale->description ?: 'No description provided.' }}</p>
                            </div>
                        </div>

                        <!-- Items Table -->
                        <div class="pt-4 border-t">
                            <h4 class="mb-2 text-lg font-semibold text-gray-800">Items Sold</h4>
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-sm text-left text-gray-500">
                                    <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                        <tr>
                                            <th scope="col" class="px-4 py-3">Drug Name</th>
                                            <th scope="col" class="px-4 py-3">Quantity</th>
                                            <th scope="col" class="px-4 py-3">Price</th>
                                            <th scope="col" class="px-4 py-3">Discount</th>
                                            <th scope="col" class="px-4 py-3 text-right">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($selectedSale->saleItems as $item)
                                        <tr class="border-b">
                                            <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">{{ $item->drug->name }}</th>
                                            <td class="px-4 py-3">{{ $item->quantity }}</td>
                                            <td class="px-4 py-3">${{ number_format($item->price, 2) }}</td>
                                            <td class="px-4 py-3">${{ number_format($item->discount, 2) }}</td>
                                            <td class="px-4 py-3 font-semibold text-right text-gray-900">${{ number_format(($item->price - $item->discount) * $item->quantity, 2) }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="font-semibold text-gray-900">
                                            <th scope="row" colspan="4" class="px-4 py-3 text-base text-right">Grand Total</th>
                                            <td class="px-4 py-3 text-base text-right">${{ number_format($selectedSale->total_amount, 2) }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>