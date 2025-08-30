<div>
    <x-slot name="header">
        <h2 class="text-2xl font-bold leading-tight text-gray-800">
            Sale Details - #{{ str_pad($sale->id, 6, '0', STR_PAD_LEFT) }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-6 ">
            <div class="p-8 bg-white rounded-lg shadow-lg transition-shadow duration-300 hover:shadow-2xl">

                <!-- Header: Title and Action Buttons -->
                <div class="flex flex-col items-start justify-between pb-6 border-b border-gray-200 md:flex-row md:items-center">
                    <h3 class="text-3xl font-semibold text-gray-800">
                        Sale Receipt
                    </h3>
                    <div class="flex mt-4 space-x-2 md:mt-0 ">
                        <a href="{{ route('sales.index') }}" wire:navigate class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md shadow-sm hover:bg-gray-200 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                            Back to Sales
                        </a>
                        <button onclick="window.print()" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-gray-300 rounded-md shadow-sm hover:bg-indigo-800 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                            Print
                        </button>
                        
                    </div>
                </div>

                <!-- Sale Info Grid -->
                <div class="grid grid-cols-1 gap-6 py-8 md:grid-cols-2">
                    <div class="space-y-2">
                        <h4 class="text-lg font-semibold text-gray-800">Billed To</h4>
                        <p class="text-gray-600  ">
                            Name:<span class="font-bold text-gray-800"> {{ $sale->patient->first_name }} {{ $sale->patient->last_name }}</span>
                              
                        </p>
                         <p class="text-gray-600 ">
                            Phone: <span class="font-bold text-gray-800"> {{ $sale->patient->phone_number }} </span>
                            
                        </p>
                    </div>
                    <div class="space-y-4 text-left md:text-right">
                        <h4 class="text-lg font-semibold text-gray-800">Sale Information</h4>
                        <p class="text-gray-600 ">
                            <strong>Sale ID:</strong> #{{ str_pad($sale->id, 6, '0', STR_PAD_LEFT) }}<br>
                            <strong>Date:</strong> {{ $sale->created_at->format('F j, Y') }}<br>
                            <strong>Status:</strong> 
                            <span class="inline-flex px-2 text-xs font-semibold leading-5 {{ $sale->payment_status == 'paid' ? 'text-green-800 bg-green-100' : 'text-yellow-800 bg-yellow-100' }} rounded-full">
                                {{ ucfirst($sale->payment_status) }}
                            </span><br>
                            <strong>Processed by:</strong> {{ $sale->user->name ?? 'N/A' }}
                        </p>
                    </div>
                </div>

                <!-- Items Table -->
                <div class="mt-8">
                    <div class="flow-root">
                        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                                <table class="min-w-full divide-y divide-gray-300">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Item</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Quantity</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Unit Price</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Discount</th>
                                            <th scope="col" class="relative py-3.5 pl-3 pr-4 text-right text-sm font-semibold text-gray-900 sm:pr-0">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach ($sale->saleItems as $item)
                                            <tr>
                                                <td class="py-4 pl-4 pr-3 text-sm font-medium text-gray-900 whitespace-nowrap sm:pl-0">{{ $item->drug->name }}</td>
                                                <td class="px-3 py-4 text-sm text-gray-500 whitespace-nowrap">{{ $item->quantity }}</td>
                                                <td class="px-3 py-4 text-sm text-gray-500 whitespace-nowrap">${{ number_format($item->price, 2) }}</td>
                                                <td class="px-3 py-4 text-sm text-gray-500 whitespace-nowrap">${{ number_format($item->discount, 2) }}</td>
                                                <td class="relative py-4 pl-3 pr-4 text-sm font-medium text-right whitespace-nowrap sm:pr-0">${{ number_format(($item->price - $item->discount) * $item->quantity, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th scope="row" colspan="4" class="pt-6 pl-4 pr-3 text-base font-semibold text-right text-gray-900 sm:pl-0">Grand Total</th>
                                            <td class="pt-6 pl-3 pr-4 text-base font-semibold text-right text-gray-900 sm:pr-0">${{ number_format($sale->total_amount, 2) }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description/Notes -->
                @if($sale->description)
                <div class="pt-8 mt-8 border-t border-gray-200">
                    <h4 class="text-lg font-semibold text-gray-800">Notes</h4>
                    <p class="mt-2 text-gray-600">{{ $sale->description }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    <style>
    @media print {
        body {
            background-color: white !important;
        }
        .print\:hidden {
            display: none !important;
        }
        .print\:shadow-none {
            box-shadow: none !important;
        }
        .dark\:bg-gray-800 {
            background-color: white !important;
        }
        .dark\:text-white, .dark\:text-gray-200, .dark\:text-gray-300, .dark\:text-gray-400 {
            color: black !important;
        }
        .dark\:border-gray-700 {
            border-color: #e5e7eb !important; /* gray-200 */
        }
    }
    </style>
</div>