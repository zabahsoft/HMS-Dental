<div class="px-6 py-4 bg-white rounded-md">
    <!-- Header and Actions -->
    <div class="flex flex-col items-start justify-between gap-4 py-2 mb-6 border-b md:flex-row md:items-center">
        <h3 class="text-xl font-semibold text-gray-900">{{ __('payment.payments_for_document') }}</h3>

        <div class="flex flex-col w-full gap-3 md:flex-row md:w-auto">
            <!-- Search -->
            <div class="relative flex-grow md:w-64">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="fill-gray-500" viewBox="0 0 16 16">
                        <path
                            d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                    </svg>
                </div>
                <input wire:model.debounce.300ms="search" type="text"
                    class="block w-full py-2 rtl:pr-10 ltr:pl-10 pr-3 border border-gray-300 rounded-lg"
                    placeholder="{{ __('payment.search_placeholder') }}">
            </div>

            <!-- Add Payment Button -->
            <button wire:click="createPayment"
                class="flex items-center gap-2 px-4 py-2 text-white bg-green-600 rounded-lg hover:bg-green-700 whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-cash-stack" viewBox="0 0 16 16">
                    <path d="M1 3a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1zm7 8a2 2 0 1 0 0-4 2 2 0 0 0 0 4" />
                    <path
                        d="M0 5a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1zm3 0a2 2 0 0 1-2 2v4a2 2 0 0 1 2 2h10a2 2 0 0 1 2-2V7a2 2 0 0 1-2-2z" />
                </svg>{{ __('payment.add_payment') }}
            </button>
        </div>
    </div>

    @if (!$showPaymentModal)
        <!-- Filters -->
        <div class="grid grid-cols-1 gap-4 mb-6 text-sm md:grid-cols-4">
            <!-- Payment Type -->
            <div>
                <label for="paymentTypeFilter" class="block mb-1 text-sm font-medium text-gray-700">{{ __('payment.payment_type') }}</label>
                <select wire:model="filters.payment_type" id="paymentTypeFilter"
                    class="w-full rtl:pr-8 px-3 py-2 text-sm border border-gray-300 rounded-lg ">
                    <option value="">{{ __('payment.all_types') }}</option>
                    @foreach ($paymentTypes as $type)
                        <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Payment Status -->
            <div>
                <label for="paymentStatusFilter" class="block mb-1 text-sm font-medium text-gray-700">{{ __('payment.payment_status') }}</label>
                <select wire:model="filters.payment_status" id="paymentStatusFilter"
                    class="w-full px-3 rtl:pr-8  py-2 text-sm border border-gray-300 rounded-lg ">
                    <option value="">{{ __('payment.all_statuses') }}</option>
                    @foreach ($paymentStatuses as $status)
                        <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Date Range Filter -->
            <div x-data x-init="flatpickr($refs.input, {
                mode: 'range',
                dateFormat: 'Y-m-d',
                onChange: function(selectedDates, dateStr) {
                    @this.set('filters.dateRange', dateStr);
                }
            })">
                <label for="dateRangeFilter" class="block mb-1 text-sm font-medium text-gray-700">{{ __('payment.date_range') }}</label>
                <input x-ref="input" type="text" id="dateRangeFilter"
                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg"
                    placeholder="YYYY-MM-DD to YYYY-MM-DD" autocomplete="off">
            </div>

            <!-- Reset Filters Button -->
            <div class="flex items-end">
                <button wire:click="resetPageFilters"
                    class="w-full px-4 py-2 text-gray-800 bg-gray-200 rounded-lg hover:bg-gray-300">
                    {{ __('payment.reset_filters') }}
                </button>
            </div>
        </div>

        <!-- Payments Table -->
        <div class="overflow-hidden bg-white rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">{{ __('payment.date') }}</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">{{ __('payment.amount') }}</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">{{ __('payment.document') }}</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">{{ __('payment.payment_type') }}</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">{{ __('payment.payment_status') }}</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">{{ __('payment.description') }}</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-right text-gray-500 uppercase">{{ __('payment.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-gray-50">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-gray-100">
                            <td class="flex flex-col px-6 py-4 text-sm whitespace-nowrap">
                                <span>{{ \Carbon\Carbon::parse($payment->date)->format('M d, Y') }}</span>
                                <span>{{ \Carbon\Carbon::parse($payment->time)->format('h:i A') }}</span>
                            </td>
                            <td class="px-6 py-4 font-semibold whitespace-nowrap">${{ number_format($payment->amount, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $payment->document->id }}-{{ $payment->document->type }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ ucfirst($payment->payment_type) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span @class([
                                    'px-2 py-1 rounded-full text-xs font-semibold',
                                    'bg-green-100 text-green-800' => $payment->payment_status === 'paid',
                                    'bg-yellow-100 text-yellow-800' => $payment->payment_status === 'pending',
                                    'bg-red-100 text-red-800' => $payment->payment_status === 'unpaid',
                                ])>
                                    {{ ucfirst($payment->payment_status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700 whitespace-nowrap">{{ $payment->description ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm font-medium text-right whitespace-nowrap">
                                <button wire:click="editPayment({{ $payment->id }})"
                                    class="mr-2 text-blue-600 hover:text-blue-900">
                                    <x-icon name="edit" class="w-5 h-5" />
                                </button>
                                <button wire:click="confirmDelete({{ $payment->id }})"
                                    class="text-red-600 hover:text-red-900">
                                    <x-icon name="trash-2" class="w-5 h-5" />
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">{{ __('payment.no_payments_found') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $payments->links() }}
        </div>
    @else
        <!-- Payment Modal -->
        <div class="mx-auto transition-all transform sm:w-full">
            <div class="overflow-hidden bg-white rounded-lg shadow-xl">
                <!-- Modal Header -->
                <div class="flex items-center justify-between px-6 py-4 border-b">
                    <h3 class="text-lg font-medium text-gray-900">
                        {{ $editingPayment ? __('payment.edit_payment') : __('payment.create_new_payment') }}
                    </h3>
                    <button wire:click="$set('showPaymentModal', false)" class="text-gray-400 hover:text-gray-500">
                        <x-icon name="x" class="w-6 h-6" />
                    </button>
                </div>

                <!-- Modal Content -->
                <form wire:submit.prevent="savePayment">
                    <div class="grid grid-cols-1 gap-4 px-6 py-4 md:grid-cols-3">
                        <div>
                            <label for="amount" class="block mb-1 text-sm font-medium text-gray-700">{{ __('payment.amount_required') }}</label>
                            <input type="number" step="0.01" wire:model="paymentForm.amount" id="amount" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg" min="0">
                            @error('paymentForm.amount')
                                <span class="text-xs text-red-500">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label for="date" class="block mb-1 text-sm font-medium text-gray-700">{{ __('payment.date_required') }}</label>
                            <input type="date" wire:model="paymentForm.date" id="date" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            @error('paymentForm.date')
                                <span class="text-xs text-red-500">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label for="time" class="block mb-1 text-sm font-medium text-gray-700">{{ __('payment.time_required') }}</label>
                            <input type="time" wire:model="paymentForm.time" id="time" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            @error('paymentForm.time')
                                <span class="text-xs text-red-500">{{ $message }}</span>
                            @enderror
                        </div>
                       
                        <div class="mb-4">
                            <label for="document" class="block text-sm font-medium text-gray-700">{{ __('payment.select_document') }}</label>
                            <select wire:model="paymentForm.document_id" id="document"
                                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200">
                                <option value="">{{ __('payment.select_document') }}</option>
                                @foreach ($documents as $document)
                                    <option value="{{ $document->id }}">{{ $document->type }}</option>
                                @endforeach
                            </select>
                            @error('paymentForm.document_id')
                                <span class="text-xs text-red-500">{{ $message }}</span>
                            @enderror
                        </div>
                        <!-- <div>
                            <label for="discount" class="block mb-1 text-sm font-medium text-gray-700">{{ __('payment.payment_discount') }}</label>
                            <select wire:model="paymentForm.discount" id="discount" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                                <option value="20">20%</option>
                                <option value="30">30%</option>
                                <option value="40">40%</option>
                                <option value="50">50%</option>
                            </select>
                            @error('paymentForm.discount')
                                <span class="text-xs text-red-500">{{ $message }}</span>
                            @enderror
                        </div> -->
                        <!-- <div>
                            <label for="payment_status" class="block mb-1 text-sm font-medium text-gray-700">{{ __('payment.payment_status_required') }}</label>
                            <select wire:model="paymentForm.payment_status" id="payment_status" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                                @foreach ($paymentStatuses as $status)
                                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                            @error('paymentForm.payment_status')
                                <span class="text-xs text-red-500">{{ $message }}</span>
                            @enderror
                        </div> -->
                        <div>
                            <label for="description" class="block mb-1 text-sm font-medium text-gray-700">{{ __('payment.description') }}</label>
                            <textarea wire:model="paymentForm.description" id="description" rows="3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                            @error('paymentForm.description')
                                <span class="text-xs text-red-500">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="flex justify-end px-6 py-4 space-x-3 bg-gray-50">
                        <button type="button" wire:click="$set('showPaymentModal', false)"
                            class="px-4 py-2 text-gray-700 bg-gray-200 rounded hover:bg-gray-300">
                            {{ __('payment.cancel') }}
                        </button>
                        <button type="submit" class="px-4 py-2 text-white bg-green-600 rounded hover:bg-green-700">
                            {{ __('payment.save_payment') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
