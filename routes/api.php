<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\DeveloperController;
use App\Http\Controllers\PublisherController;

Route::apiResource('users', UserController::class);
Route::apiResource('games', GameController::class);
Route::apiResource('developers', DeveloperController::class);
Route::apiResource('publishers', PublisherController::class);

Route::get('/ping', fn () => response()->json(['ok' => true]));