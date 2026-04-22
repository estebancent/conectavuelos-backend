<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;

use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Api\VueloController;
use App\Http\Controllers\Api\AeropuertoController;
use App\Http\Controllers\Api\AerolineaController;

Route::get('/aeropuertos', [AeropuertoController::class, 'index']);
//
// Route::apiResource('aeropuertos', AeropuertoController::class);
//

Route::prefix('vuelos')->group(function () {
    Route::get('/buscar', [VueloController::class, 'buscarVuelos']);// Pública
    // :
    // Route::get('/{id}', [VueloController::class, 'show']);
    // Route::post('/reservar', [VueloController::class, 'reservar']);
});

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
// 5 intentos por minuto máximo.
// 🔐 Protegidas
Route::middleware('auth:sanctum')->group(function () {

    // Usuario logueado
    Route::get('/me', function (Request $request) {
    return $request->user()->load('role');
    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // CRUD automático
    Route::apiResource('users', UserController::class);

    // Rutas extra
    Route::patch('/users/{id}/toggle-active', [UserController::class, 'toggleActive']);
    Route::post('/users/{id}/restore', [UserController::class, 'restore']);
});


    // routes/api.php para limpiar caché (útil en producción) para evitar problemas de configuración o rutas después de despliegues.
Route::get('/clear-cache', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    return "Caché limpia";
});
