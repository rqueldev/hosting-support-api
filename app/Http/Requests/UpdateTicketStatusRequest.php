<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Estatus al que se desea cambiar el ticket
            'status' => [
                'required',
                'string',
                Rule::in([
                    Ticket::STATUS_EN_PROCESO,
                    Ticket::STATUS_RESUELTA,
                    Ticket::STATUS_RECHAZADA,
                ]),
            ],
            // Nota que se agrega al historial del ticket
            'note' => [
                'nullable',
                'string',
                'max:1000',
                'required_if:status,resuelta,rechazada',
            ],

            // assigned_to y changed_by_user_id se obtienen del usuario autenticado

        ];
    }
}