<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KeuzedelenController;
use App\Http\Controllers\InschrijvingController;
use App\Http\Controllers\Admin\KeuzedelenController as AdminKeuzedelenController;

// Homepage - Auto-login en redirect naar keuzedelen
Route::get('/', function () {
    $user = \App\Models\User::where('email', 'admin@school.nl')->first();
    
    if (!$user) {
        return 'Geen gebruikers gevonden! Run: php artisan db:seed';
    }
    
    auth()->login($user);
    return redirect('/keuzedelen');
});

// Protected routes
Route::middleware(['auth'])->group(function () {
    
    // Student routes
    Route::get('/keuzedelen', [KeuzedelenController::class, 'index'])->name('keuzedelen.index');
    Route::get('/keuzedelen/{keuzedeel}', [KeuzedelenController::class, 'show'])->name('keuzedelen.show');
    
    Route::post('/keuzedelen/{keuzedeel}/inschrijven', [InschrijvingController::class, 'store'])->name('inschrijvingen.store');
    Route::delete('/inschrijvingen/{inschrijving}', [InschrijvingController::class, 'destroy'])->name('inschrijvings.destroy');
    Route::get('/mijn-inschrijvingen', [InschrijvingController::class, 'mijnInschrijvingen'])->name('mijn-inschrijvingen');
    
    // Admin routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/keuzedelen', [AdminKeuzedelenController::class, 'index'])->name('keuzedelen.index');
        Route::get('/keuzedelen/create', [AdminKeuzedelenController::class, 'create'])->name('keuzedelen.create');
        Route::post('/keuzedelen', [AdminKeuzedelenController::class, 'store'])->name('keuzedelen.store');
        Route::get('/keuzedelen/{keuzedeel}/edit', [AdminKeuzedelenController::class, 'edit'])->name('keuzedelen.edit');
        Route::put('/keuzedelen/{keuzedeel}', [AdminKeuzedelenController::class, 'update'])->name('keuzedelen.update');
        Route::post('/keuzedelen/{keuzedeel}/toggle', [AdminKeuzedelenController::class, 'toggleActief'])->name('keuzedelen.toggle');
    });
    
    // Logout
    Route::post('/logout', function() {
        auth()->logout();
        return redirect('/');
    })->name('logout');
});

// Test routes
Route::get('/login-as-admin', function() {
    $user = \App\Models\User::where('role', 'admin')->first();
    auth()->login($user);
    return redirect('/keuzedelen');
});

Route::get('/login-as-student', function() {
    $user = \App\Models\User::where('role', 'student')->first();
    auth()->login($user);
    return redirect('/keuzedelen');
});