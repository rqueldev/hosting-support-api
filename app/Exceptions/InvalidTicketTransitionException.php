<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

// Se lanza cuando se intenta realizar una transición de estado inválida: Abrir Resuelta/Rechazada, o En Proceso pasar a Recibida.
class InvalidTicketTransitionException extends Exception
{
    public function render(): JsonResponse // Intercepta la excepción. Devuelve JSON con mensaje + código 409 Conflict
    {
        return response()->json([
            'message' => $this->getMessage(),
        ], Response::HTTP_CONFLICT);
    }
}
