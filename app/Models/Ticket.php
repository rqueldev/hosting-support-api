<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    public const STATUS_RECIBIDA = 'recibida';
    public const STATUS_EN_PROCESO = 'en_proceso';
    public const STATUS_RESUELTA = 'resuelta';
    public const STATUS_RECHAZADA = 'rechazada';

    public const TERMINAL_STATUSES = [
        self::STATUS_RESUELTA,
        self::STATUS_RECHAZADA,
    ];

    protected $fillable = [
        'tracking_code',
        'client_id',
        'category_id',
        'description',
        'status',
        'assigned_to',
    ];

    // Un ticket pertenece a un cliente
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    // Un ticket pertenece a una categoría
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Un ticket puede estar asignado a un usuario (asesor)
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    // Un ticket puede tener muchos registros de historial
    public function history(): HasMany
    {
        return $this->hasMany(TicketHistory::class)->orderBy('created_at')->orderBy('id');
    }

    // Scope para buscar tickets por código, nombre o identificación del cliente
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $clean = trim($term);

        return $query->where(function (Builder $q) use ($clean) {
            $q->where('tracking_code', 'like', "%{$clean}%")
                ->orWhereHas('client', function (Builder $clientQuery) use ($clean) {
                    $clientQuery->where('name', 'like', "%{$clean}%")
                        ->orWhere('identification', 'like', "%{$clean}%");
                });
        });
    }

    // Scope para filtrar tickets por estado
    public function scopeByStatus(Builder $query, ?string $status): Builder
    {
        if (blank($status)) {
            return $query;
        }

        return $query->where('status', $status);
    }

    // Scope para filtrar tickets por categoría
    public function scopeByCategory(Builder $query, int|string|null $categoryId): Builder
    {
        if (blank($categoryId)) {
            return $query;
        }

        return $query->where('category_id', $categoryId);
    }

    // Scope para filtrar tickets por código de seguimiento exacto. útil para seguiminento de tickets por parte de clientes sin necesidad de autenticación.
    public function scopeByTrackingCode(Builder $query, ?string $trackingCode): Builder
    {
        if (blank($trackingCode)) {
            return $query;
        }

        return $query->where('tracking_code', trim($trackingCode));
    }

    // Función para verificar si el ticket está en un estado terminal (resuelta o rechazada). últil para evitar que se puedan hacer cambios a tickets que ya han sido cerrados.
    public function isTerminal(): bool
    {
        return in_array($this->status, self::TERMINAL_STATUSES, true);
    }
}
