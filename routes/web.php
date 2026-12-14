<?php

use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\TallerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');
Route::get('/talleres', [PaginaController::class, 'talleres'])->name('talleres.index');
Route::get('/talleres/{taller}', [PaginaController::class, 'taller'])->name('talleres.show');
Route::post('/talleres/{taller}/inscripciones', [InscripcionController::class, 'store'])
    ->name('talleres.inscripciones.store');
Route::get('/contacto', [PaginaController::class, 'contacto'])->name('contacto');

Route::prefix('gestion')->name('gestion.')->group(function (): void {
    Route::resource('talleres', TallerController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->parameters(['talleres' => 'taller']);

    Route::resource('talleres.inscripciones', InscripcionController::class)
        ->only(['index', 'destroy'])
        ->shallow()
        ->parameters(['talleres' => 'taller', 'inscripciones' => 'inscripcion']);
});
