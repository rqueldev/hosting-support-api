<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Validación de datos entrantes para crear un nuevo ticket - Portal público
class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Cliente
            'identification' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:150'],
            // Categoría del Ticket
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('is_active', true),
            ],
            // Descripción del Ticket
            'description' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }
}