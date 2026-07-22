<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\MovieController;
use App\Models\Cart;
use App\Models\Movie;
use Illuminate\Support\Facades\Route;



Route::get('/', [MovieController::class, 'index']) ->name('index');

Route::get('/movies/create',[MovieController::class, 'create'])->name('movies.create');
Route::post('/movies',[MovieController::class, 'store'])->name('movies.store');

Route::get('/movies/{movie}/edit', [MovieController::class, 'edit'])->name('movies.edit');
Route::put('/movies/{movie}',[MovieController::class, 'update'])
    ->name('movies.update');

Route::get('movies/{movie}',[MovieController::class, 'show'])->name('movies.show');

Route::delete('/movies/{movie}', [MovieController::class, 'destroy'])->name('movies.destory');



Route::get('cart',[CartController::class, 'index'])->name('cart.index');
Route::post('cart/{movie}', [CartController::class, 'store'])->name('cart.store');



