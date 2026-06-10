<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;

use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Api\VueloController;
use App\Http\Controllers\Api\AeropuertoController;
use App\Http\Controllers\Api\AerolineaController;
use App\Http\Controllers\Api\AsientoController;


use App\Http\Controllers\Api\MetodoPagoController;
use App\Http\Controllers\Api\ReservaController;
use App\Http\Controllers\ClaseController;

/*
|--------------------------------------------------------------------------
| API Routes - Flujo de Reservas y Pagos
|--------------------------------------------------------------------------
*/
// Rutas Públicas (Cualquiera puede ver métodos de pago y comprar)
Route::get('/metodos-pago', [MetodoPagoController::class, 'index']);
Route::post('/reservas', [ReservaController::class, 'reservarVuelo']); // ◄--- QUITAMOS SANCTUM DE ACÁ

// Rutas Privadas (Solo usuarios logueados ven su historial)
Route::prefix('user')->group(function () {
   Route::middleware('auth:sanctum')->group(function () {
        Route::get('/reservas/mis-vuelos', [UserController::class, 'misReservas']);
        Route::get('/reservas/{id}', [ReservaController::class, 'show']);
    });
});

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
// Endpoint que consume tu Pinia Store desde el Front-End
// Asientos obtenidos del mock prueba, no relacionados a vuelos reales (solo para mostrar funcionalidad de mapa de asientos)
Route::get('/vuelos/{id}/asientos', [AsientoController::class, 'getAsientosPorVuelo']);

// Ruta para obtener el mapa dinámico de asientos de un vuelo
// Cambiamos {id} por {vueloId} para que machee directo con la función
//Route::get('/vuelos/{vueloId}/mapa-asientos', [AsientoController::class, 'obtenerMapaAsientos']);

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
