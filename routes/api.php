<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SolFichaDsController;

Route::prefix('v1')->group(function () {
    Route::apiResource('fichas', SolFichaDsController::class);
});