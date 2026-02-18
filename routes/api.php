<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DestinationController;
use App\Http\Controllers\Api\ChatbotController; // TAMBAHKAN INI

Route::get('/destinations', [DestinationController::class, 'index']);
Route::get('/destinations/{id}', [DestinationController::class, 'show']);
Route::post('/chatbot', [ChatbotController::class, 'chat']);
Route::apiResource('destinations', DestinationController::class);
