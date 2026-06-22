<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IAequilibradoController;

Route::prefix('IAequilibrado')->group(function () {
    Route::post('/actividad', [IAequilibradoController::class, 'registrarActividad']);
    Route::get('/progreso/{id}', [IAequilibradoController::class, 'obtenerProgreso']);
    Route::put('/perfil/{id}', [IAequilibradoController::class, 'actualizarPerfil']);
    Route::delete('/perfil/{id}', [IAequilibradoController::class, 'eliminarCuenta']);
});