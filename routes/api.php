<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UpdateController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// App Update API Routes
Route::prefix('update')->group(function () {
    Route::post('/self-update', [UpdateController::class, 'getSelfUpdate']);
    Route::get('/app-info', [UpdateController::class, 'getAppInfo']);
});

// Temporary ping route to verify API is registered
Route::get('/ping', function () {
    return response()->json(['ok' => true, 'time' => now()->toISOString()], 200);
});
