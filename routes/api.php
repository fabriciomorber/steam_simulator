<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\DeveloperController;
use App\Http\Controllers\PublisherController;

Route::prefix('user')->group(function() {
    Route::post('create', [UserController::class, 'store'])->name('user.create');
});

Route::prefix('developer')->group(function() {
    Route::post('create', [DeveloperController::class, 'store'])->name('developer.create');
});

Route::prefix('publisher')->group(function() {
    Route::post('create', [PublisherController::class, 'store'])->name('publisher.create');
});

Route::prefix('game')->group(function() {
    Route::post('create', [GameController::class, 'store'])->name('game.create');
});

// Route::apiResource('users', UserController::class, ['store']);
// Route::apiResource('games', GameController::class);
// Route::apiResource('developers', DeveloperController::class);
// Route::apiResource('publishers', PublisherController::class);
