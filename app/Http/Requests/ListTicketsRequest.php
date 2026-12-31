<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListTicketsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                'string',
                Rule::in([
                    Ticket::STATUS_RECIBIDA,
                    Ticket::STATUS_EN_PROCESO,
                    Ticket::STATUS_RESUELTA,
                    Ticket::STATUS_RECHAZADA,
                ]),
            ],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'search.max' => 'El término de búsqueda no puede superar los 100 caracteres.',
            'status.in' => 'El estado indicado no es válido.',
            'category_id.integer' => 'La categoría debe ser un identificador numérico.',
            'category_id.exists' => 'La categoría seleccionada no existe.',
            'per_page.integer' => 'El tamaño de página debe ser un número entero.',
            'per_page.min' => 'El tamaño de página debe ser al menos 1.',
            'per_page.max' => 'El tamaño de página no puede superar 50.',
        ];
    }
}