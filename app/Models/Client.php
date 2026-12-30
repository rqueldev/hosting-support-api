<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = [
        'name',
        'identification',
        'email',
    ];

    // Un cliente puede tener muchos tickets asociados
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}
