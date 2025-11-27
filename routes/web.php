<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CreadorController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\ApoyoController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return redirect()->route('creador.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rutas del creador
    Route::get('/creador/dashboard', [CreadorController::class, 'dashboard'])->name('creador.dashboard');
    Route::get('/creador/create', [CreadorController::class, 'create'])->name('creador.create');
    Route::post('/creador', [CreadorController::class, 'store'])->name('creador.store');
    Route::get('/creador/edit', [CreadorController::class, 'edit'])->name('creador.edit');
    Route::patch('/creador', [CreadorController::class, 'update'])->name('creador.update');

    // Rutas de links
    Route::post('/links', [LinkController::class, 'store'])->name('links.store');
    Route::patch('/links/{link}', [LinkController::class, 'update'])->name('links.update');
    Route::delete('/links/{link}', [LinkController::class, 'destroy'])->name('links.destroy');
    Route::post('/links/reorder', [LinkController::class, 'reorder'])->name('links.reorder');
});

// Rutas públicas
Route::get('/@{slug}', [CreadorController::class, 'show'])->name('creador.show');
Route::post('/@{slug}/apoyo', [ApoyoController::class, 'store'])->name('apoyo.store');

require __DIR__.'/auth.php';

