<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// Devuelve la lista de registros historicos del ticket sin mostrar changed_by_user_id, ticket_id, id
class TicketHistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'old_status' => $this->old_status,
            'new_status' => $this->new_status,
            'note' => $this->note,
            'created_at' => $this->created_at?->toISOString(),
        ];

    }
}
