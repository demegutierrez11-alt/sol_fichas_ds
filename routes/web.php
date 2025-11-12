<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SolFichaDsController;
use App\Models\SolFichaDs;

// Ruta principal
Route::get('/', function () {
    return view('layouts.app');
});

// Rutas completas para Fichas
Route::get('/fichas', [SolFichaDsController::class, 'index'])->name('fichas.index');
Route::get('/fichas/create', [SolFichaDsController::class, 'create'])->name('fichas.create');
Route::post('/fichas', [SolFichaDsController::class, 'store'])->name('fichas.store');
Route::get('/fichas/{id}', [SolFichaDsController::class, 'show'])->name('fichas.show');
Route::get('/fichas/{id}/edit', [SolFichaDsController::class, 'edit'])->name('fichas.edit');
Route::put('/fichas/{id}', [SolFichaDsController::class, 'update'])->name('fichas.update');
Route::delete('/fichas/{id}', [SolFichaDsController::class, 'destroy'])->name('fichas.destroy');