<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChoiceController;
use App\Http\Controllers\PollController;
use App\Http\Controllers\VoteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::put('change-password', [AuthController::class, 'changePassword']);

    Route::prefix('/poll')->group(function () {
        Route::post('/', [PollController::class, 'post']);
        Route::get('/', [PollController::class, 'get']);
        Route::get('/{id}', [PollController::class, 'getById']);
        Route::delete('/', [PollController::class, 'delete']);
    });

    Route::prefix('/choice')->group(function () {
        Route::post('/', [ChoiceController::class, 'post']);
    });

    Route::prefix('/vote')->group(function () {
        Route::post('/', [VoteController::class, 'post']);
        Route::get('/', [VoteController::class, 'getResult']);
    });
});
