<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CamionController;
use App\Http\Controllers\Api\CamioneroController;
use App\Http\Controllers\Api\PaqueteController;
use App\Http\Controllers\Api\TipoMercanciaController;
use App\Http\Controllers\Api\UserController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// RUTAS PÚBLICAS
Route::post('/login', [AuthController::class, 'login']);

// RUTAS PROTEGIDAS (requieren token)
Route::middleware('auth:sanctum')->group(function () {
 Route::get('/camioneros', [UserController::class, 'camioneros']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Usuarios (CRUD + filtros + paginación)
    Route::apiResource('users', UserController::class);

    Route::apiResource('tipo-mercancia', TipoMercanciaController::class);

    // // Paquetes
    Route::apiResource('paquetes', PaqueteController::class);
//camiones 
 Route::apiResource('camiones', CamionController::class)->parameters([
    'camiones' => 'camion' // Esto mapea 'camiones' a 'camion'
]);

    // Ejemplo de filtro: solo camioneros
    Route::get('users/camioneros', [UserController::class, 'index'])
        ->name('users.camioneros')
        ->defaults('role', 'camionero');

    Route::put('/users/camionero/{user}', [UserController::class, 'updateCamionero']);
    
    Route::post('/users/camionero', [UserController::class, 'store']);
    Route::delete('/users/camionero/{id}', [UserController::class, 'destroy']);

    Route::get('/camionero/{id}/info', [CamioneroController::class, 'perfil']);
    // solo lo edita el camionero
    Route::put('/paquetes/{id}/entregar', [CamioneroController::class, 'marcarEntregado']);


    
// asignar un camionero aun camion
Route::post('/users/camionero/{id}/asignar-camion', [CamioneroController::class, 'asignarCamion']);


    // Endpoint de perfil propio
    Route::get('/me', function (Request $request) {
        return $request->user();
    });
});
