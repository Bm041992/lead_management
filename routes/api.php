<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadApiController;
use App\Http\Controllers\AuthApiController;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthApiController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    // Route for listing leads
    
    Route::get('/leads', [LeadApiController::class, 'index']);
    // Route for updating a lead
    Route::put('/edit/{lead}', [LeadApiController::class, 'update']);
    Route::get('/logout', [AuthApiController::class, 'logout']);
});
Route::post('/register', [LeadApiController::class, 'register']);