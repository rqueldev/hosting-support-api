<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Nota que se agrega al historial del ticket
            'note' => [
                'nullable',
                'string',
                'max:1000',
            ],

            // assigned_to y changed_by_user_id se obtienen del usuario autenticado

        ];
    }

    public function messages(): array
    {
        return [
            'note.required' => 'La nota de seguimiento es obligatoria para resolver o rechazar el ticket.',
            'note.min' => 'La nota debe tener al menos 3 caracteres.',
            'note.max' => 'La nota no puede superar los 1000 caracteres.',
        ];
    }
}