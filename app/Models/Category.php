<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    // is_active viene como true o false, así que lo casteamos a booleano
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // Una categoría puede tener muchos tickets asociados
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    // Scope para filtrar categorías activas
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
