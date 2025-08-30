<div class="">
    <!-- Header Section -->
    <div class="flex flex-col items-start justify-between gap-4 py-2 mb-6 border-b md:flex-row md:items-center">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('expenses.title') }}</h1>
        <div class="flex items-center w-full space-x-2 md:w-auto">
            <!-- Search Input -->
            <div class="relative w-full max-w-xs">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                </div>
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="{{ __('expenses.search_placeholder') }}"
                    class="w-full py-2 pl-10 pr-4 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Add Expense Button -->
            <button
                wire:click="create"
                class="flex items-center px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase transition border border-transparent rounded-md whitespace-nowrap bg-cyan-600 hover:bg-cyan-700 active:bg-cyan-900 focus:outline-none focus:border-cyan-900 focus:ring focus:ring-blue-300 disabled:opacity-25">
                 <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mx-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>{{ __('expenses.new_expense') }}
            </button>
        </div>
    </div>

    <!-- Main Content Card -->
    <div class="overflow-hidden bg-white rounded-lg shadow">
        <!-- Expenses Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase cursor-pointer" wire:click="sortBy('title')">
                            <div class="flex items-center">
                                {{ __('expenses.table.title') }}
                                @if($sortField === 'title')
                                    <svg class="w-4 h-4 ml-1 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                @endif
                            </div>
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">{{ __('expenses.table.department') }}</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">{{ __('expenses.table.type') }}</th>
                        <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase cursor-pointer" wire:click="sortBy('amount')">
                            <div class="flex items-center">
                                {{ __('expenses.table.amount') }}
                                @if($sortField === 'amount')
                                    <svg class="w-4 h-4 ml-1 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                @endif
                            </div>
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">{{ __('expenses.table.status') }}</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-right text-gray-500 uppercase">{{ __('expenses.table.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($expenses as $expense)
                    <tr class="@if(in_array($expense->id, $selected)) bg-blue-50 @endif hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $expense->title }}</div>
                            <div class="max-w-xs text-sm text-gray-500 truncate">{{ $expense->description }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $expense->department->name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $badgeColor }}">
                                {{ __('expenses.types.' . $expense->expense_type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ number_format($expense->amount, 2) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColor }}">
                                {{ __('expenses.status.' . $expense->expense_status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-right whitespace-nowrap">
                            <!-- Edit/Delete Buttons unchanged -->
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-sm text-center text-gray-500">
                            {{ __('expenses.table.no_data') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 py-3 border-t border-gray-200 sm:px-6">
            {{ $expenses->links() }}
        </div>
    </div>

    <!-- Create/Edit Modal -->
    <div x-show="$wire.activeModal === 'create' || $wire.activeModal === 'edit'" x-transition class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>
            <div class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                <h3 class="text-lg font-medium text-gray-900">
                    {{ $editingExpense ? __('expenses.modal.edit') : __('expenses.modal.create') }}
                </h3>
                <div class="mt-4 space-y-4">
                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700">{{ __('expenses.fields.title') }}</label>
                        <input type="text" wire:model="title" id="title" class="block w-full px-3 py-2 mt-1 border rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        @error('title') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700">{{ __('expenses.fields.amount') }}</label>
                            <input type="number" step="0.01" wire:model="amount" id="amount" class="block w-full px-3 py-2 mt-1 border rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            @error('amount') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="expense_status" class="block text-sm font-medium text-gray-700">{{ __('expenses.fields.status') }}</label>
                            <select wire:model="expense_status" id="expense_status" class="block w-full px-3 py-2 mt-1 border rounded-md">
                                <option value="paid">{{ __('expenses.status.paid') }}</option>
                                <option value="unpaid">{{ __('expenses.status.unpaid') }}</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="expense_type" class="block text-sm font-medium text-gray-700">{{ __('expenses.fields.type') }}</label>
                        <select wire:model="expense_type" id="expense_type" class="block w-full px-3 py-2 mt-1 border rounded-md">
                            <option value="office_cost">{{ __('expenses.types.office_cost') }}</option>
                            <option value="medical">{{ __('expenses.types.medical') }}</option>
                            <option value="annually">{{ __('expenses.types.annually') }}</option>
                            <option value="wages">{{ __('expenses.types.wages') }}</option>
                        </select>
                    </div>
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">{{ __('expenses.fields.description') }}</label>
                        <textarea wire:model="description" id="description" rows="3" class="block w-full px-3 py-2 mt-1 border rounded-md"></textarea>
                    </div>
                </div>
                <div class="gap-3 mt-5 sm:mt-6 sm:grid sm:grid-cols-2">
                    <button wire:click="save" type="button" class="w-full px-4 py-2 text-white bg-blue-600 rounded-md">
                        {{ $editingExpense ? __('expenses.modal.update_btn') : __('expenses.modal.create_btn') }}
                    </button>
                    <button wire:click="closeModal" type="button" class="w-full px-4 py-2 bg-gray-100 rounded-md">
                        {{ __('expenses.modal.cancel') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div x-show="$wire.activeModal === 'delete'" x-transition class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 opacity-75"></div>
            <div class="inline-block px-4 pt-5 pb-4 text-left bg-white rounded-lg shadow-xl sm:max-w-lg sm:w-full sm:p-6">
                <h3 class="text-lg font-medium text-gray-900">{{ __('expenses.modal.delete_title') }}</h3>
                <p class="mt-2 text-sm text-gray-500">{{ __('expenses.modal.delete_text') }}</p>
                <div class="gap-3 mt-5 sm:grid sm:grid-cols-2">
                    <button wire:click="closeModal" type="button" class="w-full px-4 py-2 bg-gray-100 rounded-md">
                        {{ __('expenses.modal.cancel') }}
                    </button>
                    <button wire:click="deleteExpenses" type="button" class="w-full px-4 py-2 text-white bg-red-600 rounded-md">
                        {{ __('expenses.modal.delete_btn') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
