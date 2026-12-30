<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class TicketHistory extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'ticket_id',
        'changed_by_user_id',
        'old_status',
        'new_status',
        'note',
    ];

    // El historial de un ticket no se puede actualizar ni eliminar, ya que es append-only. 
    protected static function booted(): void
    {
        static::updating(function () {
            throw new LogicException('ticket_histories es append-only y no permite actualizaciones.');
        });

        static::deleting(function () {
            throw new LogicException('ticket_histories es append-only y no permite eliminaciones.');
        });
    }

    // Un registro de historial pertenece a un ticket
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    // Un registro de historial pertenece a un usuario que realizó el cambio
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by_user_id');
    }
}
