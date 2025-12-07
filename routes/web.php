<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\TransactionController;

Route::get('/', fn() => redirect('/menu'))->middleware('auth');

Route::middleware('auth')->group(function() {
    Route::resource('menu', MenuController::class);
    Route::resource('transaction', TransactionController::class);
    Route::post('transaction/{transaction}/update-status', [TransactionController::class, 'updateStatus'])->name('transaction.updateStatus');
    
Route::get('transaction/{transaction}/print', [TransactionController::class, 'printNota'])->name('transaction.print');
Route::get('transaction/recap/daily', [TransactionController::class, 'printRecap'])->name('transaction.recap');

});


require __DIR__.'/auth.php';
