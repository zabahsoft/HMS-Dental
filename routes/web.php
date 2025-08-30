<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Livewire\Dashboard\DashboardIndex;
use App\Livewire\Department\DepartmentIndex;
use App\Livewire\Department\DepartmentShow;
use App\Livewire\Store\Drugs\Sales\SaleIndex;
use App\Livewire\Store\Sales\Show;
use App\Models\Drug;
use App\Models\Prescription;
use Illuminate\Support\Facades\Route;
Route::redirect('/', '/dashboard', 301);
Route::view('/print', 'print');


Route::middleware('auth')->group(function () {

    Route::get('dashboard', DashboardIndex::class)->name('dashboard.index');

    Route::get('dashboard', DashboardIndex::class)->name('dashboard');
    Route::get('dashboard', DashboardIndex::class)->name('dashboard.index');
 Route::get('dashboardIndex', DashboardIndex::class)->name('dashboard.index');



    Route::get('users', \App\Livewire\User\Index::class)
        ->name('users.index');
    Route::get('users/create', \App\Livewire\User\Create::class)
        ->middleware(['auth', 'verified'])
        ->name('users.create');
  Route::get('/users/{id}/edit', \App\Livewire\User\Edit::class)->name('users.edit');

    Route::get('patients', \App\Livewire\Patient\Index::class) ->name('patients.index');
    Route::get('patients/create', \App\Livewire\Patient\Create::class)->name('patients.create');

    Route::get('patients/{id}/edit', \App\Livewire\Patient\Edit::class)->name('patients.edit');
    Route::get('/patients/{patient}', \App\Livewire\Patient\Show::class)->name('patients.show');

    // routes/web.php
    Route::get('/documents/{document}', \App\Livewire\Patient\Documents\Show::class)->name('documents.show');


    Route::get('/departments', DepartmentIndex::class)->name('departments.index');
    Route::get('/departments/{department}', DepartmentShow::class)->name('departments.show');




    Route::get('/drugs', \App\Livewire\Store\DrugStore::class)->name('drugs.index');
    Route::get('/sales', \App\Livewire\Store\Sales\Index::class)->name('sales.index');
    Route::get('/transaction', \App\Livewire\Store\Transactions\Index::class)->name('transaction.index');


Route::get('/sales/{sale}', Show::class)->name('sales.show');

});

use App\Notifications\TelegramNotification;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Notification;

Route::get('/send-telegram', function () {
    Notification::route('telegram', env('5540710356'))
        ->notify(new TelegramNotification("🔥 Mohammad, your Laravel Telegram setup works!"));

    return "Telegram notification sent!";
});



Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

    Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');


Route::get('language/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'fa'])) {
        session()->put('locale', $locale);
         App::setLocale($locale);
    }
    return redirect()->back();
})->name('language.switch');

Route::get('/patients/{patient}/prescriptions/{prescription}/print', function ($patientId, $prescriptionId) {
    $prescription = Prescription::with(['user', 'document', 'prescriptionItems'])
        ->where('id', $prescriptionId)

        ->firstOrFail();

    return view('print.prescription', ['prescription' => $prescription]);
})->name('patient.prescription.print');

Route::get('/printDrugs', function () {
    $drugs = Drug::all();

    return view('print.drugs', ['drugs' => $drugs]);
})->name('drugs.print');


require __DIR__.'/auth.php';
