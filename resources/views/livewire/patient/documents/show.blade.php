<div>
    <!-- Main container -->
    <div class="max-w-6xl p-4 mx-auto sm:p-6 print:p-0 print:max-w-full">
        <!-- Print controls (hidden when printing) -->
        <div class="flex items-center justify-between mb-8 print:fixed print:z-50 print:w-full print:p-2 print:top-0 print:bg-white">
            <h1 class="text-3xl font-bold text-blue-700">
                <i class="mr-2 fas fa-file-medical"></i> {{ __('documents.patient_document') }}
            </h1>
            <div class="flex items-center gap-x-2">
                <button onclick="window.history.back()" class="flex items-center px-4 py-2 text-white bg-blue-600 rounded-lg print:hidden hover:bg-blue-700">
                    <i class="mr-2 fas fa-arrow-left"></i> {{ __('documents.back') }}
                </button>
                <button onclick="window.print()" class="flex items-center px-4 py-2 text-white bg-blue-600 rounded-lg print:hidden hover:bg-blue-700">
                    <i class="mr-2 fas fa-print"></i> {{ __('documents.print_document') }}
                </button>
            </div>
        </div>

        <!-- Document container with print-specific styling -->
        <div class="overflow-hidden bg-white shadow-xl rounded-xl print:shadow-none print:rounded-none print:border-0">
            <!-- Document header (repeats on each printed page) -->
            <header class="p-6 text-white bg-gradient-to-r from-blue-600 to-indigo-700">
                <div class="print:flex print:items-center print:justify-between print:w-full">
                    <div class="flex items-center justify-between p-3 mt-4 space-y-1 rounded-lg print:flex print:items-center print:justify-between print:w-full md:mt-0 bg-white/20 print:bg-gray-800">
                        <div class="space-y-1">
                            <p class="font-semibold text-green-200">{{ __('documents.patient_document') }}:
                                <span class="font-normal text-white print:text-black">{{ $document->type }}</span>
                            </p>
                            <p class="font-semibold text-green-200">{{ __('documents.document_id') }}:
                                <span class="font-normal text-white print:text-black">{{ $document->id }}</span>
                            </p>
                        </div>
                        <div class="space-y-1">
                            <p class="font-semibold">Created: <span class="font-normal">{{ $document->created_at->format('M d, Y') }}</span></p>
                            <p class="text-sm font-semibold">Status:
                                <span @class([
                                    'px-2 py-1 text-xs rounded-full',
                                    'bg-green-100 text-green-800'=> $document->status === 'open',
                                    'bg-gray-100 text-gray-800' => $document->status === 'closed',
                                ])>
                                    {{ Str::headline($document->status) }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main content area with print margins -->
            <main class="p-6 print:pt-8 print:pb-16">

                <!-- Patient Information -->
                <div class="mb-10 section print:mb-6">
                    <h2 class="flex items-center pb-2 mb-4 text-xl font-bold text-gray-800 border-b border-gray-200 print:text-lg">
                        <i class="mr-2 text-blue-600 fas fa-user-injured print:text-sm"></i> {{ __('documents.patient_information') }}
                    </h2>
                    <div class="flex flex-col overflow-x-auto">
                        <div class="grid grid-cols-1 md:grid-cols-2">

                            <!-- Left Column -->
                            <div class="border divide-y space-y rounded-l-xl">
                                <div class="flex items-center justify-between px-2 py-1">
                                    <label class="text-sm font-semibold text-gray-500">{{ __('documents.full_name') }}:</label>
                                    <p class="text-base font-medium text-gray-900">{{ $document->patient->first_name }} {{ $document->patient->last_name }}</p>
                                </div>
                                <div class="flex items-center justify-between px-2 py-1">
                                    <label class="text-sm font-semibold text-gray-500">{{ __('documents.gender') }}:</label>
                                    <p class="text-base font-medium text-gray-900">{{ ucfirst($document->patient->sex) }}</p>
                                </div>
                                <div class="flex items-center justify-between px-2 py-1">
                                    <label class="text-sm font-semibold text-gray-500">{{ __('documents.age') }}:</label>
                                    <p class="text-base font-medium text-gray-900">{{ $document->patient->age ?? __('document.no_data') }}</p>
                                </div>
                                <div class="flex items-center justify-between px-2 py-1">
                                    <label class="text-sm font-semibold text-gray-500">{{ __('documents.marital_status') }}:</label>
                                    <p class="text-base font-medium text-gray-900">{{ ucfirst($document->patient->material_status ?? __('document.no_data')) }}</p>
                                </div>
                                @if($document->patient->material_status === 'married' && $document->patient->sex === 'female')
                                    <div class="flex items-center justify-between px-2 py-1 border">
                                        <label class="text-sm font-semibold text-gray-500">{{ __('documents.husband_name') }}:</label>
                                        <p class="text-base font-medium text-gray-900">{{ $document->patient->husband_name ?? __('document.no_data') }}</p>
                                    </div>
                                @endif
                                @if($document->patient->nid)
                                    <div class="flex items-center justify-between px-2 py-1">
                                        <label class="text-sm font-semibold text-gray-500">{{ __('documents.national_id') }}:</label>
                                        <p class="text-base font-medium text-gray-900">{{ $document->patient->nid }}</p>
                                    </div>
                                @endif
                                <div class="flex items-center justify-between px-2 py-1">
                                    <label class="text-sm font-semibold text-gray-500">{{ __('documents.father_name') }}:</label>
                                    <p class="text-base font-medium text-gray-900">{{ $document->patient->father_name ?? __('document.no_data') }}</p>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="border divide-y rounded-r-xl">
                                <div class="flex items-center justify-between px-2 py-1">
                                    <label class="text-sm font-semibold text-gray-500">{{ __('documents.phone_number') }}:</label>
                                    <p class="text-base font-medium text-gray-900">{{ $document->patient->phone_number }}</p>
                                </div>
                                @if($document->patient->secondary_phone_number)
                                    <div class="flex items-center justify-between px-2 py-1">
                                        <label class="text-sm font-semibold text-gray-500">{{ __('documents.secondary_phone') }}:</label>
                                        <p class="text-base font-medium text-gray-900">{{ $document->patient->secondary_phone_number }}</p>
                                    </div>
                                @endif
                                @if($document->patient->email)
                                    <div class="flex items-center justify-between px-2 py-1">
                                        <label class="text-sm font-semibold text-gray-500">{{ __('documents.email') }}:</label>
                                        <p class="text-base font-medium text-gray-900">{{ $document->patient->email }}</p>
                                    </div>
                                @endif
                                <div class="flex items-center justify-between px-2 py-1">
                                    <label class="text-sm font-semibold text-gray-500">{{ __('documents.address') }}:</label>
                                    <p class="text-base font-medium text-gray-900">{{ $document->patient->address }}</p>
                                </div>
                                @if($document->patient->secondary_address)
                                    <div class="flex items-center justify-between px-2 py-1">
                                        <label class="text-sm font-semibold text-gray-500">{{ __('documents.secondary_address') }}:</label>
                                        <p class="text-base font-medium text-gray-900">{{ $document->patient->secondary_address }}</p>
                                    </div>
                                @endif
                                @if($document->patient->interducer)
                                    <div class="flex items-center justify-between px-2 py-1">
                                        <label class="text-sm font-semibold text-gray-500">{{ __('documents.introducer') }}:</label>
                                        <p class="text-base font-medium text-gray-900">{{ $document->patient->interducer }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Document Details Section -->
                <div class="my-8 section print:mb-6">
                    <h2 class="flex items-center pb-2 mb-4 text-xl font-bold text-gray-800 border-b border-gray-200 print:text-lg">
                        <i class="mr-2 text-blue-600 fas fa-file-alt print:text-sm"></i> {{ __('documents.document_details') }}
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2">
                        <!-- Left Column -->
                        <div class="border divide-y space-y rounded-l-xl">
                            <div class="flex items-center justify-between px-2 py-1">
                                <label class="text-sm font-semibold text-gray-500">{{ __('documents.document_type') }}:</label>
                                <p class="text-base font-medium text-gray-900">{{ $document->type ?? __('document.no_data') }}</p>
                            </div>
                            <div class="flex items-center justify-between px-2 py-1">
                                <label class="text-sm font-semibold text-gray-500">{{ __('documents.services') }}:</label>
                                <p class="text-base font-medium text-gray-900">Service Name</p>
                            </div>
                            <div class="flex items-center justify-between px-2 py-1">
                                <label class="text-sm font-semibold text-gray-500">{{ __('documents.start_date') }}:</label>
                                <p class="text-base font-medium text-gray-900">{{ $document->created_at->format('M d, Y') }}</p>
                            </div>
                            <div class="flex items-center justify-between px-2 py-1">
                                <label class="text-sm font-semibold text-gray-500">{{ __('documents.end_date') }}:</label>
                                <p class="text-base font-medium text-gray-900">{{ $document->updated_at->format('M d, Y') }}</p>
                            </div>
                            <div class="flex items-center justify-between px-2 py-1 border">
                                <label class="text-sm font-semibold text-gray-500">{{ __('documents.created_by') }}:</label>
                                <p class="text-base font-medium text-gray-900">{{ $document->user->name ?? __('document.no_data') }}</p>
                            </div>
                            <div class="flex items-center justify-between px-2 py-1">
                                <label class="text-sm font-semibold text-gray-500">{{ __('documents.description') }}:</label>
                                <p class="text-base font-medium text-gray-900">{{ $document->description ?? __('document.no_data') }}</p>
                            </div>
                        </div>

                        <!-- Right Column (Payment) -->
                        <div class="border divide-y rounded-r-xl">
                            <div class="flex items-center justify-center px-2 py-1">
                                <label class="font-semibold text-green-500">{{ __('documents.payment_details') }}</label>
                            </div>
                            <div class="flex items-center justify-around px-2 py-1 text-end">
                                <label class="text-sm font-semibold text-gray-500">{{ __('documents.total_price') }}:</label>
                                <p class="text-sm py-0.5 font-normal text-gray-900">{{ number_format($document->departmentServices->sum('price')) }} Afg</p>
                            </div>
                            <div class="flex items-center justify-around px-2 py-1 text-end">
                                <label class="text-sm font-semibold text-gray-500">{{ __('documents.discount') }}:</label>
                                <p class="text-sm py-0.5 font-normal text-gray-900">20%</p>
                            </div>
                            <div class="flex items-center justify-around px-2 py-1 text-end">
                                <label class="text-sm font-semibold text-gray-500">{{ __('documents.total_payable') }}:</label>
                                <p class="text-sm py-0.5 font-normal text-gray-900">{{ number_format($document->departmentServices->sum('price') * 0.8) }} Afg</p>
                            </div>
                            <div class="flex items-center justify-around px-2 py-1 text-end">
                                <label class="text-sm font-semibold text-gray-500">{{ __('documents.all_paid') }}:</label>
                                <p class="text-sm py-0.5 font-normal text-gray-900">{{ number_format($document->payments->sum('amount')) }} Afg</p>
                            </div>
                            <div class="flex items-center justify-around p-2 text-end">
                                <label class="text-sm font-semibold text-gray-500">{{ __('documents.remained') }}:</label>
                                <p class="text-base font-semibold text-gray-900">{{ number_format(($document->departmentServices->sum('price') * 0.8) - $document->payments->sum('amount')) }} Afg</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stomatology Plans -->
                <div class="mb-10 section print:mb-6">
                    <h2 class="flex items-center pb-2 mb-4 text-xl font-bold text-gray-800 border-b border-gray-200 print:text-lg">
                        <i class="mr-2 text-blue-600 fas fa-calendar-check print:text-sm"></i> {{ __('documents.stomatology_plans') }}
                    </h2>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        @foreach(['a','b','c','d'] as $plan)
                        <div class="px-4 pt-3 pb-4 border rounded-xl border-amber-300">
                            <h1 class="text-base font-semibold">{{ __('documents.plan_' . $plan) }}</h1>
                            <h2 class="text-[15px] text-gray-700">{{ $document->{'stomatology_plan_'. $plan} ?? __('document.plan_' . $plan) }}</h2>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Related Appointments -->
                <div class="mb-10 section print:mb-6">
                    <h2 class="flex items-center pb-2 mb-4 text-xl font-bold text-gray-800 border-b border-gray-200 print:text-lg">
                        <i class="mr-2 text-blue-600 fas fa-calendar-check print:text-sm"></i> {{ __('documents.related_appointments') }}
                    </h2>
                    @if($document->appointments && $document->appointments->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 print:text-xs">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-2 py-3 text-xs font-medium text-left text-gray-500 uppercase print:px-2 print:py-1">{{ __('documents.num') }}</th>
                                    <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase print:px-2 print:py-1">{{ __('documents.date') }}</th>
                                    <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase print:px-2 print:py-1">{{ __('documents.time') }}</th>
                                    <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase print:px-2 print:py-1">{{ __('documents.status') }}</th>
                                    <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase print:px-2 print:py-1">{{ __('documents.notes') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($document->appointments as $appointment)
                                <tr>
                                    <td class="px-4 py-4 whitespace-nowrap print:px-2 print:py-2">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap print:px-2 print:py-2">
                                        @php $carbonTime = \Carbon\Carbon::createFromTimestamp($appointment->time); @endphp
                                        <div class="font-medium text-gray-900">{{ $carbonTime->format('M d, Y') }}</div>
                                    </td>
                                    <td>
                                        <div class="text-sm text-gray-500">{{ $carbonTime->format('h:i A') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap print:px-2 print:py-2">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                        {{ $appointment->status == 'completed' ? 'bg-green-100 text-green-800' : ($appointment->status == 'scheduled' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500 print:px-2 print:py-2 print:text-xs">{{ $appointment->description ?? __('document.no_appointments') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="p-4 border-l-4 border-blue-400 rounded bg-blue-50 print:p-2 print:text-sm">
                        <p class="text-blue-700"><i class="mr-2 fas fa-info-circle"></i> {{ __('documents.no_appointments') }}</p>
                    </div>
                    @endif
                </div>

                <!-- Additional Notes -->
                <div class="section print:mb-6">
                    <h2 class="flex items-center pb-2 mb-4 text-xl font-bold text-gray-800 border-b border-gray-200 print:text-lg">
                        <i class="mr-2 text-blue-600 fas fa-sticky-note print:text-sm"></i> {{ __('documents.additional_notes') }}
                    </h2>
                    <p class="text-gray-700">{{ $document->additional_notes ?? __('document.no_data') }}</p>
                </div>

                <!-- Sensitive Info -->
                <div class="p-4 my-6 border-l-4 border-yellow-400 rounded bg-yellow-50 print:bg-yellow-100 print:p-2 print:text-sm">
                    <p class="font-semibold text-yellow-800">{{ __('documents.sensitive_info') }}</p>
                </div>
            </main>
        </div>
    </div>
</div>
