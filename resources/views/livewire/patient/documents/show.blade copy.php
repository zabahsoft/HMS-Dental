<div>
    <!-- Main container -->
    <div class="max-w-6xl mx-auto p-4 sm:p-6 print:p-0 print:max-w-full">
        <!-- Print controls (hidden when printing) -->
        <div class="flex justify-between items-center print:mt-10 mb-8 no-print">
            <h1 class="text-3xl font-bold text-blue-700">
                <i class="fas fa-file-medical mr-2"></i> Patient Document
            </h1>
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                <i class="fas fa-print mr-2"></i> Print Document
            </button>
        </div>

        <!-- Document container with print-specific styling -->
        <div class="bg-white shadow-xl rounded-xl overflow-hidden print:shadow-none print:rounded-none print:border-0">
            <!-- Document header (repeats on each printed page) -->
            <header class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white p-6 print:fixed print:top-0 print:left-0 print:right-0 print:z-50 print:h-20 print:p-4 print:flex print:items-center">
                <div class="print:flex print:items-center print:justify-between print:w-full">

                    <div class="mt-4 flex justify-between items-center space-y-1 md:mt-0 bg-white/20 rounded-lg p-3">
                        <div class="space-y-1">
                            <p class=" font-semibold text-green-200">Document Title: <span class=" text-white font-normal">{{ $document->type }}</span></p>
                            <p class=" font-semibold text-green-200">Document ID: <span class=" text-white font-normal">{{ $document->id }}</span></p>
                        </div>
                        <div class="space-y-1">
                            <p class=" font-semibold">Created: <span class="font-normal">{{ $document->created_at->format('M d, Y') }}</span></p>
                            <p class="text-sm font-semibold">Status: <span @class([ 'px-2 py-1 text-xs rounded-full' , 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'=> $document->status === 'open',
                                    'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300' => $document->status === 'closed',
                                    ])>
                                    {{ Str::headline($document->status) }}
                                </span></p>
                        </div>

                    </div>
                </div>
            </header>

            <!-- Main content area with print margins -->
            <main class="p-6 print:pt-24 print:pb-16">
                <!-- Patient Information -->
                <div class="section mb-10 print:mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center print:text-lg">
                        <i class="fas fa-user-injured mr-2 text-blue-600 print:text-sm"></i> Patient Information
                    </h2>
                    <div class="overflow-x-auto flex flex-col">
                     
                            <div class="grid grid-cols-1 md:grid-cols-2 ">

                                <!-- Left Column -->
                                <div class="space-y divide-y border rounded-l-xl">
                                    <div class="flex justify-between items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-blue-400 dark:text-gray-300">Full Name:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ $document->patient->first_name }} {{ $document->patient->last_name }}</p>
                                    </div>

                                    <div class="flex justify-between items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-blue-400 dark:text-gray-300">Gender:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ ucfirst($document->patient->sex) }}</p>
                                    </div>

                                    <div class="flex justify-between items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-blue-400 dark:text-gray-300">Age:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ $document->patient->age ?? 'Not specified' }}</p>
                                    </div>

                                    <div class="flex justify-between items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-blue-400 dark:text-gray-300">Marital Status:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ ucfirst($document->patient->material_status ?? 'Not specified') }}</p>
                                    </div>

                                    @if($document->patient->material_status === 'married' && $document->patient->sex === 'female')
                                    <div class="flex justify-between items-center border px-2 py-1">
                                        <label class="text-sm font-semibold text-blue-400 dark:text-gray-300">Husband's Name:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ $document->patient->husband_name ?? 'Not specified' }}</p>
                                    </div>
                                    @endif

                                    @if($document->patient->nid)
                                    <div class="flex justify-between items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-blue-400 dark:text-gray-300">National ID:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ $document->patient->nid }}</p>
                                    </div>
                                    @endif

                                    <div class="flex justify-between items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-blue-400 dark:text-gray-300">Father's Name:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ $document->patient->father_name ?? 'Not specified' }}</p>
                                    </div>

                                  
                                </div>

                                <!-- Right Column -->
                                <div class="divide-y border rounded-r-xl">
                                    <div class="flex justify-between items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-green-500 dark:text-gray-300">Phone Number:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ $document->patient->phone_number }}</p>
                                    </div>

                                    @if($document->patient->secondary_phone_number)
                                    <div class="flex justify-between items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-green-500 dark:text-gray-300">Secondary Phone:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ $document->patient->secondary_phone_number }}</p>
                                    </div>
                                    @endif

                                    @if($document->patient->email)
                                    <div class="flex justify-between items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-green-500 dark:text-gray-300">Email:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ $document->patient->email }}</p>
                                    </div>
                                    @endif

                                    <div class="flex justify-between items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-green-500 dark:text-gray-300">Address:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ $document->patient->address }}</p>
                                    </div>

                                    @if($document->patient->secondary_address)
                                    <div class="flex justify-between items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-green-500 dark:text-gray-300">Secondary Address:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ $document->patient->secondary_address }}</p>
                                    </div>
                                    @endif
                                      @if($document->patient->interducer)
                                    <div class="flex justify-between items-center  p-2">
                                        <label class="text-sm font-semibold text-green-400 dark:text-gray-300">Introducer:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ $document->patient->interducer }}</p>
                                    </div>
                                    @endif
                                </div>
                            </div>

                    </div>

                    <!-- Document Details -->
                    <div class="section my-8 print:mb-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center print:text-lg">
                            <i class="fas fa-file-alt mr-2 text-blue-600 print:text-sm"></i> Document Details
                        </h2>
                        <div class="overflow-x-auto">


        <div class="grid grid-cols-1 md:grid-cols-2 ">

                                <!-- Left Column -->
                                <div class="space-y divide-y border  rounded-l-xl">
                                    <div class="flex justify-between items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-gray-500 dark:text-gray-300">Document Type:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ $document->type ?? 'Medical Record' }}</p>
                                    </div>

                                    <div class="flex justify-between items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-gray-500 dark:text-gray-300">Services:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white">Service Name</p>
                                    </div>

                                    <div class="flex justify-between items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-gray-500 dark:text-gray-300">Start Date:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ $document->created_at->format('M d, Y') }}</p>
                                    </div>

                                    <div class="flex justify-between items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-gray-500 dark:text-gray-300">End Date:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ $document->updated_at->format('M d, Y') }}</p>
                                    </div>

                                     <div class="flex justify-between items-center border px-2 py-1">
                                        <label class="text-sm font-semibold text-gray-500 dark:text-gray-300">Created By:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white">{{ $document->user->name ?? 'Not specified' }}</p>
                                    </div>
                                  

                                  
                                    <div class="flex justify-between items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-gray-500 dark:text-gray-300">Description:</label>
                                        <p class="text-base font-medium text-gray-900 dark:text-white"> {{ $document->description ?? 'No description provided' }}</p>
                                    </div>
                            

                                  

                                  
                                </div>

                                <!-- Right Column -->
                                <div class="divide-y border rounded-r-xl">
                                    <div class="flex justify-center items-center  px-2 py-1">
                                        <label class=" font-semibold text-green-500 dark:text-gray-300">Payment Details</label>
                                     </div>

                                   
                                    <div class="flex justify-around text-end items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-gray-500 dark:text-gray-300">Total Price:</label>
                                        <p class="text-sm py-0.5 font-  text-gray-900 dark:text-white">2000 Afg</p>
                                    </div>
                                   

                                    <div class="flex justify-around text-end items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-gray-500 dark:text-gray-300">Discount:</label>
                                        <p class="text-sm py-0.5 font-  text-gray-900 dark:text-white">20%</p>
                                    </div>
                                 

                                    <div class="flex justify-around text-end items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-gray-500 dark:text-gray-300">Total Payable:</label>
                                        <p class="text-sm py-0.5 font-  text-gray-900 dark:text-white">1600 Afg</p>
                                    </div>

                                  
                                    <div class="flex justify-around text-end items-center  px-2 py-1">
                                        <label class="text-sm font-semibold text-gray-500 dark:text-gray-300">All Paid:</label>
                                        <p class="text-sm py-0.5 font-  text-gray-900 dark:text-white">{{ number_format($document->payments->sum('amount')) }} Afg</p>
                                    </div>
                                  
                                    <div class="flex justify-around text-end items-center  p-2">
                                        <label class="text-sm font-semibold text-gray-500 dark:text-gray-300">Remained:</label>
                                        <p class="text- font-semibold  text-gray-900 dark:text-white">1500 Afg</p>
                                    </div>
                                  
                                </div>
                            </div>

                            <!-- <table class="min-w-full divide-y divide-gray-200 print:text-sm">
                                <tbody class="bg-white divide-y text-sm divide-gray-200">
                                    <tr class=" ">
                                        <td class="px-6 py-2 whitespace-nowrap font-medium text-blue-500 print:px-2 print:py-2">Document Type</td>
                                        <td class="px-6 py-2 border-r whitespace-nowrap print:px-2 print:py-2">{{ $document->type ?? 'Medical Record' }}</td>
                                        <td class="px-6 py-2 whitespace-nowrap font-medium text-blue-500 print:px-2 print:py-2">Created By</td>
                                        <td class="px-6 py-2 whitespace-nowrap print:px-2 print:py-2">{{ $document->user->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-2 whitespace-nowrap font-medium text-blue-500 print:px-2 print:py-2">Issue Date</td>
                                        <td class="px-6 py-2 border-r whitespace-nowrap print:px-2 print:py-2">{{ $document->created_at->format('M d, Y') }}</td>
                                        <td class="px-6 py-2 whitespace-nowrap font-medium text-blue-500 print:px-2 print:py-2">Last Updated</td>
                                        <td class="px-6 py-2 whitespace-nowrap print:px-2 print:py-2">{{ $document->updated_at->format('M d, Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-2 whitespace-nowrap font-medium text-blue-500 print:px-2 print:py-2">Services</td>
                                        <td class="px-6 py-2 whitespace-nowrap print:px-2 print:py-2" colspan="3">
                                            Service Name
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-2 align-top font-medium text-blue-600 print:px-2 print:py-2">Description</td>
                                        <td class="px-6 py-2 print:px-2 print:py-2" colspan="3">
                                            {{ $document->description ?? 'No description provided' }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table> -->
                        </div>
                    </div>

                    <!-- Appointments -->
                    <div class="section mb-10 print:mb-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center print:text-lg">
                            <i class="fas fa-calendar-check mr-2 text-blue-600 print:text-sm"></i> Related Appointments
                        </h2>
                        @if($document->appointments && $document->appointments->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 print:text-xs">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase  print:px-2 print:py-1">NUM</th>

                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider print:px-2 print:py-1">Date & Time</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider print:px-2 print:py-1">Notes</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider print:px-2 print:py-1">Status</th>

                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($document->appointments as $appointment)
                                    <tr>
                                        <td class="px-4 py-4 whitespace-nowrap print:px-2 print:py-2">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap print:px-2 print:py-2">
                                            @php
                                            $carbonTime = \Carbon\Carbon::createFromTimestamp($appointment->time);
                                            @endphp

                                            <div class="font-medium text-gray-900 dark:text-white">
                                                {{ $carbonTime->format('M d, Y') }}
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $carbonTime->format('h:i A') }}
                                            </div>
                                        </td>
                                      
                                       
                                        <td class="px-6 py-4 text-sm text-gray-500 print:px-2 print:py-2 print:text-xs">
                                            {{ $appointment->description ?? 'No notes' }}
                                        </td>
                                          <td class="px-6 py-4 whitespace-nowrap print:px-2 print:py-2">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $appointment->status == 'completed' ? 'bg-green-100 text-green-800' : 
                                               ($appointment->status == 'scheduled' ? 'bg-blue-100 text-blue-800' : 
                                               'bg-yellow-100 text-yellow-800') }}">
                                                {{ ucfirst($appointment->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded print:p-2 print:text-sm">
                            <p class="text-blue-700"><i class="fas fa-info-circle mr-2"></i> No appointments associated with this document</p>
                        </div>
                        @endif
                    </div>

                    <!-- Payments 
                    <div class="section mb-10 print:mb-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center print:text-lg">
                            <i class="fas fa-receipt mr-2 text-blue-600 print:text-sm"></i> Payment History
                        </h2>
                        @if($document->payments && $document->payments->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 print:text-xs">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider print:px-2 print:py-1">Date</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider print:px-2 print:py-1">Amount</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider print:px-2 print:py-1">Method</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider print:px-2 print:py-1">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($document->payments as $payment)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 print:px-2 print:py-2 print:text-xs">
                                            {{ $payment->date->format('M d, Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 print:px-2 print:py-2 print:text-xs">
                                            ${{ number_format($payment->amount, 2) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 print:px-2 print:py-2 print:text-xs">
                                            {{ ucfirst($payment->method) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap print:px-2 print:py-2">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $payment->status == 'paid' ? 'bg-green-100 text-green-800' : 
                                               ($payment->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                               'bg-red-100 text-red-800') }}">
                                                {{ ucfirst($payment->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                    <tr class="bg-gray-50 font-semibold print:text-xs">
                                        <td class="px-6 py-4 print:px-2 print:py-2">Total</td>
                                        <td class="px-6 py-4 print:px-2 print:py-2">${{ number_format($document->payments->sum('amount'), 2) }}</td>
                                        <td colspan="2"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded print:p-2 print:text-sm">
                            <p class="text-blue-700"><i class="fas fa-info-circle mr-2"></i> No payments associated with this document</p>
                        </div>
                        @endif
                    </div>-->
                    <div>
                        
                    </div>

                    <!-- Additional Notes -->
                    <div class="section print:mb-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center print:text-lg">
                            <i class="fas fa-sticky-note mr-2 text-blue-600 print:text-sm"></i> Additional Notes
                        </h2>
                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded print:p-2 print:text-sm">
                            <p class="text-yellow-700">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                This document contains sensitive patient information. Please handle with care and ensure compliance with HIPAA regulations.
                            </p>
                        </div>
                    </div>
            </main>

            <!-- Footer (repeats on each printed page) -->
            <footer class="p-6 border-t border-gray-200 print:fixed print:bottom-0 print:left-0 print:right-0 print:z-50 print:h-14 print:p-2 print:bg-white print:border-t print:border-gray-300">
                <div class="flex justify-between items-center print:text-xs print:w-full">
                    <div class="print:flex print:items-center">
                        <div class="bg-gray-200 border-2 border-dashed rounded-xl w-16 h-16 print:w-8 print:h-8 print:mr-2 no-print"></div>
                        <div class="ml-4 print:ml-0">
                            <p class="font-semibold print:text-xs">{{ $document->user->name ?? 'Medical Professional' }}</p>
                            <p class="text-sm text-gray-600 print:text-xs">Healthcare Department</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500 print:text-xs">Document ID: {{ $document->id }} | Printed: {{ now()->format('M d, Y H:i') }}</p>
                        <p class="text-sm text-gray-500 print:text-xs">Page <span class="page-number"></span></p>
                    </div>
                </div>
            </footer>
        </div>
    </div>


    <!-- Services (Alpine Multi-Select) -->
                    <!-- <div
                        x-data="multiSelect({{ $availableServices->toJson() }}, @entangle('documentForm.services').defer)"
                        x-init="init()"
                        class="relative w-full">
                        <label class="block mb-1 text-sm font-medium text-gray-700">{{ __('documents.services_field') }}</label>
                        <div class="relative" @click.away="dropdownOpen = false">
                            <input type="text" x-model="searchTerm" @input="filterOptions" @focus="dropdownOpen = true" placeholder="{{ __('documents.services_placeholder') }}" class="w-full px-3 py-2 mb-2 border border-gray-300 rounded-lg" />
                            <div x-show="dropdownOpen" x-transition class="absolute z-10 w-full mt-1 overflow-y-auto bg-white border border-gray-300 rounded-lg shadow-lg max-h-60">
                                <template x-for="option in filteredOptions" :key="option.id">
                                    <div @click="toggleItem(option); dropdownOpen = false" :class="{'bg-teal-100': isSelected(option)}" class="flex items-center justify-between p-2 cursor-pointer hover:bg-teal-100">
                                        <span x-text="option.name"></span>
                                        <span x-show="isSelected(option)" class="text-teal-500">✔</span>
                                    </div>
                                </template>
                                <template x-if="filteredOptions.length === 0">
                                    <div class="px-4 py-3 text-center text-gray-500">{{ __('documents.services_none') }}</div>
                                </template>
                            </div>
                            <!-- Selected items -->
                            <div class="flex flex-wrap gap-2 mt-2">
                                <template x-for="item in selectedItems" :key="item.id">
                                    <div class="flex items-center justify-center px-2 py-1 m-1 font-medium text-teal-700 bg-teal-100 border border-teal-300 rounded-full">
                                        <span x-text="item.name"></span> (<span class="mx-1 font-serif text-sm" x-text="item.price"></span>AFN)
                                        <button @click="removeItem(item.id)" class="ml-2 text-teal-600 hover:text-teal-400">&times;</button>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <input type="hidden" :value="selectedItems.map(item => item.id).join(',')" name="selectedServices">
                    </div> -->


</div>

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    @page {
        size: auto;
        margin: 20mm;
    }

    @media print {
        body {
            padding: 0;
            background: white;
            font-size: 12pt;
            line-height: 1.3;
        }

        .no-print {
            display: none !important;
        }

        .print-container {
            box-shadow: none;
            border: none;
        }

        .section {
            page-break-inside: avoid;
            margin-bottom: 1.5rem;
        }

        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            padding: 10px;
            background: linear-gradient(to right, #2563eb, #4f46e5);
            color: white;
            z-index: 100;
        }

        main {
            margin-top: 80px;
            margin-bottom: 60px;
        }

        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 40px;
            padding: 5px;
            background: white;
            border-top: 1px solid #ddd;
            z-index: 100;
        }

        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            opacity: 0.1;
            font-size: 80px;
            color: #999;
            pointer-events: none;
            z-index: -1;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Add page numbers when printing
    document.addEventListener('DOMContentLoaded', function() {
        // Add watermark when printing
        window.addEventListener('beforeprint', function() {
            const watermark = document.createElement('div');
            watermark.className = 'watermark';
            watermark.textContent = 'CONFIDENTIAL';
            document.body.appendChild(watermark);
        });

        // Remove watermark after printing
        window.addEventListener('afterprint', function() {
            const watermark = document.querySelector('.watermark');
            if (watermark) {
                watermark.remove();
            }
        });
    });
</script>
@endpush