<?php

use App\Http\Controllers\MovieController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ProfileController; // Make sure this is imported or use the inline route below
use Illuminate\Support\Facades\Route;
use App\Models\Movie; // Or your movies table model name

Route::get('/', function () {
    $posters = Movie::whereNotNull('poster_path')
        ->where('poster_path', '!=', '')
        ->latest()
        ->take(10)
        ->pluck('poster_path');

    return view('welcome', compact('posters'));
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/picker', [MovieController::class, 'index'])->name('movies.picker');
    Route::get('/dashboard', fn() => redirect()->route('movies.picker'))->name('dashboard');

    // 👇 ADD THESE PROFILE ROUTES TO FIX THE NAVIGATION ERROR
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Favorites CRUD Routes
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::put('/favorites/{favorite}', [FavoriteController::class, 'update'])->name('favorites.update');
    Route::delete('/favorites/{favorite}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
});

require __DIR__.'/auth.php';