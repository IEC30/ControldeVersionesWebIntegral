<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ProductoController;

Route::apiResource('reportes',ReporteController::class);

Route::apiResource('productos',ProductoController::class);