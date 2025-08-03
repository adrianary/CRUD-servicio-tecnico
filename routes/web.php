<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\TecnicoController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\OrdenTrabajoController;
use App\Http\Controllers\EquipoDeTrabajoController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas protegidas con login obligatorio
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['verified'])->name('dashboard');

    // Perfil del usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUDs protegidos
    Route::resource('clientes', ClienteController::class);
    Route::resource('tecnicos', TecnicoController::class);
    Route::resource('vehiculos', VehiculoController::class);
    Route::resource('ordenes', OrdenTrabajoController::class)->parameters([
    'ordenes' => 'orden',
]);
    Route::resource('equipos', EquipoDeTrabajoController::class);
});

require __DIR__.'/auth.php';
