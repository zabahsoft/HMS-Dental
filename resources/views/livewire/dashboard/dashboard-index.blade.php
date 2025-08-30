<div>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">{{ __('dashboard.dashboard') }}</h1>
            <p class="text-gray-600">{{ __('dashboard.welcome', ['name' => $user->name]) }}</p>
        </div>
    </x-slot>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 gap-6 mb-6 md:grid-cols-2 lg:grid-cols-4">
        <!-- Total Patients -->
        <div class="p-6 bg-white shadow rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500">{{ __('dashboard.total_patients') }}</p>
                    <p class="mt-2 text-3xl font-bold">{{ number_format($stats['total_patients'] ?? 0) }}</p>
                    <p class="mt-1 text-sm text-green-500">
                        <i class="mr-1 fas fa-user-plus"></i> {{ __('dashboard.growth', ['value' => rand(5, 15)]) }}
                    </p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <i class="text-2xl text-blue-500 fas fa-user-injured"></i>
                </div>
            </div>
        </div>

        <!-- Today's Appointments -->
        <div class="p-6 bg-white shadow rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500">{{ __('dashboard.today_appointments') }}</p>
                    <p class="mt-2 text-3xl font-bold">{{ $stats['today_appointments'] ?? 0 }}</p>
                    <p class="mt-1 text-sm text-blue-500">
                        <i class="mr-1 fas fa-clock"></i> {{ __('dashboard.pending', ['value' => $stats['pending_appointments'] ?? 0]) }}
                    </p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <i class="text-2xl text-green-500 fas fa-calendar-check"></i>
                </div>
            </div>
        </div>

        <!-- Monthly Revenue -->
        <div class="p-6 bg-white shadow rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500">{{ __('dashboard.monthly_revenue') }}</p>
                    <p class="mt-2 text-3xl font-bold">${{ number_format($stats['monthly_revenue'] ?? 0) }}</p>
                    <p class="mt-1 text-sm text-green-500">
                        <i class="mr-1 fas fa-arrow-up"></i> {{ __('dashboard.from_last_month', ['value' => rand(5, 10)]) }}
                    </p>
                </div>
                <div class="p-3 bg-purple-100 rounded-full">
                    <i class="text-2xl text-purple-500 fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>

        <!-- Drugs in Stock -->
        <div class="p-6 bg-white shadow rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500">{{ __('dashboard.drugs_in_stock') }}</p>
                    <p class="mt-2 text-3xl font-bold">{{ number_format($stats['drugs_in_stock'] ?? 0) }}</p>
                    <p class="mt-1 text-sm text-red-500">
                        <i class="mr-1 fas fa-exclamation-triangle"></i> {{ __('dashboard.low_stock', ['value' => $stats['low_stock_items'] ?? 0]) }}
                    </p>
                </div>
                <div class="p-3 bg-yellow-100 rounded-full">
                    <i class="text-2xl text-yellow-500 fas fa-pills"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 gap-6 mb-6 lg:grid-cols-2">
        <!-- Appointments Chart -->
        <div class="p-6 bg-white shadow rounded-xl">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold">{{ __('dashboard.appointments_overview') }}</h2>
                <select class="px-3 py-1 text-sm border rounded-lg">
                    <option>{{ __('dashboard.last_7_days') }}</option>
                    <option selected>{{ __('dashboard.last_30_days') }}</option>
                    <option>{{ __('dashboard.last_90_days') }}</option>
                </select>
            </div>
            <div class="h-80">
                <canvas id="appointmentsChart"></canvas>
            </div>
        </div>

        <!-- Revenue Chart -->
        <div class="p-6 bg-white shadow rounded-xl">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold">{{ __('dashboard.revenue_overview') }}</h2>
                <select class="px-3 py-1 text-sm border rounded-lg">
                    <option>{{ __('dashboard.last_7_days') }}</option>
                    <option selected>{{ __('dashboard.last_30_days') }}</option>
                    <option>{{ __('dashboard.last_90_days') }}</option>
                </select>
            </div>
            <div class="h-80">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Tables Row -->
    <div class="grid grid-cols-1 gap-6 mb-6 lg:grid-cols-2">
        <!-- Recent Payments -->
        <div class="bg-white shadow rounded-xl">
            <div class="p-6 border-b">
                <h2 class="text-lg font-semibold">{{ __('dashboard.recent_payments') }}</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">{{ __('dashboard.patient') }}</th>
                            <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">{{ __('dashboard.date') }}</th>
                            <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">{{ __('dashboard.service') }}</th>
                            <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">{{ __('dashboard.amount') }}</th>
                            <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">{{ __('dashboard.status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($payments as $pay)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 w-10 h-10">
                                        <img class="w-10 h-10 rounded-full" src="{{'storage/'. optional(optional($pay->document)->patient)->profile}}" alt="">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ optional(optional($pay->document)->patient)->first_name }}</div>
                                        <div class="text-sm text-gray-500">ID: {{ optional(optional($pay->document)->patient)->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ \Carbon\Carbon::parse($pay->date)->format('M d, Y') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">Root Canal</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                                {{$pay->amount}} AFN
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span @class([
                                    'px-2 py-1 rounded-full text-xs font-semibold',
                                    'bg-green-100 text-green-800'=> $pay->payment_status === 'paid',
                                    'bg-yellow-100 text-yellow-800' => $pay->payment_status === 'pending',
                                    'bg-red-100 text-red-800' => $pay->payment_status === 'unpaid',
                                ])>
                                    {{ ucfirst($pay->payment_status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Upcoming Appointments -->
        <div class="bg-white shadow rounded-xl">
            <div class="p-6 border-b">
                <h2 class="text-lg font-semibold">{{ __('dashboard.upcoming_appointments') }}</h2>
            </div>
            <div class="divide-y">
                @foreach ($appointments as $appointment)
                @php
                    $carbonTime = \Carbon\Carbon::createFromTimestamp($appointment->start);
                @endphp
                <div class="flex items-center p-4 hover:bg-gray-50">
                    <div class="flex items-center justify-center flex-shrink-0 w-20 h-12 bg-blue-100 rounded-lg">
                        <span class="text-sm font-bold text-blue-600">{{ $carbonTime->format('h:i A') }}</span>
                    </div>
                    <div class="flex-1 ml-4">
                        <div class="font-medium">{{ optional(optional($appointment->document)->patient)->first_name }}</div>
                        <div class="text-sm text-gray-500">{{ $appointment->document->type }}</div>
                    </div>
                    <div class="text-sm text-gray-500">{{ $carbonTime->format('M d, Y') }}</div>
                    <div class="ml-4">
                        <span @class([
                            'px-2 w-24 py-1 text-xs rounded-full',
                            'bg-blue-100 text-blue-800'=> $appointment->status === 'attented',
                            'bg-green-100 text-green-800' => $appointment->status === 'absent',
                            'bg-red-100 text-red-800' => $appointment->status === 'canceled',
                        ])>
                            {{ __('dashboard.' . $appointment->status) }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        // Appointments Chart
        const appointmentsChart = new Chart(
            document.getElementById('appointmentsChart').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: @json($appointmentsChartData['labels']),
                    datasets: [{
                        label: '{{ __('dashboard.completed') }}',
                        data: @json($appointmentsChartData['datasets']['completed']),
                        backgroundColor: '#06b6d4',
                        borderRadius: 6
                    }, {
                        label: '{{ __('dashboard.scheduled_lbl') }}',
                        data: @json($appointmentsChartData['datasets']['scheduled']),
                        backgroundColor: '#8b5cf6',
                        borderRadius: 6
                    }, {
                        label: '{{ __('dashboard.cancelled_lbl') }}',
                        data: @json($appointmentsChartData['datasets']['cancelled']),
                        backgroundColor: '#ef4444',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { drawBorder: false } },
                        x: { grid: { display: false } }
                    }
                }
            }
        );

        // Revenue Chart
        const revenueChart = new Chart(
            document.getElementById('revenueChart').getContext('2d'), {
                type: 'line',
                data: {
                    labels: @json($revenueChartData['labels']),
                    datasets: [{
                        label: '{{ __('dashboard.revenue_lbl') }}',
                        data: @json($revenueChartData['revenue']),
                        borderColor: '#0ea5e9',
                        backgroundColor: 'rgba(14, 165, 233, 0.1)',
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { drawBorder: false } },
                        x: { grid: { display: false } }
                    }
                }
            }
        );
    </script>
</div>
