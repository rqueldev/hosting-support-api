<?php

namespace App\Services;

use App\Exceptions\InvalidTicketTransitionException;
use App\Models\Category;
use App\Models\Client;
use App\Models\Ticket;
use App\Models\TicketHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class TicketWorkflowService
{
    // Transiciones permitidas para máquina de estados
    private const ALLOWED_TRANSITIONS = [
        Ticket::STATUS_RECIBIDA => [
            Ticket::STATUS_EN_PROCESO,
            Ticket::STATUS_RECHAZADA,
        ],
        Ticket::STATUS_EN_PROCESO => [
            Ticket::STATUS_RESUELTA,
            Ticket::STATUS_RECHAZADA,
        ],
        Ticket::STATUS_RESUELTA => [],
        Ticket::STATUS_RECHAZADA => [],
    ];

    public function createPublicTicket(array $data): Ticket
    {
        return DB::transaction(function () use ($data): Ticket {

            $category = Category::active()->findOrFail($data['category_id']);
            $identification = strtoupper(trim((string) $data['identification']));
            $client = Client::firstOrCreate(
                ['identification' => $identification],
                [
                    'name' => trim((string) $data['name']),
                    'email' => isset($data['email']) ? trim((string) $data['email']) : null,
                ]
            );

            $ticket = Ticket::create([
                'tracking_code' => $this->generateUniqueTrackingCode(),
                'client_id' => $client->id,
                'category_id' => $category->id,
                'description' => trim((string) $data['description']),
                'status' => Ticket::STATUS_RECIBIDA,
                'assigned_to' => null,
            ]);

            TicketHistory::create([
                'ticket_id' => $ticket->id,
                'changed_by_user_id' => null,
                'old_status' => null,
                'new_status' => Ticket::STATUS_RECIBIDA,
                'note' => 'Ticket registrado desde portal público.',
            ]);

            return $ticket->load(['client', 'category', 'history']);
        });
    }

    public function transitionStatus(Ticket $ticket, string $newStatus, User $actor, ?string $note = null): Ticket {
        
    return DB::transaction(function () use ($ticket, $newStatus, $actor, $note): Ticket 
        {
            // Buscamos el ticket y lo bloqueamos temporalmente para evitar condiciones de carrera. Ej: 2 usuarios intentando modificar el mismo ticket
            $lockedTicket = Ticket::whereKey($ticket->id)->lockForUpdate()->firstOrFail();

            if ($lockedTicket->isTerminal()) {
                throw new InvalidTicketTransitionException(
                    'El ticket está en un estado terminal y no puede reabrirse ni modificarse.'
                );
            }

            // Toma el estado actual del ticket y verifica con las transiciones permitidas, Ej: Recibidad puede pasar a En Proceso o Rechazada, pero no a Resuelta directamente
            $oldStatus = $lockedTicket->status;
            $allowed = self::ALLOWED_TRANSITIONS[$oldStatus] ?? [];

            if (! in_array($newStatus, $allowed, true)) {
                throw new InvalidTicketTransitionException(
                    "Transición no permitida de [{$oldStatus}] a [{$newStatus}]."
                );
            }

            if (
                in_array($newStatus, Ticket::TERMINAL_STATUSES, true)
                && blank($note)
            ) {
                throw new InvalidTicketTransitionException(
                    'La nota es obligatoria al resolver o rechazar un ticket.'
                );
            }

            $lockedTicket->update([
                'status' => $newStatus,
                'assigned_to' => $lockedTicket->assigned_to ?? $actor->id,
            ]);

            TicketHistory::create([
                'ticket_id' => $lockedTicket->id,
                'changed_by_user_id' => $actor->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'note' => $note !== null ? trim($note) : null,
            ]);

            return $lockedTicket->fresh(['client', 'category', 'assignee', 'history']);
        });
    }

    // Generar código dde seguimiento. Forma: NVT-2024-XXXXXX, donde XXXXXX es una combinación aleatoria de letras y números 
    private function generateUniqueTrackingCode(): string
    {
        $year = now()->format('Y');
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $maxIndex = strlen($alphabet) - 1;

        for ($attempt = 0; $attempt < 15; $attempt++) {
            $suffix = '';
            for ($i = 0; $i < 6; $i++) {
                $suffix .= $alphabet[random_int(0, $maxIndex)];
            }

            $code = "NVT-{$year}-{$suffix}";

            // Verificar si el código generado ya existe en la base de datos. Si no existe, lo retornamos como único.
            if (! Ticket::where('tracking_code', $code)->exists()) {
                return $code;
            }
        }

        throw new RuntimeException('No se pudo generar un tracking_code único tras varios intentos.');
    }
}