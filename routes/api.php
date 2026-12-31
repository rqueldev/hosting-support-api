<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PublicTicketController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ----- Rutas públicas ------ //

// Crear un ticket
Route::post('/tickets', [PublicTicketController::class, 'store'])
    ->middleware('throttle:20,1'); 

// Consultar un ticket por código de seguimiento
Route::get('/tickets/{tracking_code}', [PublicTicketController::class, 'show']);