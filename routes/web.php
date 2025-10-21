<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('game.index');
});

// Game routes
Route::middleware(['auth'])->group(function () {
    Route::get('/game', [GameController::class, 'index'])->name('game.index');
    Route::post('/game/unlock-egg', [GameController::class, 'unlockEgg'])->name('game.unlock-egg');
});

// API routes for AJAX calls
Route::middleware(['auth'])->prefix('api')->group(function () {
    Route::post('/click-egg', [App\Http\Controllers\Api\EggController::class, 'clickEgg'])->name('api.click-egg');
    Route::get('/game-state', [App\Http\Controllers\Api\EggController::class, 'getGameState'])->name('api.game-state');
});

// Authentication routes (if needed)
Auth::routes();

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
