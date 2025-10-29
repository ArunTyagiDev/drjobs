<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DbJobApiController;

// Public endpoints
Route::get('/jobs', [DbJobApiController::class, 'index']);
Route::get('/jobs/{id}', [DbJobApiController::class, 'show']);

// Authenticated endpoints
Route::middleware('auth.api')->group(function () {
    Route::post('/jobs', [DbJobApiController::class, 'store']);
    Route::put('/jobs/{id}', [DbJobApiController::class, 'update']);
    Route::delete('/jobs/{id}', [DbJobApiController::class, 'destroy']);
    Route::post('/jobs/{id}/apply', [DbJobApiController::class, 'apply']);
});


