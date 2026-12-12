<?php

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

/*
| File ini didaftarkan di bootstrap/app.php dengan prefix 'api' dan middleware 'api',
| jadi semua route di bawah otomatis jadi /api/...
*/

Route::get('/payment-methods', [PaymentController::class, 'methods']);

Route::middleware('auth:sanctum')->group(function () {
    // /me harus di atas /{id}, kalau nggak "me" dianggap sebagai id
    Route::get('/transactions/me', [TransactionController::class, 'mine']);
    Route::post('/transactions', [TransactionController::class, 'store']);
    Route::get('/transactions/{id}', [TransactionController::class, 'show'])->whereNumber('id');
    Route::post('/transactions/{id}/pay', [PaymentController::class, 'pay'])->whereNumber('id');

    Route::post('/admin/transactions/{id}/verify', [TransactionController::class, 'verify'])->whereNumber('id');
});
