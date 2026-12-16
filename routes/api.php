<?php

use App\Http\Controllers\Api\InscripcionController;
use App\Http\Controllers\Api\TallerController;
use Illuminate\Support\Facades\Route;

Route::apiResource('talleres', TallerController::class)
    ->only(['index', 'show', 'store', 'update', 'destroy'])
    ->parameters(['talleres' => 'taller'])
    ->names([
        'index' => 'api.talleres.index',
        'store' => 'api.talleres.store',
        'show' => 'api.talleres.show',
        'update' => 'api.talleres.update',
        'destroy' => 'api.talleres.destroy',
    ]);

Route::post('talleres/{taller}/inscripciones', [InscripcionController::class, 'store'])
    ->name('api.talleres.inscripciones.store');
