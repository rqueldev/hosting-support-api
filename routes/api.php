<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\PublicTicketController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BackofficeTicketController;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// -------------------- Rutas públicas --------------------- //

// Crear un ticket
Route::post('/tickets', [PublicTicketController::class, 'store'])
    ->middleware('throttle:20,1'); 
// Consultar un ticket por código de seguimiento
Route::get('/tickets/{tracking_code}', [PublicTicketController::class, 'show']);

// Autenticación con límite de 5 intentos por minuto
Route::post('/auth/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');


// ----------------- Rutas privadas - Backoffice ----------------- //

// Endpoints privados (Backoffice)
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::middleware(['role:admin,operator'])->group(function () {
        Route::get('/tickets', [BackofficeTicketController::class, 'index']);
        Route::patch('/tickets/{id}/start', [BackofficeTicketController::class, 'start']);
        Route::patch('/tickets/{id}/resolve', [BackofficeTicketController::class, 'resolve']);
        Route::patch('/tickets/{id}/reject', [BackofficeTicketController::class, 'reject']);
    });
});