<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Frontend\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\Frontend\HomeController::class, 'index']);

// Game routes (public - no auth required for demo play)
Route::get('/games',                  [GameController::class, 'lobby'])->name('games.index');
Route::get('/games/{provider}',       [GameController::class, 'lobby'])->name('games.provider');
Route::get('/game/play/{provider}/{gameId}', [GameController::class, 'play'])->name('games.play');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

