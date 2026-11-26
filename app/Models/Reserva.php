<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reserva 0..* ——> 1..* Salida con clase asociación ItemReserva.
 */
class Reserva extends Model
{
    protected $table = 'reservas';

    /** @var list<string> */
    protected $fillable = ['cliente_id', 'fecha', 'total'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
            'total' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Cliente, $this>
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * @return BelongsToMany<Salida, $this, ItemReserva>
     */
    public function salidas(): BelongsToMany
    {
        return $this->belongsToMany(Salida::class, 'item_reservas')
            ->using(ItemReserva::class)
            ->withPivot('id', 'cantidad_personas', 'precio_unitario')
            ->withTimestamps();
    }

    /**
     * @return HasMany<ItemReserva, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(ItemReserva::class);
    }
}
