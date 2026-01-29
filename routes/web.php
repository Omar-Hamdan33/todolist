<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaakController;
use App\Http\Controllers\CategorieController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Taken routes
    Route::resource('taken', TaakController::class);
    Route::patch('taken/{taak}/toggle-status', [TaakController::class, 'toggleStatus'])->name('taken.toggle-status');
    
    // Categorieën routes
    Route::resource('categorieen', CategorieController::class)->except(['show']);
});

require __DIR__.'/auth.php';
