<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/games', [GameController::class, 'index'])->name('games.index');
Route::get('/games/{id}', [GameController::class, 'show'])->whereNumber('id')->name('games.show');
Route::get('/games/{id}/products', [GameController::class, 'products'])->whereNumber('id')->name('games.products');
