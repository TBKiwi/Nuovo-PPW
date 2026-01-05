<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\{ProjectController, PublicationController, TaskController};
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profilo utente
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::delete('/projects/{project}', [ProjectController::class,'destroy'])
        ->middleware(['auth','role:admin,pi'])
        ->name('projects.destroy');

    // Progetti, pubblicazioni, task
    Route::resource('projects', ProjectController::class);
    Route::resource('publications', PublicationController::class);
    Route::resource('tasks', TaskController::class);

    // Route opzionale JSON
    // Route::get('/projects/json', [ProjectController::class, 'index']);
});

require __DIR__.'/auth.php';
