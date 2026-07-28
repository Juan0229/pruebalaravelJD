<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperacionesController;

Route::get('/paquetes-por-camionero', [OperacionesController::class, 'paquetesPorCamionero']);
Route::get('/clientes-con-paquetes', [OperacionesController::class, 'clientesConPaquetes']);
Route::get('/camiones-con-camionero', [OperacionesController::class, 'camionesConCamionero']);
