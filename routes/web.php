<?php

use App\Http\Controllers\BudgetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'wallet.session'])->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/api/dashboard', [DashboardController::class, 'data']);
    Route::get('/export/csv', [DashboardController::class, 'exportCsv']);

    Route::post('/transactions', [TransactionController::class, 'store'])
        ->middleware('throttle:transactions');
    Route::delete('/transactions/{id}', [TransactionController::class, 'destroy']);

    Route::post('/budgets', [BudgetController::class, 'store']);
});
