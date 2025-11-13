<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    
    Route::get('/dashboard', [LeadController::class, 'index'])->name('dashboard');
    Route::post('/add-lead', [LeadController::class, 'add_lead'])->name('lead.create');
    Route::post('/lead-edit', [LeadController::class, 'edit'])->name('lead.edit');
    Route::patch('/lead-update', [LeadController::class, 'update'])->name('lead.update');
    Route::post('/lead-del', [LeadController::class, 'destroy'])->name('lead.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
