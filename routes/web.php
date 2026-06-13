<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\ReceivableController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/about', function () {
    return view('about.index');
})->name('about');

Route::resource('suppliers', SupplierController::class);
Route::resource('debts',     DebtController::class);
Route::resource('receivables', ReceivableController::class);

// Cicilan piutang
Route::get( 'receivables/{id}/pay',     [ReceivableController::class, 'showPay'])->name('receivables.showPay');
Route::post('receivables/{id}/pay',     [ReceivableController::class, 'pay']    )->name('receivables.pay');
Route::post('receivables/{id}/pay-all', [ReceivableController::class, 'payAll'] )->name('receivables.payAll');

// Tandai lunas hutang supplier via AJAX
Route::post('/debts/{id}/pay', [DebtController::class, 'markLunas'])->name('debts.pay');