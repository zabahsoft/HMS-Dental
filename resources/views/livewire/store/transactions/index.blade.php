<div>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold leading-tight text-gray-800">
            {{ __('Drug Inventory Management') }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-6">

            @if (session()->has('success'))
            <div class="p-4 mb-4 text-sm text-green-800 bg-green-100 rounded-lg" role="alert">
                <span class="font-medium">Success!</span> {{ session('success') }}
            </div>
            @endif

            <div x-data="{ open: @entangle('showTransactionModal'), showTable: true }">
                <!-- Transaction Modal -->
                <div x-show="open" @keydown.escape.window="open = false; showTable = false" class="overflow-y-auto w-">
                    <div class="flex  w-full px-4 pb-20 text-center sm:block sm:p-0">
                        <span class="hidden sm:inline-block">&#8203;</span>
                        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block w-full max-w-6xl p-6 my-6 overflow-hidden text-left a transition-all transform bg-white rounded-lg shadow-xl">
                            <div class="flex items-start justify-between">
                                <h3 class="text-2xl font-semibold text-gray-900">
                                    @if($transactionType === 'in') Stock In @else Stock Out @endif
                                </h3>
                                <button @click="open = false" class="text-gray-400 hover:text-gray-500"><svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg></button>
                            </div>
                            <div class="mt-4 space-y-4">
                                @foreach($formItems as $index => $item)
                                <div class="flex flex-col md:flex-row items-center gap-4 p-4 border rounded-md" wire:key="item-{{ $index }}">
                                    <div class="flex-1">
                                        <label class="text-sm font-medium text-gray-700">Drug</label>
                                        <select wire:model="formItems.{{ $index }}.drug_id" class="w-full p-2 mt-1 border-gray-300 rounded-md border-gray-300">
                                            <option value="">Select Drug</option>
                                            @foreach($allDrugs as $drug)
                                            <option value="{{ $drug->id }}">{{ $drug->name }} (Stock: {{ $drug->current_stock }})</option>
                                            @endforeach
                                        </select>
                                        @error('formItems.'.$index.'.drug_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="flex-1">
                                        <label class="text-sm font-medium text-gray-700">Quantity</label>
                                        <input type="number" wire:model="formItems.{{ $index }}.quantity" class="w-full p-2 mt-1 border-gray-300 rounded-md border-gray-300" min="1">
                                        @error('formItems.'.$index.'.quantity') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="flex-1">
                                        <label class="text-sm font-medium text-gray-700">Notes</label>
                                        <input type="text" wire:model="formItems.{{ $index }}.description" class="w-full p-2 mt-1 border-gray-300 rounded-md border-gray-300" placeholder="e.g., Supplier, Batch No.">
                                    </div>
                                    <div class="flex items-end">
                                        <button wire:click="removeFormItem({{ $index }})" class="w-full px-3 py-2 text-sm font-medium text-red-600 bg-red-100 border border-transparent rounded-md hover:bg-red-200 focus:outline-none"><svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg></button>
                                    </div>
                                </div>
                                @endforeach
                                <button wire:click="addFormItem" class="px-4 py-2 text-sm font-medium text-indigo-600 border border-indigo-600 rounded-md hover:bg-indigo-50">+ Add Item</button>
                            </div>
                            <div class="flex justify-end pt-6 mt-6 space-x-4 border-t">
                                <button @click="open = false" class="px-4 py-2 font-semibold text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">Cancel</button>
                                <button wire:click="saveTransactions" wire:loading.attr="disabled" class="px-4 py-2 font-semibold text-white {{ $transactionType === 'in' ? 'bg-green-600 hover:bg-green-700' : 'bg-red-600 hover:bg-red-700' }} rounded-md">
                                    <span wire:loading wire:target="saveTransactions">Saving...</span>
                                    <span wire:loading.remove wire:target="saveTransactions">Confirm</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>


                 <div class="flex flex-col bg-white border p-4 rounded-md items-start justify-between gap-4 md:flex-row md:items-center">
                            <div class="flex-1">
                                <h3 class="text-2xl font-semibold text-gray-800">Inventory</h3>
                                <p class="mt-1 text-sm text-gray-500">Manage drug stock levels and view transaction history.</p>
                            </div>
                            <div class="flex items-center space-x-2">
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
                                  
                                </div>


                                <button wire:click="openTransactionModal('in')" class="inline-flex items-center justify-center px-4 py-2 font-bold text-white bg-green-600 border border-transparent rounded-md shadow-sm hover:bg-green-700">
                                    Stock In
                                </button>
                                <button wire:click="openTransactionModal('out')" class="inline-flex items-center justify-center px-4 py-2 font-bold text-white bg-red-600 border border-transparent rounded-md shadow-sm hover:bg-red-700">
                                    Stock Out
                                </button>
                            </div>
                        </div>
                <!-- Main Card -->
                <div x-show="showTable" class="bg-white mt-5 rounded-lg shadow-lg">
                    <!-- Header with Tabs, Search, and Actions -->
                    <div class=" px-6 pt-5 border-gray-200">
                       
                        <!-- Tab Navigation -->
                        <div class="mt-3">
                            <nav class="flex -mb-px space-x-8 border-b">
                                <button wire:click="$set('activeTab', 'inventory')" class="{{ $activeTab === 'inventory' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                                    Current Inventory
                                </button>
                                <button wire:click="$set('activeTab', 'transactions')" class="{{ $activeTab === 'transactions' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                                    Transaction History
                                </button>
                            </nav>
                        </div>
                    </div>

                    <!-- Content Area -->
                    <div wire:loading.class.delay="opacity-50">

                        <!-- Current Inventory Tab -->
                        @if($activeTab === 'inventory')
                        <div class="overflow-x-auto m-4 px-2 rounded-md">
                            <div class="flex items-center justify-between flex-wrap py-2 gap-2">
                                <h1 class="text-2xl font-bold ">
                                    Drug Stocks
                                </h1>
                                <div class="flex gap-x-2">
                                    <div class="relative flex-1 md:max-w-xs">
                                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                        </div>
                                        <input wire:model.live.debounce.300ms="search" type="text" class="block w-full py-2 pl-10 pr-3 border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300" placeholder="Search...">
                                    </div>

                                    <!-- ... existing buttons ... -->
                                    <button wire:click="exportInventoryPdf" class="inline-flex bg-indigo-500 items-center px-4 py-2 text-sm font-medium text-white border border-gray-300 rounded-md shadow-sm hover:bg-indigo-700">
                                        <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        Export PDF
                                    </button>
                                </div>
                            </div>
                            <table class="w-full divide-y px-10 rounded-md divide-gray-200">
                                <thead class="bg-gray-200  rounded0md">
                                    <tr class="rounded-md  ">
                                        <th scope="col" class="px-3 text-center border border-gray-300 py-3 text-xs font-medium tracking-wider   uppercase">ID</th>
                                        <th scope="col" class="px-6 border border-gray-300 py-3 text-xs font-medium tracking-wider text-left  uppercase">Drug</th>
                                        <th scope="col" class="px-6 border border-gray-300 py-3 text-xs font-medium tracking-wider text-center  bg-green-200  uppercase">Total In</th>
                                        <th scope="col" class="px-6 border border-gray-300 py-3 text-xs font-medium tracking-wider text-center   bg-red-200 uppercase">Total Out</th>
                                        <th scope="col" class="px-6 border border-gray-300 py-3 text-xs font-medium tracking-wider text-center  bg-blue-200 uppercase">Current Stock</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-gray-100 divide-y rounded-lg divide-gray-200">
                                    @forelse($drugs as $drug)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-3 border text-center border-gray-300 py-4 whitespace-nowrap text-sm font-semibold">{{$drug->id}}</td>
                                        <td class="px-6 border border-gray-300 py-1 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $drug->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $drug->manufacturer }}</div>
                                        </td>
                                        <td class="px-6 border border-gray-300 py-4 text-sm font-semibold text-center text-green-600 whitespace-nowrap">
                                            {{-- Use the null coalescing operator (??) in case there are no transactions --}}
                                            {{ $drug->stockInTransactions->sum('quantity') ?? 0  }}
                                        </td>
                                        <td class="px-6 border border-gray-300 py-4 text-sm font-semibold text-center text-red-600 whitespace-nowrap">
                                            {{  $drug->stockOutTransactions->sum('quantity') ?? 0 }}
                                        </td>
                                        @php
                                        $current_stock = $drug->stockInTransactions->sum('quantity') - $drug->stockOutTransactions->sum('quantity') 
                                        @endphp
                                        <td class="px-6 border border-gray-300 py-3 text-center whitespace-nowrap">
                                            <span class="inline-flex items-center justify-center px-3 py-1 text-sm font-bold 
                                @if($current_stock <= 0) bg-red-100 text-red-800
                                @elseif($current_stock < 10) bg-yellow-100 text-yellow-800
                                @else bg-blue-100 text-blue-800
                                @endif rounded-full">
                                                {{ $current_stock }}
                                            </span>
                                        </td>
                                        <!-- <td class="flex items-center justify-end px-6 py-4 space-x-2 text-sm font-medium text-right whitespace-nowrap">
                                        <button wire:click="openTransactionModal('in', {{ $drug->id }})" class="text-green-600 hover:text-green-900" title="Stock In">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                            </svg>
                                        </button>
                                        <button wire:click="openTransactionModal('out', {{ $drug->id }})" class="text-red-600 hover:text-red-900" title="Stock Out">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                            </svg>
                                        </button>
                                    </td> -->
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                            <div class="text-center">
                                                <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4M4 7l8 5 8-5" />
                                                </svg>
                                                <h3 class="mt-2 text-sm font-medium text-gray-900">No drugs found</h3>
                                                <p class="mt-1 text-sm text-gray-500">Try adjusting your search or add a new drug.</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="p-6 border-t border-gray-200">{{ $drugs->links() }}</div>
                        @endif

                        <!-- Transaction History Tab -->
                        @if($activeTab === 'transactions')
                        <div class="overflow-x-auto px-6">
                            <div class=" py-6 flex flex-wrap text-sm text-gray-600 items-end gap-3">
                                <div class="relative w-64">
                                    <input wire:model.debounce.300ms="transactionSearch" type="text" placeholder="Search drug..." class="w-full p-2 border rounded-md border-gray-300" />
                                </div>

                                <div>
                                    <select wire:model="transactionTypeFilter" class="p-2 w-32 border rounded-md border-gray-300">
                                        <option value="">All types</option>
                                        <option value="in">Stock In</option>
                                        <option value="out">Stock Out</option>
                                    </select>
                                </div>

                                <div class="flex items-center gap-2">
                                    <input wire:model="dateFrom" type="date" class="p-2 border rounded-md border-gray-300" />
                                    <span class="text-sm text-gray-500">→</span>
                                    <input wire:model="dateTo" type="date" class="p-2 border rounded-md border-gray-300" />
                                </div>

                                <div class="ml-auto flex items-center gap-2">
                                    <button wire:click="$refresh" class="px-3 py-2 text-sm font-medium border rounded-md">Apply</button>
                                    <div class="flex items-center gap-2">
                                        <!-- ... existing buttons ... -->
                                        <button wire:click="exportTransactionsPdf" class="inline-flex bg-indigo-500 items-center px-4 py-2 text-sm font-medium text-white border border-gray-300 rounded-md shadow-sm hover:bg-indigo-700">
                                        <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        Export PDF
                                    </button>
                                    </div>
                                </div>
                            </div>

                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase ">Date</th>
                                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase ">Drug</th>
                                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase ">Type</th>
                                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase ">Qty</th>
                                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase ">Stock After</th>
                                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase ">Notes</th>
                                        <th class="px-4 text-xs font-medium tracking-wider text-center text-gray-500 uppercase "> Actions </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-gray-50 divide-y divide-gray-200">
                                    @forelse($transactionsHistory as $transaction)
                                    <tr class="hover:bg-gray-100">
                                        <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">{{ $transaction->created_at->format('Y-m-d H:i') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $transaction->drug->name }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($transaction->type === 'in') <span class="inline-flex px-2 text-xs font-semibold leading-5 text-green-800 bg-green-100 rounded-full">In</span>
                                            @else <span class="inline-flex px-2 text-xs font-semibold leading-5 text-red-800 bg-red-100 rounded-full">Out</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm font-semibold whitespace-nowrap">{{ $transaction->quantity }}</td>
                                        <td class="px-6 py-4 text-sm font-semibold whitespace-nowrap">{{ $transaction->stock_after }}</td>
                                        <td class="px-6 py-2 text-sm text-gray-500 whitespace-nowrap">
                                            <textarea rows="2" disabled class="rounded-md p-1 text-sm border-gray-300" value={{ $transaction->description ?: '-' }}>
                                            {{ $transaction->description ?: '-' }}
                                            </textarea>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <button wire:click="openEditTransaction({{ $transaction->id }})" class="text-indigo-600 hover:text-indigo-900 mr-2"> <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg></button>
                                            <button wire:click="confirmDeleteTransaction({{ $transaction->id }})" class="text-red-600 hover:text-red-900"> <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg></button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">No transactions found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="flex items-center w-full justify-between px-6 py-3 bg-white border-t border-gray-200">
                            <div class=" flex justify-between sm:hidden">
                                {{ $transactionsHistory->links() }}
                            </div>
                            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                                @if($drugs->perPage() < $this->perPage)
                                    <div>
                                        <p class="text-sm text-gray-700">
                                            Showing <span class="font-medium">{{ $transactionsHistory->firstItem() }}</span> to
                                            <span class="font-medium">{{ $transactionsHistory->lastItem() }}</span> of
                                            <span class="font-medium">{{ $transactionsHistory->total() }}</span> results
                                        </p>
                                    </div>
                                    @endif


                            </div>
                          
                        </div>
                          <div class="pb-5 px-4">
                                {{ $transactionsHistory->links() }}
                            </div>
                        @endif


                        <div x-data="{ openEdit: @entangle('showEditModal') }" x-show="openEdit" style="display:none;" @keydown.escape.window="openEdit=false" class="fixed inset-0 z-50 overflow-y-auto">
                            <div class="flex items-end justify-center min-h-screen p-4 text-center sm:block sm:p-0">
                                <div x-show="openEdit" class="fixed inset-0 transition-opacity" @click="openEdit=false">
                                    <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                                </div>
                                <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
                                <div x-show="openEdit" class="inline-block w-full max-w-2xl p-6 my-8 align-middle transition-all transform bg-white rounded-lg shadow-xl">
                                    <h3 class="text-xl font-semibold text-gray-900">Edit Transaction</h3>
                                    <div class="mt-4 space-y-4">
                                        <div class="grid grid-cols-12 gap-4">
                                            <div class="col-span-6">
                                                <label>Type</label>
                                                <select wire:model="editType" class="w-full p-2 border rounded-md">
                                                    <option value="in">In</option>
                                                    <option value="out">Out</option>
                                                </select>
                                            </div>
                                            <div class="col-span-6">
                                                <label>Quantity</label>
                                                <input type="number" wire:model="editQuantity" min="1" class="w-full p-2 border rounded-md" />
                                                @error('editQuantity') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="col-span-12">
                                                <label>Notes</label>
                                                <input type="text" wire:model="editDescription" class="w-full p-2 border rounded-md" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex justify-end mt-6 space-x-3">
                                        <button @click="openEdit=false" class="px-4 py-2 bg-gray-200 rounded-md">Cancel</button>
                                        <button wire:click="updateTransaction" class="px-4 py-2 bg-indigo-600 text-white rounded-md">Save</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div x-data="{ openDel: @entangle('showDeleteConfirm') }" x-show="openDel" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center">
                            <div class="bg-white p-6 rounded shadow">
                                <h3 class="text-lg font-medium">Confirm delete?</h3>
                                <p class="mt-2 text-sm text-gray-600">This will remove the transaction and recompute stock for the drug.</p>
                                <div class="flex justify-end gap-2 mt-4">
                                    <button @click="openDel=false" class="px-3 py-2 border rounded">Cancel</button>
                                    <button wire:click="deleteTransaction" class="px-3 py-2 bg-red-600 text-white rounded">Delete</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>


</div>