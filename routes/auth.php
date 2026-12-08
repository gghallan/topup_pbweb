<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// endpoint auth, dikerjakan di branch auth-admin
// tambahin route baru di bawah sini saja

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
});
