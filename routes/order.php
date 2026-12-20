<?php

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// route order, dipanggil lewat routes/api.php jadi otomatis pakai prefix /api

Route::get('/payment-methods', [PaymentController::class, 'methods']);

Route::middleware('auth:sanctum')->group(function () {
    // /me harus di atas /{id}, kalau nggak "me" dianggap sebagai id
    Route::get('/transactions/me', [TransactionController::class, 'mine']);
    Route::post('/transactions', [TransactionController::class, 'store']);
    Route::get('/transactions/{id}', [TransactionController::class, 'show'])->whereNumber('id');
    Route::post('/transactions/{id}/pay', [PaymentController::class, 'pay'])->whereNumber('id');

    Route::post('/admin/transactions/{id}/verify', [TransactionController::class, 'verify'])
        ->middleware('admin')
        ->whereNumber('id');
});
