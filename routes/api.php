<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookController;

// Test route to verify API is working
Route::get('/test', function () {
    return response()->json(['message' => 'API is working!', 'timestamp' => now()]);
});

// Book management routes
Route::prefix('v1')->group(function () {
    Route::get('books/search', [BookController::class, 'search']);
    Route::apiResource('books', BookController::class);
});