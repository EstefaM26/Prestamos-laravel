<?php

use App\Http\Controllers\AmbienteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\ReportesController;
use App\Http\Controllers\PrestamoController;
use Illuminate\Support\Facades\Route;

// Rutas públicas
Route::get('/', function () {
    return view('welcome');
});

// Rutas de autenticación (login, register, etc.)
require __DIR__ . '/auth.php';

// Rutas que requieren autenticación
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Ambientes
    Route::get('/ambientes', [AmbienteController::class, 'index'])->name('ambientes.index');

    // Instructores
    Route::get('/instructores', [InstructorController::class, 'index'])->name('instructors.index');
    Route::get('/instructors/search', [InstructorController::class, 'search'])->name('instructors.search');
    Route::get('/reportes', [ReportesController::class, 'index'])->name('report.index');
    Route::get('/reportes/search', [ReportesController::class, 'search'])->name('reportes.search');

    Route::get('/reportes/search', [ReportesController::class, 'search'])
    ->name('reportes.search');


    // Prestamos
    Route::get('/prestamos', [PrestamoController::class, 'index'])
        ->name('prestamos.index');

    Route::get('/prestamos/search', [PrestamoController::class, 'search'])
        ->name('prestamos.search');

    Route::get('/prestamos/buscar-instructor', [PrestamoController::class, 'buscarInstructor'])
        ->name('prestamos.buscarInstructor');

    Route::get('/prestamos/buscar-ambiente', [PrestamoController::class, 'buscarAmbiente'])
        ->name('prestamos.buscarAmbiente');

    Route::post('/prestamos', [PrestamoController::class, 'store'])
        ->name('prestamos.store');

    Route::put('/prestamos/{id}/devolver', [PrestamoController::class, 'devolver'])
        ->name('prestamos.devolver');
});
