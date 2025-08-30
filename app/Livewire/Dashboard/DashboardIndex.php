<?php

namespace App\Livewire\Dashboard;

use App\Livewire\Actions\Logout;
use Livewire\Component;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Payment;
use App\Models\DrugStock;
use App\Models\DrugStockTransaction;
use App\Models\Sale;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardIndex extends Component
{
    public $stats = [];
    public $appointmentsData = [];
    public $revenueData = [];
    public $recentPayments = [];
    public $upcomingAppointments = [];
    public $lowStockAlerts = [];

    public $appointmentsChartData = [];
    public $revenueChartData = [];
    protected $listeners = ['refreshDashboard' => '$refresh'];

    public function mount()
    {
        $this->loadStats();
        $this->loadRecentPayments();
        $this->loadUpcomingAppointments();
        $this->loadAppointmentsChartData();
        $this->loadRevenueChartData();
    }


    public function logout(Logout $logout)
    {
        Log::info('Logout method triggered');

        $logout();
        return redirect('/')->with('navigate', true);
    }
    protected function loadStats()
    {
        $this->stats = [
            'total_patients' => Patient::count(),
            'today_appointments' => Appointment::whereDate('start', today())->count(),
            'monthly_revenue' => Payment::whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->sum('amount'),
            'drugs_in_stock' => DrugStockTransaction::sum('quantity'),
            'low_stock_items' => DrugStockTransaction::whereColumn('quantity', '<', 'minimum_stock')->count(),
            'pending_appointments' => Appointment::where('status', 'attented')->count(),
        ];
    }



    protected function loadRecentPayments()
    {
        // eager load nested relation (document -> patient)
        $payments = Payment::with('document.patient')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Normalize: if document is a collection, pick the first one; otherwise keep the model
        $this->recentPayments = $payments->map(function ($payment) {
            $doc = $payment->document;

            // if it's a collection, pick first; otherwise keep as-is
            if ($doc instanceof \Illuminate\Support\Collection || $doc instanceof \Illuminate\Database\Eloquent\Collection) {
                $payment->document_single = $doc->first(); // may be null if empty
            } else {
                $payment->document_single = $doc;
            }

            return $payment;
        });
    }

    protected function loadAppointmentsChartData()
    {
        $months = collect();
        $startDate = now()->subMonths(5)->startOfMonth();

        // Generate last 6 months
        for ($i = 0; $i < 6; $i++) {
            $month = $startDate->copy()->addMonths($i);
            $months->push([
                'label' => $month->format('M'),
                'start' => $month->startOfMonth(),
                'end' => $month->endOfMonth(),
            ]);
        }

        // Get appointment data
        $appointmentData = Appointment::where('start', '>=', $startDate)
            ->get()
            ->groupBy(function ($appointment) {
                return $appointment->created_at->format('M');
            });

        $this->appointmentsChartData = [
            'labels' => $months->pluck('label')->all(), // Convert to array
            'datasets' => [
                'completed' => $months->map(function ($month) use ($appointmentData) {
                    return $appointmentData->get($month['label'], collect())
                        ->where('status', 'attended')
                        ->count();
                })->all(), // Convert to array
                'scheduled' => $months->map(function ($month) use ($appointmentData) {
                    return $appointmentData->get($month['label'], collect())
                        ->where('status', 'absent')
                        ->count();
                })->all(), // Convert to array
                'cancelled' => $months->map(function ($month) use ($appointmentData) {
                    return $appointmentData->get($month['label'], collect())
                        ->where('status', 'cancelled')
                        ->count();
                })->all(), // Convert to array
            ]
        ];
    }

    protected function loadRevenueChartData()
    {
        $months = collect();
        $startDate = now()->subMonths(5)->startOfMonth();

        // Generate last 6 months
        for ($i = 0; $i < 6; $i++) {
            $month = $startDate->copy()->addMonths($i);
            $months->push([
                'label' => $month->format('M'),
                'start' => $month->startOfMonth(),
                'end' => $month->endOfMonth(),
            ]);
        }

        // Get revenue data
        $revenueData = Payment::whereBetween('date', [
            $startDate,
            now()->endOfMonth()
        ])->get()
            ->groupBy(function ($payment) {
                return $payment->date->format('M');
            });

        $this->revenueChartData = [
            'labels' => $months->pluck('label')->all(), // Convert to array
            'revenue' => $months->map(function ($month) use ($revenueData) {
                return $revenueData->get($month['label'], collect())
                    ->sum('amount');
            })->all() // Convert to array
        ];
    }


    protected function loadUpcomingAppointments()
    {
        $this->upcomingAppointments = Appointment::with('document')
            ->whereDate('created_at', '>=', today())
            ->orderBy('created_at')
            ->take(5)
            ->get();
    }









    public function render()
    {
        $payments = Payment::with('document.patient')->orderByDesc('date')->take(5)->get();
        $appointments = Appointment::with('document.patient')->orderByDesc('start')->take(5)->get();

        return view('livewire.dashboard.dashboard-index', [
            'appointmentsChartData' => $this->appointmentsChartData,
            'revenueChartData' => $this->revenueChartData,
            'payments' => $payments,
            'appointments' => $appointments,
            'user' => Auth::user()

        ])->layout('layouts.app');
    }
}
