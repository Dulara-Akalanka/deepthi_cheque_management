<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ChequeController;
use App\Http\Controllers\RecordsController;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Bank Management
    Route::get('/bank', [BankController::class, 'index'])->name('bank.index');
    Route::post('/bank', [BankController::class, 'store'])->name('bank.store');
    Route::patch('/bank/{bank}/status', [BankController::class, 'updateStatus'])->name('bank.updateStatus');
    Route::delete('/bank/{bank}', [BankController::class, 'destroy'])->name('bank.destroy');

    // Company Management
    Route::post('/company', [CompanyController::class, 'store'])->name('company.store');
    Route::patch('/company/{company}', [CompanyController::class, 'update'])->name('company.update');
    Route::delete('/company/{company}', [CompanyController::class, 'destroy'])->name('company.destroy');
    
    // Cheque Calendar and Management
    Route::get('/cheque/calendar', [ChequeController::class, 'calendar'])->name('cheque.calendar');
    Route::post('/cheque', [ChequeController::class, 'storeCheque'])->name('cheque.storeCheque');
    Route::patch('/cheque/{cheque}', [ChequeController::class, 'updateCheque'])->name('cheque.updateCheque');
    // COMMENTED OUT - Deposits feature disabled
    // Route::post('/deposit', [ChequeController::class, 'storeDeposit'])->name('cheque.storeDeposit');
    // Route::patch('/deposit/{deposit}', [ChequeController::class, 'updateDeposit'])->name('cheque.updateDeposit');
    Route::get('/cheque/getByDate', [ChequeController::class, 'getByDate'])->name('cheque.getByDate');
    
    // Records
    Route::get('/records', [RecordsController::class, 'index'])->name('records.index');
});

// Redirect root to login or dashboard
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});
